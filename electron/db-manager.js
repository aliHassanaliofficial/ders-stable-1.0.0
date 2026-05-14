const path = require('path');
const fs = require('fs');
const nodeCrypto = require('crypto');
const crypto = require('./utils/crypto');

class DatabaseManager {
  constructor(options = {}) {
    this.logger = options.logger || console;

    this.encryptedDir = options.encryptedDir || path.join(process.cwd(), 'database', 'encrypted');
    this.encryptedFile = path.join(this.encryptedDir, 'clinic.db.enc');
    this.tempDbFile = options.tempDbFile || path.join(process.cwd(), 'storage', 'app', 'clinic.db');
    this.keyFile = path.join(this.encryptedDir, '.dbkey');
  }

  _getOrCreateKey() {
    if (fs.existsSync(this.keyFile)) {
      const keyData = JSON.parse(fs.readFileSync(this.keyFile, 'utf-8'));
      const machineId = require('./utils/hwid').generateMachineId();
      const unlockKey = crypto.deriveKey(keyData.salt + ':D3RS-DB-KEY', machineId);
      const decrypted = crypto.decrypt(
        Buffer.from(keyData.encryptedKey, 'base64'),
        unlockKey
      );
      return decrypted;
    }

    const key = crypto.generateKey();
    const machineId = require('./utils/hwid').generateMachineId();
    const salt = nodeCrypto.randomBytes(32).toString('hex');
    const unlockKey = crypto.deriveKey(salt + ':D3RS-DB-KEY', machineId);
    const encryptedKey = crypto.encrypt(key, unlockKey);

    try {
      if (!fs.existsSync(this.encryptedDir)) {
        fs.mkdirSync(this.encryptedDir, { recursive: true });
      }
      fs.writeFileSync(this.keyFile, JSON.stringify({
        salt,
        encryptedKey: encryptedKey.toString('base64'),
      }), 'utf-8');
    } catch (e) {
      this.logger.warn(`Could not persist DB key: ${e.message}`);
    }

    return key;
  }

  _ensureTempDir() {
    const dir = path.dirname(this.tempDbFile);
    if (!fs.existsSync(dir)) {
      fs.mkdirSync(dir, { recursive: true });
    }
  }

  decrypt() {
    const key = this._getOrCreateKey();

    if (fs.existsSync(this.encryptedFile)) {
      this.logger.info('Decrypting database...');
      try {
        const encryptedData = fs.readFileSync(this.encryptedFile);
        this._ensureTempDir();
        const decrypted = crypto.decrypt(encryptedData, key);
        fs.writeFileSync(this.tempDbFile, decrypted);
        this.logger.info('Database decrypted successfully');
      } catch (e) {
        this.logger.error(`Database decryption failed: ${e.message}`);
        throw e;
      }
    } else {
      this.logger.info('No encrypted database found. Will create new one.');
      this._ensureTempDir();
    }

    return this.tempDbFile;
  }

  encrypt() {
    if (!fs.existsSync(this.tempDbFile)) {
      this.logger.warn('No temporary database to encrypt');
      return;
    }

    const key = this._getOrCreateKey();
    this.logger.info('Encrypting database...');

    try {
      const dbData = fs.readFileSync(this.tempDbFile);
      const encrypted = crypto.encrypt(dbData, key);

      if (!fs.existsSync(this.encryptedDir)) {
        fs.mkdirSync(this.encryptedDir, { recursive: true });
      }

      fs.writeFileSync(this.encryptedFile, encrypted);
      this.logger.info('Database encrypted successfully');
    } catch (e) {
      this.logger.error(`Database encryption failed: ${e.message}`);
    }
  }

  cleanup() {
    try {
      if (fs.existsSync(this.tempDbFile)) {
        fs.unlinkSync(this.tempDbFile);
        this.logger.info('Temporary database removed');
      }
    } catch (e) {
      this.logger.warn(`Could not remove temp DB: ${e.message}`);
    }
  }

  get dbPath() {
    return this.tempDbFile;
  }
}

module.exports = DatabaseManager;
