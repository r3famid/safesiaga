import os
import subprocess
import tempfile

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

start = html.find('const historyDatabase = {')
end = html.find('</script>', start)
js = html[start:end]

with tempfile.NamedTemporaryFile(delete=False, suffix='.js') as f:
    f.write(js.encode('utf-8'))
    fname = f.name

res = subprocess.run(['node', '-c', fname], capture_output=True, text=True)
print(res.returncode)
print(res.stdout)
print(res.stderr)
os.remove(fname)
