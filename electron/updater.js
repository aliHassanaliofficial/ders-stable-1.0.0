const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');
const { app } = require('electron');

class AutoUpdater {
  constructor(options = {}) {
    this.updateUrl = options.updateUrl || '';
    this.currentVersion = options.currentVersion || '1.0.0';
    this.downloadDir = options.downloadDir || app.getPath('temp');
    this.logger = options.logger || console;
    this._updateCheckInterval = null;
  }

  async checkForUpdates() {
    if (!this.updateUrl) {
      return { available: false };
    }

    return new Promise((resolve) => {
      const url = new URL(this.updateUrl);
      const client = url.protocol === 'https:' ? https : http;
      const options = {
        hostname: url.hostname,
        port: url.port || (url.protocol === 'https:' ? 443 : 80),
        path: url.pathname || '/api/updates',
        method: 'GET',
        timeout: 10000,
        headers: {
          'X-App-Version': this.currentVersion,
          'User-Agent': 'DERS-Desktop/1.0',
        },
      };

      const req = client.request(options, (res) => {
        let body = '';
        res.on('data', (chunk) => { body += chunk; });
        res.on('end', () => {
          try {
            const data = JSON.parse(body);
            if (data.version && data.version !== this.currentVersion) {
              resolve({
                available: true,
                version: data.version,
                downloadUrl: data.download_url,
                releaseNotes: data.release_notes || '',
                mandatory: data.mandatory || false,
              });
            } else {
              resolve({ available: false });
            }
          } catch {
            resolve({ available: false });
          }
        });
      });

      req.on('error', () => resolve({ available: false }));
      req.on('timeout', () => { req.destroy(); resolve({ available: false }); });
      req.end();
    });
  }

  async downloadUpdate(downloadUrl, destinationPath) {
    return new Promise((resolve, reject) => {
      const url = new URL(downloadUrl);
      const client = url.protocol === 'https:' ? https : http;
      const file = fs.createWriteStream(destinationPath);
      let receivedBytes = 0;

      client.get(url, (res) => {
        const totalBytes = parseInt(res.headers['content-length'] || '0', 10);
        res.on('data', (chunk) => {
          receivedBytes += chunk.length;
          file.write(chunk);
        });
        res.on('end', () => {
          file.end();
          resolve({ path: destinationPath, size: receivedBytes });
        });
      }).on('error', (err) => {
        file.close();
        fs.unlinkSync(destinationPath);
        reject(err);
      });
    });
  }

  startPeriodicCheck(intervalMs = 3600000) {
    this._updateCheckInterval = setInterval(async () => {
      const result = await this.checkForUpdates();
      this.logger.info(`Periodic update check: ${result.available ? 'Update available' : 'Up to date'}`);
    }, intervalMs);
  }

  stopPeriodicCheck() {
    if (this._updateCheckInterval) {
      clearInterval(this._updateCheckInterval);
      this._updateCheckInterval = null;
    }
  }
}

module.exports = AutoUpdater;
