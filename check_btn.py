import re
with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

m = re.search(r'<div class="p-5 flex flex-col flex-1 justify-between">.*?<button.*?</button>', html, re.DOTALL)
if m:
    print(m.group(0))
