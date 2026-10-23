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

  // Get frontmatter section
  const idx1 = c.indexOf('---\n');
  const idx2 = c.indexOf('\n---', idx1 + 4);
  if (idx1 === -1 || idx2 === -1) continue;

  let fm = c.substring(idx1 + 4, idx2);

  // Literal string replacements for brace artifacts
  // Replace {'{''}'} with {
  while (fm.includes("{'{''}'}" )) {
    fm = fm.split("{'{''}'}" ).join('{');
  }
  // Replace {'}'} with }  (but only orphaned closing ones)
  // Actually check what patterns remain
  // Also handle &#123; &#125; in frontmatter
  while (fm.includes("&#123;")) {
    fm = fm.split("&#123;").join('{');
  }
  while (fm.includes("&#125;")) {
    fm = fm.split("&#125;").join('}');
  }

  const newC = c.substring(0, idx1 + 4) + fm + c.substring(idx2);
  if (newC !== orig) {
    fs.writeFileSync(f, newC);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total:', total);
