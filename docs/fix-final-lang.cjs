const fs = require('fs');
const path = require('path');

function walk(dir) {
  const r = [];
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    const f = path.join(dir, e.name);
    if (e.isDirectory()) r.push(...walk(f));
    else if (e.name.endsWith('.astro')) r.push(f);
  }
  return r;
}

const pagesDir = path.join(__dirname, 'src/pages');
let totalFixed = 0;

for (const f of walk(pagesDir)) {
  let c = fs.readFileSync(f, 'utf-8');
  const original = c;

  // Find all Code blocks with lang="blade"
  const bladeBlocks = [...c.matchAll(/<Code code=\{(__code\d+)\} lang="blade" \/>/g)];
  
  for (const match of bladeBlocks) {
    const varName = match[1];
    const varRegex = new RegExp('const ' + varName + ' = `([\\s\\S]*?)`;');
    const varMatch = c.match(varRegex);
    if (!varMatch) continue;
    
    const code = varMatch[1].trim();
    
    // If it contains HTML tags like <form>, <div>, <p>, <input>, <label>, <button>, <a>, <span>, <h1>-<h6>
    // AND template directives like :if, :foreach, :message, :csrf, :method, {{ }}
    // then it's truly blade/template
    const hasHtmlTags = /<(?:form|div|p|input|label|button|a |span|h[1-6]|ul|li|table|tr|td|th|img|br|hr)\b/i.test(code);
    const hasTemplateDirectives = /^:(if|else|endif|foreach|endforeach|for|endfor|while|endwhile|forelse|empty|endforelse|auth|endauth|guest|endguest|php|endphp|message|endmessage|errors|enderrors|error|csrf|method|view|plugin|withFlash|endwithFlash|slot)\b/m.test(code);
    const hasBraceInterpolation = /\{\{.*\}\}/.test(code);
    
    const isTemplate = hasHtmlTags || hasTemplateDirectives || hasBraceInterpolation;
    
    if (!isTemplate) {
      // It's PHP, not blade template
      const oldStr = '<Code code={' + varName + '} lang="blade" />';
      const newStr = '<Code code={' + varName + '} lang="php" />';
      c = c.replace(oldStr, newStr);
    }
  }
  
  // Also find Code blocks with lang="text" that are actually PHP
  const textBlocks = [...c.matchAll(/<Code code=\{(__code\d+)\} lang="text" \/>/g)];
  
  for (const match of textBlocks) {
    const varName = match[1];
    const varRegex = new RegExp('const ' + varName + ' = `([\\s\\S]*?)`;');
    const varMatch = c.match(varRegex);
    if (!varMatch) continue;
    
    const code = varMatch[1].trim();
    
    // Check if it looks like PHP
    const phpIndicators = [
      /^\$\w+/, /^<\?php/, /^namespace /, /^use /, /^class /,
      /^public /, /^protected /, /^private /, /^return /,
      /^Router::/, /^if \(/, /^function /, /->/, /=>/,
      /^Auth::/, /^user::/, /^config\(/, /^request\(\)/,
    ];
    
    const isPhp = phpIndicators.some(p => p.test(code));
    
    // Check if it's a directory tree or plain text
    const isTree = /[├└│─]/.test(code) || /^\w+\/$/m.test(code);
    
    if (isPhp && !isTree) {
      const oldStr = '<Code code={' + varName + '} lang="text" />';
      const newStr = '<Code code={' + varName + '} lang="php" />';
      c = c.replace(oldStr, newStr);
    }
    
    // Check if it's bash/shell
    const isBash = /^(sudo |apt |php\d|curl |npm |composer )/.test(code);
    if (isBash) {
      const oldStr = '<Code code={' + varName + '} lang="text" />';
      const newStr = '<Code code={' + varName + '} lang="bash" />';
      c = c.replace(oldStr, newStr);
    }
  }

  if (c !== original) {
    fs.writeFileSync(f, c);
    totalFixed++;
    
    // Show what changed
    const rel = path.relative(pagesDir, f);
    const changes = [];
    const diffBlocks = [...c.matchAll(/<Code code=\{(__code\d+)\} lang="(\w+)" \/>/g)];
    const origBlocks = [...original.matchAll(/<Code code=\{(__code\d+)\} lang="(\w+)" \/>/g)];
    for (let i = 0; i < diffBlocks.length; i++) {
      if (origBlocks[i] && diffBlocks[i][2] !== origBlocks[i][2]) {
        changes.push(diffBlocks[i][1] + ': ' + origBlocks[i][2] + ' -> ' + diffBlocks[i][2]);
      }
    }
    console.log('OK:', rel, changes.join(', '));
  }
}

console.log('\nFixed:', totalFixed, 'files');
