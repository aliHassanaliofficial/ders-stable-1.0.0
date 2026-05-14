const { app, BrowserWindow, ipcMain, dialog, Menu } = require('electron');
const path = require('path');
const fs = require('fs');

const PhpServer = require('./php-server');
const DatabaseManager = require('./db-manager');
const LicenseManager = require('./license');
const AutoUpdater = require('./updater');
const CdnCache = require('./cdn-cache');
const Logger = require('./utils/logger');

const IS_PACKAGED = app.isPackaged;
const APP_ROOT = IS_PACKAGED
  ? path.join(process.resourcesPath, 'app')
  : path.join(__dirname, '..');

const USER_DATA = app.getPath('userData');
const STORAGE_DIR = path.join(USER_DATA, 'storage', 'app');
const LOG_DIR = path.join(USER_DATA, 'logs');

const logger = new Logger(LOG_DIR);
logger.init();

Menu.setApplicationMenu(null);

let mainWindow = null;
let phpServer = null;
let dbManager = null;
let licenseManager = null;
let isShuttingDown = false;
let isResettingLicense = false;

function getPhpBinary() {
  const phpDir = path.join(APP_ROOT, 'php');
  const bundled = path.join(phpDir, 'php.exe');
  if (fs.existsSync(bundled)) return bundled;
  return 'php';
}

function getAssetPath(relativePath) {
  return path.join(APP_ROOT, relativePath);
}

async function showLicenseActivation() {
  return new Promise((resolve) => {
    const win = new BrowserWindow({
      width: 500, height: 650,
      resizable: false, frame: false,
      webPreferences: {
        preload: path.join(__dirname, 'preload.js'),
        contextIsolation: true,
        nodeIntegration: false,
      },
    });

    win.loadFile(path.join(__dirname, 'license.html'));

    const onActivate = async (_event, { licenseKey, serverUrl }) => {
      try {
        const result = await licenseManager.activate(licenseKey, serverUrl || null);
        if (result.success) {
          win.close();
          resolve(true);
        } else {
          if (!win.isDestroyed()) {
            win.webContents.send('license:error', result.error);
          }
        }
      } catch (e) {
        if (!win.isDestroyed()) {
          win.webContents.send('license:error', e.message);
        }
      }
    };

    const onClose = () => {
      ipcMain.removeListener('license:activate', onActivate);
      if (!win.isDestroyed()) win.destroy();
      resolve(false);
    };

    ipcMain.on('license:activate', onActivate);
    win.on('closed', onClose);
  });
}

async function createMainWindow() {
  mainWindow = new BrowserWindow({
    width: 1280, height: 800,
    minWidth: 1024, minHeight: 700,
    icon: getAssetPath('resources/icon.ico'),
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      contextIsolation: true,
      nodeIntegration: false,
    },
    show: false,
  });

  mainWindow.loadURL(phpServer.url);

  mainWindow.once('ready-to-show', () => mainWindow.show());
  mainWindow.on('closed', () => { mainWindow = null; });

  mainWindow.webContents.on('new-window', (e) => e.preventDefault());
  mainWindow.webContents.on('will-navigate', (e, url) => {
    if (!url.startsWith(phpServer.url)) e.preventDefault();
  });
}

async function initializeApp() {
  try {
    const requiredDirs = [
      STORAGE_DIR,
      path.join(STORAGE_DIR, 'attachments'),
      path.join(USER_DATA, 'storage', 'logs'),
      path.join(USER_DATA, 'storage', 'framework', 'cache'),
      path.join(USER_DATA, 'storage', 'framework', 'sessions'),
      path.join(USER_DATA, 'storage', 'framework', 'views'),
    ];
    for (const dir of requiredDirs) {
      if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
      }
    }

    dbManager = new DatabaseManager({
      encryptedDir: path.join(USER_DATA, 'db', 'encrypted'),
      tempDbFile: path.join(STORAGE_DIR, 'clinic.db'),
      logger,
    });

    licenseManager = new LicenseManager({ storagePath: STORAGE_DIR, logger });

    if (!licenseManager.isActivated()) {
      const activated = await showLicenseActivation();
      if (!activated) { app.quit(); return; }
    }

    const licenseStatus = licenseManager.validate();
    if (!licenseStatus.valid) {
      logger.warn(`License invalid: ${licenseStatus.error}`);
      const activated = await showLicenseActivation();
      if (!activated) { app.quit(); return; }
    }

    logger.info('License validated successfully');

    const dbPath = dbManager.decrypt();

    phpServer = new PhpServer({
      phpBinary: getPhpBinary(),
      artisanPath: APP_ROOT,
      envPath: path.join(APP_ROOT, '.env'),
      dbPath,
      storagePath: path.join(USER_DATA, 'storage'),
      logger,
    });

    await phpServer.start();

    const cdnCache = new CdnCache(getAssetPath('cdn-cache'));
    cdnCache.init();

    ipcMain.handle('license:reset', async () => {
      isResettingLicense = true;
      licenseManager.deactivate();
      if (mainWindow) {
        mainWindow.destroy();
        mainWindow = null;
      }
      const activated = await showLicenseActivation();
      if (!activated) { app.quit(); return; }
      const licenseStatus = licenseManager.validate();
      if (!licenseStatus.valid) {
        logger.warn(`License invalid: ${licenseStatus.error}`);
        const retry = await showLicenseActivation();
        if (!retry) { app.quit(); return; }
      }
      isResettingLicense = false;
      await createMainWindow();
    });

    await createMainWindow();

    ipcMain.handle('app:getInfo', () => ({
      version: app.getVersion(),
      license: licenseManager.getLicenseInfo(),
    }));

  } catch (e) {
    logger.error(`Initialization failed: ${e.message}`);
    dialog.showErrorBox('Startup Error', `Failed to start:\n\n${e.message}`);
    app.quit();
  }
}

async function shutdownApp() {
  if (isShuttingDown) return;
  isShuttingDown = true;
  logger.info('Shutting down...');

  if (phpServer) await phpServer.stop();
  if (dbManager) { dbManager.encrypt(); dbManager.cleanup(); }
  logger.close();
}

app.whenReady().then(initializeApp);

app.on('window-all-closed', () => {
  if (!isResettingLicense) {
    shutdownApp().finally(() => app.quit());
  }
});

app.on('before-quit', (e) => {
  if (!isShuttingDown) {
    e.preventDefault();
    shutdownApp().finally(() => app.exit(0));
  }
});

process.on('uncaughtException', (err) => {
  logger.error(`Uncaught: ${err.message}`);
});
