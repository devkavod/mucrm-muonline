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

// The pattern in the file bytes is: { ' { ' ' } ' }
// Which is the string: {'{''}'}
const BAD = "{'{''}'}";

let total = 0;
for (const f of walk('src/pages')) {
  let c = fs.readFileSync(f, 'utf-8');
  const orig = c;

  // Only fix inside frontmatter (between --- markers)
  const idx1 = c.indexOf('---\r\n');
  const sep = idx1 !== -1 ? '---\r\n' : '---\n';
  const start = c.indexOf(sep);
  const end = c.indexOf(sep.replace(/^\-\-\-/, '\n---'), start + sep.length);
  if (start === -1 || end === -1) continue;

  const before = c.substring(0, start + sep.length);
  let fm = c.substring(start + sep.length, end);
  const after = c.substring(end);

  while (fm.includes(BAD)) {
    fm = fm.split(BAD).join('{');
  }

  // Also fix &gt; &lt; &amp; in frontmatter code
  fm = fm.replace(/&gt;/g, '>');
  fm = fm.replace(/&lt;/g, '<');
  fm = fm.replace(/&amp;/g, '&');

  const newC = before + fm + after;
  if (newC !== orig) {
    fs.writeFileSync(f, newC);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total:', total);
