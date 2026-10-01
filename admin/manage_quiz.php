<?php
require_once 'auth.php';
require_once 'config.php';

// --- PROSES HAPUS RIWAYAT KUIS ---
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM quiz_hasil WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    header("Location: manage_quiz.php?status=deleted");
    exit();
}

// --- FILTER & PENCARIAN ---
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status_filter']) ? trim($_GET['status_filter']) : '';

$where_clauses = [];
$params = [];
$types = "";

if (!empty($search)) {
    $where_clauses[] = "(nama_user LIKE ? OR no_ss LIKE ?)";
    $like_search = "%$search%";
    $params[] = $like_search;
    $params[] = $like_search;
    $types .= "ss";
}

if (!empty($status_filter)) {
    $where_clauses[] = "status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

// --- AMBIL STATISTIK KUIS ---
$total_peserta = 0;
$total_lulus = 0;
$avg_skor = 0;

$res_stat = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Lulus' THEN 1 ELSE 0 END) as lulus,
    AVG(skor) as rata_rata
FROM quiz_hasil");

if ($res_stat) {
    $stat_data = $res_stat->fetch_assoc();
    $total_peserta = (int)($stat_data['total'] ?? 0);
    $total_lulus = (int)($stat_data['lulus'] ?? 0);
    $avg_skor = round((float)($stat_data['rata_rata'] ?? 0), 1);
}
$pass_rate = $total_peserta > 0 ? round(($total_lulus / $total_peserta) * 100, 1) : 0;

// --- QUERY DATA TABEL ---
$query_sql = "SELECT id, nama_user, no_ss, skor, total_soal, jumlah_benar, jumlah_salah, status, soal_json, pdf_filename, created_at 
              FROM quiz_hasil $where_sql ORDER BY created_at DESC";

if (!empty($types)) {
    $stmt = $conn->prepare($query_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $results = $stmt->get_result();
} else {
    $results = $conn->query($query_sql);
}

$filtered_count = $results ? $results->num_rows : 0;

$page_title = 'Kelola Hasil Kuis & E-Sertifikat Peserta';
$page_desc = 'Audit partisipasi kuis mitigasi bencana, pantau rincian lembar jawaban peserta, serta terbitkan dan unduh e-sertifikat PDF resmi.';
include 'header.php';
?>

<!-- Library Ekspor PDF (jsPDF & html2canvas) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<!-- Google Fonts Khusus Sertifikat A4 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

<style>
  /* Styling Pratinjau Kertas Sertifikat A4 Landscape */
  .cert-paper {
    width: 297mm;
    min-width: 297mm;
    max-width: 297mm;
    height: 210mm;
    min-height: 210mm;
    max-height: 210mm;
    flex-shrink: 0;
    background-color: #fdfbf7;
    position: relative;
    box-sizing: border-box;
    overflow: hidden;
    box-shadow: none;
    font-family: 'Montserrat', sans-serif;
  }
  .cert-watermark-bg {
    position: absolute;
    inset: 0;
    opacity: 0.03;
    background-image: radial-gradient(#0b1930 1.5px, transparent 1.5px), radial-gradient(#0b1930 1.5px, #fdfbf7 1.5px);
    background-size: 60px 60px;
    background-position: 0 0, 30px 30px;
    pointer-events: none;
  }
  .cert-watermark-logo {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.04;
    width: 450px;
    pointer-events: none;
  }
  .cert-corner-border {
    position: absolute;
    width: 48px;
    height: 48px;
    pointer-events: none;
    z-index: 10;
  }
  .cert-corner-tl { top: 8px; left: 8px; border-top: 2.5px solid #d97706; border-left: 2.5px solid #d97706; }
  .cert-corner-tr { top: 8px; right: 8px; border-top: 2.5px solid #d97706; border-right: 2.5px solid #d97706; }
  .cert-corner-bl { bottom: 8px; left: 8px; border-bottom: 2.5px solid #d97706; border-left: 2.5px solid #d97706; }
  .cert-corner-br { bottom: 8px; right: 8px; border-bottom: 2.5px solid #d97706; border-right: 2.5px solid #d97706; }
  
  @media print {
    body * {
      visibility: hidden;
    }
    #adminCertModal, #adminCertPaper, #adminCertPaper * {
      visibility: visible;
    }
    #adminCertPaper {
      position: fixed;
      left: 0;
      top: 0;
      width: 100vw;
      height: 100vh;
      margin: 0;
      padding: 0;
    }
  }
</style>

<!-- Alert Notifikasi Status -->
<?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
  <div class="mb-6 p-4 rounded-xl bg-error-container/30 border border-error text-error flex items-center gap-3">
    <span class="material-symbols-outlined">delete_sweep</span>
    <span class="font-medium text-sm">Data riwayat kuis dan entri sertifikat berhasil dihapus dari database.</span>
  </div>
<?php endif; ?>

<!-- ==================== BENTO STATISTIK KUIS ==================== -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  
  <!-- Stat 1: Total Peserta -->
  <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex items-center justify-between">
    <div>
      <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Total Partisipasi</p>
      <h3 class="text-2xl font-extrabold text-on-surface mt-1"><?= number_format($total_peserta) ?></h3>
      <p class="text-[11px] text-primary font-medium mt-0.5 flex items-center gap-1">
        <span class="material-symbols-outlined text-xs">group</span>
        <span>Peserta Terdata</span>
      </p>
    </div>
    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
      <span class="material-symbols-outlined text-2xl">quiz</span>
    </div>
  </div>

  <!-- Stat 2: Lulus & Bersertifikat -->
  <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex items-center justify-between">
    <div>
      <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Lulus (Skor &gt; 80)</p>
      <h3 class="text-2xl font-extrabold text-emerald-600 mt-1"><?= number_format($total_lulus) ?></h3>
      <p class="text-[11px] text-emerald-700 font-medium mt-0.5 flex items-center gap-1">
        <span class="material-symbols-outlined text-xs">verified</span>
        <span><?= $pass_rate ?>% Kelulusan</span>
      </p>
    </div>
    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
      <span class="material-symbols-outlined text-2xl">workspace_premium</span>
    </div>
  </div>

  <!-- Stat 3: Rata-Rata Nilai -->
  <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex items-center justify-between">
    <div>
      <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Rata-rata Skor</p>
      <h3 class="text-2xl font-extrabold text-on-surface mt-1"><?= $avg_skor ?><span class="text-sm text-outline font-normal">/100</span></h3>
      <p class="text-[11px] text-amber-700 font-medium mt-0.5 flex items-center gap-1">
        <span class="material-symbols-outlined text-xs">analytics</span>
        <span>Standar Lulus: 81-100</span>
      </p>
    </div>
    <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center">
      <span class="material-symbols-outlined text-2xl">monitoring</span>
    </div>
  </div>

  <!-- Stat 4: Generator Soal -->
  <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex items-center justify-between">
    <div>
      <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Generator Soal</p>
      <h3 class="text-base font-bold text-on-surface mt-1 flex items-center gap-1.5">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>Puter.js (Live)</span>
      </h3>
      <p class="text-[11px] text-outline font-medium mt-0.5">Model: gpt-4o-mini</p>
    </div>
    <div class="w-12 h-12 rounded-xl bg-sky-500/10 text-sky-600 flex items-center justify-center">
      <span class="material-symbols-outlined text-2xl">auto_stories</span>
    </div>
  </div>

</div>

<!-- ==================== FILTER & SEARCH TOOLBAR ==================== -->
<div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-4 mb-6 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
  
  <form method="GET" action="manage_quiz.php" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto flex-1">
    <!-- Input Search -->
    <div class="relative w-full sm:w-80">
      <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama peserta / No. SS..." 
             class="w-full pl-9 pr-4 py-2 rounded-xl border border-outline-variant/40 bg-surface-container-low/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary text-xs font-medium text-on-surface">
    </div>

    <!-- Filter Status -->
    <select name="status_filter" class="w-full sm:w-48 px-3 py-2 rounded-xl border border-outline-variant/40 bg-surface-container-low/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary text-xs font-medium text-on-surface">
      <option value="">Semua Kelulusan</option>
      <option value="Lulus" <?= $status_filter == 'Lulus' ? 'selected' : '' ?>>Hanya Lulus (Bersertifikat)</option>
      <option value="Tidak Lulus" <?= $status_filter == 'Tidak Lulus' ? 'selected' : '' ?>>Belum Lulus</option>
    </select>

    <!-- Tombol Cari -->
    <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-primary hover:bg-primary-container text-white text-xs font-bold shadow flex items-center justify-center gap-1.5 transition-all">
      <span class="material-symbols-outlined text-sm">filter_list</span>
      <span>Terapkan</span>
    </button>

    <?php if (!empty($search) || !empty($status_filter)): ?>
      <a href="manage_quiz.php" class="text-xs text-outline hover:text-error underline px-2 py-1">Reset Filter</a>
    <?php endif; ?>
  </form>

  <div class="flex items-center gap-2 shrink-0">
    <a href="../quiz.php" target="_blank" class="px-4 py-2 rounded-xl border border-primary/30 bg-primary/5 hover:bg-primary/10 text-primary text-xs font-bold flex items-center gap-1.5 transition-all">
      <span class="material-symbols-outlined text-sm">open_in_new</span>
      <span>Buka Kuis Live</span>
    </a>
  </div>

</div>

<!-- ==================== TABEL UTAMA HASIL KUIS ==================== -->
<div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden mb-8">
  
  <div class="p-4 border-b border-outline-variant/20 bg-surface-container-low/40 flex items-center justify-between">
    <div class="flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-xl">assignment_turned_in</span>
      <h3 class="font-headline-sm text-sm font-bold text-on-surface">Daftar Hasil Uji Kompetensi & E-Sertifikat</h3>
    </div>
    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-primary/10 text-primary border border-primary/20">
      Menampilkan <?= $filtered_count ?> Entri
    </span>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse table-fixed">
      <thead>
        <tr class="border-b border-outline-variant/20 bg-surface-container-high/40 text-on-surface font-headline-sm text-xs uppercase tracking-wider">
          <th class="py-3 px-4 font-bold text-center w-12">No</th>
          <th class="py-3 px-4 font-bold w-56">Nama Peserta</th>
          <th class="py-3 px-4 font-bold w-36">No. SS (ID)</th>
          <th class="py-3 px-4 font-bold text-center w-36">Skor & Predikat</th>
          <th class="py-3 px-4 font-bold text-center w-28">Akurasi</th>
          <th class="py-3 px-4 font-bold w-40">Waktu Ujian</th>
          <th class="py-3 px-4 font-bold text-center w-36">Soal Dikerjakan</th>
          <th class="py-3 px-4 font-bold text-center w-52">E-Sertifikat (PDF)</th>
          <th class="py-3 px-4 font-bold text-center w-16">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant/20 font-body-sm text-xs text-on-surface-variant">
        <?php if ($results && $filtered_count > 0): ?>
          <?php 
          $no = 1;
          while($row = $results->fetch_assoc()): 
            $is_lulus = $row['status'] == 'Lulus';
            
            // Format nama file PDF sesuai ketentuan: namauser_no.ss
            $clean_name = preg_replace('/\s+/', '_', trim($row['nama_user']));
            $clean_name = preg_replace('/[^a-zA-Z0-9_\-]/', '', $clean_name);
            $clean_no_ss = preg_replace('/\s+/', '_', trim($row['no_ss']));
            $clean_no_ss = preg_replace('/[^a-zA-Z0-9_\-]/', '', $clean_no_ss);
            $expected_pdf_name = $clean_name . '_' . $clean_no_ss . '.pdf';
            
            // Inisial untuk avatar
            $initials = strtoupper(substr($row['nama_user'], 0, 2));

            // Data sertifikat untuk JS
            $certData = [
                'id' => $row['id'],
                'name' => $row['nama_user'],
                'no_ss' => $row['no_ss'],
                'score' => $row['skor'],
                'date' => date('d F Y', strtotime($row['created_at'])),
                'pdf_filename' => $expected_pdf_name
            ];
          ?>
          <tr class="hover:bg-surface-container-low/70 transition-colors">
            <!-- No -->
            <td class="py-3.5 px-4 text-center font-bold text-on-surface"><?= $no++ ?></td>
            
            <!-- Nama Peserta -->
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-xs shrink-0 border border-primary/20">
                  <?= $initials ?>
                </div>
                <div class="min-w-0">
                  <div class="font-bold text-on-surface truncate"><?= htmlspecialchars($row['nama_user']) ?></div>
                  <div class="text-[10px] text-outline">Peserta Mandiri</div>
                </div>
              </div>
            </td>

            <!-- No. SS -->
            <td class="py-3.5 px-4 font-mono font-semibold text-primary">
              <?= htmlspecialchars($row['no_ss']) ?>
            </td>

            <!-- Skor & Predikat -->
            <td class="py-3.5 px-4 text-center">
              <div class="inline-flex items-center gap-1.5 font-bold font-mono text-sm <?= $is_lulus ? 'text-emerald-600' : 'text-error' ?>">
                <span><?= $row['skor'] ?>/100</span>
              </div>
              <div>
                <?php if ($is_lulus): ?>
                  <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-700 border border-emerald-500/30">
                    LULUS
                  </span>
                <?php else: ?>
                  <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-error/15 text-error border border-error/30">
                    BELUM LULUS
                  </span>
                <?php endif; ?>
              </div>
            </td>

            <!-- Akurasi -->
            <td class="py-3.5 px-4 text-center font-medium">
              <span class="text-emerald-700 font-bold"><?= $row['jumlah_benar'] ?>B</span> / 
              <span class="text-error font-bold"><?= $row['jumlah_salah'] ?>S</span>
            </td>

            <!-- Waktu Ujian -->
            <td class="py-3.5 px-4 text-outline font-medium">
              <div><?= date('d M Y', strtotime($row['created_at'])) ?></div>
              <div class="text-[10px] text-outline/80"><?= date('H:i', strtotime($row['created_at'])) ?> WIB</div>
            </td>

            <!-- Soal yang Dikerjakan (Tombol Modal) -->
            <td class="py-3.5 px-4 text-center">
              <script type="application/json" id="soal-json-<?= $row['id'] ?>"><?= $row['soal_json'] ?></script>
              <button type="button" 
                      onclick="openQuestionsModalById(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['nama_user']), ENT_QUOTES) ?>', <?= $row['skor'] ?>, '<?= htmlspecialchars(addslashes($row['no_ss']), ENT_QUOTES) ?>')"
                      class="px-2.5 py-1.5 rounded-lg border border-primary/30 hover:bg-primary/10 text-primary text-xs font-semibold inline-flex items-center gap-1 transition-all">
                <span class="material-symbols-outlined text-sm">visibility</span>
                <span>Tinjau 10 Soal</span>
              </button>
            </td>

            <!-- E-Sertifikat PDF & Pratinjau -->
            <td class="py-3.5 px-4 text-center">
              <?php if ($is_lulus): ?>
                <script type="application/json" id="cert-data-<?= $row['id'] ?>"><?= json_encode($certData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
                <div class="flex items-center justify-center gap-1.5">
                  <!-- Tombol Download PDF Langsung -->
                  <button type="button" 
                          onclick="downloadCertificateById(<?= $row['id'] ?>)"
                          class="px-2.5 py-1.5 rounded-lg bg-primary hover:bg-primary-container text-white text-xs font-bold inline-flex items-center gap-1 shadow-xs transition-all"
                          title="Download PDF E-Sertifikat (Format: <?= $expected_pdf_name ?>)">
                    <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                    <span>PDF</span>
                  </button>

                  <!-- Tombol Pratinjau Sertifikat -->
                  <button type="button" 
                          onclick="openCertPreviewById(<?= $row['id'] ?>)"
                          class="px-2.5 py-1.5 rounded-lg border border-outline-variant/40 hover:bg-surface-container text-on-surface text-xs font-semibold inline-flex items-center gap-1 transition-all"
                          title="Lihat Pratinjau Sertifikat A4">
                    <span class="material-symbols-outlined text-sm">workspace_premium</span>
                    <span>Lihat</span>
                  </button>
                </div>
                <div class="text-[9px] text-outline font-mono mt-1 truncate" title="<?= $expected_pdf_name ?>">
                  <?= $expected_pdf_name ?>
                </div>
              <?php else: ?>
                <span class="text-[11px] text-outline italic">Skor &le; 80 (Tanpa Sertifikat)</span>
              <?php endif; ?>
            </td>

            <!-- Aksi Hapus -->
            <td class="py-3.5 px-4 text-center">
              <a href="manage_quiz.php?delete_id=<?= $row['id'] ?>" 
                 onclick="return confirm('Apakah Anda yakin ingin menghapus data kuis dari <?= htmlspecialchars(addslashes($row['nama_user'])) ?>?');"
                 class="w-7 h-7 rounded-lg text-outline hover:text-error hover:bg-error-container/40 inline-flex items-center justify-center transition-colors"
                 title="Hapus Data">
                <span class="material-symbols-outlined text-base">delete</span>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="py-12 text-center text-outline">
              <span class="material-symbols-outlined text-4xl block mx-auto mb-2 text-outline/50">inbox</span>
              <p class="font-semibold text-sm">Belum ada riwayat kuis yang cocok dengan filter.</p>
              <p class="text-xs text-outline/70 mt-1">Coba sesuaikan kata kunci pencarian atau buka kuis di website utama.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<!-- ==================== MODAL 1: RINCIAN SOAL YANG DIKERJAKAN ==================== -->
<div id="questionsReviewModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md items-center justify-center p-3 sm:p-6 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-4xl w-full p-6 shadow-2xl flex flex-col gap-4 max-h-[92vh] overflow-y-auto">
    
    <!-- Modal Header -->
    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/30">
      <div>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-xl">fact_check</span>
          <h3 class="font-headline-sm text-base font-bold text-on-surface">Audit Rincian 10 Soal yang Dikerjakan</h3>
        </div>
        <p class="text-xs text-on-surface-variant mt-0.5">
          Peserta: <strong id="modalParticipantName" class="text-on-surface">-</strong> • 
          No. SS: <span id="modalParticipantSS" class="font-mono text-primary font-bold">-</span> • 
          Skor Akhir: <span id="modalParticipantScore" class="font-bold text-emerald-600">-</span>
        </p>
      </div>

      <button type="button" onclick="closeQuestionsModal()" class="w-8 h-8 rounded-full bg-surface-container hover:bg-outline-variant/40 flex items-center justify-center text-on-surface transition-colors">
        <span class="material-symbols-outlined text-lg">close</span>
      </button>
    </div>

    <!-- Container Daftar Soal & Jawaban -->
    <div id="questionsListContainer" class="flex flex-col gap-4 py-2">
      <!-- Diisi secara dinamis melalui JavaScript -->
    </div>

    <!-- Modal Footer -->
    <div class="pt-3 border-t border-outline-variant/20 flex justify-end">
      <button type="button" onclick="closeQuestionsModal()" class="px-5 py-2 rounded-xl bg-surface-container-high hover:bg-outline-variant/40 text-on-surface text-xs font-bold transition-all">
        Tutup Tinjauan
      </button>
    </div>

  </div>
</div>

<!-- ==================== MODAL 2: PRATINJAU & DOWNLOAD E-SERTIFIKAT ==================== -->
<div id="adminCertModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md items-center justify-center p-2 sm:p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-5xl w-full p-4 sm:p-6 shadow-2xl flex flex-col gap-4 max-h-[96vh] overflow-y-auto">
    
    <!-- Toolbar Modal -->
    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/30 flex-wrap gap-2">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-amber-600 text-2xl">workspace_premium</span>
        <div>
          <span class="font-bold text-base text-on-surface block leading-tight">E-Sertifikat Kelulusan SafeSiaga</span>
          <span class="text-[11px] text-outline">Format Berkas PDF: <code id="certFilenameBadge" class="font-mono text-primary font-bold">namauser_no.ss.pdf</code></span>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <!-- Download PDF dengan Format namauser_no.ss -->
        <button type="button" id="btnAdminModalDownloadPdf" class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-container text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
          <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
          <span>Download PDF</span>
        </button>
        <!-- Download PNG -->
        <button type="button" id="btnAdminModalDownloadPng" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow flex items-center gap-1.5 transition-all">
          <span class="material-symbols-outlined text-sm">image</span>
          <span>Download PNG</span>
        </button>
        <!-- Cetak -->
        <button type="button" onclick="window.print()" class="hidden sm:inline-flex px-3 py-2 rounded-xl border border-outline-variant/40 hover:bg-surface text-on-surface text-xs font-bold items-center gap-1 transition-all">
          <span class="material-symbols-outlined text-sm">print</span>
          <span>Cetak</span>
        </button>
        <!-- Buka Tab Baru (e-sertifikat.html mandiri) -->
        <a id="btnAdminModalOpenTab" href="../e-sertifikat.html" target="_blank" class="px-3 py-2 rounded-xl border border-outline-variant/40 hover:bg-surface text-on-surface text-xs font-bold flex items-center gap-1 transition-all">
          <span class="material-symbols-outlined text-sm">open_in_new</span>
          <span class="hidden sm:inline">Tab Baru</span>
        </a>
        <!-- Tutup -->
        <button type="button" onclick="closeCertPreviewModal()" class="w-8 h-8 rounded-full bg-surface-container hover:bg-outline-variant/40 flex items-center justify-center text-on-surface transition-colors">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
    </div>

    <!-- CERTIFICATE PAPER (Rendered in A4 Landscape 297mm x 210mm) -->
    <div class="overflow-x-auto flex justify-start sm:justify-center py-2 w-full">
      <div id="adminCertPaper" style="width: 297mm; min-width: 297mm; max-width: 297mm; height: 210mm; min-height: 210mm; max-height: 210mm; flex-shrink: 0;" class="cert-paper p-8 flex flex-col justify-between border-[12px] border-[#0b1930] relative select-none">
        
        <!-- Lis Bingkai Ganda Emas Inner -->
        <div class="absolute inset-2 border-2 border-[#d97706]/70 pointer-events-none"></div>
        <div class="absolute inset-3 border border-[#0b1930]/20 pointer-events-none"></div>

        <!-- Ornamen Sudut -->
        <div class="cert-corner-border cert-corner-tl"></div>
        <div class="cert-corner-border cert-corner-tr"></div>
        <div class="cert-corner-border cert-corner-bl"></div>
        <div class="cert-corner-border cert-corner-br"></div>

        <!-- Latar Belakang Pattern & Watermark Logo SafeSiaga -->
        <div class="cert-watermark-bg"></div>
        <img src="../assets/logosafesiaga.png" alt="SafeSiaga Watermark" class="cert-watermark-logo" onerror="this.src='../logosafesiaga.png'">

        <!-- HEADER SERTIFIKAT -->
        <div class="relative z-10 flex flex-col items-center pt-2 px-6 text-center">
          <img src="../assets/logosafesiaga.png" alt="SafeSiaga Logo" class="h-14 object-contain mb-3" onerror="this.src='../logosafesiaga.png'">
          <h1 style="font-family: 'Cinzel', serif;" class="text-3xl tracking-[0.2em] text-[#0b1930] font-bold uppercase">Sertifikat Kelulusan</h1>
          <p style="font-family: 'Cinzel', serif;" class="text-xs text-[#b45309] tracking-[0.15em] font-semibold italic mt-0.5">CERTIFICATE OF ACHIEVEMENT</p>
          
          <div class="mt-2 text-xs text-gray-600 font-medium flex gap-6 items-center border-t border-b border-[#d97706]/30 py-1 px-4">
            <p>No. SS (ID Peserta): <span id="adminCertPaperId" class="font-mono text-[#0b1930] font-bold">SS-2026-0000</span></p>
            <span class="text-[#d97706]">•</span>
            <p>Tanggal Terbit: <span id="adminCertPaperDate" class="font-semibold text-[#0b1930]">25 September 2026</span></p>
          </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="relative z-10 text-center px-8 my-auto">
          <p class="text-xs text-gray-600 uppercase tracking-widest font-semibold">Diberikan dengan bangga kepada:</p>
          <p class="text-[10px] italic text-gray-400 mb-1">This is to certify that</p>

          <!-- Nama Penerima -->
          <h2 id="adminCertPaperName" style="font-family: 'Playfair Display', serif;" class="text-3xl font-bold text-[#0b1930] tracking-wide border-b-2 border-[#d97706]/40 pb-1 inline-block px-8 min-w-[400px]">
            NAMA LENGKAP PESERTA
          </h2>

          <p class="text-xs text-gray-700 leading-relaxed max-w-3xl mx-auto mt-4 font-medium">
            Telah menyelesaikan dan dinyatakan <strong class="text-[#1e40af] font-bold">LULUS</strong> Uji Kompetensi Pemahaman Mitigasi Bencana Alam Nasional 
            <span class="text-gray-500 italic block mt-0.5 text-[11px]">(Ciri-ciri, Faktor Risiko, Dampak, dan Protokol Kesiapsiagaan Darurat).</span>
          </p>

          <!-- Skor & Badge Predikat -->
          <div class="mt-4 flex items-center justify-center gap-3">
            <div class="bg-[#0b1930]/5 border border-[#0b1930]/20 rounded-lg px-3 py-1 flex items-center gap-2">
              <span class="text-[11px] text-gray-600 font-semibold">Nilai Evaluasi:</span>
              <span id="adminCertPaperScore" class="font-bold text-sm text-[#1e40af] font-mono">100/100</span>
            </div>
            <div class="bg-gradient-to-r from-[#d97706] to-[#b45309] text-white text-[11px] font-bold px-3 py-1 rounded-lg shadow-xs tracking-wide">
              PREDIKAT: SIAGA TANGGUH
            </div>
          </div>
        </div>

        <!-- FOOTER: 3 KOLOM TANDA TANGAN RESMI -->
        <div class="relative z-10 grid grid-cols-3 gap-4 text-center px-6 pb-4">
          
          <!-- Kolom 1: Lead Developer -->
          <div class="flex flex-col items-center justify-end">
            <div class="h-16 flex items-center justify-center">
              <img src="../assets/TTD_Yuma.png" alt="Tanda Tangan Lead Developer" class="h-14 object-contain" onerror="this.src='../TTD_Yuma.png'">
            </div>
            <div class="w-48 border-b border-gray-400 my-1"></div>
            <p class="text-[11px] font-bold text-[#0b1930] uppercase">Mochammad Yuma Eka Narendra</p>
            <p class="text-[9px] text-gray-500 font-medium">Lead Developer</p>
          </div>

          <!-- Kolom 2: UI/UX Designer -->
          <div class="flex flex-col items-center justify-end">
            <div class="h-16 flex items-center justify-center">
              <img src="../assets/TTD_Thaqif.png" alt="Tanda Tangan UI/UX Designer" class="h-14 object-contain" onerror="this.src='../TTD_Thaqif.png'">
            </div>
            <div class="w-48 border-b border-gray-400 my-1"></div>
            <p class="text-[11px] font-bold text-[#0b1930] uppercase">Thaqif Harris Ar-Rafie'</p>
            <p class="text-[9px] text-gray-500 font-medium">UI/UX Designer</p>
          </div>

          <!-- Kolom 3: Content Writer -->
          <div class="flex flex-col items-center justify-end">
            <div class="h-16 flex items-center justify-center">
              <img src="../assets/TTD_Obi.png" alt="Tanda Tangan Content Writer" class="h-14 object-contain" onerror="this.src='../TTD_Obi.png'">
            </div>
            <div class="w-48 border-b border-gray-400 my-1"></div>
            <p class="text-[11px] font-bold text-[#0b1930] uppercase">Latiful Qolbi Fansyuri</p>
            <p class="text-[9px] text-gray-500 font-medium">Content Writer</p>
          </div>

        </div>

      </div>
    </div>

  </div>
</div>

<!-- ==================== SCRIPT INTERAKTIF JAVASCRIPT ==================== -->
<script>
let currentActiveCertData = null;

function openQuestionsModalById(id, userName, score, noSS) {
  const el = document.getElementById('soal-json-' + id);
  const rawJson = el ? el.textContent : '[]';
  openQuestionsModal(rawJson, userName, score, noSS);
}

function downloadCertificateById(id) {
  const el = document.getElementById('cert-data-' + id);
  if (!el) return;
  try {
    const certData = JSON.parse(el.textContent);
    downloadCertificateDirect(certData);
  } catch (e) {
    console.error("Gagal parse data sertifikat:", e);
  }
}

function openCertPreviewById(id) {
  const el = document.getElementById('cert-data-' + id);
  if (!el) return;
  try {
    const certData = JSON.parse(el.textContent);
    openCertPreviewModal(certData);
  } catch (e) {
    console.error("Gagal parse data sertifikat:", e);
  }
}

// 1. Logika Modal Rincian Soal
function openQuestionsModal(rawJson, userName, score, noSS) {
  const modal = document.getElementById('questionsReviewModal');
  const container = document.getElementById('questionsListContainer');
  
  document.getElementById('modalParticipantName').textContent = userName;
  document.getElementById('modalParticipantSS').textContent = noSS;
  document.getElementById('modalParticipantScore').textContent = `${score}/100`;

  container.innerHTML = '';

  let questions = [];
  try {
    questions = typeof rawJson === 'string' ? JSON.parse(rawJson) : rawJson;
  } catch (e) {
    console.error("Gagal parse soal JSON:", e);
  }

  if (!questions || questions.length === 0) {
    container.innerHTML = `
      <div class="p-6 text-center text-outline">
        <span class="material-symbols-outlined text-3xl block mx-auto mb-1">help_outline</span>
        <p class="text-xs">Rincian butir soal untuk entri ini tidak tersedia atau dalam format lama.</p>
      </div>
    `;
  } else {
    const letters = ['A', 'B', 'C', 'D'];
    questions.forEach((q, idx) => {
      const userAns = q.jawaban_user !== undefined ? q.jawaban_user : null;
      const isCorrect = userAns === q.kunci;
      
      const item = document.createElement('div');
      item.className = `p-4 sm:p-5 rounded-2xl border ${isCorrect ? 'border-secondary/40 bg-secondary/5' : 'border-error/30 bg-error/5'} flex flex-col gap-2`;

      // Render Pilihan Jawaban
      let choicesHtml = '';
      if (Array.isArray(q.pilihan)) {
        choicesHtml = q.pilihan.map((p, cIdx) => {
          const isUserChoice = userAns === cIdx;
          const isKey = q.kunci === cIdx;
          let badgeStyle = 'border-outline-variant/30 bg-white text-on-surface';
          let tagBadge = '';

          if (isKey) {
            badgeStyle = 'border-secondary bg-secondary/10 text-secondary font-bold';
            tagBadge = '<span class="text-[10px] bg-secondary text-white px-2 py-0.5 rounded-full font-bold ml-auto shrink-0">Kunci Benar</span>';
          }
          if (isUserChoice && !isKey) {
            badgeStyle = 'border-error bg-error/10 text-error font-bold';
            tagBadge = '<span class="text-[10px] bg-error text-white px-2 py-0.5 rounded-full font-bold ml-auto shrink-0">Pilihan User (Salah)</span>';
          } else if (isUserChoice && isKey) {
            tagBadge = '<span class="text-[10px] bg-secondary text-white px-2 py-0.5 rounded-full font-bold ml-auto shrink-0">Pilihan User (Benar)</span>';
          }

          return `
            <div class="p-2.5 rounded-xl border text-xs flex items-center gap-2 ${badgeStyle}">
              <span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-[10px] border border-current shrink-0">
                ${letters[cIdx] || cIdx}
              </span>
              <span class="flex-1">${p.replace(/^[A-D]\.\s*/i, '')}</span>
              ${tagBadge}
            </div>
          `;
        }).join('');
      }

      item.innerHTML = `
        <div class="flex items-center justify-between gap-2 flex-wrap">
          <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full ${isCorrect ? 'bg-secondary/20 text-secondary' : 'bg-error/20 text-error'}">
            ${isCorrect ? '✓ Benar' : '✕ Salah / Kurang Tepat'} • Soal ${idx + 1}
          </span>
          <span class="text-xs text-on-surface-variant font-medium bg-surface-container px-2 py-0.5 rounded-lg">
            ${q.bencana || 'Mitigasi Bencana'} ${q.kategori ? `(${q.kategori})` : ''}
          </span>
        </div>

        <p class="text-sm font-bold text-on-surface mt-1">${q.pertanyaan}</p>

        <div class="flex flex-col gap-1.5 mt-2">
          ${choicesHtml}
        </div>

        <div class="text-xs text-on-surface-variant bg-surface-container-high/40 p-3 rounded-xl border border-outline-variant/20 mt-2">
          <strong class="text-on-surface flex items-center gap-1 mb-0.5">
            <span class="material-symbols-outlined text-sm text-primary">psychology</span>
            <span>Pembahasan Ilmiah AI:</span>
          </strong>
          ${q.penjelasan || 'Pahami tanda awal dan mitigasi mandiri untuk meminimalisasi risiko.'}
        </div>
      `;

      container.appendChild(item);
    });
  }

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.style.overflow = 'hidden';
}

function closeQuestionsModal() {
  const modal = document.getElementById('questionsReviewModal');
  if (modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  }
}

// 2. Logika Pratinjau Sertifikat di Admin
function openCertPreviewModal(certData) {
  currentActiveCertData = certData;
  const modal = document.getElementById('adminCertModal');
  if (!modal) return;

  // Render teks sertifikat
  document.getElementById('adminCertPaperName').textContent = certData.name.toUpperCase();
  document.getElementById('adminCertPaperId').textContent = certData.no_ss;
  document.getElementById('adminCertPaperDate').textContent = certData.date;
  document.getElementById('adminCertPaperScore').textContent = `${certData.score}/100`;

  // Format nama file PDF: namauser_no.ss.pdf
  const cleanName = certData.name.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
  const cleanNoSS = certData.no_ss.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
  const pdfFilename = `${cleanName}_${cleanNoSS}.pdf`;

  document.getElementById('certFilenameBadge').textContent = pdfFilename;

  // Set link Tab Baru
  const btnTab = document.getElementById('btnAdminModalOpenTab');
  if (btnTab) {
    btnTab.href = `../e-sertifikat.html?name=${encodeURIComponent(certData.name)}&score=${certData.score}&date=${encodeURIComponent(certData.date)}&id=${encodeURIComponent(certData.no_ss)}`;
  }

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.style.overflow = 'hidden';
}

function closeCertPreviewModal() {
  const modal = document.getElementById('adminCertModal');
  if (modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  }
}

// 3. Download PDF dengan format nama: namauser_no.ss.pdf
function downloadCertificateDirect(certData) {
  openCertPreviewModal(certData);
  setTimeout(() => {
    executePdfDownload(certData);
  }, 400);
}

async function executePdfDownload(certData) {
  const certElement = document.getElementById('adminCertPaper');
  if (!certElement) return;

  // Format Nama Berkas: namauser_no.ss.pdf (Sesuai Permintaan Spesifik)
  const cleanName = certData.name.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
  const cleanNoSS = certData.no_ss.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
  const pdfFilename = `${cleanName}_${cleanNoSS}.pdf`;

  const btn = document.getElementById('btnAdminModalDownloadPdf');
  const origHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">refresh</span><span>Membuat PDF...</span>';
    btn.disabled = true;
  }

  try {
    const canvas = await html2canvas(certElement, {
      scale: 2,
      useCORS: true,
      logging: false,
      backgroundColor: '#0b1930',
      scrollX: 0,
      scrollY: 0
    });

    const imgData = canvas.toDataURL('image/jpeg', 0.98);

    if (window.jspdf && window.jspdf.jsPDF) {
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF({
        orientation: 'landscape',
        unit: 'mm',
        format: 'a4'
      });
      pdf.addImage(imgData, 'JPEG', 0, 0, 297, 210);
      pdf.save(pdfFilename);
    } else if (typeof html2pdf !== 'undefined') {
      const opt = {
        margin: 0,
        filename: pdfFilename,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, scrollX: 0, scrollY: 0 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
      };
      await html2pdf().set(opt).from(certElement).save();
    } else {
      window.print();
    }
  } catch (err) {
    console.error('Error generating PDF:', err);
    window.print();
  } finally {
    if (btn) {
      btn.innerHTML = origHtml;
      btn.disabled = false;
    }
  }
}

// Event Listeners untuk Tombol di Modal Sertifikat Admin
document.addEventListener('DOMContentLoaded', () => {
  const btnDownloadPdf = document.getElementById('btnAdminModalDownloadPdf');
  if (btnDownloadPdf) {
    btnDownloadPdf.addEventListener('click', () => {
      if (currentActiveCertData) {
        executePdfDownload(currentActiveCertData);
      }
    });
  }

  const btnDownloadPng = document.getElementById('btnAdminModalDownloadPng');
  if (btnDownloadPng) {
    btnDownloadPng.addEventListener('click', () => {
      const certElement = document.getElementById('adminCertPaper');
      if (!certElement || !currentActiveCertData) return;

      const cleanName = currentActiveCertData.name.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
      const cleanNoSS = currentActiveCertData.no_ss.trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
      const pngFilename = `${cleanName}_${cleanNoSS}.png`;

      if (typeof html2canvas !== 'undefined') {
        html2canvas(certElement, { scale: 2, useCORS: true }).then(canvas => {
          const link = document.createElement('a');
          link.download = pngFilename;
          link.href = canvas.toDataURL('image/png');
          link.click();
        });
      }
    });
  }
});
</script>

<?php include 'footer.php'; ?>
