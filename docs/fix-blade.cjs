const fs = require('fs');
const path = require('path');
function w(d) {
  let r = [];
  for (const e of fs.readdirSync(d, { withFileTypes: true })) {
    const f = path.join(d, e.name);
    e.isDirectory() ? r.push(...w(f)) : e.name.endsWith('.astro') && r.push(f);
  }
  return r;
}
let n = 0;
for (const f of w('src/pages')) {
  let c = fs.readFileSync(f, 'utf-8');
  const o = c;
  c = c.replace(/lang="blade"/g, 'lang="php"');
  if (c !== o) {
    fs.writeFileSync(f, c);
    n++;
    console.log(path.relative('src/pages', f));
  }
}
console.log('Fixed:', n, 'files');
