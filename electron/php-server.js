const { spawn, execSync } = require('child_process');
const path = require('path');
const fs = require('fs');
const net = require('net');
const http = require('http');

class PhpServer {
  constructor(options = {}) {
    this.phpBinary = options.phpBinary || 'php';
    this.artisanPath = options.artisanPath || process.cwd();
    this.host = options.host || '127.0.0.1';
    this.port = options.port || 9800;
    this.envPath = options.envPath || path.join(this.artisanPath, '.env');
    this.dbPath = options.dbPath || '';
    this.storagePath = options.storagePath || path.join(this.artisanPath, 'storage');
    this.logger = options.logger || console;
    this.process = null;
    this._running = false;
  }

  async ensureEnvironment() {
    const envExample = path.join(this.artisanPath, '.env.example');
    const envFile = this.envPath;

    if (!fs.existsSync(envExample)) {
      throw new Error('.env.example not found. Cannot configure environment.');
    }

    let content = fs.readFileSync(envExample, 'utf-8');

    content = content
      .replace(/^DB_CONNECTION=.*$/m, 'DB_CONNECTION=sqlite')
      .replace(/^DB_HOST=.*$/m, 'DB_HOST=')
      .replace(/^DB_PORT=.*$/m, 'DB_PORT=')
      .replace(/^DB_DATABASE=.*$/m, `DB_DATABASE="${this.dbPath.replace(/\\/g, '/')}"`)
      .replace(/^DB_USERNAME=.*$/m, 'DB_USERNAME=')
      .replace(/^DB_PASSWORD=.*$/m, 'DB_PASSWORD=')
      .replace(/^APP_ENV=.*$/m, 'APP_ENV=production')
      .replace(/^APP_DEBUG=.*$/m, 'APP_DEBUG=false');

    fs.writeFileSync(envFile, content, 'utf-8');
    this.logger.info('.env configured for SQLite');
  }

  async ensureAppKey() {
    try {
      execSync(`"${this.phpBinary}" artisan key:generate --force`, {
        cwd: this.artisanPath,
        stdio: 'pipe',
        timeout: 30000,
      });
      this.logger.info('APP_KEY generated');
    } catch (e) {
      this.logger.warn(`APP_KEY generation: ${e.message}`);
    }
  }

  async runMigrations() {
    try {
      execSync(`"${this.phpBinary}" artisan migrate --force`, {
        cwd: this.artisanPath,
        stdio: 'pipe',
        timeout: 60000,
      });
      this.logger.info('Database migrations completed');
    } catch (e) {
      this.logger.error(`Migration failed: ${e.message}`);
      throw e;
    }
  }

  async runSeed() {
    try {
      execSync(`"${this.phpBinary}" artisan db:seed --force`, {
        cwd: this.artisanPath,
        stdio: 'pipe',
        timeout: 30000,
      });
      this.logger.info('Database seeding completed');
    } catch (e) {
      this.logger.warn(`Seeding: ${e.message}`);
    }
  }

  _isPortOpen(host, port) {
    return new Promise((resolve) => {
      const sock = new net.Socket();
      sock.setTimeout(1500);
      sock.on('connect', () => { sock.destroy(); resolve(true); });
      sock.on('error', () => { sock.destroy(); resolve(false); });
      sock.on('timeout', () => { sock.destroy(); resolve(false); });
      sock.connect(port, host);
    });
  }

  async start() {
    if (this._running) return;

    await this.ensureEnvironment();
    await this.ensureAppKey();

    const dbExists = fs.existsSync(this.dbPath);
    this.logger.info(`DB exists: ${dbExists} at ${this.dbPath}`);

    await this.runMigrations();
    if (!dbExists) {
      await this.runSeed();
    }

    this.logger.info(`Starting PHP server at ${this.host}:${this.port}...`);

    this.process = spawn(`"${this.phpBinary}"`, [
      'artisan',
      'serve',
      `--host=${this.host}`,
      `--port=${this.port}`,
    ], {
      cwd: this.artisanPath,
      shell: true,
      stdio: ['ignore', 'pipe', 'pipe'],
      env: {
        ...process.env,
        APP_STORAGE_PATH: this.storagePath,
      },
    });

    this.process.stdout.on('data', (d) => this.logger.debug(`[PHP] ${d.toString().trim()}`));
    this.process.stderr.on('data', (d) => this.logger.debug(`[PHP:err] ${d.toString().trim()}`));
    this.process.on('exit', (code) => {
      this._running = false;
      this.logger.info(`PHP server exited (code ${code})`);
    });

    this._running = true;

    for (let i = 0; i < 60; i++) {
      const open = await this._isPortOpen(this.host, this.port);
      if (open) {
        this.logger.info('PHP server is ready');
        return;
      }
      await new Promise(r => setTimeout(r, 1000));
    }

    throw new Error('PHP server did not start within 60 seconds');
  }

  async stop() {
    if (this.process) {
      this.logger.info('Stopping PHP server...');
      try {
        if (process.platform === 'win32') {
          execSync(`taskkill /PID ${this.process.pid} /T /F`, { stdio: 'ignore' });
        } else {
          this.process.kill('SIGTERM');
        }
      } catch (e) {
        this.process.kill('SIGKILL');
      }
      this.process = null;
      this._running = false;
      this.logger.info('PHP server stopped');
    }
  }

  get running() { return this._running; }
  get url() { return `http://${this.host}:${this.port}`; }
}

module.exports = PhpServer;
