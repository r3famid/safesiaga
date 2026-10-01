import os

manage_sejarah = """<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= HAPUS DATA ================= */
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    
    // Hapus foto thumbnail
    $stmt = $conn->prepare("SELECT thumbnail_url FROM sejarah WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if ($data && !empty($data['thumbnail_url']) && strpos($data['thumbnail_url'], 'http') === false) {
        $file = $_SERVER['DOCUMENT_ROOT'].'/'.$data['thumbnail_url'];
        if (file_exists($file)) unlink($file);
    }
    
    // Hapus galeri
    $stmt = $conn->prepare("SELECT foto_url FROM sejarah_foto WHERE sejarah_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $fotos = $stmt->get_result();
    while ($f = $fotos->fetch_assoc()) {
        if (!empty($f['foto_url']) && strpos($f['foto_url'], 'http') === false) {
            $file = $_SERVER['DOCUMENT_ROOT'].'/'.$f['foto_url'];
            if (file_exists($file)) unlink($file);
        }
    }

    $stmt = $conn->prepare("DELETE FROM sejarah WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_sejarah.php?status=deleted");
    exit;
}

if (isset($_GET['delete_foto_id'])) {
    $fid = (int)$_GET['delete_foto_id'];
    $sid = (int)$_GET['sid'];
    
    $stmt = $conn->prepare("SELECT foto_url FROM sejarah_foto WHERE id=?");
    $stmt->bind_param("i", $fid);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if ($data && !empty($data['foto_url']) && strpos($data['foto_url'], 'http') === false) {
        $file = $_SERVER['DOCUMENT_ROOT'].'/'.$data['foto_url'];
        if (file_exists($file)) unlink($file);
    }
    
    $stmt = $conn->prepare("DELETE FROM sejarah_foto WHERE id=?");
    $stmt->bind_param("i", $fid);
    $stmt->execute();
    
    header("Location: manage_sejarah.php?edit_id=$sid");
    exit;
}

/* ================= EDIT MODE ================= */
$edit_mode = false;
$sej_data = null;
$sej_fotos = [];

if (isset($_GET['edit_id']) && $_GET['edit_id'] != 0) {
    $edit_mode = true;
    $id = (int)$_GET['edit_id'];

    $stmt = $conn->prepare("SELECT * FROM sejarah WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $sej_data = $stmt->get_result()->fetch_assoc();
    
    // Get lessons as string
    if ($sej_data && !empty($sej_data['pelajaran'])) {
        $arr = json_decode($sej_data['pelajaran'], true);
        $sej_data['pelajaran_text'] = is_array($arr) ? implode("\\n", $arr) : $sej_data['pelajaran'];
    }
    
    $stmt2 = $conn->prepare("SELECT * FROM sejarah_foto WHERE sejarah_id=?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $res = $stmt2->get_result();
    while ($f = $res->fetch_assoc()) {
        $sej_fotos[] = $f;
    }
}

$items = $conn->query("SELECT * FROM sejarah ORDER BY id DESC");

$page_title = 'Kelola Kilas Sejarah';
$page_desc = 'Kelola data sejarah bencana, video autoplay, dan galeri foto.';
include 'header.php'; 
?>

<div class="flex flex-col xl:flex-row gap-space-lg mb-8">
  <!-- FORM BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg flex-1">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Kilas Sejarah</h2>
    <form action="proses_sejarah.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?php if($edit_mode): ?><input type="hidden" name="sejarah_id" value="<?= $sej_data['id'] ?>"><?php endif; ?>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Judul Peristiwa</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="judul" required value="<?= $edit_mode?htmlspecialchars($sej_data['judul']):'' ?>">
          </div>
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Slug (ID Unik Huruf Kecil)</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="slug" required value="<?= $edit_mode?htmlspecialchars($sej_data['slug']):'' ?>">
          </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Lokasi</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="lokasi" required value="<?= $edit_mode?htmlspecialchars($sej_data['lokasi']):'' ?>">
          </div>
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Tahun</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="tahun" required value="<?= $edit_mode?htmlspecialchars($sej_data['tahun']):'' ?>">
          </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Kekuatan</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="kekuatan" required value="<?= $edit_mode?htmlspecialchars($sej_data['kekuatan']):'' ?>">
          </div>
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Korban Jiwa</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="korban" required value="<?= $edit_mode?htmlspecialchars($sej_data['korban']):'' ?>">
          </div>
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Tanggal Detail</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="tanggal" required value="<?= $edit_mode?htmlspecialchars($sej_data['tanggal']):'' ?>">
          </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">Ikon (Material Symbol)</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="icon" required value="<?= $edit_mode?htmlspecialchars($sej_data['icon']):'history' ?>">
          </div>
          <div>
            <label class="block text-sm font-semibold text-on-surface mb-1">URL Video YouTube</label>
            <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="video_url" placeholder="https://www.youtube.com/watch?v=..." value="<?= $edit_mode?htmlspecialchars($sej_data['video_url']):'' ?>">
          </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Kronologi</label>
        <textarea class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary h-24" name="kronologi" required><?= $edit_mode?htmlspecialchars($sej_data['kronologi']):'' ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Pelajaran / Fakta (Pisahkan dengan baris baru)</label>
        <textarea class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary h-24" name="pelajaran" required><?= $edit_mode?htmlspecialchars($sej_data['pelajaran_text']):'' ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Thumbnail Cover (Opsional jika edit)</label>
        <input type="file" class="w-full text-sm" name="thumbnail">
        <?php if($edit_mode && !empty($sej_data['thumbnail_url'])): ?>
          <img src="<?= strpos($sej_data['thumbnail_url'], 'http') === 0 ? $sej_data['thumbnail_url'] : '/'.$sej_data['thumbnail_url'] ?>" class="w-32 h-auto mt-2 rounded">
        <?php endif; ?>
      </div>

      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Upload Galeri Foto (Bisa pilih banyak file)</label>
        <input type="file" class="w-full text-sm" name="galeri[]" multiple>
      </div>

      <button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-semibold shadow-sm hover:bg-primary/90">Simpan Sejarah</button>
      <?php if($edit_mode): ?>
        <a href="manage_sejarah.php" class="px-6 py-2 bg-outline-variant/20 text-on-surface rounded-lg font-semibold shadow-sm hover:bg-outline-variant/40 inline-block ml-2">Batal Edit</a>
      <?php endif; ?>
    </form>
    
    <?php if($edit_mode && !empty($sej_fotos)): ?>
    <hr class="my-6 border-outline-variant/30">
    <h3 class="font-headline-sm text-sm font-bold text-on-surface mb-3">Kelola Galeri Foto yang Sudah Ada</h3>
    <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
        <?php foreach($sej_fotos as $f): ?>
            <div class="relative group rounded overflow-hidden border border-outline-variant/30 aspect-square bg-surface">
                <img src="<?= strpos($f['foto_url'], 'http') === 0 ? $f['foto_url'] : '/'.$f['foto_url'] ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <a href="?delete_foto_id=<?= $f['id'] ?>&sid=<?= $id ?>" class="text-white bg-error hover:bg-error-container p-2 rounded-full" onclick="return confirm('Hapus foto ini?')">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
  </div>
  
  <!-- LIST BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg xl:w-[400px] shrink-0">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Daftar Sejarah</h2>
    <div class="space-y-4">
      <?php while($row=$items->fetch_assoc()): ?>
      <div class="p-4 border border-outline-variant/20 rounded-lg flex items-center justify-between hover:bg-surface-container-low transition-colors">
        <div>
          <h4 class="font-semibold text-on-surface"><?= htmlspecialchars($row['judul']) ?></h4>
          <p class="text-xs text-outline line-clamp-1"><?= htmlspecialchars($row['lokasi']) ?></p>
        </div>
        <div class="flex gap-2">
          <a href="?edit_id=<?= $row['id'] ?>" class="text-primary hover:bg-primary-fixed/40 p-2 rounded-lg"><span class="material-symbols-outlined text-lg">edit</span></a>
          <a href="?delete_id=<?= $row['id'] ?>" class="text-error hover:bg-error-container/40 p-2 rounded-lg" onclick="return confirm('Hapus sejarah ini?')"><span class="material-symbols-outlined text-lg">delete</span></a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
"""

proses_sejarah = """<?php
require_once 'auth.php';
require_once 'config.php';

$id = $_POST['sejarah_id'] ?? null;
$judul = $_POST['judul'];
$slug = $_POST['slug'];
$tahun = $_POST['tahun'];
$lokasi = $_POST['lokasi'];
$kekuatan = $_POST['kekuatan'];
$korban = $_POST['korban'];
$tanggal = $_POST['tanggal'];
$icon = $_POST['icon'];
$video_url = $_POST['video_url'];
$kronologi = $_POST['kronologi'];
$pelajaran_raw = explode("\\n", $_POST['pelajaran']);
$pelajaran_arr = array_filter(array_map('trim', $pelajaran_raw));
$pelajaran = json_encode(array_values($pelajaran_arr));

function uploadSingle($key) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] != 0) return null;
    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) return null;
    $name = time().'_'.rand(100,999).'.'.$ext;
    $dir = $_SERVER['DOCUMENT_ROOT'].'/uploads/';
    if (!file_exists($dir)) mkdir($dir, 0777, true);
    move_uploaded_file($_FILES[$key]['tmp_name'], $dir.$name);
    return 'uploads/'.$name;
}

function processMultipleUploads($sejarah_id, $conn) {
    if (isset($_FILES['galeri']) && !empty($_FILES['galeri']['name'][0])) {
        $count = count($_FILES['galeri']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['galeri']['error'][$i] == 0) {
                $ext = strtolower(pathinfo($_FILES['galeri']['name'][$i], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $name = time().'_gal_'.$i.'_'.rand(100,999).'.'.$ext;
                    $dir = $_SERVER['DOCUMENT_ROOT'].'/uploads/';
                    if (!file_exists($dir)) mkdir($dir, 0777, true);
                    move_uploaded_file($_FILES['galeri']['tmp_name'][$i], $dir.$name);
                    
                    $path = 'uploads/'.$name;
                    $stmt = $conn->prepare("INSERT INTO sejarah_foto (sejarah_id, foto_url) VALUES (?, ?)");
                    $stmt->bind_param("is", $sejarah_id, $path);
                    $stmt->execute();
                }
            }
        }
    }
}

$conn->begin_transaction();
try {
    if ($id) {
        $thumb = uploadSingle('thumbnail');
        if ($thumb) {
            $stmt = $conn->prepare("UPDATE sejarah SET slug=?, judul=?, tahun=?, lokasi=?, icon=?, kekuatan=?, korban=?, tanggal=?, kronologi=?, pelajaran=?, video_url=?, thumbnail_url=? WHERE id=?");
            $stmt->bind_param("ssssssssssssi", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $thumb, $id);
        } else {
            $stmt = $conn->prepare("UPDATE sejarah SET slug=?, judul=?, tahun=?, lokasi=?, icon=?, kekuatan=?, korban=?, tanggal=?, kronologi=?, pelajaran=?, video_url=? WHERE id=?");
            $stmt->bind_param("sssssssssssi", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $id);
        }
        $stmt->execute();
        processMultipleUploads($id, $conn);
    } else {
        $thumb = uploadSingle('thumbnail');
        if (!$thumb) $thumb = '';
        
        $stmt = $conn->prepare("INSERT INTO sejarah (slug, judul, tahun, lokasi, icon, kekuatan, korban, tanggal, kronologi, pelajaran, video_url, thumbnail_url) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssssss", $slug, $judul, $tahun, $lokasi, $icon, $kekuatan, $korban, $tanggal, $kronologi, $pelajaran, $video_url, $thumb);
        $stmt->execute();
        $new_id = $conn->insert_id;
        processMultipleUploads($new_id, $conn);
    }
    
    $conn->commit();
    header("Location: manage_sejarah.php?status=success");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    header("Location: manage_sejarah.php?status=error&message=".urlencode($e->getMessage()));
    exit;
}
"""

with open('admin/manage_sejarah.php', 'w', encoding='utf-8') as f:
    f.write(manage_sejarah)

with open('admin/proses_sejarah.php', 'w', encoding='utf-8') as f:
    f.write(proses_sejarah)
    
print("Admin scripts created!")
