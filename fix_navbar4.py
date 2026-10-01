import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

def repl(match):
    return match.group(0).replace('text-on-surface-variant', 'text-black').replace('dark:text-surface-variant', 'dark:text-white')

# Replace only within <nav ...> ... </nav>
html = re.sub(r'<nav[^>]*>.*?</nav>', repl, html, flags=re.DOTALL)

with open('index.php', 'w', encoding='utf-8') as f:
    f.write(html)
print("Navbar updated via regex.")
