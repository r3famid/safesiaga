import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Find the header block
header_match = re.search(r'<header.*?</header>', html, re.DOTALL)
if header_match:
    header_html = header_match.group(0)
    
    # We only want to change the navbar links, which have text-on-surface-variant dark:text-surface-variant
    # We will replace them with text-surface-on-light dark:text-white (actually, let's use text-black)
    new_header_html = header_html.replace('text-on-surface-variant dark:text-surface-variant', 'text-black font-semibold dark:text-white')
    
    html = html.replace(header_html, new_header_html)
    
    with open('index.php', 'w', encoding='utf-8') as f:
        f.write(html)
    print("Navbar links updated to text-black.")
else:
    print("Header not found.")
