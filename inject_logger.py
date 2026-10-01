import os

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

logger_script = """
<script>
document.addEventListener('click', function(e) {
  let target = e.target;
  let path = [];
  while(target && target.tagName) {
      path.push(target.tagName + (target.id ? '#' + target.id : '') + (target.className ? '.' + target.className.replace(/\\s+/g, '.') : ''));
      target = target.parentNode;
  }
  fetch('logger.php', { method: 'POST', body: JSON.stringify({type: 'click', path: path.join(' -> ')}) });
});

window.onerror = function(msg, url, line, col, error) {
    fetch('logger.php', { method: 'POST', body: JSON.stringify({type: 'error', msg: msg, line: line}) });
};
</script>
"""

if 'logger.php' not in html:
    body_pos = html.find('</body>')
    if body_pos != -1:
        html = html[:body_pos] + logger_script + html[body_pos:]
        with open('index.php', 'w', encoding='utf-8') as f:
            f.write(html)
        print("Logger script injected.")
    else:
        print("</body> not found.")
else:
    print("Logger already injected.")
