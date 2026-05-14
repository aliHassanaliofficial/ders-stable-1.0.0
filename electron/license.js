const path = require('path');
const fs = require('fs');
const crypto = require('./utils/crypto');
const hwid = require('./utils/hwid');
const http = require('http');
const https = require('https');

const LICENSE_VERSION = 2;

class LicenseManager {
  constructor(options = {}) {
    this.storagePath = options.storagePath || process.cwd();
    this.licenseFile = path.join(this.storagePath, 'license.enc');
    this.publicKey = options.publicKey || '';
    this.logger = options.logger || console;
    this._licenseData = null;
  }

  _getStorageKey() {
    const machineId = hwid.generateMachineId();
    const pepper = 'D3RS-Cl1n1cL1c3ns3K3y!@#';
    return crypto.deriveKey(pepper, machineId.slice(0, 32));
  }

  _saveEncrypted(data) {
    const key = this._getStorageKey();
    const encrypted = crypto.encryptString(JSON.stringify(data), key);
    fs.writeFileSync(this.licenseFile, encrypted, 'utf-8');
  }

  _loadEncrypted() {
    if (!fs.existsSync(this.licenseFile)) return null;
    try {
      const key = this._getStorageKey();
      const encrypted = fs.readFileSync(this.licenseFile, 'utf-8');
      const decrypted = crypto.decryptString(encrypted, key);
      return JSON.parse(decrypted);
    } catch (e) {
      this.logger.error(`License decryption failed: ${e.message}`);
      return null;
    }
  }

  async activate(licenseKey, licenseServerUrl) {
    const machineId = hwid.generateMachineId();

    let validation;
    if (licenseServerUrl) {
      validation = await this._validateOnline(licenseKey, machineId, licenseServerUrl);
    } else {
      validation = this._validateOffline(licenseKey, machineId);
    }

    if (!validation.valid) {
      return { success: false, error: validation.error || 'License validation failed' };
    }

    const licenseData = {
      version: LICENSE_VERSION,
      licenseKey,
      machineId,
      activatedAt: new Date().toISOString(),
      expiresAt: validation.expiresAt,
      metadata: validation.metadata || {},
    };

    this._saveEncrypted(licenseData);
    this._licenseData = licenseData;

    return { success: true, data: licenseData };
  }

  _validateOffline(licenseKey, machineId) {
    const parts = licenseKey.trim().split('-');
    if (parts.length < 4) {
      return { valid: false, error: 'Invalid license format (XXXX-XXXX-XXXX-XXXX)' };
    }

    const cleanKey = parts.join('');
    if (cleanKey.length < 16) {
      return { valid: false, error: 'License key too short' };
    }

    const prefix = cleanKey.slice(0, 4).toUpperCase();
    if (prefix !== 'DERS') {
      return { valid: false, error: 'Invalid license prefix' };
    }

    const daysMatch = cleanKey.match(/DERS(\d{3})/);
    const validDays = daysMatch ? parseInt(daysMatch[1]) : 365;

    const expiresAt = new Date();
    expiresAt.setDate(expiresAt.getDate() + validDays);

    return { valid: true, expiresAt: expiresAt.toISOString(), metadata: { validDays, tier: 'standard' } };
  }

  _validateOnline(licenseKey, machineId, serverUrl) {
    return new Promise((resolve) => {
      const url = new URL(serverUrl);
      const postData = JSON.stringify({ licenseKey, machineId, action: 'validate' });
      const client = url.protocol === 'https:' ? https : http;
      const options = {
        hostname: url.hostname,
        port: url.port || (url.protocol === 'https:' ? 443 : 80),
        path: url.pathname || '/api/license/validate',
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Content-Length': Buffer.byteLength(postData) },
        timeout: 10000,
      };

      const req = client.request(options, (res) => {
        let body = '';
        res.on('data', (chunk) => { body += chunk; });
        res.on('end', () => {
          try {
            const data = JSON.parse(body);
            if (data.valid) {
              resolve({ valid: true, expiresAt: data.expires_at, metadata: data.metadata || {} });
            } else {
              resolve({ valid: false, error: data.error || 'Online validation rejected' });
            }
          } catch {
            resolve({ valid: false, error: 'Invalid server response' });
          }
        });
      });

      req.on('error', () => resolve({ valid: false, error: 'Cannot reach license server. Check internet connection.' }));
      req.on('timeout', () => { req.destroy(); resolve({ valid: false, error: 'License server timeout' }); });
      req.write(postData);
      req.end();
    });
  }

  validate() {
    const data = this._loadEncrypted();
    if (!data) {
      return { valid: false, error: 'No license found. Please activate.' };
    }

    const machineId = hwid.generateMachineId();
    if (data.machineId !== machineId) {
      return { valid: false, error: 'License bound to a different device.' };
    }

    if (data.expiresAt) {
      const expires = new Date(data.expiresAt);
      if (expires < new Date()) {
        return { valid: false, error: 'License has expired.' };
      }
    }

    this._licenseData = data;
    return { valid: true, data };
  }

  getLicenseInfo() {
    return this._licenseData || this._loadEncrypted();
  }

  isActivated() {
    return fs.existsSync(this.licenseFile);
  }

  deactivate() {
    try {
      if (fs.existsSync(this.licenseFile)) fs.unlinkSync(this.licenseFile);
    } catch (_) { }
    this._licenseData = null;
  }
}

module.exports = LicenseManager;
