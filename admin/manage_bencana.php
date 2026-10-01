<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= HAPUS DATA ================= */
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];

    // Hapus file foto terkait ciri
    $q_ciri = $conn->query("SELECT id FROM bencana_ciri WHERE id_bencana=$id");
    while ($rc = $q_ciri->fetch_assoc()) {
        $cid = $rc['id'];
        $q_cf = $conn->query("SELECT foto_url FROM bencana_ciri_foto WHERE id_ciri=$cid");
        while ($rcf = $q_cf->fetch_assoc()) {
            if (!empty($rcf['foto_url']) && strpos($rcf['foto_url'], 'http') === false) {
                $f = dirname(__DIR__) . '/' . $rcf['foto_url'];
                if (file_exists($f)) unlink($f);
            }
        }
        $conn->query("DELETE FROM bencana_ciri_foto WHERE id_ciri=$cid");
    }
    $conn->query("DELETE FROM bencana_ciri WHERE id_bencana=$id");

    // Hapus file foto antisipasi
    $q_ant = $conn->query("SELECT foto_url FROM bencana_antisipasi WHERE id_bencana=$id");
    while ($ra = $q_ant->fetch_assoc()) {
        if (!empty($ra['foto_url']) && strpos($ra['foto_url'], 'http') === false) {
            $f = dirname(__DIR__) . '/' . $ra['foto_url'];
            if (file_exists($f)) unlink($f);
        }
    }
    $conn->query("DELETE FROM bencana_antisipasi WHERE id_bencana=$id");

    // Hapus file foto evaluasi
    $q_eva = $conn->query("SELECT foto_url FROM bencana_evaluasi WHERE id_bencana=$id");
    while ($re = $q_eva->fetch_assoc()) {
        if (!empty($re['foto_url']) && strpos($re['foto_url'], 'http') === false) {
            $f = dirname(__DIR__) . '/' . $re['foto_url'];
            if (file_exists($f)) unlink($f);
        }
    }
    $conn->query("DELETE FROM bencana_evaluasi WHERE id_bencana=$id");

    // Hapus data utama bencana
    $conn->query("DELETE FROM bencana WHERE id=$id");

    header("Location: manage_bencana.php?status=deleted");
    exit;
}

/* ================= EDIT MODE ================= */
$edit_mode = false;
$bencana_data = $ciri_data = $antisipasi_data = $evaluasi_data = $ciri_foto_data = null;

if (isset($_GET['edit_id']) && $_GET['edit_id'] != 0) {
    $edit_mode = true;
    $id = (int)$_GET['edit_id'];

    $bencana_data = $conn->query("SELECT * FROM bencana WHERE id=$id")->fetch_assoc();
    $ciri_data = $conn->query("SELECT * FROM bencana_ciri WHERE id_bencana=$id")->fetch_assoc();
    $antisipasi_data = $conn->query("SELECT * FROM bencana_antisipasi WHERE id_bencana=$id")->fetch_assoc();
    $evaluasi_data = $conn->query("SELECT * FROM bencana_evaluasi WHERE id_bencana=$id")->fetch_assoc();

    if ($ciri_data) {
        $ciri_id = $ciri_data['id'];
        $ciri_foto_data = $conn->query("SELECT * FROM bencana_ciri_foto WHERE id_ciri=$ciri_id")->fetch_assoc();
    }
}

$bencanas = $conn->query("SELECT b.id, b.nama_bencana, b.slug, b.deskripsi_umum, cf.foto_url 
                          FROM bencana b 
                          LEFT JOIN bencana_ciri c ON b.id = c.id_bencana 
                          LEFT JOIN bencana_ciri_foto cf ON c.id = cf.id_ciri 
                          GROUP BY b.id 
                          ORDER BY b.id ASC");

$page_title = 'Kelola Bencana';
$page_desc = 'Kelola materi edukasi tanda ciri awal bencana, panduan mitigasi, dan evakuasi mandiri.';
include 'header.php'; 
?>

<!-- Alerts -->
<?php if (isset($_GET['status'])): ?>
  <?php if ($_GET['status'] == 'success'): ?>
    <div class="mb-6 p-4 rounded-xl bg-secondary-container/30 border border-secondary text-secondary flex items-center gap-3">
      <span class="material-symbols-outlined">check_circle</span>
      <span class="font-medium text-sm">Data bencana dan materi edukasi berhasil disimpan & disinkronkan ke halaman utama!</span>
    </div>
  <?php elseif ($_GET['status'] == 'deleted'): ?>
    <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
      <span class="material-symbols-outlined">delete_sweep</span>
      <span class="font-medium text-sm">Data bencana berhasil dihapus.</span>
    </div>
  <?php elseif ($_GET['status'] == 'error'): ?>
    <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
      <span class="material-symbols-outlined">error</span>
      <span class="font-medium text-sm">Terjadi kesalahan: <?= htmlspecialchars($_GET['message'] ?? 'Gagal memproses data.') ?></span>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div class="flex flex-col xl:flex-row gap-space-lg mb-8">
  <!-- FORM BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg flex-1">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-2"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Data Bencana & Materi Edukasi</h2>
    <p class="text-xs text-on-surface-variant mb-6">Data ini langsung muncul pada seksi "Mengenal Ciri & Gejala Awal Bencana Alam" di halaman beranda.</p>

    <form action="proses_bencana.php" method="POST" enctype="multipart/form-data" class="space-y-5">
      <?php if($edit_mode): ?>
        <input type="hidden" name="bencana_id" value="<?= $bencana_data['id']; ?>">
      <?php endif; ?>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-on-surface mb-1">Nama Bencana</label>
          <input class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm" name="nama_bencana" required placeholder="Contoh: Gempa Bumi Tektonik" value="<?= $edit_mode ? htmlspecialchars($bencana_data['nama_bencana']) : ''; ?>">
        </div>
        <div>
          <label class="block text-sm font-semibold text-on-surface mb-1">Slug URL (Opsional / Otomatis)</label>
          <input class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm" name="slug" placeholder="Contoh: gempa-bumi (kosongkan untuk otomatis)" value="<?= $edit_mode ? htmlspecialchars($bencana_data['slug']) : ''; ?>">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Deskripsi Ringkas</label>
        <textarea class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm h-20" name="deskripsi_umum" required placeholder="Penjelasan singkat peristiwa bencana..."><?= $edit_mode ? htmlspecialchars($bencana_data['deskripsi_umum']) : ''; ?></textarea>
      </div>

      <!-- CIRI CIRI -->
      <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 space-y-3">
        <h3 class="font-headline-sm text-sm font-bold text-primary flex items-center gap-2">
          <span class="material-symbols-outlined text-base">warning</span>
          <span>Ciri-ciri & Gejala Awal Terperinci</span>
        </h3>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Uraian Ciri (Pisahkan baris baru per poin)</label>
          <textarea class="w-full px-3 py-2 rounded-lg border border-outline-variant/30 bg-surface focus:ring-2 focus:ring-primary text-xs h-20" name="deskripsi_ciri" placeholder="Hewan gelisah tak wajar&#10;Suara dentuman frekuensi rendah&#10;Lampu gantung bergoyang"><?= $edit_mode && $ciri_data ? htmlspecialchars($ciri_data['deskripsi_ciri']) : ''; ?></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Foto Dokumentasi Ciri</label>
          <input type="file" name="foto_ciri" class="w-full text-xs" accept="image/*">
          <?php if($edit_mode && !empty($ciri_foto_data['foto_url'])): ?>
            <img src="<?= strpos($ciri_foto_data['foto_url'], 'http') === 0 ? $ciri_foto_data['foto_url'] : '../'.$ciri_foto_data['foto_url'] ?>" class="w-24 h-16 object-cover rounded mt-2 border border-outline-variant/30">
          <?php endif; ?>
        </div>
      </div>

      <!-- ANTISIPASI -->
      <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 space-y-3">
        <h3 class="font-headline-sm text-sm font-bold text-secondary flex items-center gap-2">
          <span class="material-symbols-outlined text-base">shield</span>
          <span>Panduan Antisipasi Pra-Bencana</span>
        </h3>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Langkah Antisipasi (Pisahkan baris baru per poin)</label>
          <textarea class="w-full px-3 py-2 rounded-lg border border-outline-variant/30 bg-surface focus:ring-2 focus:ring-primary text-xs h-20" name="deskripsi_antisipasi" placeholder="Siapkan tas siaga bencana (grab bag)&#10;Pahami rute evakuasi aman"><?= $edit_mode && $antisipasi_data ? htmlspecialchars($antisipasi_data['deskripsi_antisipasi']) : ''; ?></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Foto Panduan Antisipasi</label>
          <input type="file" name="foto_antisipasi" class="w-full text-xs" accept="image/*">
          <?php if($edit_mode && !empty($antisipasi_data['foto_url'])): ?>
            <img src="<?= strpos($antisipasi_data['foto_url'], 'http') === 0 ? $antisipasi_data['foto_url'] : '../'.$antisipasi_data['foto_url'] ?>" class="w-24 h-16 object-cover rounded mt-2 border border-outline-variant/30">
          <?php endif; ?>
        </div>
      </div>

      <!-- EVAKUASI -->
      <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 space-y-3">
        <h3 class="font-headline-sm text-sm font-bold text-tertiary flex items-center gap-2">
          <span class="material-symbols-outlined text-base">directions_run</span>
          <span>Protokol Evakuasi & Penyelamatan</span>
        </h3>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Langkah Evakuasi (Pisahkan baris baru per poin)</label>
          <textarea class="w-full px-3 py-2 rounded-lg border border-outline-variant/30 bg-surface focus:ring-2 focus:ring-primary text-xs h-20" name="deskripsi_evaluasi" placeholder="Segera berlindung di bawah meja kokoh&#10;Jauhi tiang listrik dan pohon tinggi"><?= $edit_mode && $evaluasi_data ? htmlspecialchars($evaluasi_data['deskripsi_evaluasi']) : ''; ?></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-on-surface mb-1">Foto Panduan Evakuasi</label>
          <input type="file" name="foto_evaluasi" class="w-full text-xs" accept="image/*">
          <?php if($edit_mode && !empty($evaluasi_data['foto_url'])): ?>
            <img src="<?= strpos($evaluasi_data['foto_url'], 'http') === 0 ? $evaluasi_data['foto_url'] : '../'.$evaluasi_data['foto_url'] ?>" class="w-24 h-16 object-cover rounded mt-2 border border-outline-variant/30">
          <?php endif; ?>
        </div>
      </div>
      
      <div class="pt-2 flex items-center gap-3">
        <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-semibold text-sm shadow-sm hover:bg-primary/90 transition-all active:scale-95">
          <?= $edit_mode ? 'Perbarui Data Bencana' : 'Simpan Data Bencana'; ?>
        </button>
        <?php if($edit_mode): ?>
          <a href="manage_bencana.php" class="px-5 py-2.5 bg-outline-variant/20 text-on-surface rounded-lg font-semibold text-sm hover:bg-outline-variant/30 transition-all">Batal Edit</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
  
  <!-- LIST BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg xl:w-[420px] shrink-0">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-2">Katalog Bencana</h2>
    <p class="text-xs text-on-surface-variant mb-6">Total data: <?= $bencanas ? $bencanas->num_rows : 0 ?> materi bencana terdaftar.</p>

    <div class="space-y-3">
      <?php if($bencanas && $bencanas->num_rows > 0): ?>
        <?php while($row = $bencanas->fetch_assoc()): ?>
        <div class="p-3.5 border border-outline-variant/20 rounded-xl flex items-center justify-between hover:bg-surface-container-low transition-colors">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-surface-container overflow-hidden shrink-0 border border-outline-variant/20">
              <?php if(!empty($row['foto_url'])): ?>
                <img src="<?= strpos($row['foto_url'], 'http') === 0 ? $row['foto_url'] : '../'.$row['foto_url'] ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-lg">warning</span></div>
              <?php endif; ?>
            </div>
            <div>
              <h4 class="font-semibold text-sm text-on-surface line-clamp-1"><?= htmlspecialchars($row['nama_bencana']); ?></h4>
              <p class="text-xs text-outline">Slug: <?= htmlspecialchars($row['slug']); ?></p>
            </div>
          </div>
          <div class="flex items-center gap-1 shrink-0">
            <a href="?edit_id=<?= $row['id']; ?>" class="p-1.5 text-primary hover:bg-primary-fixed/40 rounded-lg transition-colors" title="Edit Bencana">
              <span class="material-symbols-outlined text-base">edit</span>
            </a>
            <a href="?delete_id=<?= $row['id']; ?>" class="p-1.5 text-error hover:bg-error-container/40 rounded-lg transition-colors" title="Hapus Bencana" onclick="return confirm('Hapus data bencana ini?')">
              <span class="material-symbols-outlined text-base">delete</span>
            </a>
          </div>
        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="p-6 text-center text-on-surface-variant bg-surface-container-low/50 rounded-xl">
          <p class="text-sm">Belum ada data bencana.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
