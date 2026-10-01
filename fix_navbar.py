import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Replace text-on-surface-variant with text-black in the <nav> block
nav_match = re.search(r'<nav[^>]*>.*?</nav>', html, re.DOTALL)
if nav_match:
    nav_html = nav_match.group(0)
    # The user wants inactive links to be black. 
    # Current inactive links use 'text-on-surface-variant dark:text-surface-variant'
    new_nav_html = nav_html.replace('text-on-surface-variant', 'text-black font-semibold')
    new_nav_html = new_nav_html.replace('dark:text-surface-variant', 'dark:text-white')
    
    html = html.replace(nav_html, new_nav_html)
    
    with open('index.php', 'w', encoding='utf-8') as f:
        f.write(html)
    print("Navbar text colors updated.")
else:
    print("Navbar not found.")
