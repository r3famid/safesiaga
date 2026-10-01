import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Replace specifically the classes for the navbar links.
# The original nav links have:
# class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn"
old_classes = 'text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn'
new_classes = 'text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn'

if old_classes in html:
    html = html.replace(old_classes, new_classes)
    with open('index.php', 'w', encoding='utf-8') as f:
        f.write(html)
    print("Navbar classes replaced.")
else:
    print("Old classes not found.")
