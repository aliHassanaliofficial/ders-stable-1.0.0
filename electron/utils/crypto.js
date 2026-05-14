const crypto = require('crypto');

const ALGORITHM = 'aes-256-gcm';
const IV_LENGTH = 12;
const AUTH_TAG_LENGTH = 16;
const KEY_LENGTH = 32;
const SALT_LENGTH = 32;
const PBKDF2_ITERATIONS = 600000;
const DIGEST = 'sha512';

function deriveKey(password, salt) {
  return crypto.pbkdf2Sync(password, salt, PBKDF2_ITERATIONS, KEY_LENGTH, DIGEST);
}

function generateKey() {
  return crypto.randomBytes(KEY_LENGTH);
}

function encrypt(buffer, key) {
  const iv = crypto.randomBytes(IV_LENGTH);
  const cipher = crypto.createCipheriv(ALGORITHM, key, iv);
  const encrypted = Buffer.concat([cipher.update(buffer), cipher.final()]);
  const authTag = cipher.getAuthTag();
  return Buffer.concat([iv, authTag, encrypted]);
}

function decrypt(encryptedBuffer, key) {
  const iv = encryptedBuffer.subarray(0, IV_LENGTH);
  const authTag = encryptedBuffer.subarray(IV_LENGTH, IV_LENGTH + AUTH_TAG_LENGTH);
  const data = encryptedBuffer.subarray(IV_LENGTH + AUTH_TAG_LENGTH);
  const decipher = crypto.createDecipheriv(ALGORITHM, key, iv);
  decipher.setAuthTag(authTag);
  return Buffer.concat([decipher.update(data), decipher.final()]);
}

function encryptString(plaintext, key) {
  return encrypt(Buffer.from(plaintext, 'utf-8'), key).toString('base64');
}

function decryptString(ciphertext, key) {
  return decrypt(Buffer.from(ciphertext, 'base64'), key).toString('utf-8');
}

function hashHmac(data, secret) {
  return crypto.createHmac('sha256', secret).update(data).digest('hex');
}

module.exports = {
  deriveKey,
  generateKey,
  encrypt,
  decrypt,
  encryptString,
  decryptString,
  hashHmac,
};
