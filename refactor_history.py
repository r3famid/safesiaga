import os
import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Add SQL fetch to the top of index.php
php_top_end = html.find('?>')
if php_top_end != -1:
    new_php = """
$sejarahs = [];
$res = $conn->query("SELECT * FROM sejarah ORDER BY id ASC");
if($res) while($r = $res->fetch_assoc()) $sejarahs[] = $r;

$sejarah_fotos = [];
$res = $conn->query("SELECT * FROM sejarah_foto");
if($res) while($r = $res->fetch_assoc()) {
    $sejarah_fotos[$r['sejarah_id']][] = $r['foto_url'];
}
"""
    html = html[:php_top_end] + new_php + html[php_top_end:]

# Section 1.5: Ayo Ingat Cards
# Replace the static cards with a PHP loop
start_cards = html.find('<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">')
end_cards = html.find('</div>\n  </div>\n  </section>\n\n  <!-- ==================== SEKSI 2')
if start_cards != -1 and end_cards != -1:
    card_html = """
  <?php foreach ($sejarahs as $sej): ?>
  <div class="rounded-2xl bg-surface-container-lowest/5 backdrop-blur-xl border border-surface-container-lowest/15 hover:border-primary-fixed/40 transition-all duration-300 flex flex-col overflow-hidden group">
    <div class="relative h-48 w-full overflow-hidden">
      <img alt="<?= htmlspecialchars($sej['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars($sej['thumbnail_url']) ?>">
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
    html = html[:start_cards] + '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">\n' + card_html + '\n  ' + html[end_cards:]

# Replace the historyDatabase script at the end
script_start = html.find('<script>const historyDatabase')
script_end = html.find('</script>', script_start)
if script_start != -1 and script_end != -1:
    new_script = """
<script>
const historyDatabase = {
<?php foreach($sejarahs as $sej): ?>
  '<?= $sej['slug'] ?>': {
    title: <?= json_encode($sej['judul']) ?>,
    year: <?= json_encode($sej['tahun']) ?>,
    location: <?= json_encode($sej['lokasi']) ?>,
    icon: <?= json_encode($sej['icon']) ?>,
    magnitude: <?= json_encode($sej['kekuatan']) ?>,
    casualties: <?= json_encode($sej['korban']) ?>,
    date: <?= json_encode($sej['tanggal']) ?>,
    videoUrl: <?= json_encode($sej['video_url']) ?>,
    chronology: <?= json_encode($sej['kronologi']) ?>,
    lessons: <?= $sej['pelajaran'] ?>,
    fotos: <?= json_encode(isset($sejarah_fotos[$sej['id']]) ? $sejarah_fotos[$sej['id']] : []) ?>
  },
<?php endforeach; ?>
};

function openHistoryModal(key) {
  const data = historyDatabase[key];
  if(!data) return;
  
  document.getElementById('histTitle').textContent = data.title;
  document.getElementById('histYear').textContent = data.year;
  document.getElementById('histLocation').textContent = data.location;
  document.getElementById('histIcon').textContent = data.icon;
  document.getElementById('metricMagnitude').textContent = data.magnitude;
  document.getElementById('metricCasualties').textContent = data.casualties;
  document.getElementById('metricDate').textContent = data.date;
  document.getElementById('histChronology').textContent = data.chronology;
  
  const lessonsList = document.getElementById('histLessons');
  lessonsList.innerHTML = '';
  if (Array.isArray(data.lessons)) {
    data.lessons.forEach(l => {
      const li = document.createElement('li');
      li.textContent = l;
      lessonsList.appendChild(li);
    });
  }
  
  // Set Video Player
  const videoContainer = document.getElementById('histVideoContainer');
  if (data.videoUrl) {
    let embedUrl = data.videoUrl;
    if(embedUrl.includes('youtube.com/watch?v=')) {
        embedUrl = embedUrl.replace('watch?v=', 'embed/') + "?autoplay=1";
    } else if (embedUrl.includes('youtu.be/')) {
        embedUrl = embedUrl.replace('youtu.be/', 'www.youtube.com/embed/') + "?autoplay=1";
    }
    videoContainer.innerHTML = `<iframe class="w-full h-full object-cover" src="${embedUrl}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`;
  } else {
    videoContainer.innerHTML = '<div class="w-full h-full bg-surface-container flex items-center justify-center text-outline">Tidak ada video tersedia</div>';
  }

  // Set Gallery
  const galleryContainer = document.getElementById('histGalleryContainer');
  galleryContainer.innerHTML = '';
  if (data.fotos && data.fotos.length > 0) {
    data.fotos.forEach(fotoUrl => {
        const img = document.createElement('img');
        img.src = fotoUrl.startsWith('http') ? fotoUrl : '/' + fotoUrl;
        img.className = "w-full h-32 object-cover rounded-xl border border-outline-variant/30";
        galleryContainer.appendChild(img);
    });
    document.getElementById('histGallerySection').classList.remove('hidden');
    document.getElementById('histGalleryToggleIcon').textContent = 'keyboard_arrow_down';
    document.getElementById('histGalleryContent').classList.add('hidden'); // hidden by default
  } else {
    document.getElementById('histGallerySection').classList.add('hidden');
  }
  
  const modal = document.getElementById('historyModal');
  const modalBox = document.getElementById('historyModalBox');
  modal.classList.remove('opacity-0', 'pointer-events-none');
  modal.classList.add('opacity-100', 'pointer-events-auto');
  modal.setAttribute('aria-hidden', 'false');
  modalBox.classList.remove('scale-95');
  modalBox.classList.add('scale-100');
  document.body.style.overflow = 'hidden';
}

function closeHistoryModal() {
  const modal = document.getElementById('historyModal');
  const modalBox = document.getElementById('historyModalBox');
  modalBox.classList.remove('scale-100');
  modalBox.classList.add('scale-95');
  modal.classList.remove('opacity-100', 'pointer-events-auto');
  modal.classList.add('opacity-0', 'pointer-events-none');
  modal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
  
  // Stop video by clearing container
  document.getElementById('histVideoContainer').innerHTML = '';
}

function toggleGallery() {
    const content = document.getElementById('histGalleryContent');
    const icon = document.getElementById('histGalleryToggleIcon');
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.textContent = 'keyboard_arrow_up';
    } else {
        content.classList.add('hidden');
        icon.textContent = 'keyboard_arrow_down';
    }
}

document.addEventListener('keydown', (e) => {
  if(e.key === 'Escape') closeHistoryModal();
});
"""
    html = html[:script_start] + new_script + html[script_end:]

# Now modify the history modal HTML to support the video and gallery
# Specifically, replace the main image area with the video container,
# and add the gallery toggle at the bottom.

modal_start = html.find('id="historyModal"')
if modal_start != -1:
    # 1. Replace the top image grid (col-span-2 main image, col-span-1 secondary image)
    # The current design uses a grid of 2 images.
    img_grid_start = html.find('<div class="grid grid-cols-1 lg:grid-cols-3 gap-3 mb-6">', modal_start)
    if img_grid_start != -1:
        img_grid_end = html.find('</div>', html.find('</div>', html.find('</div>', img_grid_start) + 1) + 1) + 6
        new_img_grid = """
        <div class="mb-6 rounded-2xl overflow-hidden bg-black/10 aspect-video relative" id="histVideoContainer">
            <!-- Video will be injected here -->
        </div>
        """
        html = html[:img_grid_start] + new_img_grid + html[img_grid_end:]
    
    # 2. Add the gallery toggle section at the end of the modal body
    # Find the end of the modal content (before the close button or footer)
    # The modal footer starts with: <div class="p-space-lg border-t border-outline-variant/10 bg-surface-container flex items-center justify-between">
    footer_start = html.find('<div class="p-space-lg border-t border-outline-variant/10 bg-surface-container flex items-center justify-between">', modal_start)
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


with open('index.php', 'w', encoding='utf-8') as f:
    f.write(html)
print("index.php refactored with dynamic history modal successfully!")
