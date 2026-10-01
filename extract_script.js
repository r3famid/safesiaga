const fs = require('fs');
const html = fs.readFileSync('index.php', 'utf8');
const scriptStart = html.indexOf('<script>\nconst historyDatabase = {');
const scriptEnd = html.indexOf('</script>', scriptStart);
const scriptContent = html.substring(scriptStart + 9, scriptEnd);
fs.writeFileSync('test_script.js', scriptContent);
