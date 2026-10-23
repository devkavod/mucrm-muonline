const fs = require('fs');
const path = require('path');

function walk(dir) {
  let r = [];
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    const f = path.join(dir, e.name);
    e.isDirectory() ? r.push(...walk(f)) : e.name.endsWith('.astro') && r.push(f);
  }
  return r;
}

let total = 0;
for (const f of walk('src/pages')) {
  let c = fs.readFileSync(f, 'utf-8');
  const orig = c;

  // Split frontmatter
  const match = c.match(/^(---\n)([\s\S]*?)(\n---)/);
  if (!match) continue;

  let fm = match[2];

  // Replace ALL brace-escape patterns found in frontmatter code vars
  // The literal string in the file is: {'{''}'}  which should be just {
  // And lone {'}'} or similar should be }
  
  // Do multiple passes to catch nested patterns
  let prev;
  do {
    prev = fm;
    fm = fm.replace(/\{'\\{'\}/g, '{');
    fm = fm.replace(/\{'\\}'\}/g, '}');
    fm = fm.replace(/\{'\{'\}/g, '{');
    fm = fm.replace(/\{'\}'\}/g, '}');
    // The exact pattern from the file: {'{''}'}
    fm = fm.replace(/\{'\{''\}'\}/g, '{');
  } while (fm !== prev);

  if (fm !== match[2]) {
    c = match[1] + fm + match[3] + c.slice(match[0].length);
    fs.writeFileSync(f, c);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total:', total);
