<?php
require_once 'admin/config.php';
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Uji Kesiapsiagaan Mitigasi Bencana &amp; E-Sertifikat - SafeSiaga</title>
  <!-- Favicon (SafeSiaga Shield Logo Mark) -->
  <link rel="icon" type="image/png" href="assets/favicon.png?v=2">
  <link rel="shortcut icon" href="favicon.ico?v=2" type="image/x-icon">
  <link rel="apple-touch-icon" href="assets/favicon.png?v=2">
  
  <!-- Google Fonts & Material Symbols -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  
  <!-- Puter.js SDK (Wajib untuk AI Generator & Evaluator) -->
  <script src="https://js.puter.com/v2/"></script>
  
  <!-- Canvas Confetti & PDF/Image Exporters -->
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <!-- Tailwind Config Custom Theme -->
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#0058be",
            "primary-container": "#2170e4",
            "secondary": "#006a61",
            "secondary-container": "#86f2e4",
            "tertiary": "#8d4b00",
            "surface": "#faf8ff",
            "surface-container": "#eaedff",
            "surface-container-high": "#e2e7ff",
            "surface-container-lowest": "#ffffff",
            "on-surface": "#131b2e",
            "on-surface-variant": "#424754",
            "outline-variant": "#c2c6d6",
            "error": "#ba1a1a",
            "navy": {
              "deep": "#0b1930",
              "royal": "#1e40af",
            },
            "gold": {
              DEFAULT: "#d97706",
              light: "#f59e0b",
              dark: "#b45309",
            }
          },
          fontFamily: {
            sans: ["Montserrat", "Plus Jakarta Sans", "Inter", "sans-serif"],
            serif: ["Cinzel", "serif"],
            title: ["Playfair Display", "serif"],
            cert: ["Cinzel", "serif"]
          }
        }
      }
    };
  </script>

  <style>
    .material-symbols-outlined {
      font-family: 'Material Symbols Outlined' !important;
      font-weight: normal;
      font-style: normal;
      font-size: 24px;
      line-height: 1;
      letter-spacing: normal;
      text-transform: none;
      display: inline-block;
      white-space: nowrap;
      word-wrap: normal;
      direction: ltr;
      -webkit-font-feature-settings: 'liga';
      -webkit-font-smoothing: antialiased;
    }

    /* Ukuran standar A4 Landscape untuk Sertifikat */
    .cert-container {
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
    }

    /* Watermark Pattern */
    .watermark-bg {
      position: absolute;
      inset: 0;
      opacity: 0.03;
      background-image: radial-gradient(#0b1930 1.5px, transparent 1.5px), radial-gradient(#0b1930 1.5px, #fdfbf7 1.5px);
      background-size: 60px 60px;
      background-position: 0 0, 30px 30px;
      pointer-events: none;
    }

    /* Watermark Logo Tengah */
    .watermark-logo {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      opacity: 0.04;
      width: 450px;
      pointer-events: none;
    }

    /* Ornaments Sudut Emas */
    .corner-border {
      position: absolute;
      width: 48px;
      height: 48px;
      pointer-events: none;
      z-index: 10;
    }
    .corner-tl { top: 8px; left: 8px; border-top: 2.5px solid #d97706; border-left: 2.5px solid #d97706; }
    .corner-tr { top: 8px; right: 8px; border-top: 2.5px solid #d97706; border-right: 2.5px solid #d97706; }
    .corner-bl { bottom: 8px; left: 8px; border-bottom: 2.5px solid #d97706; border-left: 2.5px solid #d97706; }
    .corner-br { bottom: 8px; right: 8px; border-bottom: 2.5px solid #d97706; border-right: 2.5px solid #d97706; }

    @media print {
      body * {
        visibility: hidden;
      }
      #certificatePaper, #certificatePaper * {
        visibility: visible;
      }
      #certificatePaper {
        position: fixed;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
        margin: 0;
        padding: 0;
        box-shadow: none;
      }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-blue-100 selection:text-blue-900">

  <!-- ==================== TOP NAVIGATION BAR ==================== -->
  <header class="sticky top-0 z-40 bg-white border-b border-slate-200 shadow-xs">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-3 group">
        <img src="assets/logosafesiaga.png" alt="SafeSiaga Logo" class="h-8 w-auto object-contain" onerror="this.src='logosafesiaga.png'">
        <div class="hidden sm:block">
          <span class="text-[11px] font-bold text-slate-500 tracking-wider uppercase block leading-none">Evaluasi Mitigasi</span>
          <span class="text-sm font-extrabold text-slate-900 tracking-tight">Kuis Kesiapsiagaan Bencana</span>
        </div>
      </a>

      <div class="flex items-center gap-3">
        <div class="hidden md:inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-medium">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>10 Soal Acak • Sertifikat Standar A4</span>
        </div>
        <a href="index.php" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors">
          <span class="material-symbols-outlined text-base">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </a>
      </div>
    </div>
  </header>

  <!-- ==================== MAIN CONTENT CONTAINER ==================== -->
  <main class="flex-1 py-10 sm:py-14 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto">

      <!-- ==================== SCREEN 1: INTRO & USER REGISTRATION ==================== -->
      <section id="quizIntroScreen" class="transition-all duration-300">
        <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm relative">

          <!-- Section Badge -->
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-800 font-semibold text-xs tracking-wide mb-5">
            <span class="material-symbols-outlined text-sm">assignment_turned_in</span>
            <span>Uji Kompetensi Kesiapsiagaan Bencana</span>
          </div>

          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3 leading-snug">
            Uji Pengetahuan Mitigasi &amp; Dapatkan <span class="text-primary">E-Sertifikat Kelulusan</span>
          </h1>

          <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-8 max-w-3xl">
            Ukur pemahaman dan kesiapsiagaan Anda dalam menghadapi potensi bencana alam di Indonesia. Lembar evaluasi ini menyajikan 10 skenario pertanyaan acak seputar pengenalan tanda dini, analisis faktor risiko, serta prosedur evakuasi darurat. Dapatkan E-Sertifikat resmi SafeSiaga dengan mencapai skor minimal 81.
          </p>

          <!-- Bento Grid Info Box -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3.5">
              <div class="w-9 h-9 rounded-lg bg-blue-100 text-primary flex items-center justify-center font-bold text-sm shrink-0">
                10
              </div>
              <div>
                <div class="text-xs text-slate-500 font-medium">Format Evaluasi</div>
                <div class="text-sm font-bold text-slate-900">10 Butir Skenario Acak</div>
              </div>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3.5">
              <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm shrink-0">
                &gt;80
              </div>
              <div>
                <div class="text-xs text-slate-500 font-medium">Standar Kelulusan</div>
                <div class="text-sm font-bold text-slate-900">Skor Minimal 81 - 100</div>
              </div>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3.5">
              <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0">
                <span class="material-symbols-outlined text-lg">workspace_premium</span>
              </div>
              <div>
                <div class="text-xs text-slate-500 font-medium">Apresiasi Resmi</div>
                <div class="text-sm font-bold text-slate-900">E-Sertifikat PDF Standar A4</div>
              </div>
            </div>
          </div>

          <!-- Form Input Nama Peserta -->
          <div class="p-6 rounded-xl bg-slate-50 border border-slate-200">
            <label for="participantName" class="block text-sm font-bold text-slate-800 mb-2 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-lg">badge</span>
              <span>Nama Lengkap Peserta (Tercetak pada Sertifikat):</span>
            </label>
            <div class="flex flex-col sm:flex-row gap-3">
              <input type="text" id="participantName" required placeholder="Contoh: Muhammad Thaqif Haris" 
                     class="flex-1 px-4 py-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-sm sm:text-base font-medium shadow-xs">
              <button type="button" id="btnStartQuiz" class="px-7 py-3 rounded-lg bg-primary hover:bg-navy-royal text-white font-bold text-sm sm:text-base transition-colors shadow-sm flex items-center justify-center gap-2 active:scale-98">
                <span>Mulai Uji Kompetensi</span>
                <span class="material-symbols-outlined text-lg">play_arrow</span>
              </button>
            </div>
            <p class="text-xs text-slate-500 mt-2">
              *Pastikan penulisan nama sudah benar dan sesuai identitas resmi Anda.
            </p>
          </div>
        </div>
      </section>

      <!-- ==================== SCREEN 2: GENERATION LOADING ==================== -->
      <section id="quizLoadingScreen" class="hidden transition-all duration-300">
        <div class="bg-white rounded-2xl p-10 sm:p-14 border border-slate-200 shadow-sm text-center flex flex-col items-center justify-center min-h-[360px]">
          <div class="w-12 h-12 rounded-full border-3 border-slate-200 border-t-primary animate-spin mb-5"></div>
          <h2 class="text-xl font-bold text-slate-900 mb-2">
            Menyiapkan Lembar Soal...
          </h2>
          <p class="text-sm text-slate-600 max-w-md mx-auto mb-5" id="loadingTipText">
            Menyusun 10 butir skenario mitigasi bencana dan opsi jawaban...
          </p>

          <div class="w-56 h-1.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="w-full h-full bg-primary animate-pulse"></div>
          </div>
        </div>
      </section>

      <!-- ==================== SCREEN 3: QUIZ ARENA ==================== -->
      <section id="quizArenaScreen" class="hidden transition-all duration-300">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm flex flex-col gap-6">
          
          <!-- Top Info Bar: Progress & Timer -->
          <div>
            <div class="flex items-center justify-between gap-4 mb-3">
              <div class="flex items-center gap-2.5">
                <span id="qBadge" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-900 text-xs font-bold uppercase tracking-wider">
                  <span class="material-symbols-outlined text-sm">shield</span>
                  <span>Gempa Bumi • Ciri Awal</span>
                </span>
                <span id="qCounter" class="text-xs font-semibold text-slate-500">Soal 1 dari 10</span>
              </div>

              <!-- Timer Tracker -->
              <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-slate-100 border border-slate-200 text-slate-700 text-xs font-mono font-bold">
                <span class="material-symbols-outlined text-base text-primary">timer</span>
                <span id="qTimer">00:00</span>
              </div>
            </div>

            <!-- Progress Bar -->
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
              <div id="qProgressBar" class="h-full bg-primary transition-all duration-300 rounded-full" style="width: 10%;"></div>
            </div>
          </div>

          <!-- Question Content -->
          <div class="py-2">
            <h2 id="qText" class="text-base sm:text-lg font-bold text-slate-900 leading-relaxed">
              Memuat pertanyaan...
            </h2>
          </div>

          <!-- Options Container -->
          <div id="qOptionsContainer" class="flex flex-col gap-3">
            <!-- Dynamic Options via JS -->
          </div>

          <!-- Question Quick Jump Dots -->
          <div class="pt-4 border-t border-slate-200 flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-1.5 flex-wrap" id="qNavDots">
              <!-- Dots 1-10 via JS -->
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5 ml-auto">
              <button type="button" id="btnPrevQuestion" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                <span>Sebelumnya</span>
              </button>
              <button type="button" id="btnNextQuestion" class="px-5 py-2 rounded-lg bg-primary hover:bg-navy-royal text-white text-xs font-bold shadow-xs transition-colors flex items-center gap-1">
                <span>Selanjutnya</span>
                <span class="material-symbols-outlined text-base">arrow_forward</span>
              </button>
              <button type="button" id="btnSubmitQuiz" class="hidden px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors flex items-center gap-1.5 active:scale-98">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>Kirim Jawaban &amp; Nilai</span>
              </button>
            </div>
          </div>

        </div>
      </section>

      <!-- ==================== SCREEN 4: RESULTS & SCOREBOARD ==================== -->
      <section id="quizResultScreen" class="hidden transition-all duration-300">
        <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm flex flex-col gap-8">
          
          <!-- Score Header Card -->
          <div class="text-center flex flex-col items-center">
            <!-- Structured Score Display -->
            <div class="w-28 h-28 rounded-2xl bg-slate-50 border-2 border-slate-200 flex flex-col items-center justify-center mb-4">
              <span id="resultScoreValue" class="text-4xl font-extrabold text-primary tracking-tight">0</span>
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Skor / 100</span>
            </div>

            <h2 id="resultStatusTitle" class="text-2xl font-bold text-slate-900 mb-1">
              Hasil Evaluasi
            </h2>
            <p id="resultStatusDesc" class="text-sm text-slate-600 max-w-lg leading-relaxed">
              Memproses kalkulasi nilai kompetensi...
            </p>
          </div>

          <!-- Unlocked Certificate Action Box (Jika Nilai > 80) -->
          <div id="resultCertCard" class="hidden p-6 sm:p-8 rounded-xl bg-emerald-50 border border-emerald-200 text-center flex flex-col items-center">
            <div class="w-11 h-11 rounded-full bg-emerald-600 text-white flex items-center justify-center mb-2.5">
              <span class="material-symbols-outlined text-xl">workspace_premium</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Selamat! Anda Dinyatakan Lulus</h3>
            <p class="text-xs sm:text-sm text-slate-600 max-w-md mb-5 leading-relaxed">
              Skor Anda memenuhi standar kualifikasi kesiapsiagaan bencana. E-Sertifikat resmi atas nama Anda siap untuk dipratinjau dan diunduh.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
              <button type="button" id="btnOpenCertModal" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-xs transition-colors flex items-center gap-2 active:scale-98">
                <span class="material-symbols-outlined text-base">workspace_premium</span>
                <span>Lihat &amp; Unduh E-Sertifikat</span>
              </button>
              <button type="button" onclick="QuizApp.resetQuiz()" class="px-4 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs sm:text-sm transition-colors">
                Coba Kuis Lagi
              </button>
            </div>
          </div>

          <!-- Remedial Box (Jika Nilai <= 80) -->
          <div id="resultRemedialCard" class="hidden p-6 rounded-xl bg-slate-50 border border-slate-200 text-center flex flex-col items-center">
            <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center mb-2">
              <span class="material-symbols-outlined text-lg">info</span>
            </div>
            <h3 class="text-base font-bold text-slate-900 mb-1">Ambang Kelulusan Belum Tercapai (&gt;80)</h3>
            <p class="text-xs sm:text-sm text-slate-600 max-w-md mb-4 leading-relaxed">
              Pelajari kembali materi mitigasi dan evaluasi kunci jawaban di bawah, kemudian ulangi uji kompetensi untuk memperoleh sertifikat.
            </p>
            <div class="flex items-center gap-3">
              <button type="button" id="btnRetryQuiz" class="px-5 py-2 rounded-lg bg-primary hover:bg-navy-royal text-white font-bold text-xs sm:text-sm shadow-xs transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-base">refresh</span>
                <span>Ulangi Uji Kompetensi</span>
              </button>
              <a href="index.php#ciri-ciri" class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs sm:text-sm transition-colors">
                Pelajari Materi Edukasi
              </a>
            </div>
          </div>

          <!-- Review Pembahasan Soal -->
          <div>
            <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined text-primary">fact_check</span>
              <span>Rincian Jawaban &amp; Pembahasan Materi</span>
            </h3>
            <div id="reviewListContainer" class="flex flex-col gap-4">
              <!-- Item pembahasan dinamis via JS -->
            </div>
          </div>

        </div>
      </section>

    </div>
  </main>

  <!-- ==================== E-CERTIFICATE MODAL POPUP ==================== -->
  <div id="certificateModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm items-center justify-center p-2 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-5xl w-full p-4 sm:p-6 shadow-xl border border-slate-200 flex flex-col gap-4 max-h-[96vh] overflow-y-auto">
      
      <!-- Modal Top Toolbar -->
      <div class="flex items-center justify-between pb-3 border-b border-slate-200 flex-wrap gap-2">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-amber-600 text-xl">workspace_premium</span>
          <span class="font-bold text-sm sm:text-base text-slate-900">Pratinjau E-Sertifikat Kelulusan</span>
        </div>

        <div class="flex items-center gap-2">
          <a id="btnOpenStandaloneCert" href="e-sertifikat.html" target="_blank" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition-colors" title="Buka e-sertifikat di tab browser baru">
            <span class="material-symbols-outlined text-sm">open_in_new</span>
            <span class="hidden sm:inline">Tab Baru</span>
          </a>
          <button type="button" id="btnDownloadPdf" class="px-4 py-2 rounded-lg bg-primary hover:bg-navy-royal text-white text-xs font-bold shadow-xs transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
            <span>Download PDF</span>
          </button>
          <button type="button" id="btnDownloadPng" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm">image</span>
            <span>Download PNG</span>
          </button>
          <button type="button" onclick="window.print()" class="hidden sm:inline-flex px-3 py-2 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-sm">print</span>
            <span>Cetak</span>
          </button>
          <button type="button" id="btnCloseCertModal" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 transition-colors" title="Tutup">
            <span class="material-symbols-outlined text-base">close</span>
          </button>
        </div>
      </div>

      <!-- CERTIFICATE PAPER (Rendered in A4 Landscape 297mm x 210mm) -->
      <div class="overflow-x-auto flex justify-start sm:justify-center py-2 w-full">
        <div id="certificatePaper" style="width: 297mm; min-width: 297mm; max-width: 297mm; height: 210mm; min-height: 210mm; max-height: 210mm; flex-shrink: 0;" class="cert-container p-8 flex flex-col justify-between border-[12px] border-navy-deep relative select-none">
          
          <!-- Lis Bingkai Ganda Emas Inner -->
          <div class="absolute inset-2 border-2 border-gold/70 pointer-events-none"></div>
          <div class="absolute inset-3 border border-navy-deep/20 pointer-events-none"></div>

          <!-- Ornamen Sudut -->
          <div class="corner-border corner-tl"></div>
          <div class="corner-border corner-tr"></div>
          <div class="corner-border corner-bl"></div>
          <div class="corner-border corner-br"></div>

          <!-- Latar Belakang Pattern & Watermark Logo SafeSiaga -->
          <div class="watermark-bg"></div>
          <img src="assets/logosafesiaga.png" alt="SafeSiaga Watermark" class="watermark-logo" onerror="this.src='logosafesiaga.png'">

          <!-- HEADER SERTIFIKAT -->
          <div class="relative z-10 flex flex-col items-center pt-2 px-6 text-center">
            <!-- Logo SafeSiaga -->
            <img src="assets/logosafesiaga.png" alt="SafeSiaga Logo" class="h-14 object-contain mb-3" onerror="this.src='logosafesiaga.png'">

            <!-- Judul Sertifikat -->
            <h1 class="font-serif text-3xl tracking-[0.2em] text-navy-deep font-bold uppercase">Sertifikat Kelulusan</h1>
            <p class="font-serif text-xs text-gold-dark tracking-[0.15em] font-semibold italic mt-0.5">CERTIFICATE OF ACHIEVEMENT</p>
            
            <!-- Identitas Peserta (No. SS) & Tanggal Terbit Sertifikat -->
            <div class="mt-2 text-xs text-gray-600 font-medium flex gap-6 items-center border-t border-b border-gold/30 py-1 px-4">
              <p>No. SS (ID Peserta): <span id="certId" class="font-mono text-navy-deep font-bold">SS-2026-00123</span></p>
              <span class="text-gold">•</span>
              <p>Tanggal Terbit: <span id="certDate" class="font-semibold text-navy-deep">25 September 2026</span></p>
            </div>
          </div>

          <!-- KONTEN UTAMA -->
          <div class="relative z-10 text-center px-8 my-auto">
            <p class="text-xs text-gray-600 uppercase tracking-widest font-semibold">Diberikan dengan bangga kepada:</p>
            <p class="text-[10px] italic text-gray-400 mb-1">This is to certify that</p>

            <!-- Nama Penerima -->
            <h2 id="certName" class="font-title text-3xl font-bold text-navy-deep tracking-wide border-b-2 border-gold/40 pb-1 inline-block px-8 min-w-[400px]">
              NAMA LENGKAP PESERTA
            </h2>

            <!-- Keterangan Kelulusan -->
            <p class="text-xs text-gray-700 leading-relaxed max-w-3xl mx-auto mt-4 font-medium">
              Telah menyelesaikan dan dinyatakan <strong class="text-navy-royal font-bold">LULUS</strong> Uji Kompetensi Pemahaman Mitigasi Bencana Alam Nasional 
              <span class="text-gray-500 italic block mt-0.5 text-[11px]">(Ciri-ciri, Faktor Risiko, Dampak, dan Protokol Kesiapsiagaan Darurat).</span>
            </p>

            <!-- Skor & Badge Predikat -->
            <div class="mt-4 flex items-center justify-center gap-3">
              <div class="bg-navy-deep/5 border border-navy-deep/20 rounded-lg px-3 py-1 flex items-center gap-2">
                <span class="text-[11px] text-gray-600 font-semibold">Nilai Evaluasi:</span>
                <span id="certScore" class="font-bold text-sm text-navy-royal font-mono">90/100</span>
              </div>
              <div class="bg-gradient-to-r from-gold to-gold-dark text-white text-[11px] font-bold px-3 py-1 rounded-lg shadow-xs tracking-wide">
                PREDIKAT: SIAGA TANGGUH
              </div>
            </div>
          </div>

          <!-- FOOTER: 3 KOLOM TANDA TANGAN -->
          <div class="relative z-10 grid grid-cols-3 gap-4 text-center px-6 pb-4">
            
            <!-- Kolom 1: Lead Developer -->
            <div class="flex flex-col items-center justify-end">
              <div class="h-16 flex items-center justify-center">
                <img src="assets/TTD_Yuma.png" alt="Tanda Tangan Lead Developer" class="h-14 object-contain" onerror="this.src='TTD_Yuma.png'">
              </div>
              <div class="w-48 border-b border-gray-400 my-1"></div>
              <p class="text-[11px] font-bold text-navy-deep uppercase">Mochammad Yuma Eka Narendra</p>
              <p class="text-[9px] text-gray-500 font-medium">Lead Developer</p>
            </div>

            <!-- Kolom 2: UI/UX Designer -->
            <div class="flex flex-col items-center justify-end">
              <div class="h-16 flex items-center justify-center">
                <img src="assets/TTD_Thaqif.png" alt="Tanda Tangan UI/UX Designer" class="h-14 object-contain" onerror="this.src='TTD_Thaqif.png'">
              </div>
              <div class="w-48 border-b border-gray-400 my-1"></div>
              <p class="text-[11px] font-bold text-navy-deep uppercase">Thaqif Harris Ar-Rafie'</p>
              <p class="text-[9px] text-gray-500 font-medium">UI/UX Designer</p>
            </div>

            <!-- Kolom 3: Content Writer -->
            <div class="flex flex-col items-center justify-end">
              <div class="h-16 flex items-center justify-center">
                <img src="assets/TTD_Obi.png" alt="Tanda Tangan Content Writer" class="h-14 object-contain" onerror="this.src='TTD_Obi.png'">
              </div>
              <div class="w-48 border-b border-gray-400 my-1"></div>
              <p class="text-[11px] font-bold text-navy-deep uppercase">Latiful Qolbi Fansyuri</p>
              <p class="text-[9px] text-gray-500 font-medium">Content Writer</p>
            </div>

          </div>

        </div>
      </div>

    </div>
  </div>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-white border-t border-outline-variant/30 py-6 text-center text-xs text-on-surface-variant">
    <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
      <div>
        &copy; <?= date('Y') ?> <strong>SafeSiaga</strong>. Edukasi Mitigasi Kebencanaan Nasional Indonesia.
      </div>
      <div class="flex items-center gap-1.5 text-xs text-gray-500">
        <span>AI Engine &amp; Cloud Platform</span>
        <a href="https://developer.puter.com" target="_blank" rel="noopener noreferrer" class="font-bold text-primary hover:underline flex items-center gap-1">
          <span>Powered by Puter</span>
          <span class="material-symbols-outlined text-xs">open_in_new</span>
        </a>
      </div>
    </div>
  </footer>

  <!-- Script Quiz Engine -->
  <script src="assets/js/quiz-puter.js"></script>

</body>
</html>
