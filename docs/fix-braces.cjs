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

  // Fix brace escaping artifacts inside frontmatter __code variables
  // Pattern: {'{''}'}  should be just {
  // But we need to be careful — these are inside template literals in frontmatter
  
  // Split into frontmatter and body
  const fmMatch = c.match(/^---\n([\s\S]*?)\n---/);
  if (!fmMatch) continue;
  
  let fm = fmMatch[1];
  const fmOrig = fm;
  
  // In frontmatter code vars, replace the escaped braces back to real ones
  // {'{''}'}  = {   (Astro expression that outputs literal {)
  // {'}'}     = }   (Astro expression that outputs literal })
  // But inside backtick strings in frontmatter, these are literal text, not Astro expressions
  // They need to become actual { and }
  
  // Replace all variations
  fm = fm.replace(/\{'\{'\}/g, '{');           // {'{'} -> {
  fm = fm.replace(/\{'\}'\}/g, '}');           // {'}'} -> }  
  fm = fm.replace(/\{'\\{'\}/g, '{');          // {'\{'} -> {
  fm = fm.replace(/\{'\\}'\}/g, '}');          // {'\}'} -> }
  fm = fm.replace(/\{'\{''\}'\}/g, '{');       // {'{''}'} -> {
  
  if (fm !== fmOrig) {
    c = c.replace(fmOrig, fm);
    fs.writeFileSync(f, c);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total fixed:', total);
