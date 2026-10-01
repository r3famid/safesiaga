import os
import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

modal_start = html.find('id="historyModal"')
if modal_start != -1:
    # 1. Replace the two images with the video container
    # The grid containing the two images starts here:
    img_grid_start_str = '<div class="grid grid-cols-1 md:grid-cols-3 gap-3">'
    img_grid_start = html.find(img_grid_start_str, modal_start)
    if img_grid_start != -1:
        # We need to find the end of this grid.
        # It contains two image containers. We will just find the next div (the metrics grid)
        next_grid = html.find('id="histMetrics"', img_grid_start)
        # The grid ends right before `<div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="histMetrics">`
        # Let's find the closing tag of the img_grid.
        metrics_start = html.rfind('</div>', img_grid_start, next_grid)
        img_grid_end = html.rfind('</div>', img_grid_start, metrics_start)
        # Wait, the structure is:
        # <div class="grid ..."><div ...><img>...</div><div ...><img>...</div></div>
        # Next is <div ... id="histMetrics">
        # So we can just replace from img_grid_start to just before next_grid starts, finding the exact closing </div>.
        
        new_img_grid = """
        <div class="mb-6 rounded-2xl overflow-hidden bg-black/10 aspect-video relative" id="histVideoContainer">
            <!-- Video will be injected here -->
        </div>
        """
        # Let's use regex to replace everything between img_grid_start and the histMetrics div's start (minus its closing div).
        # To be precise, let's just use the exact string replacement.
        # Find the closing </div> of the img_grid_start. It is exactly before the `<div class="grid... id="histMetrics">`
        # Let's find the `</div>` that closes it.
        closing_div = html.rfind('</div>', img_grid_start, next_grid)
        html = html[:img_grid_start] + new_img_grid + html[closing_div+6:]
    else:
        print("img_grid_start not found!")

    # 2. Inject the gallery section right before the footer.
    # Footer starts here:
    footer_start_str = '<div class="px-6 py-4 border-t border-outline-variant/30 flex items-center justify-between bg-surface-container-low/40">'
    # Let's update modal_start because string length changed
    modal_start = html.find('id="historyModal"')
    footer_start = html.find(footer_start_str, modal_start)
    if footer_start != -1:
        gallery_html = """
        <!-- Gallery Section -->
        <div id="histGallerySection" class="mt-8 border-t border-outline-variant/10 pt-4 hidden">
            <button onclick="toggleGallery()" class="w-full flex items-center justify-between py-2 text-on-surface font-headline-sm text-sm hover:text-primary transition-colors">
                <span class="flex items-center gap-2"><span class="material-symbols-outlined text-lg">photo_library</span> Lihat Dokumentasi Foto</span>
                <span id="histGalleryToggleIcon" class="material-symbols-outlined">keyboard_arrow_down</span>
            </button>
            <div id="histGalleryContent" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-4 hidden">
                <!-- Gallery images will be injected here -->
            </div>
        </div>
        """
        html = html[:footer_start] + gallery_html + html[footer_start:]
    else:
        print("footer_start not found!")
else:
    print("modal_start not found!")

with open('index.php', 'w', encoding='utf-8') as f:
    f.write(html)
print("index.php modal DOM injected successfully!")
