import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Replace the static cards with the PHP loop
# The cards are inside <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
# and end before </div></div></section> <!-- SEKSI 2

grid_start_str = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">'
start_idx = html.find(grid_start_str)

if start_idx != -1:
    content_start = start_idx + len(grid_start_str)
    # find the end of the section
    seksi2_idx = html.find('<!-- ==================== SEKSI 2', content_start)
    if seksi2_idx != -1:
        # the cards end 3 divs before seksi2
        # just do an rfind for '</section>' before seksi2_idx
        section_end = html.rfind('</section>', content_start, seksi2_idx)
        # and we know the grid ends with </div></div>
        grid_end = html.rfind('</div>', content_start, section_end)
        grid_end = html.rfind('</div>', content_start, grid_end - 1)
        
        card_html = """
  <?php foreach ($sejarahs as $sej): ?>
  <div class="rounded-2xl bg-surface-container-lowest/5 backdrop-blur-xl border border-surface-container-lowest/15 hover:border-primary-fixed/40 transition-all duration-300 flex flex-col overflow-hidden group">
    <div class="relative h-48 w-full overflow-hidden">
      <img alt="<?= htmlspecialchars($sej['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= strpos($sej['thumbnail_url'], 'http') === 0 ? htmlspecialchars($sej['thumbnail_url']) : '/' . htmlspecialchars($sej['thumbnail_url']) ?>">
      <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
      <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-primary-container text-on-primary font-label-badge text-xs font-bold"><?= htmlspecialchars($sej['tanggal']) ?></span>
      <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-md bg-black/60 backdrop-blur-md text-white text-xs font-semibold"><?= htmlspecialchars($sej['lokasi']) ?></span>
    </div>
    <div class="p-5 flex flex-col flex-1 justify-between">
      <div>
        <h3 class="font-headline-sm text-base font-bold text-surface-bright mb-2"><?= htmlspecialchars($sej['judul']) ?></h3>
        <p class="font-body-sm text-xs text-surface-variant mb-4 leading-relaxed line-clamp-2"><?= htmlspecialchars($sej['kronologi']) ?></p>
        <div class="bg-surface-container-lowest/10 p-3 rounded-xl mb-4 border border-surface-container-lowest/10">
          <div class="text-xs text-primary-fixed font-semibold mb-1">Dampak Tercatat:</div>
          <p class="text-xs text-surface-container-high/80"><?= htmlspecialchars($sej['korban']) ?></p>
        </div>
      </div>
      <button class="w-full py-2.5 px-4 rounded-xl bg-on-surface-variant hover:bg-on-surface text-surface font-label-btn text-xs font-semibold transition-all duration-200 flex items-center justify-center gap-1.5 active:scale-95" onclick="openHistoryModal('<?= $sej['slug'] ?>')">
        <span>Pelajari Selengkapnya (Learn More)</span>
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </button>
    </div>
  </div>
  <?php endforeach; ?>
"""
        html = html[:content_start] + card_html + html[grid_end:]

with open('index.php', 'w', encoding='utf-8') as f:
    f.write(html)
print("index.php cards replaced.")
