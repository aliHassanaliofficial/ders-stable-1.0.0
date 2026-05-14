const fs = require('fs');
const path = require('path');

const LOG_LEVELS = { debug: 0, info: 1, warn: 2, error: 3 };

class Logger {
  constructor(logDir) {
    this.logDir = logDir;
    this.logFile = path.join(logDir, 'app.log');
    this.stream = null;
  }

  init() {
    try {
      if (!fs.existsSync(this.logDir)) {
        fs.mkdirSync(this.logDir, { recursive: true });
      }
      this.stream = fs.createWriteStream(this.logFile, { flags: 'a' });
    } catch (e) {
      // Silent fail – logging should never crash the app
    }
  }

  _write(level, message) {
    if (!this.stream) return;
    const ts = new Date().toISOString();
    const line = `[${ts}] [${level.toUpperCase()}] ${message}\n`;
    try { this.stream.write(line); } catch (_) { }
  }

  debug(msg) { this._write('debug', msg); }
  info(msg) { this._write('info', msg); }
  warn(msg) { this._write('warn', msg); }
  error(msg) { this._write('error', msg); }

  close() {
    if (this.stream) {
      try { this.stream.end(); } catch (_) { }
    }
  }
}

module.exports = Logger;
