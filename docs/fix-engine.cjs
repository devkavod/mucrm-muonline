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

  // In code examples (frontmatter): MUCRM\\Engine\\ -> MUCRM\\
  c = c.replace(/MUCRM\\\\Engine\\\\/g, 'MUCRM\\\\');
  
  // In HTML body: MUCRM\Engine\ -> MUCRM\  (single backslash in HTML text)
  c = c.replace(/MUCRM\\Engine\\/g, 'MUCRM\\');
  
  // Remove "Engine" from text references like "(Engine)" or "da Engine"
  // Be careful not to break "Template Engine" references
  c = c.replace(/\(Engine\)/g, '');
  c = c.replace(/Bearer Token \(Engine\)/g, 'Bearer Token');
  c = c.replace(/<code>core\/<\/code> \(Engine\)/g, '<code>core/</code>');
  c = c.replace(/API Engine/g, 'API');
  c = c.replace(/Auth Engine/g, 'Auth');
  c = c.replace(/Collection inteligente da Engine/g, 'Collection inteligente');
  c = c.replace(/Collection da Engine/g, 'Collection');
  c = c.replace(/A Engine irá:/g, 'O framework irá:');
  c = c.replace(/A Engine limpará/g, 'O framework limpará');
  c = c.replace(/O Engine faz/g, 'O framework faz');
  c = c.replace(/Engine de Views do MUCRM/g, 'sistema de Views do MUCRM');
  c = c.replace(/Arquitetura \(Engine\)/g, 'Arquitetura');
  
  // Remove folder-structure Engine references
  c = c.replace(/ ├─ Engine\/\s+# Providers e Auth API \(código aberto do app\)/g, '');
  c = c.replace(/Arquivos do Engine\/core são protegidos\. Alterações quebram atualizações e suporte\./g, 'Arquivos do core são protegidos. Alterações quebram atualizações e suporte.');
  
  // app/Engine/ paths
  c = c.replace(/app\/Engine\//g, 'app/');
  c = c.replace(/em <code>Engine\/Auth<\/code> nem em <code>Engine\/Support<\/code>/g, 'em <code>Auth/</code> nem em <code>Support/</code>');

  if (c !== orig) {
    fs.writeFileSync(f, c);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total:', total);
