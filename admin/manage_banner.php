<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= FUNGSI HELPER REINDEX URUTAN ================= */
function reindexBannerOrder($conn) {
    $res = $conn->query("SELECT id FROM banner ORDER BY urutan ASC, id ASC");
    $seq = 1;
    if ($res) {
        $stmt = $conn->prepare("UPDATE banner SET urutan=? WHERE id=?");
        while ($row = $res->fetch_assoc()) {
            $stmt->bind_param("ii", $seq, $row['id']);
            $stmt->execute();
            $seq++;
        }
    }
}

/* ================= AKSI PINDAH URUTAN (MOVE UP / DOWN) ================= */
if (isset($_GET['action']) && in_array($_GET['action'], ['move_up', 'move_down']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $dir = $_GET['action'];

    // Pastikan database terindeks rapi terlebih dahulu
    reindexBannerOrder($conn);

    $stmt = $conn->prepare("SELECT id, urutan FROM banner WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();

    if ($current) {
        $cur_urutan = (int)$current['urutan'];
        if ($dir === 'move_up' && $cur_urutan > 1) {
            $target_urutan = $cur_urutan - 1;
            // Cari item yang berada di target_urutan
            $target_res = $conn->query("SELECT id FROM banner WHERE urutan = $target_urutan LIMIT 1");
            if ($target_row = $target_res->fetch_assoc()) {
                $target_id = $target_row['id'];
                // Tukar urutan
                $conn->query("UPDATE banner SET urutan = $target_urutan WHERE id = $id");
                $conn->query("UPDATE banner SET urutan = $cur_urutan WHERE id = $target_id");
            }
        } elseif ($dir === 'move_down') {
            $target_urutan = $cur_urutan + 1;
            $target_res = $conn->query("SELECT id FROM banner WHERE urutan = $target_urutan LIMIT 1");
            if ($target_row = $target_res->fetch_assoc()) {
                $target_id = $target_row['id'];
                $conn->query("UPDATE banner SET urutan = $target_urutan WHERE id = $id");
                $conn->query("UPDATE banner SET urutan = $cur_urutan WHERE id = $target_id");
            }
        }
        reindexBannerOrder($conn);
    }

    header("Location: manage_banner.php?status=reordered");
    exit;
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("SELECT gambar_url FROM banner WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if ($data && !empty($data['gambar_url']) && strpos($data['gambar_url'], 'http') === false) {
        $file = dirname(__DIR__) . '/' . $data['gambar_url'];
        if (file_exists($file)) unlink($file);
    }
    
    $stmt = $conn->prepare("DELETE FROM banner WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Reindex urutan setelah hapus agar tidak ada nomor yang bolong
    reindexBannerOrder($conn);

    header("Location: manage_banner.php?status=deleted");
    exit;
}

// Jalankan reindex awal jika ada urutan duplikat
reindexBannerOrder($conn);

/* ================= EDIT MODE ================= */
$edit_mode = false;
$banner_data = null;

if (isset($_GET['edit_id']) && $_GET['edit_id'] != 0) {
    $edit_mode = true;
    $id = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM banner WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $banner_data = $stmt->get_result()->fetch_assoc();
}

$banners_res = $conn->query("SELECT * FROM banner ORDER BY urutan ASC, id ASC");
$banners_list = [];
if ($banners_res) {
    while ($row = $banners_res->fetch_assoc()) {
        $banners_list[] = $row;
    }
}
$total_banners = count($banners_list);

$page_title = 'Kelola Banner Utama';
$page_desc = 'Kelola tampilan gambar background dan teks headline yang muncul di dashboard utama beranda.';
include 'header.php'; 
?>

<!-- Status Alerts -->
<?php if (isset($_GET['status'])): ?>
  <?php if ($_GET['status'] == 'success'): ?>
    <div class="mb-6 p-4 rounded-xl bg-secondary-container/30 border border-secondary text-secondary flex items-center gap-3">
      <span class="material-symbols-outlined">check_circle</span>
      <span class="font-medium text-sm">Data banner berhasil disimpan dan disinkronkan ke background dashboard!</span>
    </div>
  <?php elseif ($_GET['status'] == 'reordered'): ?>
    <div class="mb-6 p-4 rounded-xl bg-primary-fixed/50 border border-primary text-primary flex items-center gap-3">
      <span class="material-symbols-outlined">swap_vert</span>
      <span class="font-medium text-sm">Urutan rotasi banner berhasil diperbarui!</span>
    </div>
  <?php elseif ($_GET['status'] == 'deleted'): ?>
    <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
      <span class="material-symbols-outlined">delete_sweep</span>
      <span class="font-medium text-sm">Banner berhasil dihapus dan urutan slide telah disesuaikan kembali.</span>
    </div>
  <?php elseif ($_GET['status'] == 'error'): ?>
    <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
      <span class="material-symbols-outlined">error</span>
      <span class="font-medium text-sm">Terjadi kesalahan: <?= htmlspecialchars($_GET['message'] ?? 'Gagal memproses data.') ?></span>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-space-lg mb-8">
  <!-- FORM BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-2"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Banner Background</h2>
    <p class="text-xs text-on-surface-variant mb-6">Gambar yang diinputkan akan tampil di background hero dashboard di belakang headline & statistik.</p>

    <form action="proses_banner.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?php if($edit_mode): ?>
        <input type="hidden" name="banner_id" value="<?= $banner_data['id'] ?>">
      <?php endif; ?>
      
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Judul Headline</label>
        <input class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm" name="judul" required placeholder="Contoh: Indonesia Viral! atau Indonesia Siaga Bencana" value="<?= $edit_mode ? htmlspecialchars($banner_data['judul']) : '' ?>">
      </div>
      
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Deskripsi Subheadline</label>
        <textarea class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm h-24" name="deskripsi" required placeholder="Contoh: Sumatra berduka, Ratusan warga kehilangan rumah"><?= $edit_mode ? htmlspecialchars($banner_data['deskripsi']) : '' ?></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Urutan Tampil (Posisi Slide)</label>
        <div class="relative">
          <select name="urutan" class="w-full px-4 py-2.5 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary focus:outline-none text-sm appearance-none cursor-pointer">
            <?php 
            $selected_urutan = $edit_mode ? (int)$banner_data['urutan'] : ($total_banners + 1);
            $max_options = $edit_mode ? $total_banners : ($total_banners + 1);
            if ($max_options < 1) $max_options = 1;

            for ($i = 1; $i <= $max_options; $i++): 
              $label = "Slide {$i}";
              if ($i === 1) {
                $label .= " (Tampil Paling Awal di Beranda)";
              } elseif ($i === $max_options && !$edit_mode) {
                $label .= " (Tampil Paling Akhir - Otomatis)";
              }
            ?>
              <option value="<?= $i ?>" <?= $selected_urutan == $i ? 'selected' : '' ?>>
                <?= $label ?>
              </option>
            <?php endfor; ?>
          </select>
          <span class="material-symbols-outlined absolute right-3 top-2.5 pointer-events-none text-outline">expand_more</span>
        </div>
        <p class="text-[11px] text-on-surface-variant mt-1.5 flex items-center gap-1">
          <span class="material-symbols-outlined text-sm text-primary">info</span>
          Urutan menentukan giliran rotasi slide di beranda. Jika memilih urutan yang sudah ada, slide lain akan digeser secara otomatis.
        </p>
      </div>
      
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Upload Gambar Background <?= $edit_mode ? '(Opsional jika tidak diganti)' : '(Wajib)' ?></label>
        <input type="file" class="w-full text-sm py-2 px-3 border border-outline-variant/30 rounded-lg bg-surface" name="gambar" <?= $edit_mode ? '' : 'required' ?> accept="image/*">
        <?php if($edit_mode && !empty($banner_data['gambar_url'])): ?>
          <div class="mt-3">
            <span class="text-xs text-on-surface-variant block mb-1">Gambar saat ini:</span>
            <img src="<?= strpos($banner_data['gambar_url'], 'http') === 0 ? $banner_data['gambar_url'] : '../'.$banner_data['gambar_url'] ?>" class="w-48 h-28 object-cover rounded-lg border border-outline-variant/30 shadow-sm">
          </div>
        <?php endif; ?>
      </div>
      
      <div class="pt-2 flex items-center gap-3">
        <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-semibold text-sm shadow-sm hover:bg-primary/90 transition-all active:scale-95">
          <?= $edit_mode ? 'Perbarui Banner' : 'Simpan Banner'; ?>
        </button>
        <?php if($edit_mode): ?>
          <a href="manage_banner.php" class="px-5 py-2.5 bg-outline-variant/20 text-on-surface rounded-lg font-semibold text-sm hover:bg-outline-variant/30 transition-all">Batal Edit</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
  
  <!-- LIST BOX -->
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <div class="flex items-center justify-between mb-2">
      <h2 class="font-headline-md text-headline-md text-on-surface">Daftar Banner Aktif</h2>
      <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-surface-container text-primary">
        Total: <?= $total_banners ?> Slide
      </span>
    </div>
    <p class="text-xs text-on-surface-variant mb-6">Gambar di bawah ini akan dirotasi secara otomatis di background dashboard. Anda dapat mengatur urutan dengan tombol panah.</p>

    <div class="space-y-4">
      <?php if($total_banners > 0): ?>
        <?php foreach ($banners_list as $bIdx => $row): ?>
        <div class="p-4 border border-outline-variant/20 rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:bg-surface-container-low transition-colors">
          <div class="flex items-center gap-3">
            <!-- Tombol Geser Urutan (Move Up & Down) -->
            <div class="flex flex-col items-center justify-center gap-1 shrink-0 bg-surface-container/60 p-1 rounded-lg border border-outline-variant/20">
              <?php if ($bIdx > 0): ?>
                <a href="?action=move_up&id=<?= $row['id'] ?>" class="p-1 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest rounded transition-colors" title="Naikkan Urutan (Tampil Lebih Awal)">
                  <span class="material-symbols-outlined text-base">arrow_upward</span>
                </a>
              <?php else: ?>
                <span class="p-1 text-outline/25 cursor-not-allowed">
                  <span class="material-symbols-outlined text-base">arrow_upward</span>
                </span>
              <?php endif; ?>

              <?php if ($bIdx < $total_banners - 1): ?>
                <a href="?action=move_down&id=<?= $row['id'] ?>" class="p-1 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest rounded transition-colors" title="Turunkan Urutan (Tampil Lebih Akhir)">
                  <span class="material-symbols-outlined text-base">arrow_downward</span>
                </a>
              <?php else: ?>
                <span class="p-1 text-outline/25 cursor-not-allowed">
                  <span class="material-symbols-outlined text-base">arrow_downward</span>
                </span>
              <?php endif; ?>
            </div>

            <!-- Preview Gambar -->
            <div class="w-20 h-14 rounded-lg overflow-hidden bg-surface-container shrink-0 border border-outline-variant/20 shadow-xs">
              <img src="<?= strpos($row['gambar_url'], 'http') === 0 ? $row['gambar_url'] : '../'.$row['gambar_url'] ?>" class="w-full h-full object-cover" alt="Banner Preview">
            </div>

            <!-- Detail Banner -->
            <div>
              <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[11px] font-bold <?= $row['urutan'] == 1 ? 'bg-primary text-on-primary' : 'bg-primary-container text-on-primary' ?>">
                  Slide <?= $row['urutan'] ?> <?= $row['urutan'] == 1 ? '★ Utama' : '' ?>
                </span>
                <h4 class="font-semibold text-sm text-on-surface"><?= htmlspecialchars($row['judul']) ?></h4>
              </div>
              <p class="text-xs text-outline line-clamp-1 mt-1"><?= htmlspecialchars($row['deskripsi']) ?></p>
            </div>
          </div>

          <div class="flex items-center gap-2 self-end sm:self-center">
            <a href="?edit_id=<?= $row['id'] ?>" class="p-2 text-primary hover:bg-primary-fixed/40 rounded-lg transition-colors" title="Edit Banner">
              <span class="material-symbols-outlined text-lg">edit</span>
            </a>
            <a href="?delete_id=<?= $row['id'] ?>" class="p-2 text-error hover:bg-error-container/40 rounded-lg transition-colors" title="Hapus Banner" onclick="return confirm('Hapus banner ini?')">
              <span class="material-symbols-outlined text-lg">delete</span>
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="p-8 text-center text-on-surface-variant bg-surface-container-low/50 rounded-xl">
          <span class="material-symbols-outlined text-4xl text-outline mb-2">image_not_supported</span>
          <p class="text-sm">Belum ada banner background. Silakan tambahkan banner baru.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
