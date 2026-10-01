<?php
require_once 'auth.php';
require_once 'config.php';

// --- PROSES HAPUS ---
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM saran WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: manage_saran.php?status=deleted");
    exit();
}

// --- AMBIL SEMUA DATA SARAN UNTUK DITAMPILKAN ---
$sarans = $conn->query("SELECT id, nama, email, pesan, tanggal FROM saran ORDER BY tanggal DESC");
$total_saran = $sarans ? $sarans->num_rows : 0;

$page_title = 'Kelola Saran Masuk';
$page_desc = 'Tinjau, moderasi masukan publik, dan hapus pengiriman aspirasi mitigasi.';
include 'header.php'; 
?>

<!-- Status Alerts -->
<?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
  <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
    <span class="material-symbols-outlined">delete_sweep</span>
    <span class="font-medium text-sm">Saran berhasil dihapus dari sistem.</span>
  </div>
<?php endif; ?>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden mb-8">
  <div class="p-space-md border-b border-outline-variant/20 bg-surface-container-low/50 flex items-center justify-between">
    <h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
      <span class="material-symbols-outlined text-primary">feedback</span>
      <span>Daftar Saran Masuk SafeSiaga</span>
    </h3>
    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-primary/10 text-primary border border-primary/20">
      Total: <?= $total_saran ?> Pesan Masuk
    </span>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse table-fixed">
      <thead>
        <tr class="border-b border-outline-variant/20 bg-surface-container-high/40 text-on-surface font-headline-sm text-xs uppercase tracking-wider">
          <th class="py-3.5 px-4 font-bold text-center w-14">No</th>
          <th class="py-3.5 px-4 font-bold w-44">Nama Pengirim</th>
          <th class="py-3.5 px-4 font-bold w-52">Email</th>
          <th class="py-3.5 px-4 font-bold">Isi Saran & Masukan</th>
          <th class="py-3.5 px-4 font-bold w-40">Waktu Masuk</th>
          <th class="py-3.5 px-4 font-bold text-center w-20">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant/20 font-body-sm text-body-sm text-on-surface-variant">
        <?php if ($sarans && $total_saran > 0): ?>
          <?php $no = 1; while($row = $sarans->fetch_assoc()): ?>
          <tr class="hover:bg-surface-container-low/70 transition-colors">
            <td class="py-4 px-4 text-center font-bold text-on-surface align-top"><?= $no++ ?></td>
            <td class="py-4 px-4 font-semibold text-on-surface align-top">
              <div class="truncate" title="<?= htmlspecialchars($row['nama']) ?>"><?= htmlspecialchars($row['nama']) ?></div>
            </td>
            <td class="py-4 px-4 font-mono text-xs text-primary font-medium align-top">
              <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="hover:underline flex items-center gap-1 truncate" title="<?= htmlspecialchars($row['email']) ?>">
                <span class="material-symbols-outlined text-xs shrink-0">mail</span>
                <span class="truncate"><?= htmlspecialchars($row['email']) ?></span>
              </a>
            </td>
            <td class="py-4 px-4 align-top">
              <div class="text-on-surface text-xs leading-relaxed break-words break-all [overflow-wrap:anywhere] max-h-24 overflow-y-auto pr-1 bg-surface-container-low/40 p-2.5 rounded-lg border border-outline-variant/20 hover:border-primary/40 transition-colors">
                <?= nl2br(htmlspecialchars($row['pesan'])) ?>
              </div>
            </td>
            <td class="py-4 px-4 text-xs text-outline whitespace-nowrap align-top">
              <div class="flex items-center gap-1 pt-1">
                <span class="material-symbols-outlined text-xs">schedule</span>
                <span><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></span>
              </div>
            </td>
            <td class="py-4 px-4 text-center align-top">
              <a href="?delete_id=<?= $row['id'] ?>" class="p-2 rounded-lg bg-error-container/60 hover:bg-error hover:text-on-error text-error inline-flex items-center transition-colors" title="Hapus Saran" onclick="return confirm('Apakah Anda yakin ingin menghapus saran ini?')">
                <span class="material-symbols-outlined text-lg">delete</span>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="py-12 px-4 text-center text-outline">
              <span class="material-symbols-outlined text-4xl block mb-2 text-outline/50">inbox</span>
              <p class="font-medium text-sm">Belum ada saran atau masukan yang masuk.</p>
              <p class="text-xs text-outline/70 mt-1">Saran yang dikirim pengunjung melalui website utama akan otomatis muncul di sini.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
