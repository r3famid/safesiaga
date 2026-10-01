import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

start = html.find('id="historyModal"')
print(html[start-50:start+1000])
