import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Find the exact grid that contains openHistoryModal('aceh')
aceh_idx = html.find("openHistoryModal('aceh')")
if aceh_idx != -1:
    # Find the start of the grid before aceh
    grid_start_str = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">'
    grid_start = html.rfind(grid_start_str, 0, aceh_idx)
    
    # Find the end of this grid. Since we know it's right before </section> of section 1.5,
    # let's find the nearest </section> after aceh_idx
    section_end = html.find('</section>', aceh_idx)
    
    # The grid ends with </div></div> right before the </section>
    # Actually, in the original HTML it's:
    # </div> <!-- end of grid -->
    # </div> <!-- end of container max-w-7xl -->
    # </section>
    
    # Let's find the second-to-last </div> before section_end
    grid_end = html.rfind('</div>', grid_start, section_end)
    grid_end = html.rfind('</div>', grid_start, grid_end - 1)
    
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
    
    html = html[:grid_start + len(grid_start_str)] + card_html + html[grid_end:]
    
    with open('index.php', 'w', encoding='utf-8') as f:
        f.write(html)
    print("Fixed Ayo Ingat cards successfully.")
else:
    print("Could not find openHistoryModal('aceh')")

