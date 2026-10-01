import os

with open('desain/halaman admin/code.html', 'r', encoding='utf-8') as f:
    html = f.read()

# Header: from <html> to <main ...> (inclusive)
# But we need to inject PHP for title, subtitle, active menu, etc.
# We also need require_once 'auth.php' and 'config.php'

main_start = html.find('<main')
main_end = html.find('>', main_start) + 1

header_html = html[:main_end]

# Inject PHP logic at top
php_top = """<?php
require_once 'auth.php';
require_once 'config.php';
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'Admin Dashboard';
$page_desc = $page_desc ?? 'SafeSiaga Panel';
?>
"""
header_html = php_top + header_html.replace('<!DOCTYPE html>', '<!DOCTYPE html>\n')

# Replace dynamic title/desc
header_html = header_html.replace('<h1 class="font-headline-md text-headline-md text-on-surface" id="page-heading">Kelola Saran Masuk</h1>', 
'<h1 class="font-headline-md text-headline-md text-on-surface" id="page-heading"><?php echo $page_title; ?></h1>')

header_html = header_html.replace('<p class="font-body-sm text-body-sm text-on-surface-variant" id="page-subheading">Tinjau, moderasi masukan publik, dan hapus pengiriman aspirasi mitigasi.</p>', 
'<p class="font-body-sm text-body-sm text-on-surface-variant" id="page-subheading"><?php echo $page_desc; ?></p>')

# Update Navigation to use real PHP links
# 1: Saran Masuk
header_html = header_html.replace('id="nav-saran" onclick="switchTab(\'saran\')"', 
'href="manage_saran.php"')
header_html = header_html.replace('class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 bg-primary text-on-primary shadow-sm shadow-primary/20"', 
'class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == \'manage_saran.php\') ? \'bg-primary text-on-primary shadow-sm shadow-primary/20\' : \'text-on-surface-variant hover:bg-surface-container-high hover:text-primary\'; ?>"')
# Change button to a tag
header_html = header_html.replace('<button class="nav-item w-full', '<a class="nav-item w-full').replace('</button>\n<!-- Menu 2:', '</a>\n<!-- Menu 2:')

# 2: Bencana
header_html = header_html.replace('id="nav-bencana" onclick="switchTab(\'bencana\')"', 'href="manage_bencana.php"')
header_html = header_html.replace('class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn text-on-surface-variant hover:bg-surface-container-high hover:text-primary transition-all duration-200"',
'class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == \'manage_bencana.php\') ? \'bg-primary text-on-primary shadow-sm shadow-primary/20\' : \'text-on-surface-variant hover:bg-surface-container-high hover:text-primary\'; ?>"')
header_html = header_html.replace('</button>\n<!-- Menu 3:', '</a>\n<!-- Menu 3:')

# 3: Banner
header_html = header_html.replace('id="nav-banner" onclick="switchTab(\'banner\')"', 'href="manage_banner.php"')
header_html = header_html.replace('</button>\n<!-- Menu 4:', '</a>\n<!-- Menu 4:')

# 4: Suara Kemanusiaan (Ayo Peka / Quotes)
header_html = header_html.replace('id="nav-suara" onclick="switchTab(\'suara\')"', 'href="manage_ayo_peka.php"')
header_html = header_html.replace('</button>\n<div class="pt-space-md', '</a>\n<div class="pt-space-md')

# Logout
header_html = header_html.replace('title="Keluar Akun">\n<span class="material-symbols-outlined text-xl">logout</span>\n</button>', 
'title="Keluar Akun" href="logout.php">\n<span class="material-symbols-outlined text-xl">logout</span>\n</a>').replace('<button class="text-on-surface-variant hover:text-error', '<a class="text-on-surface-variant hover:text-error')

with open('admin/header.php', 'w', encoding='utf-8') as f:
    f.write(header_html)

# Footer: from </main> to </html>
footer_html = """
</main>
</div>
</body>
</html>
"""
with open('admin/footer.php', 'w', encoding='utf-8') as f:
    f.write(footer_html)

print("header.php and footer.php generated!")
