import urllib.request
import re
import subprocess
import tempfile
import os

html = urllib.request.urlopen('http://localhost/safesiaga/index.php').read().decode('utf-8')
scripts = re.findall(r'<script[\s\S]*?</script>', html)
for i, script in enumerate(scripts):
    code = re.sub(r'</?script[^>]*>', '', script)
    with tempfile.NamedTemporaryFile(delete=False, suffix='.js') as f:
        f.write(code.encode('utf-8'))
        fname = f.name
    res = subprocess.run(['node', '-c', fname], capture_output=True, text=True)
    if res.returncode != 0:
        print(f"Error in script {i}: {res.stderr}")
    else:
        print(f"Script {i} OK")
    os.remove(fname)
