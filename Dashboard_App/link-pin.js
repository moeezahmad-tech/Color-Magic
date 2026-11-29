/**
 * Link Pinterest Pin CLI Helper
 * Usage:
 *   node link-pin.js --type palette --id palette_10 --pin 109219341582345
 *   node link-pin.js --type gradient --id gradient_5 --url https://www.pinterest.com/pin/1092193347167694848/
 *   node link-pin.js --file pins.json
 */

const dataService = require('./services/dataService');
const fs = require('fs');
const path = require('path');

function parseArgs() {
  const args = process.argv.slice(2);
  const out = {};
  for (let i = 0; i < args.length; i++) {
    if (args[i].startsWith('--')) {
      const key = args[i].replace(/^--/, '');
      out[key] = args[i + 1] || true;
      i++;
    }
  }
  return out;
}

function extractPinId(val) {
  if (!val) return null;
  const str = String(val).trim();
  const match = str.match(/pin\/(\d+)/);
  return match ? match[1] : str;
}

async function main() {
  const args = parseArgs();

  // Mode 1: Bulk file import
  if (args.file) {
    const filePath = path.resolve(process.cwd(), args.file);
    if (!fs.existsSync(filePath)) {
      console.error(`File not found: ${filePath}`);
      process.exit(1);
    }
    const raw = JSON.parse(fs.readFileSync(filePath, 'utf-8'));
    const items = Array.isArray(raw) ? raw : [raw];
    console.log(`Processing ${items.length} items from ${args.file}...`);

    let updatedCount = 0;
    for (const item of items) {
      const type = item.type || (item.id && item.id.startsWith('palette_') ? 'palette' : item.id && item.id.startsWith('gradient_') ? 'gradient' : 'color');
      const id = item.id || item.slug || item.hex;
      const pinId = extractPinId(item.pin_id || item.pin_url || item.url);

      if (!type || !id || !pinId) continue;

      const updates = {
        uploaded: true,
        pinterest_pin_id: pinId,
        pinterest_posted_at: item.posted_at || new Date().toISOString()
      };

      let updated = null;
      if (type === 'palette') updated = await dataService.updatePalette(id, updates);
      else if (type === 'gradient') updated = await dataService.updateGradient(id, updates);
      else if (type === 'color') updated = await dataService.updateColor(id, updates);

      if (updated) {
        updatedCount++;
        console.log(`✓ Linked ${type} ${id} -> Pin ${pinId}`);
      } else {
        console.warn(`✗ Not found: ${type} ${id}`);
      }
    }

    console.log(`\nDone! Successfully updated ${updatedCount} items.`);
    return;
  }

  // Mode 2: Single item via CLI flags
  const type = args.type;
  const id = args.id;
  const pinId = extractPinId(args.pin || args.url || args.pin_id || args.pin_url);

  if (!type || !id || !pinId) {
    console.log(`
Usage:
  node link-pin.js --type <palette|gradient|color> --id <id> --pin <pin_id_or_url>
  node link-pin.js --file <path_to_json_file>

Examples:
  node link-pin.js --type palette --id palette_5 --pin 1092193347167694153
  node link-pin.js --type gradient --id gradient_2 --url https://www.pinterest.com/pin/1092193347167694848/
  node link-pin.js --type color --id 123524 --pin 1092193347167694999
    `);
    process.exit(0);
  }

  const updates = {
    uploaded: true,
    pinterest_pin_id: pinId,
    pinterest_posted_at: new Date().toISOString()
  };

  let updated = null;
  if (type === 'palette') updated = await dataService.updatePalette(id, updates);
  else if (type === 'gradient') updated = await dataService.updateGradient(id, updates);
  else if (type === 'color') updated = await dataService.updateColor(id, updates);
  else {
    console.error(`Invalid type: ${type}. Must be palette, gradient, or color.`);
    process.exit(1);
  }

  if (updated) {
    console.log(`✓ Success! Linked ${type} ${id} to Pinterest Pin ${pinId}.`);
    console.log(`  Live URL will now display "View on Pinterest": https://www.pinterest.com/pin/${pinId}/`);
  } else {
    console.error(`✗ Item not found: ${type} with ID ${id}`);
  }
}

main().catch(err => {
  console.error('Error:', err.message);
  process.exit(1);
});
