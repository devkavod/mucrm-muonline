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

const replacements = [
  ['ResetWeeklyRanking', 'ResetWeeklyStats'],
  ['GiveCastleReward', 'SendWeeklyReport'],
  ['memb___id', 'id'],
  ['AccountID', 'user_id'],
  ['kills_week', 'weekly_login_count'],
  ["'ranking'", "'maintenance'"],
  ['discord_id ↔ memb___id', 'discord_id ↔ user_id'],
  ['Polymorphic (User = <code>memb___id</code> string)', 'Polymorphic (User = <code>id</code>)'],
  ['use Ranking;', 'use User;'],
];

let total = 0;
for (const f of walk('src/pages')) {
  let c = fs.readFileSync(f, 'utf-8');
  const orig = c;
  
  for (const [from, to] of replacements) {
    while (c.includes(from)) {
      c = c.split(from).join(to);
    }
  }
  
  if (c !== orig) {
    fs.writeFileSync(f, c);
    total++;
    console.log('Fixed:', path.relative('src/pages', f));
  }
}
console.log('Total:', total);
