const fs = require('fs');
const path = require('path');
const zlib = require('zlib');

const SIZE = 256;

// ── Simple medical cross icon (teal/green tones) ────────────────────────
function getPixel(x, y) {
  const cx = SIZE / 2, cy = SIZE / 2;
  const bw = 48, bh = 72;      // cross bar width/height
  const hr = 72, hw = 48;      // horizontal bar
  const inCross =
    (x >= cx - bw / 2 && x <= cx + bw / 2 && y >= cy - bh / 2 && y <= cy + bh / 2) ||
    (x >= cx - hw / 2 && x <= cx + hw / 2 && y >= cy - hr / 2 && y <= cy + hr / 2);

  if (inCross) {
    return [0x26, 0xA6, 0x9B, 255]; // teal
  }

  const dx = x - cx, dy = y - cy;
  const dist = Math.sqrt(dx * dx + dy * dy);
  if (dist > SIZE / 2 - 8) {
    return [0x1a, 0x7a, 0x72, 255]; // darker teal border
  }

  return [0xF0, 0xF8, 0xFF, 240]; // alice blue w slight transparency at edges
}

// ── PNG writer ────────────────────────────────────────────────────────────
function crc32(buf) {
  let crc = 0xFFFFFFFF;
  const table = new Int32Array(256);
  for (let i = 0; i < 256; i++) {
    let c = i;
    for (let j = 0; j < 8; j++) c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
    table[i] = c;
  }
  for (let i = 0; i < buf.length; i++) {
    crc = table[(crc ^ buf[i]) & 0xFF] ^ (crc >>> 8);
  }
  return (crc ^ 0xFFFFFFFF) >>> 0;
}

function pngChunk(type, data) {
  const len = Buffer.alloc(4);
  len.writeUInt32BE(data.length);
  const typeB = Buffer.from(type, 'ascii');
  const crcData = Buffer.concat([typeB, data]);
  const crc = Buffer.alloc(4);
  crc.writeUInt32BE(crc32(crcData));
  return Buffer.concat([len, typeB, data, crc]);
}

function createPNG(pixels, width, height) {
  // Signature
  const sig = Buffer.from([137, 80, 78, 71, 13, 10, 26, 10]);

  // IHDR
  const ihdr = Buffer.alloc(13);
  ihdr.writeUInt32BE(width, 0);
  ihdr.writeUInt32BE(height, 4);
  ihdr[8] = 8;  // bit depth
  ihdr[9] = 6;  // color type: RGBA
  ihdr[10] = 0; // compression
  ihdr[11] = 0; // filter
  ihdr[12] = 0; // interlace

  // IDAT - raw pixel data with filter byte 0 (None) per row
  const raw = Buffer.alloc(height * (1 + width * 4));
  for (let y = 0; y < height; y++) {
    const off = y * (1 + width * 4);
    raw[off] = 0; // filter none
    for (let x = 0; x < width; x++) {
      const [r, g, b, a] = getPixel(x, y);
      const pOff = off + 1 + x * 4;
      raw[pOff] = r;
      raw[pOff + 1] = g;
      raw[pOff + 2] = b;
      raw[pOff + 3] = a;
    }
  }

  const compressed = zlib.deflateSync(raw);

  return Buffer.concat([
    sig,
    pngChunk('IHDR', ihdr),
    pngChunk('IDAT', compressed),
    pngChunk('IEND', Buffer.alloc(0)),
  ]);
}

// ── ICO writer ────────────────────────────────────────────────────────────
function createICO(pngData) {
  const header = Buffer.alloc(6);
  header.writeUInt16LE(0, 0);    // reserved
  header.writeUInt16LE(1, 2);    // ICO type
  header.writeUInt16LE(1, 4);    // 1 image

  const entry = Buffer.alloc(16);
  entry[0] = 0;   // width (0 = 256)
  entry[1] = 0;   // height (0 = 256)
  entry[2] = 0;   // colors
  entry[3] = 0;   // reserved
  entry[4] = 1;   // planes
  entry[5] = 32;  // bpp
  entry.writeUInt32LE(pngData.length, 8);    // size
  entry.writeUInt32LE(22, 12);               // offset (6 + 16)

  return Buffer.concat([header, entry, pngData]);
}

// ── Generate ────────────────────────────────────────────────────────────
const outputDir = path.join(__dirname, '..', 'resources');
if (!fs.existsSync(outputDir)) fs.mkdirSync(outputDir, { recursive: true });

const pngData = createPNG(null, SIZE, SIZE);
fs.writeFileSync(path.join(outputDir, 'icon.png'), pngData);
console.log('Created resources/icon.png');

const icoData = createICO(pngData);
fs.writeFileSync(path.join(outputDir, 'icon.ico'), icoData);
console.log('Created resources/icon.ico');

// Also create 64x64 and 32x32 versions for electron-builder
function resizePNG(srcPNG, newSize) {
  // Simple nearest-neighbor resize of the pixel data
  const sig = srcPNG.slice(0, 8);
  // Find IHDR
  let offset = 8;
  const chunks = [];
  while (offset < srcPNG.length) {
    const len = srcPNG.readUInt32BE(offset);
    const type = srcPNG.toString('ascii', offset + 4, offset + 8);
    const data = srcPNG.slice(offset + 8, offset + 8 + len);
    chunks.push({ type, data });
    offset += 12 + len;
  }

  // Generate pixel data at smaller size
  const raw = Buffer.alloc(newSize * (1 + newSize * 4));
  for (let y = 0; y < newSize; y++) {
    raw[y * (1 + newSize * 4)] = 0;
    for (let x = 0; x < newSize; x++) {
      const sx = Math.floor(x * SIZE / newSize);
      const sy = Math.floor(y * SIZE / newSize);
      const [r, g, b, a] = getPixel(sx, sy);
      const off = y * (1 + newSize * 4) + 1 + x * 4;
      raw[off] = r;
      raw[off + 1] = g;
      raw[off + 2] = b;
      raw[off + 3] = a;
    }
  }

  const compressed = zlib.deflateSync(raw);
  const ihdr = Buffer.alloc(13);
  ihdr.writeUInt32BE(newSize, 0);
  ihdr.writeUInt32BE(newSize, 4);
  ihdr[8] = 8; ihdr[9] = 6; ihdr[10] = 0; ihdr[11] = 0; ihdr[12] = 0;

  return Buffer.concat([
    sig,
    pngChunk('IHDR', ihdr),
    pngChunk('IDAT', compressed),
    pngChunk('IEND', Buffer.alloc(0)),
  ]);
}

// Electron-builder also wants icon sizes in build resources
const icon64 = resizePNG(pngData, 64);
fs.writeFileSync(path.join(outputDir, 'icon-64.png'), icon64);
console.log('Created resources/icon-64.png');

// Also copy icon.ico to buildResources path if different
const buildResourcesDir = path.join(__dirname, '..', 'resources');
if (!fs.existsSync(path.join(buildResourcesDir, 'icon.ico'))) {
  fs.copyFileSync(path.join(outputDir, 'icon.ico'), path.join(buildResourcesDir, 'icon.ico'));
}
console.log('Done');
