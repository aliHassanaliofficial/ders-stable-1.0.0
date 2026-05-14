import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const src = path.join(__dirname, '..', 'resources', 'icon-source.jpg');
const outDir = path.join(__dirname, '..', 'resources');

const SIZES = [256, 64, 48, 32, 16];

// ── ICO writer (wraps PNG data) ────────────────────────────────────────────
function createICO(pngBuffers) {
  const count = pngBuffers.length;
  const header = Buffer.alloc(6);
  header.writeUInt16LE(0, 0);
  header.writeUInt16LE(1, 2);     // ICO type
  header.writeUInt16LE(count, 4);

  let offset = 6 + count * 16;
  const entries = [];
  const allPng = [];

  for (let i = 0; i < count; i++) {
    const png = pngBuffers[i];
    const w = png.meta.width;
    const h = png.meta.height;
    const entry = Buffer.alloc(16);
    entry[0] = w >= 256 ? 0 : w;
    entry[1] = h >= 256 ? 0 : h;
    entry[2] = 0;   // colors
    entry[3] = 0;   // reserved
    entry.writeUInt16LE(1, 4);    // planes
    entry.writeUInt16LE(32, 6);   // bpp
    entry.writeUInt32LE(png.data.length, 8);
    entry.writeUInt32LE(offset, 12);
    entries.push(entry);
    allPng.push(png.data);
    offset += png.data.length;
  }

  return Buffer.concat([header, ...entries, ...allPng]);
}

async function main() {
  const image = sharp(src);

  const pngBuffers = [];
  for (const size of SIZES) {
    const resized = image.clone().resize(size, size, { fit: 'contain', background: { r: 0, g: 0, b: 0, alpha: 0 } });
    const pngData = await resized.png().toBuffer();
    const meta = await resized.metadata();
    pngBuffers.push({ data: pngData, meta: { width: meta.width, height: meta.height } });
    console.log(`Created ${size}x${size} PNG (${pngData.length} bytes)`);
  }

  // Save ICO (multi-size)
  const icoData = createICO(pngBuffers);
  fs.writeFileSync(path.join(outDir, 'icon.ico'), icoData);
  console.log(`Created icon.ico (${icoData.length} bytes, ${SIZES.length} sizes)`);

  // Save 256x256 PNG
  fs.writeFileSync(path.join(outDir, 'icon.png'), pngBuffers[0].data);
  console.log('Created icon.png (256x256)');

  // Save 64x64 PNG
  fs.writeFileSync(path.join(outDir, 'icon-64.png'), pngBuffers[1].data);
  console.log('Created icon-64.png (64x64)');

  // Cleanup source
  fs.unlinkSync(src);
  console.log('Removed icon-source.jpg');
}

main().catch(e => { console.error(e); process.exit(1); });
