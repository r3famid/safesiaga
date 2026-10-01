import re
with open('desain/halaman index/code.html', 'r', encoding='utf-8') as f:
    html = f.read()

s = html.find('class="grid grid-cols-1 md:grid-cols-3 gap-3"')
e = html.find('id="histMetrics"', s)
print(html[s-50:e])
