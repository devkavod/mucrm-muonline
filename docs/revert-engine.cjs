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

  // Revert: MUCRM\\ back to MUCRM\\Engine\\ (in frontmatter double-escaped)
  // Only for known Engine namespaces
  const enginePaths = [
    'Support', 'Queue', 'Mail', 'Http', 'Eloquent', 'DateTime', 'Auth'
  ];
  
  for (const p of enginePaths) {
    // Double backslash (frontmatter)
    const from = 'MUCRM\\\\' + p;
    const to = 'MUCRM\\\\Engine\\\\' + p;
    while (c.includes(from)) {
      c = c.split(from).join(to);
    }
    // Single backslash (HTML body)
    const from2 = 'MUCRM\\' + p;
    const to2 = 'MUCRM\\Engine\\' + p;
    while (c.includes(from2) && !c.includes('MUCRM\\Engine\\' + p)) {
      c = c.split(from2).join(to2);
    }
  }

  // Revert text changes
  c = c.replace(/O framework irá:/g, 'A Engine irá:');
  c = c.replace(/O framework limpará/g, 'A Engine limpará');
  c = c.replace(/O framework faz/g, 'O Engine faz');
  c = c.replace(/Collection inteligente\b(?! da Engine)/g, 'Collection inteligente da Engine');
  c = c.replace(/sistema de Views do MUCRM/g, 'Engine de Views do MUCRM');
  c = c.replace(/>Arquitetura<\/h2>/g, '>Arquitetura (Engine)</h2>');
  c = c.replace(/Bearer Token<\/td>/g, 'Bearer Token (Engine)</td>');
  c = c.replace(/<code>core\/<\/code><\/td>/g, '<code>core/</code> (Engine)</td>');
  c = c.replace(/>API<\/h4>/g, '>API Engine</h4>');
  
  // Revert app/ paths that were app/Engine/
  c = c.replace(/app\/Providers/g, 'app/Engine/Providers');
  c = c.replace(/app\/Auth\//g, 'app/Engine/Auth/');
  c = c.replace(/app\/Http\/Data\.php/g, 'app/Engine/Http/Data.php');
  c = c.replace(/em <code>Auth\/<\/code> nem em <code>Support\/<\/code>/g, 'em <code>Engine/Auth</code> nem em <code>Engine/Support</code>');
  
  // Revert core files description
  c = c.replace(/Arquivos do core são protegidos/g, 'Arquivos do Engine/core são protegidos');

  if (c !== orig) {
    fs.writeFileSync(f, c);
    total++;
    console.log('Reverted:', path.relative('src/pages', f));
  }
}
console.log('Total reverted:', total);
