import re

with open('desain/halaman index/code.html', 'r', encoding='utf-8') as f:
    html = f.read()

aceh_idx = html.find("openHistoryModal('aceh')")
matches = list(re.finditer(r'<div[^>]*class="[^"]*grid[^"]*"[^>]*>', html[:aceh_idx]))
if matches:
    print(matches[-1].group(0))
else:
    print("No grid found")
