import re
import os

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# 1. Add PHP header
php_header = """<?php
require_once 'admin/config.php';

// Helper function for dummy images
function get_dummy_image($seed, $db_url = '') {
    if (!empty($db_url) && file_exists($db_url)) return $db_url;
    $files = glob("uploads/*.{jpg,jpeg,png}", GLOB_BRACE);
    if(count($files) > 0) {
        $idx = hexdec(substr(md5($seed), 0, 8)) % count($files);
        return $files[$idx];
    }
    return "https://picsum.photos/seed/" . urlencode($seed) . "/600/400.jpg";
}

$sql_bencana = "SELECT b.id, b.nama_bencana, b.slug, b.deskripsi_umum,
    c.deskripsi_ciri,
    cf.foto_url, cf.deskripsi_foto AS deskripsi_singkat_ciri,
    a.deskripsi_antisipasi, a.foto_url AS foto_antisipasi,
    e.deskripsi_evaluasi, e.foto_url AS foto_evaluasi
FROM bencana b
LEFT JOIN bencana_ciri c ON b.id = c.id_bencana
LEFT JOIN bencana_ciri_foto cf ON c.id = cf.id_ciri
LEFT JOIN bencana_antisipasi a ON b.id = a.id_bencana
LEFT JOIN bencana_evaluasi e ON b.id = e.id_bencana
ORDER BY b.nama_bencana";
$bencanas = [];
$res = $conn->query($sql_bencana);
if($res) while($r = $res->fetch_assoc()) { 
    $r['fotos_ciri'] = !empty($r['foto_url']) ? [$r['foto_url']] : [];
    $bencanas[] = $r; 
}

$banners = [];
$res = $conn->query("SELECT judul, deskripsi, gambar_url FROM banner ORDER BY urutan ASC");
if($res) while($r = $res->fetch_assoc()) $banners[] = $r;

$ayo_pekas = [];
$res = $conn->query("SELECT nama, isi, gambar_url, tanggal_dibuat FROM ayo_peka ORDER BY tanggal_dibuat DESC");
if($res) while($r = $res->fetch_assoc()) $ayo_pekas[] = $r;

$quotes = [];
$res = $conn->query("SELECT quote_text, quote_author, gambar_url FROM quotes");
if($res) while($r = $res->fetch_assoc()) $quotes[] = $r;
?>
"""

if not html.startswith("<?php"):
    html = php_header + html

# 2. Refactor Hero Section Banner
# The Hero section has hardcoded title and subtitle. We will use $banners[0] if available.
hero_pattern = re.compile(r'(<h1 class="font-display-hero[^>]+>)(.*?)(</h1>\s*<!-- Subtitle -->\s*<p class="font-body-lg[^>]+>)(.*?)(</p>)', re.DOTALL)
def hero_repl(m):
    return m.group(1) + "\n          <?php echo !empty($banners) ? htmlspecialchars($banners[0]['judul']) : 'Indonesia Siaga & Tangguh Menghadapi Bencana Alam'; ?>\n        " + m.group(3) + "\n          <?php echo !empty($banners) ? htmlspecialchars($banners[0]['deskripsi']) : 'Platform interaktif terpadu untuk memahami langkah pencegahan...'; ?>\n        " + m.group(5)
html = hero_pattern.sub(hero_repl, html, count=1)


# 3. Refactor Ciri-Ciri
# Find the grid inside #ciri-ciri
ciri_start = html.find('<!-- 6 Disaster Grid Bento Cards -->')
if ciri_start != -1:
    grid_start = html.find('<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">', ciri_start)
    if grid_start != -1:
        # We know it ends with <!-- ==================== POP-UP MODAL
        modal_start = html.find('<!-- ==================== POP-UP MODAL', grid_start)
        # The grid closes right before the section closes, so we can find the matching </div> or just use regex to extract the first card.
        card_pattern = re.compile(r'<!-- Gempa Bumi -->(.*?)<!-- Tsunami -->', re.DOTALL)
        card_match = card_pattern.search(html[grid_start:modal_start])
        
        if card_match:
            card_html = card_match.group(1)
            # Replace static data with PHP
            card_html = card_html.replace('https://lh3.googleusercontent.com/aida-public/AB6AXuBCFG9ycD6ehRNUFGsAJylqxPhmg8sjAUm9Ehf_Qblg0Ttfd2XHH7f45fpSAaQAbPvVqzXMaot6tZo0_M8Jnc-P4FefUGbIULFF8B7vevs68ZAp3pifJNC5iBxPsuz13uj3KgtaT5HFwMt4WvRztgGfqzyshxeOCzw6gOEP2Ib6LqHWLCKqgJrQsmhyRxy9fjqVW1jPC_VKF3nFJnSSDpKC7pLBB6ixskddegtv30xY6g6WZjShZK-t', '<?php echo get_dummy_image($bencana["slug"] . "ciri", $bencana["foto_url"]); ?>')
            card_html = card_html.replace('Gempa Bumi (Tektonik &amp; Vulkanik)', '<?php echo htmlspecialchars($bencana["nama_bencana"]); ?>')
            card_html = card_html.replace('Goncangan mendadak kerak bumi akibat pergeseran lempeng tektonik atau aktivitas magma vulkanik aktif.', '<?php echo htmlspecialchars($bencana["deskripsi_umum"]); ?>')
            card_html = card_html.replace('Getaran kuat merusak struktur bangunan', '<?php echo htmlspecialchars($bencana["deskripsi_singkat_ciri"] ?? "Perhatikan tanda-tanda alam dan peringatan dini."); ?>')
            card_html = card_html.replace('openModal(\'gempa\')', 'openModal(\'<?php echo htmlspecialchars($bencana["slug"]); ?>\')')
            
            php_loop = f"""
<?php foreach ($bencanas as $bencana): ?>
{card_html}
<?php endforeach; ?>
"""
            # Replace the entire grid content
            grid_content = html[grid_start:modal_start]
            # Find the closing </div> of the grid
            # It's right before <!-- ==================== POP-UP MODAL, but let's be careful.
            # Grid end is before </section>
            
            html = html[:grid_start] + '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">\n' + php_loop + '\n</div>\n</div>\n</section>\n\n' + html[modal_start:]


# 4. Refactor Antisipasi
anti_start = html.find('<!-- ==================== SEKSI 3: PANDUAN ANTISIPASI')
anti_end = html.find('<!-- ==================== SEKSI 4: FASE EVALUASI')
if anti_start != -1 and anti_end != -1:
    anti_grid = html.find('<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">', anti_start)
    card_pattern = re.compile(r'<!-- Kesiapsiagaan Pra-Bencana -->(.*?)<!-- Kesiapsiagaan Darurat -->', re.DOTALL)
    card_match = card_pattern.search(html[anti_grid:anti_end])
    if card_match:
        card_html = card_match.group(1)
        card_html = card_html.replace('Kesiapsiagaan Pra-Bencana', '<?php echo htmlspecialchars($bencana["nama_bencana"]); ?>')
        card_html = card_html.replace('Tindakan preventif dan persiapan sebelum bencana terjadi.', 'Panduan antisipasi dan tindakan preventif sebelum dan saat bencana.')
        card_html = card_html.replace('Menyiapkan Tas Siaga Bencana (TSB) berisi dokumen penting, obat, dan makanan darurat.', '<?php echo nl2br(htmlspecialchars($bencana["deskripsi_antisipasi"])); ?>')
        card_html = card_html.replace('https://lh3.googleusercontent.com/aida-public/AB6AXuDFoJgMv7DmsZ85zR2sPbb4QzC2570nLwPptP15pI7H2aWj6qEez6oM8N_0z6gD6U45iI8vTHTG8Lg4Cg2nE63NlB5R5g5lJgL-P3Vw4O9QxS4_a_g8K9_3w5x2-e8wL4QzG-vKx5aR9wD4d7qXw5gL1z0YxL-9yP9N_7R5s', '<?php echo get_dummy_image($bencana["slug"] . "anti", $bencana["foto_antisipasi"]); ?>')
        
        php_loop = f"""
<?php foreach ($bencanas as $bencana): 
    if (empty($bencana['deskripsi_antisipasi'])) continue;
?>
{card_html}
<?php endforeach; ?>
"""
        html = html[:anti_grid] + '<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">\n' + php_loop + '\n</div>\n</div>\n</section>\n\n' + html[anti_end:]


# 4.5 Refactor Evaluasi
eval_start = html.find('<!-- ==================== SEKSI 4: FASE EVALUASI')
eval_end = html.find('<!-- ==================== SEKSI 5: KISAH, REFLEKSI')
if eval_start != -1 and eval_end != -1:
    eval_grid = html.find('<div class="flex flex-col lg:flex-row gap-space-lg">', eval_start)
    card_pattern = re.compile(r'<!-- Rehabilitasi Psikososial -->(.*?)<!-- Rekonstruksi Fisik -->', re.DOTALL)
    card_match = card_pattern.search(html[eval_grid:eval_end])
    if card_match:
        card_html = card_match.group(1)
        card_html = card_html.replace('Rehabilitasi Psikososial', '<?php echo htmlspecialchars($bencana["nama_bencana"]); ?>')
        card_html = card_html.replace('Pendampingan trauma healing bagi penyintas, khususnya anak-anak dan kelompok rentan di posko pengungsian.', '<?php echo nl2br(htmlspecialchars($bencana["deskripsi_evaluasi"])); ?>')
        card_html = card_html.replace('https://lh3.googleusercontent.com/aida-public/AB6AXuBslr3C1UvX9tK0u-r8wQzX-X0h1yQ-P2Z0-8d0v8_q4gV1U5a_xX6t_X2v0H7zX0-yW-W8g5N9Z0_Q1K6C2Q5W1r-w1e9K0T1D4z7y0_V1r_t_z_g9W0Q1X-y_s4X2N8z2w3X8X2e5W6d1w5w7K7Z0a1w2T7w0q7a', '<?php echo get_dummy_image($bencana["slug"] . "eval", $bencana["foto_evaluasi"]); ?>')
        
        php_loop = f"""
<?php foreach ($bencanas as $bencana): 
    if (empty($bencana['deskripsi_evaluasi'])) continue;
?>
{card_html}
<?php endforeach; ?>
"""
        html = html[:eval_grid] + '<div class="flex flex-col lg:flex-row gap-space-lg overflow-x-auto pb-4 hide-scrollbar">\n' + php_loop + '\n</div>\n</div>\n</section>\n\n' + html[eval_end:]

# 5. Refactor Quotes (Inspirasi)
insp_start = html.find('<!-- ==================== SEKSI 5: KISAH, REFLEKSI')
insp_end = html.find('<!-- ==================== SEKSI 6: TIM PENGEMBANG')
if insp_start != -1 and insp_end != -1:
    grid_start = html.find('<div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">', insp_start)
    if grid_start != -1:
        card_pattern = re.compile(r'<!-- Quote 1 -->(.*?)<!-- Quote 2 -->', re.DOTALL)
        card_match = card_pattern.search(html[grid_start:insp_end])
        if card_match:
            card_html = card_match.group(1)
            card_html = card_html.replace('Kesiapsiagaan adalah kunci untuk mengurangi dampak bencana alam. Edukasi dan pelatihan harus menjadi prioritas utama setiap rumah tangga.', '<?php echo htmlspecialchars($quote["quote_text"]); ?>')
            card_html = card_html.replace('Dr. Anindita Arya', '<?php echo htmlspecialchars($quote["quote_author"]); ?>')
            card_html = card_html.replace('Ahli Mitigasi &amp; Geofisika', '') # clear subtitle
            card_html = card_html.replace('AA', '<?php echo strtoupper(substr($quote["quote_author"],0,2)); ?>')
            
            php_loop = f"""
<?php foreach ($quotes as $quote): ?>
{card_html}
<?php endforeach; ?>
"""
            html = html[:grid_start] + '<div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">\n' + php_loop + '\n</div>\n</div>\n</section>\n\n' + html[insp_end:]

# Remove ayo_peka SQL
html = html.replace("""$ayo_pekas = [];
$res = $conn->query("SELECT judul AS nama, deskripsi_singkat AS isi, gambar_url, created_at AS tanggal_dibuat FROM ayo_peka ORDER BY created_at DESC");
if($res) while($r = $res->fetch_assoc()) $ayo_pekas[] = $r;""", "")
html = html.replace("""$ayo_pekas = [];
$res = $conn->query("SELECT nama, isi, gambar_url, tanggal_dibuat FROM ayo_peka ORDER BY tanggal_dibuat DESC");
if($res) while($r = $res->fetch_assoc()) $ayo_pekas[] = $r;""", "")

# Save
with open('index.php', 'w', encoding='utf-8') as f:
    f.write(html)
print("index.php refactored successfully (without ayo_peka).")
