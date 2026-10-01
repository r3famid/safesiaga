<?php
require_once 'auth.php';
require_once 'config.php';

/* ================= HAPUS DATA ================= */
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];

    $stmt = $conn->prepare("SELECT gambar_url FROM quotes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!empty($data['gambar_url'])) {
        $file = $_SERVER['DOCUMENT_ROOT'] . '/' . $data['gambar_url'];
        if (file_exists($file)) unlink($file);
    }

    $stmt = $conn->prepare("DELETE FROM quotes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_quotes.php?status=success&message=Data berhasil dihapus");
    exit;
}

/* ================= EDIT MODE ================= */
 $edit_mode = false;
 $quote_data = null;

if (isset($_GET['edit_id']) && $_GET['edit_id'] != 0) {
    $edit_mode = true;
    $id = (int)$_GET['edit_id'];

    $stmt = $conn->prepare("SELECT * FROM quotes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $quote_data = $stmt->get_result()->fetch_assoc();
}

/* ================= AMBIL DATA ================= */
 $quotes = $conn->query("SELECT * FROM quotes ORDER BY id DESC");
?>


<?php 
$page_title = 'Kelola Kata-kata (Quotes)';
$page_desc = 'Kelola kutipan motivasi dan pesan moral kebencanaan.';
include 'header.php'; 
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg mb-8">
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Quote</h2>
    <form action="proses_quotes.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?php if($edit_mode): ?><input type="hidden" name="quote_id" value="<?= $quote_data['id'] ?>"><?php endif; ?>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Teks Quote</label>
        <textarea class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary h-24" name="quote_text" required><?= $edit_mode?htmlspecialchars($quote_data['quote_text']):'' ?></textarea>
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Penulis (Author)</label>
        <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="quote_author" required value="<?= $edit_mode?htmlspecialchars($quote_data['quote_author']):'' ?>">
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Gambar Author (Opsional)</label>
        <input type="file" class="w-full text-sm" name="gambar">
      </div>
      <button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-semibold shadow-sm hover:bg-primary/90">Simpan Quote</button>
    </form>
  </div>
  
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Daftar Quotes</h2>
    <div class="space-y-4">
      <?php while($row=$quotes->fetch_assoc()): ?>
      <div class="p-4 border border-outline-variant/20 rounded-lg flex items-center justify-between hover:bg-surface-container-low transition-colors">
        <div>
          <h4 class="font-semibold text-on-surface">"<?= htmlspecialchars($row['quote_text']) ?>"</h4>
          <p class="text-xs text-outline">- <?= htmlspecialchars($row['quote_author']) ?></p>
        </div>
        <div class="flex gap-2">
          <a href="?edit_id=<?= $row['id'] ?>" class="text-primary hover:bg-primary-fixed/40 p-2 rounded-lg"><span class="material-symbols-outlined text-lg">edit</span></a>
          <a href="?delete_id=<?= $row['id'] ?>" class="text-error hover:bg-error-container/40 p-2 rounded-lg" onclick="return confirm('Hapus?')"><span class="material-symbols-outlined text-lg">delete</span></a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
