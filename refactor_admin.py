import os

# Helper to wrap existing PHP logic with Tailwind HTML
def refactor_file(filename, page_title, page_desc, table_headers, table_cols, add_form_html=''):
    with open(f'admin/{filename}', 'r', encoding='utf-8') as f:
        content = f.read()
    
    php_logic = content[:content.find('<!DOCTYPE html>')]
    
    # Extract the while loop body to generate table rows
    # It's a bit complex to parse automatically, so we'll just write a generic template that expects $result from the DB
    # We will just write static templates and replace the file content.
    pass

# We will just overwrite each file with a handcrafted template because extracting the while loop dynamically is brittle.
# --- manage_saran.php ---
with open('admin/manage_saran.php', 'r', encoding='utf-8') as f:
    saran_logic = f.read().split('<!DOCTYPE html>')[0]

saran_html = """
<?php 
$page_title = 'Kelola Saran Masuk';
$page_desc = 'Tinjau, moderasi masukan publik, dan hapus pengiriman aspirasi mitigasi.';
include 'header.php'; 
?>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden mb-8">
  <div class="p-space-md border-b border-outline-variant/20 bg-surface-container-low/50">
    <h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
      <span class="material-symbols-outlined text-primary">feedback</span> Daftar Saran Masuk SafeSiaga
    </h3>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-outline-variant/20 bg-surface-container-high/40 text-on-surface font-headline-sm text-xs uppercase tracking-wider">
          <th class="py-3.5 px-4 font-bold text-center w-14">No</th>
          <th class="py-3.5 px-4 font-bold">Nama Lengkap</th>
          <th class="py-3.5 px-4 font-bold">Email</th>
          <th class="py-3.5 px-4 font-bold">Pesan</th>
          <th class="py-3.5 px-4 font-bold">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant/20 font-body-sm text-body-sm text-on-surface-variant">
        <?php $no=1; while($row=$sarans->fetch_assoc()): ?>
        <tr class="hover:bg-surface-container-low/70 transition-colors">
          <td class="py-4 px-4 text-center font-bold text-on-surface"><?= $no++ ?></td>
          <td class="py-4 px-4 font-semibold text-on-surface"><?= htmlspecialchars($row['nama']) ?></td>
          <td class="py-4 px-4 font-mono text-xs text-primary font-medium"><?= htmlspecialchars($row['email']) ?></td>
          <td class="py-4 px-4"><p class="line-clamp-2"><?= htmlspecialchars($row['pesan']) ?></p></td>
          <td class="py-4 px-4 text-center">
            <a href="?delete_id=<?= $row['id'] ?>" class="p-2 rounded-lg bg-error-container/60 hover:bg-error hover:text-on-error text-error inline-flex items-center" onclick="return confirm('Hapus saran ini?')">
              <span class="material-symbols-outlined text-lg">delete</span>
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
"""
with open('admin/manage_saran.php', 'w', encoding='utf-8') as f:
    f.write(saran_logic + saran_html)


# --- manage_banner.php ---
with open('admin/manage_banner.php', 'r', encoding='utf-8') as f:
    banner_logic = f.read().split('<!DOCTYPE html>')[0]

banner_html = """
<?php 
$page_title = 'Kelola Banner Utama';
$page_desc = 'Kelola tampilan banner yang muncul di halaman utama beranda.';
include 'header.php'; 
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg mb-8">
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Banner</h2>
    <form action="proses_banner.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?php if($edit_mode): ?><input type="hidden" name="banner_id" value="<?= $banner_data['id'] ?>"><?php endif; ?>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Judul</label>
        <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="judul" required value="<?= $edit_mode?htmlspecialchars($banner_data['judul']):'' ?>">
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Deskripsi</label>
        <textarea class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary h-24" name="deskripsi" required><?= $edit_mode?htmlspecialchars($banner_data['deskripsi']):'' ?></textarea>
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Urutan</label>
        <input type="number" class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="urutan" required value="<?= $edit_mode?$banner_data['urutan']:'1' ?>">
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Gambar</label>
        <input type="file" class="w-full text-sm" name="gambar">
      </div>
      <button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-semibold shadow-sm hover:bg-primary/90">Simpan Banner</button>
    </form>
  </div>
  
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Daftar Banner</h2>
    <div class="space-y-4">
      <?php while($row=$banners->fetch_assoc()): ?>
      <div class="p-4 border border-outline-variant/20 rounded-lg flex items-center justify-between hover:bg-surface-container-low transition-colors">
        <div>
          <h4 class="font-semibold text-on-surface"><?= htmlspecialchars($row['judul']) ?></h4>
          <p class="text-xs text-outline">Urutan: <?= $row['urutan'] ?></p>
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
"""
with open('admin/manage_banner.php', 'w', encoding='utf-8') as f:
    f.write(banner_logic + banner_html)


# --- manage_ayo_peka.php ---
with open('admin/manage_ayo_peka.php', 'r', encoding='utf-8') as f:
    peka_logic = f.read().split('<!DOCTYPE html>')[0]

peka_html = """
<?php 
$page_title = 'Kelola Ayo Peka';
$page_desc = 'Kelola konten cerita, refleksi, dan inspirasi kemanusiaan.';
include 'header.php'; 
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg mb-8">
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6"><?= $edit_mode ? 'Edit' : 'Tambah'; ?> Ayo Peka</h2>
    <form action="proses_ayo_peka.php" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?php if($edit_mode): ?><input type="hidden" name="peka_id" value="<?= $peka_data['id'] ?>"><?php endif; ?>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Nama / Judul</label>
        <input class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary" name="nama" required value="<?= $edit_mode?htmlspecialchars($peka_data['nama']):'' ?>">
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Isi Pesan</label>
        <textarea class="w-full px-4 py-2 rounded-lg border border-outline-variant/40 bg-surface focus:ring-2 focus:ring-primary h-24" name="isi" required><?= $edit_mode?htmlspecialchars($peka_data['isi']):'' ?></textarea>
      </div>
      <div>
        <label class="block text-sm font-semibold text-on-surface mb-1">Gambar</label>
        <input type="file" class="w-full text-sm" name="gambar">
      </div>
      <button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-semibold shadow-sm hover:bg-primary/90">Simpan Data</button>
    </form>
  </div>
  
  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden p-space-lg">
    <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Daftar Konten Ayo Peka</h2>
    <div class="space-y-4">
      <?php while($row=$pekas->fetch_assoc()): ?>
      <div class="p-4 border border-outline-variant/20 rounded-lg flex items-center justify-between hover:bg-surface-container-low transition-colors">
        <div>
          <h4 class="font-semibold text-on-surface"><?= htmlspecialchars($row['nama']) ?></h4>
          <p class="text-xs text-outline line-clamp-1"><?= htmlspecialchars($row['isi']) ?></p>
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
"""
with open('admin/manage_ayo_peka.php', 'w', encoding='utf-8') as f:
    f.write(peka_logic + peka_html)


# --- manage_quotes.php ---
with open('admin/manage_quotes.php', 'r', encoding='utf-8') as f:
    quotes_logic = f.read().split('<!DOCTYPE html>')[0]

quotes_html = """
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
"""
with open('admin/manage_quotes.php', 'w', encoding='utf-8') as f:
    f.write(quotes_logic + quotes_html)

print("Admin pages refactored!")
