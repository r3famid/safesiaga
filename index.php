<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$saran_status = $_SESSION['saran_status'] ?? ($_GET['status'] ?? null);
unset($_SESSION['saran_status']);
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
GROUP BY b.id
ORDER BY b.id ASC";
$bencanas = [];
if ($conn && !$conn->connect_error) {
  $res = $conn->query($sql_bencana);
  if($res) while($r = $res->fetch_assoc()) { 
      $r['fotos_ciri'] = !empty($r['foto_url']) ? [$r['foto_url']] : [];
      $bencanas[] = $r; 
  }
}

$banners = [];
if ($conn && !$conn->connect_error) {
  $res = $conn->query("SELECT id, judul, deskripsi, gambar_url, urutan FROM banner ORDER BY urutan ASC, id ASC");
  if($res) while($r = $res->fetch_assoc()) $banners[] = $r;
}
if (empty($banners)) {
  $banners = [
    [
      'id' => 1,
      'judul' => 'Sumatra Viral! Ratusan warga kehilangan rumah',
      'deskripsi' => 'Edukasi Mitigasi Bencana Nasional',
      'gambar_url' => 'uploads/1765540541_banjir bandang (buat banner) 1.jpg',
      'urutan' => 1
    ]
  ];
}

$quotes = [];
if ($conn && !$conn->connect_error) {
  $res = $conn->query("SELECT quote_text, quote_author, gambar_url FROM quotes");
  if($res) while($r = $res->fetch_assoc()) $quotes[] = $r;
}

$sejarahs = [];
if ($conn && !$conn->connect_error) {
  $res = $conn->query("SELECT * FROM sejarah ORDER BY id ASC");
  if($res) while($r = $res->fetch_assoc()) $sejarahs[] = $r;
}
if (empty($sejarahs)) {
  $sejarahs = [
    [
      'id' => 1,
      'slug' => 'aceh',
      'judul' => 'Tsunami Samudra Hindia Aceh & Nias',
      'tahun' => '2004',
      'lokasi' => 'Banda Aceh, Meulaboh, Nias & Wilayah Pesisir',
      'icon' => 'tsunami',
      'kekuatan' => 'M 9.1 - 9.3',
      'korban' => '> 220.000 Korban Jiwa',
      'tanggal' => '26 Desember 2004',
      'kronologi' => 'Pada Minggu pagi pukul 07.58 WIB, gempa berkekuatan dahsyat mengguncang dasar laut Samudra Hindia di sebelah barat Sumatra. Selang 15-20 menit kemudian, gelombang tsunami setinggi 20-30 meter menyapu daratan hingga jarak beberapa kilometer ke pedalaman.',
      'pelajaran' => '["Memicu lahirnya Undang-Undang No. 24 Tahun 2007 tentang Penanggulangan Bencana serta pembentukan BNPB.", "Pemasangan Indonesia Tsunami Early Warning System (InaTEWS) yang terkoneksi langsung dengan sensor BMKG.", "Kewajiban simulasi evakuasi mandiri bagi seluruh komunitas pesisir pantai Indonesia."]',
      'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
      'thumbnail_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80'
    ],
    [
      'id' => 2,
      'slug' => 'merapi',
      'judul' => 'Letusan Eksplosif Gunung Merapi',
      'tahun' => '2010',
      'lokasi' => 'D.I. Yogyakarta (Sleman) & Jawa Tengah',
      'icon' => 'volcano',
      'kekuatan' => 'VEI 4 (Sangat Eksplosif)',
      'korban' => '353 Korban Jiwa',
      'tanggal' => '26 Oktober - Awal November 2010',
      'kronologi' => 'Aktivitas Merapi meningkat tajam sejak awal Oktober 2010. Letusan eksplosif terbesar terjadi pada 5 November dini hari ketika luncuran awan panas guguran mencapai Kali Gendol hingga radius 15-18 km.',
      'pelajaran' => '["Pentingnya kepatuhan warga pada rekomendasi jarak aman Kawasan Rawan Bencana (KRB).", "Model komunikasi radio komunitas (Jalin Merapi) menjadi percontohan mitigasi partisipatif masyarakat dunia.", "Penataan kembali hunian tetap (Huntap) warga di luar zona bahaya langsung piroklastik."]',
      'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
      'thumbnail_url' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80'
    ],
    [
      'id' => 3,
      'slug' => 'palu',
      'judul' => 'Gempa, Likuifaksi & Tsunami Palu-Donggala',
      'tahun' => '2018',
      'lokasi' => 'Kota Palu, Kabupaten Donggala, Sigi & Parigi Moutong',
      'icon' => 'landslide',
      'kekuatan' => 'M 7.4 Dangkal (10 km)',
      'korban' => '4.340 Korban Jiwa',
      'tanggal' => '28 September 2018',
      'kronologi' => 'Gempa dangkal akibat aktivitas Sesar Palu-Koro memicu fenomena likuifaksi ekstrem, di mana tanah kehilangan kekuatan dan mengalir seperti cairan di Petobo dan Balaroa. Beberapa menit kemudian, tsunami setinggi 3-5 meter menerjang Teluk Palu.',
      'pelajaran' => '["Penetapan Zona Ruang Rawan Bencana (ZRB) yang melarang pembangunan hunian di jalur patahan aktif dan area rentan likuifaksi.", "Perlunya sensor pengukur pasang surut di perairan teluk sempit dan tertutup.", "Edukasi publik mengenai tanda fisik likuifaksi dan keselamatan struktur pondasi bangunan."]',
      'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
      'thumbnail_url' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=800&q=80'
    ],
    [
      'id' => 4,
      'slug' => 'bantul',
      'judul' => 'Gempa Tektonik Dangkal Bantul & DIY',
      'tahun' => '2006',
      'lokasi' => 'Kabupaten Bantul, D.I. Yogyakarta & Kabupaten Klaten',
      'icon' => 'earthquake',
      'kekuatan' => 'M 5.9 Dangkal (Sesar Opak)',
      'korban' => '6.234 Korban Jiwa',
      'tanggal' => '27 Mei 2006 (05.54 WIB)',
      'kronologi' => 'Guncangan gempa dangkal berdurasi 57 detik terjadi saat sebagian besar warga masih berada di dalam rumah pada pagi hari. Struktur bangunan tanpa kolom pengikat beton dan pondasi rapuh runtuh seketika.',
      'pelajaran' => '["Penerapan standar konstruksi Rumah Tahan Gempa (RTG) dengan tulangan besi dan sloof saling mengikat.", "Pentingnya kebiasaan Drop, Cover, and Hold On saat guncangan gempa pertama terjadi.", "Kekuatan modal sosial gotong royong warga mempercepat pemulihan rekonstruksi pascabencana."]',
      'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
      'thumbnail_url' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80'
    ]
  ];
}

$sejarah_fotos = [];
if ($conn && !$conn->connect_error) {
  $res = $conn->query("SELECT * FROM sejarah_foto");
  if($res) while($r = $res->fetch_assoc()) {
      $sejarah_fotos[$r['sejarah_id']][] = $r['foto_url'];
  }
}
?>
<!DOCTYPE html><html class="scroll-smooth" lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>SafeSiaga - Edukasi Mitigasi &amp; Kesiapsiagaan Bencana Indonesia</title>
<!-- Favicon (SafeSiaga Shield Logo Mark) -->
<link rel="icon" type="image/png" href="assets/favicon.png?v=2">
<link rel="shortcut icon" href="favicon.ico?v=2" type="image/x-icon">
<link rel="apple-touch-icon" href="assets/favicon.png?v=2">
<!-- Google Fonts & Material Symbols -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;family=Poppins:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Three.js Import Map for 3D Cinematic Landing Page -->
<script type="importmap">
{
  "imports": {
    "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
    "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
  }
}
</script><!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Configuration verbatim as required -->
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "surface-container-lowest": "#ffffff",
            "surface-variant": "#dae2fd",
            "on-secondary-container": "#006f66",
            "on-surface": "#131b2e",
            "primary-fixed": "#d8e2ff",
            "on-surface-variant": "#424754",
            "secondary": "#006a61",
            "tertiary-fixed": "#ffdcc3",
            "primary-container": "#2170e4",
            "on-primary-container": "#fefcff",
            "on-tertiary-fixed": "#2f1500",
            "tertiary": "#8d4b00",
            "surface-container": "#eaedff",
            "on-primary-fixed": "#001a42",
            "on-primary-fixed-variant": "#004395",
            "surface": "#faf8ff",
            "tertiary-fixed-dim": "#ffb77d",
            "on-primary": "#ffffff",
            "on-background": "#131b2e",
            "surface-container-low": "#f2f3ff",
            "on-tertiary": "#ffffff",
            "inverse-primary": "#adc6ff",
            "on-error": "#ffffff",
            "surface-dim": "#d2d9f4",
            "surface-bright": "#faf8ff",
            "on-secondary": "#ffffff",
            "background": "#faf8ff",
            "surface-container-highest": "#dae2fd",
            "secondary-container": "#86f2e4",
            "secondary-fixed-dim": "#6bd8cb",
            "outline-variant": "#c2c6d6",
            "on-tertiary-fixed-variant": "#6e3900",
            "inverse-surface": "#283044",
            "on-secondary-fixed-variant": "#005049",
            "on-tertiary-container": "#fffbff",
            "on-error-container": "#93000a",
            "primary-fixed-dim": "#adc6ff",
            "inverse-on-surface": "#eef0ff",
            "surface-tint": "#005ac2",
            "primary": "#0058be",
            "error": "#ba1a1a",
            "tertiary-container": "#b15f00",
            "surface-container-high": "#e2e7ff",
            "on-secondary-fixed": "#00201d",
            "error-container": "#ffdad6",
            "secondary-fixed": "#89f5e7",
            "outline": "#727785"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-xs": "0.25rem",
            "space-lg": "1.5rem",
            "gutter": "1.5rem",
            "space-md": "1rem",
            "margin-desktop": "4rem",
            "space-xl": "2.5rem",
            "margin": "1.5rem",
            "gutter-desktop": "2rem",
            "space-sm": "0.5rem"
          },
          "fontFamily": {
            "poppins": ["Poppins", "sans-serif"],
            "display-hero": ["Plus Jakarta Sans"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "label-badge": ["Plus Jakarta Sans"],
            "body-lg": ["Inter"],
            "label-btn": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "headline-sm": ["Plus Jakarta Sans"],
            "label-stat": ["Plus Jakarta Sans"],
            "body-md": ["Inter"],
            "body-sm": ["Inter"],
            "headline-md": ["Plus Jakarta Sans"],
            "display-hero-mobile": ["Plus Jakarta Sans"]
          },
          "fontSize": {
            "display-hero": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.03em", "fontWeight": "800" }],
            "headline-lg-mobile": ["28px", { "lineHeight": "34px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "label-badge": ["12px", { "lineHeight": "16px", "letterSpacing": "0.08em", "fontWeight": "700" }],
            "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
            "label-btn": ["15px", { "lineHeight": "20px", "fontWeight": "600" }],
            "headline-lg": ["38px", { "lineHeight": "46px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }],
            "label-stat": ["32px", { "lineHeight": "36px", "fontWeight": "800" }],
            "body-md": ["15px", { "lineHeight": "24px", "fontWeight": "400" }],
            "body-sm": ["13px", { "lineHeight": "20px", "fontWeight": "400" }],
            "headline-md": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
            "display-hero-mobile": ["36px", { "lineHeight": "42px", "letterSpacing": "-0.02em", "fontWeight": "800" }]
          }
        },
      },
    }
  </script>
  <!-- Leaflet.js CSS for Interactive Disaster Map -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  <style>
    /* Leaflet Custom Dark Mode Popup & Pulsing Markers */
    .leaflet-popup-content-wrapper {
      background: #0f172a !important;
      color: #f8fafc !important;
      border: 1px solid rgba(255, 255, 255, 0.2) !important;
      border-radius: 1rem !important;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
      padding: 0 !important;
    }
    .leaflet-popup-content {
      margin: 14px 18px !important;
      line-height: 1.5 !important;
    }
    .leaflet-popup-tip {
      background: #0f172a !important;
      border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    .leaflet-container {
      font-family: 'Inter', sans-serif !important;
      background-color: #020617 !important;
    }
    .font-poppins {
      font-family: 'Poppins', sans-serif !important;
    }
    @keyframes pulse-ring {
      0% { transform: scale(0.5); opacity: 0.95; }
      100% { transform: scale(2.8); opacity: 0; }
    }
    .pulsing-ring {
      position: absolute;
      top: -10px;
      left: -10px;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background-color: rgba(244, 63, 94, 0.45);
      animation: pulse-ring 1.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
      pointer-events: none;
    }
    .pulsing-ring-secondary {
      position: absolute;
      top: -18px;
      left: -18px;
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background-color: rgba(244, 63, 94, 0.25);
      animation: pulse-ring 2.4s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
      animation-delay: 0.6s;
      pointer-events: none;
    }
    .pulsing-ring-volcano {
      position: absolute;
      top: -10px;
      left: -10px;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background-color: rgba(239, 68, 68, 0.55);
      animation: pulse-ring 1.6s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
      pointer-events: none;
    @keyframes loaderFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
    }
    @keyframes shimmer {
      100% { transform: translateX(100%); }
    }
  </style>
</head>
<body class="bg-background text-on-surface font-body-md text-body-md antialiased selection:bg-primary-fixed selection:text-primary overflow-hidden">

<!-- ==================== CINEMATIC BRAND INITIAL SPLASH / LOADING SCREEN ==================== -->
<div id="safesiaga-initial-loader" class="fixed inset-0 z-[999999] w-full min-h-[100dvh] flex flex-col justify-between items-center bg-[#070b14] select-none transition-all duration-1000 ease-out overflow-hidden" style="padding-top: max(1.5rem, env(safe-area-inset-top)); padding-bottom: max(1.5rem, env(safe-area-inset-bottom));">
  <!-- Ambient Atmospheric Deep Glows (No Grids) -->
  <div class="pointer-events-none absolute -top-40 -left-40 w-96 h-96 rounded-full bg-orange-600/15 blur-[120px]"></div>
  <div class="pointer-events-none absolute -bottom-40 -right-40 w-96 h-96 rounded-full bg-blue-600/15 blur-[120px]"></div>
  <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-[radial-gradient(circle,_rgba(234,88,12,0.20)_0%,_rgba(14,165,233,0.06)_50%,_transparent_70%)] blur-2xl"></div>

  <!-- Top Relative Spacer / Safe Area Anchor -->
  <div class="relative w-full h-2 sm:h-6 pointer-events-none"></div>

  <!-- Central Relative Content: Borderless Large Logo & Minimalist Percentage -->
  <div class="relative z-10 flex flex-col items-center justify-center my-auto w-full max-w-sm sm:max-w-md px-4 text-center">
    <!-- Fluid Responsive Floating Logo SafeSiaga (Borderless) -->
    <div class="relative mb-3 sm:mb-5 flex justify-center w-full group">
      <!-- Soft Breathing Aura -->
      <div class="absolute inset-0 max-w-[260px] sm:max-w-[340px] mx-auto rounded-full bg-gradient-to-r from-orange-500/20 via-amber-500/15 to-blue-500/20 blur-2xl animate-pulse"></div>
      
      <img src="assets/logosafesiaga_white.png" alt="SafeSiaga" class="relative w-[72vw] max-w-[270px] sm:max-w-[340px] md:max-w-[420px] h-auto object-contain drop-shadow-[0_12px_40px_rgba(249,115,22,0.35)] animate-[loaderFloat_4s_ease-in-out_infinite]" onerror="this.src='assets/logosafesiaga.png'">
    </div>

    <!-- Tagline Tipografis (Fluid Tracking & Wrapping) -->
    <p class="text-[10.5px] sm:text-xs md:text-sm font-medium tracking-[0.14em] sm:tracking-[0.2em] text-slate-300 uppercase font-poppins mt-2 mb-6 sm:mb-8 drop-shadow-md leading-relaxed px-2 max-w-[90vw]">
      Edukasi &amp; Mitigasi Bencana Indonesia
    </p>

    <!-- Loading: Hanya Persen (Font Poppins Warna Putih) -->
    <div class="relative flex items-baseline justify-center">
      <span id="initial-loader-pct" class="text-5xl sm:text-6xl md:text-7xl font-bold font-poppins tracking-tight text-white drop-shadow-[0_2px_16px_rgba(255,255,255,0.3)]">0%</span>
    </div>
  </div>

  <!-- Bottom National Motto (In Relative Flow, Guaranteed Never Collides) -->
  <div class="relative z-10 w-full text-center mt-auto pt-4 pointer-events-none">
    <p class="text-[10px] sm:text-xs text-slate-500 tracking-[0.16em] sm:tracking-[0.22em] uppercase font-poppins px-3 leading-normal">
      Bersama Tanggap • Tangguh • Siaga Bencana
    </p>
  </div>
</div>

<script>
(function() {
  const loader = document.getElementById('safesiaga-initial-loader');
  if (!loader) return;
  function dismissInitialBrandLoader() {
    if (loader.dataset.dismissed) return;
    loader.dataset.dismissed = 'true';
    loader.style.pointerEvents = 'none';
    loader.style.opacity = '0';
    loader.style.transform = 'scale(1.03)';
    setTimeout(function() { loader.style.display = 'none'; }, 700);
  }
  window.dismissInitialBrandLoader = dismissInitialBrandLoader;
  // Tap anywhere on initial screen to dismiss immediately without waiting
  loader.addEventListener('click', dismissInitialBrandLoader);
  loader.addEventListener('touchstart', dismissInitialBrandLoader, { passive: true });
  // Fast failsafe timeout: dismiss after 2.0s even on slow network
  setTimeout(dismissInitialBrandLoader, 2000);
})();
</script>

<!-- ==================== 3D INTERACTIVE SPLASH SCREEN / LANDING PAGE ==================== -->
<div id="safesiaga-splash-screen" class="fixed inset-0 w-full h-full z-[99999] overflow-hidden bg-[#090d16] transition-opacity duration-1000 ease-out select-none">
  <!-- 3D WebGL Canvas -->
  <canvas id="safesiaga-splash-canvas" class="absolute inset-0 w-full h-full block touch-none"></canvas>

  <!-- Cinema-Grade Atmospheric Vignette (Clear center so the volcano mountain shines) -->
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_center,_transparent_45%,_rgba(4,8,16,0.65)_100%)]"></div>
  <div class="pointer-events-none absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent"></div>
  <div class="pointer-events-none absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-slate-950/80 via-slate-950/30 to-transparent"></div>

  <!-- TOP BAR: Architectural Brand & Action HUD -->
  <header class="absolute top-0 inset-x-0 z-[1000000] flex items-center justify-between px-3.5 sm:px-10 py-3 sm:py-5 pointer-events-auto" style="padding-top: max(0.75rem, env(safe-area-inset-top));">
    <!-- Brand Logo SafeSiaga -->
    <div class="flex items-center">
      <a href="#home" class="flex items-center transition-opacity hover:opacity-90">
        <img src="assets/logosafesiaga_white.png" alt="SafeSiaga Logo" class="h-7 sm:h-10 md:h-12 w-auto object-contain drop-shadow-md" onerror="this.src='assets/logosafesiaga.png'">
      </a>
    </div>

    <!-- Actions: Ambient Audio Toggle & Quick Skip -->
    <div class="flex items-center gap-2 sm:gap-3">
      <!-- Ambient Audio Toggle Button -->
      <!-- Volcanic Eruption Controller Button (Every 1 Minute & Manual Trigger) -->
      <button id="btn-eruption-trigger" type="button" onclick="window.triggerVolcanicEruption && window.triggerVolcanicEruption(event)" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;" class="relative z-[1000001] pointer-events-auto cursor-pointer group flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-full border border-orange-500/40 bg-slate-950/80 hover:bg-orange-600 hover:text-white text-orange-200 text-[10.5px] sm:text-xs font-semibold tracking-wide transition-all duration-300 backdrop-blur-md shadow-lg whitespace-nowrap select-none active:scale-95" title="Simulasi Erupsi Kawah Gunung Api (Otomatis Setiap 1 Menit - Klik untuk Picu Sekarang)">
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
        </span>
        <span id="eruption-timer-text" class="pointer-events-none">Erupsi: 00:59</span>
      </button>

      <button id="btn-splash-audio" type="button" onclick="window.toggleSplashAudio && window.toggleSplashAudio(event)" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;" class="relative z-[1000001] pointer-events-auto cursor-pointer group flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-full border border-white/20 bg-slate-950/80 hover:bg-white hover:text-slate-950 text-slate-200 text-[10.5px] sm:text-xs font-semibold tracking-wide transition-all duration-300 backdrop-blur-md shadow-lg whitespace-nowrap select-none active:scale-95" title="Aktifkan Suara Alam (Ombak Laut, Angin Gunung & Gemuruh Kawah)" aria-label="Suara Alam Vulkanik">
        <span id="splash-audio-icon" class="pointer-events-none material-symbols-outlined text-xs sm:text-sm transition-transform group-hover:scale-110">volume_off</span>
        <span id="splash-audio-text" class="pointer-events-none hidden sm:inline">Audio: Nonaktif</span>
        <span id="splash-audio-badge" class="pointer-events-none sm:hidden text-[10px]">Audio</span>
      </button>

      <button id="btn-quick-skip" type="button" onclick="window.startSafeSiagaDashboard && window.startSafeSiagaDashboard(event)" class="relative z-[1000001] pointer-events-auto group flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full border border-white/20 bg-slate-950/60 hover:bg-white hover:text-slate-950 text-slate-200 text-[10.5px] sm:text-xs font-semibold tracking-wide transition-all duration-300 backdrop-blur-md cursor-pointer shadow-lg whitespace-nowrap active:scale-95">
        <span class="pointer-events-none">Masuk ke Dashboard</span>
        <span class="pointer-events-none material-symbols-outlined text-xs sm:text-sm group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
      </button>
    </div>
  </header>

  <!-- SafeSiaga Sesi 1: Standalone Instant Ambient Audio Controller -->
  <script>
  (function() {
    let audioCtx = null;
    let masterGain = null;
    let oceanGain = null;
    let windGain = null;
    let rumbleGain = null;
    let lavaGain = null;
    let isAudioPlaying = false;
    let audioBuffers = {};
    let audioSources = {};
    let lastBubbleTime = 0;
    let currentScrollProgress = 0.0;

    async function fetchAndDecodeAudio(url) {
      try {
        const res = await fetch(url);
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const arrayBuffer = await res.arrayBuffer();
        return await audioCtx.decodeAudioData(arrayBuffer);
      } catch (err) {
        console.warn('[SafeSiaga Audio] Error loading audio track:', url, err);
        return null;
      }
    }

    function setAudioUIState(active) {
      const btn = document.getElementById('btn-splash-audio');
      const icon = document.getElementById('splash-audio-icon');
      const text = document.getElementById('splash-audio-text');
      const badge = document.getElementById('splash-audio-badge');
      if (!btn) return;

      if (active) {
        btn.classList.add('border-orange-500/80', 'bg-orange-950/70', 'text-orange-300', 'shadow-[0_0_15px_rgba(249,115,22,0.4)]');
        btn.classList.remove('border-white/20', 'bg-slate-950/80', 'text-slate-200');
        if (icon) {
          icon.textContent = 'volume_up';
          icon.classList.add('animate-pulse');
        }
        if (text) text.textContent = 'Audio: Aktif';
        if (badge) badge.textContent = 'Aktif';
        btn.setAttribute('title', 'Audio Aktif (Klik untuk Mematikan Suara)');
      } else {
        btn.classList.remove('border-orange-500/80', 'bg-orange-950/70', 'text-orange-300', 'shadow-[0_0_15px_rgba(249,115,22,0.4)]');
        btn.classList.add('border-white/20', 'bg-slate-950/80', 'text-slate-200');
        if (icon) {
          icon.textContent = 'volume_off';
          icon.classList.remove('animate-pulse');
        }
        if (text) text.textContent = 'Audio: Nonaktif';
        if (badge) badge.textContent = 'Audio';
        btn.setAttribute('title', 'Aktifkan Suara Alam (Ombak Laut, Angin Gunung & Gemuruh Kawah)');
      }
    }

    function initVolcanicAudio() {
      const AudioContextClass = window.AudioContext || window.webkitAudioContext;
      if (!AudioContextClass) return;

      if (!audioCtx) {
        audioCtx = new AudioContextClass();
      }
      if (audioCtx.state === 'suspended') {
        audioCtx.resume();
      }

      if (!masterGain) {
        masterGain = audioCtx.createGain();
        masterGain.gain.setValueAtTime(0.75, audioCtx.currentTime);
        masterGain.connect(audioCtx.destination);

        oceanGain = audioCtx.createGain();
        oceanGain.gain.setValueAtTime(0.65, audioCtx.currentTime);
        oceanGain.connect(masterGain);

        windGain = audioCtx.createGain();
        windGain.gain.setValueAtTime(0.25, audioCtx.currentTime);
        windGain.connect(masterGain);

        rumbleGain = audioCtx.createGain();
        rumbleGain.gain.setValueAtTime(0.02, audioCtx.currentTime);
        rumbleGain.connect(masterGain);

        lavaGain = audioCtx.createGain();
        lavaGain.gain.setValueAtTime(0.00, audioCtx.currentTime);
        lavaGain.connect(masterGain);

        const tracks = [
          { key: 'ocean', url: 'volcano/audio_ocean.m4a', gain: oceanGain },
          { key: 'wind', url: 'volcano/audio_wind.m4a', gain: windGain },
          { key: 'rumble', url: 'volcano/audio_rumble.m4a', gain: rumbleGain },
          { key: 'lava', url: 'volcano/audio_lava.m4a', gain: lavaGain }
        ];

        tracks.forEach(t => {
          fetchAndDecodeAudio(t.url).then(buffer => {
            if (!buffer || !audioCtx) return;
            audioBuffers[t.key] = buffer;
            const src = audioCtx.createBufferSource();
            src.buffer = buffer;
            src.loop = true;
            src.connect(t.gain);
            src.start(0);
            audioSources[t.key] = src;
          });
        });
      }

      isAudioPlaying = true;
      setAudioUIState(true);
      updateSplashAudioMix(currentScrollProgress);
    }

    function triggerMagmaBubble(progress) {
      if (!audioCtx || !isAudioPlaying || audioCtx.state !== 'running' || !masterGain) return;
      const now = audioCtx.currentTime;
      const osc = audioCtx.createOscillator();
      const bGain = audioCtx.createGain();
      const bFilter = audioCtx.createBiquadFilter();

      const startFreq = 140 + Math.random() * 120;
      const endFreq = 45 + Math.random() * 30;
      const duration = 0.09 + Math.random() * 0.12;

      osc.type = Math.random() > 0.45 ? 'sine' : 'triangle';
      osc.frequency.setValueAtTime(startFreq, now);
      osc.frequency.exponentialRampToValueAtTime(Math.max(25, endFreq), now + duration);

      bFilter.type = 'bandpass';
      bFilter.frequency.setValueAtTime(startFreq * 1.1, now);
      bFilter.Q.setValueAtTime(2.4, now);

      const craterFactor = Math.min(1.0, Math.max(0.2, (progress - 0.85) / 0.15));
      const peakVol = (0.08 + Math.random() * 0.12) * craterFactor;

      bGain.gain.setValueAtTime(0.0001, now);
      bGain.gain.exponentialRampToValueAtTime(peakVol, now + 0.015);
      bGain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

      osc.connect(bFilter);
      bFilter.connect(bGain);
      bGain.connect(masterGain);

      osc.start(now);
      osc.stop(now + duration + 0.04);
    }

    function updateSplashAudioMix(p) {
      currentScrollProgress = p;
      if (!audioCtx || !isAudioPlaying || audioCtx.state !== 'running') return;
      const now = audioCtx.currentTime;
      p = Math.max(0, Math.min(1, p));

      // 1. Ombak Laut
      const oceanVol = Math.max(0, 0.72 * (1.0 - (p / 0.32)));
      if (oceanGain) oceanGain.gain.setTargetAtTime(oceanVol, now, 0.12);

      // 2. Angin Gunung
      let windVol = 0.22;
      if (p < 0.60) {
        windVol = 0.22 + (p / 0.60) * 0.53;
      } else {
        windVol = 0.75 - ((p - 0.60) / 0.40) * 0.25;
      }
      if (windGain) windGain.gain.setTargetAtTime(windVol, now, 0.12);

      // 3. Gemuruh Seismik
      const rumbleVol = Math.min(0.72, 0.02 + Math.pow(p, 1.8) * 0.70);
      if (rumbleGain) rumbleGain.gain.setTargetAtTime(rumbleVol, now, 0.12);

      // 4. Didih Lava
      let lavaVol = 0.0;
      if (p > 0.68) {
        lavaVol = Math.pow((p - 0.68) / 0.32, 1.3) * 0.85;
      }
      if (lavaGain) lavaGain.gain.setTargetAtTime(lavaVol, now, 0.12);

      // 5. Gelembung Magma Kawah
      if (p >= 0.86) {
        const timeNow = performance.now();
        if (timeNow - lastBubbleTime > (1000 + Math.random() * 1800)) {
          triggerMagmaBubble(p);
          lastBubbleTime = timeNow;
        }
      }
    }

    let lastToggleTimestamp = 0;
    // -------------------------------------------------------------
    // Suara Erupsi Vulkanik Autentik (Rekaman Asli + Web Audio Sub-Bass)
    // Berdasarkan dinamika erupsi Fuego (BBC Earth Science)
    // -------------------------------------------------------------
    const sfxVolcanoExplosion = new Audio('volcano/sfx_epic_explosion.mp3');
    sfxVolcanoExplosion.preload = 'auto';
    sfxVolcanoExplosion.volume = 0.95;

    const sfxVolcanoAshBurst = new Audio('volcano/sfx_volcano_ash_burst.mp3');
    sfxVolcanoAshBurst.preload = 'auto';
    sfxVolcanoAshBurst.volume = 0.90;

    const sfxVolcanoRoar = new Audio('volcano/sfx_volcano_eruption.mp3');
    sfxVolcanoRoar.preload = 'auto';
    sfxVolcanoRoar.volume = 0.85;

    const sfxVolcanoRumble = new Audio('volcano/sfx_underground_rumble.mp3');
    sfxVolcanoRumble.preload = 'auto';
    sfxVolcanoRumble.volume = 0.90;

    window.playVolcanicEruptionSound = function() {
      // Putar sampel rekaman audio letusan asli
      try {
        sfxVolcanoExplosion.currentTime = 0;
        sfxVolcanoExplosion.play().catch(e => console.warn('Audio play prevented:', e));

        setTimeout(() => {
          try {
            sfxVolcanoAshBurst.currentTime = 0;
            sfxVolcanoAshBurst.play().catch(() => {});
          } catch(e) {}
        }, 350);

        setTimeout(() => {
          try {
            sfxVolcanoRoar.currentTime = 0;
            sfxVolcanoRoar.play().catch(() => {});
          } catch(e) {}
        }, 750);

        try {
          sfxVolcanoRumble.currentTime = 0;
          sfxVolcanoRumble.play().catch(() => {});
        } catch(e) {}
      } catch (err) {
        console.warn('Real volcanic audio error:', err);
      }
      const AudioContextClass = window.AudioContext || window.webkitAudioContext;
      if (!AudioContextClass) return;

      if (!audioCtx) {
        audioCtx = new AudioContextClass();
      }
      if (audioCtx.state === 'suspended') {
        audioCtx.resume();
      }

      if (!masterGain) {
        masterGain = audioCtx.createGain();
        masterGain.gain.setValueAtTime(0.75, audioCtx.currentTime);
        masterGain.connect(audioCtx.destination);
      }

      const now = audioCtx.currentTime;

      // 1. Ledakan Gelombang Kejut Awal (Detonating Shockwave Boom - Sub-Bass Punch)
      const boomOsc = audioCtx.createOscillator();
      const boomGain = audioCtx.createGain();
      boomOsc.type = 'triangle';
      boomOsc.frequency.setValueAtTime(145, now);
      boomOsc.frequency.exponentialRampToValueAtTime(26, now + 1.4);

      boomGain.gain.setValueAtTime(0.001, now);
      boomGain.gain.exponentialRampToValueAtTime(0.95, now + 0.035);
      boomGain.gain.exponentialRampToValueAtTime(0.001, now + 2.5);

      boomOsc.connect(boomGain);
      boomGain.connect(masterGain);
      boomOsc.start(now);
      boomOsc.stop(now + 2.6);

      // 2. Deru Kolom Gas & Abu Bertekanan Tinggi (High-Pressure Jet Blast Roar)
      const bufferSize = Math.floor(audioCtx.sampleRate * 6.5);
      const noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
      const output = noiseBuffer.getChannelData(0);
      for (let i = 0; i < bufferSize; i++) {
        output[i] = (Math.random() * 2 - 1) * 0.85;
      }
      const noiseSource = audioCtx.createBufferSource();
      noiseSource.buffer = noiseBuffer;

      const filter = audioCtx.createBiquadFilter();
      filter.type = 'lowpass';
      filter.frequency.setValueAtTime(850, now);
      filter.frequency.exponentialRampToValueAtTime(160, now + 5.0);
      filter.Q.setValueAtTime(3.2, now);

      const noiseGain = audioCtx.createGain();
      noiseGain.gain.setValueAtTime(0.001, now);
      noiseGain.gain.exponentialRampToValueAtTime(0.75, now + 0.12);
      noiseGain.gain.exponentialRampToValueAtTime(0.30, now + 2.5);
      noiseGain.gain.exponentialRampToValueAtTime(0.001, now + 6.2);

      noiseSource.connect(filter);
      filter.connect(noiseGain);
      noiseGain.connect(masterGain);
      noiseSource.start(now);

      // 3. Gemuruh Seismik Subterranean Surge
      if (rumbleGain) {
        rumbleGain.gain.cancelScheduledValues(now);
        rumbleGain.gain.setValueAtTime(0.85, now);
        rumbleGain.gain.exponentialRampToValueAtTime(0.18, now + 7.5);
      }

      // 4. Gemeretak Lontaran Bom Lava Piroklastik (Crackle & Clatter)
      for (let k = 0; k < 14; k++) {
        const popDelay = 0.35 + Math.random() * 3.8;
        setTimeout(() => {
          if (typeof triggerMagmaBubble === 'function') {
            triggerMagmaBubble(1.0);
          }
        }, popDelay * 1000);
      }
    };

    // Unlock AudioContext pada interaksi pertama pengguna
    function unlockAudioOnFirstInteraction() {
      const AudioContextClass = window.AudioContext || window.webkitAudioContext;
      if (AudioContextClass && !audioCtx) {
        audioCtx = new AudioContextClass();
        if (audioCtx.state === 'suspended') audioCtx.resume();
      }
      window.removeEventListener('click', unlockAudioOnFirstInteraction);
      window.removeEventListener('touchstart', unlockAudioOnFirstInteraction);
      window.removeEventListener('keydown', unlockAudioOnFirstInteraction);
    }
    window.addEventListener('click', unlockAudioOnFirstInteraction, { once: true });
    window.addEventListener('touchstart', unlockAudioOnFirstInteraction, { once: true });
    window.addEventListener('keydown', unlockAudioOnFirstInteraction, { once: true });

    window.toggleSplashAudio = function(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      const now = performance.now();
      if (now - lastToggleTimestamp < 350) {
        return; // Ignore duplicate calls / bounce events
      }
      lastToggleTimestamp = now;

      if (!audioCtx || !isAudioPlaying) {
        initVolcanicAudio();
      } else if (audioCtx.state === 'running') {
        audioCtx.suspend();
        isAudioPlaying = false;
        setAudioUIState(false);
      } else if (audioCtx.state === 'suspended') {
        audioCtx.resume();
        isAudioPlaying = true;
        setAudioUIState(true);
        updateSplashAudioMix(currentScrollProgress);
      }
    };

    window.updateSplashAudioMix = updateSplashAudioMix;

    window.splashAudioFadeOut = function() {
      if (audioCtx && masterGain && audioCtx.state === 'running') {
        masterGain.gain.setTargetAtTime(0.001, audioCtx.currentTime, 0.25);
        setTimeout(() => {
          if (audioCtx && audioCtx.state === 'running') {
            audioCtx.suspend();
          }
        }, 800);
      }
    };

    window.splashAudioResume = function() {
      if (audioCtx && isAudioPlaying) {
        if (masterGain) masterGain.gain.setValueAtTime(0.75, audioCtx.currentTime);
        if (audioCtx.state === 'suspended') audioCtx.resume();
        updateSplashAudioMix(0.0);
      }
    };

    window.startSafeSiagaDashboard = function(e) {
      if (e && typeof e.preventDefault === 'function') e.preventDefault();
      if (window.safeSiagaExplorationInstance && typeof window.safeSiagaExplorationInstance.startDashboardTransition === 'function') {
        window.safeSiagaExplorationInstance.startDashboardTransition();
      } else {
        const splash = document.getElementById('safesiaga-splash-screen');
        if (splash) {
          splash.style.transition = 'opacity 0.7s ease-out';
          splash.style.opacity = '0';
          setTimeout(() => { splash.style.display = 'none'; }, 700);
        }
        document.body.classList.remove('overflow-hidden');
        window.scrollTo({ top: 0, behavior: 'instant' });
      }
    };

    function attachListeners() {
      const btn = document.getElementById('btn-splash-audio');
      if (!btn) return;
      // Fast touch response on mobile devices
      btn.addEventListener('touchend', function(ev) {
        ev.preventDefault();
        window.toggleSplashAudio(ev);
      }, { passive: false });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', attachListeners);
    } else {
      attachListeners();
    }
  })();
  </script>

  <!-- LEFT ELEVATION RAIL: Sleek Typographic Scrubber with High-Contrast Glass Backdrop -->
  <aside id="volcano-journey-tracker" class="hidden lg:flex absolute left-8 xl:left-12 top-1/2 -translate-y-1/2 flex-col z-30 pointer-events-auto transition-all duration-500 opacity-0 -translate-x-4 bg-slate-950/80 backdrop-blur-md border border-white/10 rounded-2xl p-4 shadow-2xl w-64">
    <!-- Section Label & Session Indicator -->
    <div class="flex items-center justify-between border-b border-white/10 pb-2.5 mb-3">
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
        <span class="text-[11px] font-poppins tracking-wider text-orange-400 uppercase font-bold">Sesi 1: Eksterior</span>
      </div>
      <span class="text-[10px] font-poppins text-slate-300 font-medium px-2 py-0.5 rounded-full bg-white/5 border border-white/10">0 - 2.968 m</span>
    </div>

    <!-- Minimalist Hairline Elevation Track -->
    <div class="relative flex flex-col gap-1.5 pl-3.5 border-l border-white/15">
      <button type="button" data-step="0" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-white ring-4 ring-white/20 transition-all"></span>
        <span class="step-label font-poppins text-white font-semibold transition-colors">01 Overview</span>
        <span class="font-poppins text-[10px] text-slate-300">0 mdpl</span>
      </button>
      <button type="button" data-step="1" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">02 Kaki Gunung</span>
        <span class="font-poppins text-[10px] text-slate-500">450 mdpl</span>
      </button>
      <button type="button" data-step="2" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">03 Lereng Bawah</span>
        <span class="font-poppins text-[10px] text-slate-500">980 mdpl</span>
      </button>
      <button type="button" data-step="3" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">04 Lereng Tengah</span>
        <span class="font-poppins text-[10px] text-slate-500">1.520 mdpl</span>
      </button>
      <button type="button" data-step="4" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">05 Lereng Atas</span>
        <span class="font-poppins text-[10px] text-slate-500">2.100 mdpl</span>
      </button>
      <button type="button" data-step="5" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">06 Puncak Gunung</span>
        <span class="font-poppins text-[10px] text-slate-500">2.911 mdpl</span>
      </button>
      <button type="button" data-step="6" class="journey-step-btn group relative flex items-center justify-between py-1 text-left text-xs transition-colors cursor-pointer">
        <span class="absolute -left-[19px] top-1/2 -translate-y-1/2 step-dot w-2 h-2 rounded-full bg-slate-600 transition-all"></span>
        <span class="step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors">07 Kawah Aktif</span>
        <span class="font-poppins text-[10px] text-slate-500">2.968 mdpl</span>
      </button>
    </div>

    <!-- Tautan Langsung ke Sesi 2: Interior Gunung -->
    <div class="mt-3.5 pt-3 border-t border-white/10">
      <a href="eksplorasi-gunung.php" class="group flex items-center justify-between px-3 py-2 rounded-xl bg-gradient-to-r from-orange-600/90 to-amber-600/90 hover:from-orange-500 hover:to-amber-500 text-white text-xs font-semibold shadow-lg transition-all duration-200 cursor-pointer text-decoration-none">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-sm text-amber-200 group-hover:rotate-45 transition-transform">layers</span>
          <span>Sesi 2: Interior 3D</span>
        </div>
        <span class="material-symbols-outlined text-xs group-hover:translate-x-1 transition-transform">arrow_forward</span>
      </a>
    </div>
  </aside>

  <!-- BOTTOM SECTION: Relative Flow on Mobile, Editorial Position on Desktop -->
  <div class="absolute inset-x-4 bottom-4 sm:inset-x-0 sm:bottom-0 sm:contents z-30 pointer-events-none flex flex-col items-center sm:block" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
    <!-- Title & Narrative Block -->
    <div id="splash-top-brand" class="pointer-events-auto w-full max-w-sm sm:max-w-md md:max-w-lg transition-all duration-700 sm:absolute sm:bottom-8 sm:left-8 md:left-12 text-left mb-3 sm:mb-0">
      <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-white tracking-tight font-headline-lg leading-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.8)]">
        Anatomi Gunung Api
      </h1>
      <p class="text-[11px] sm:text-sm text-slate-200 font-normal leading-relaxed mt-1 sm:mt-2 line-clamp-2 sm:line-clamp-none drop-shadow-[0_1px_6px_rgba(0,0,0,0.8)]">
        Eksplorasi struktur geologi lereng, sistem uap fumarol, dan dinamika magma aktif Indonesia untuk kesiapsiagaan mitigasi dini.
      </p>
    </div>

    <!-- Center Scroll Indicator & Loading HUD -->
    <div class="pointer-events-auto w-full sm:w-auto flex flex-col items-center sm:absolute sm:bottom-7 sm:left-1/2 sm:-translate-x-1/2">
      <!-- Loading State -->
      <div id="splash-loading-box" class="w-48 sm:w-60 flex flex-col items-center transition-opacity duration-500">
        <div class="flex items-center justify-between w-full text-[10px] sm:text-[11px] font-mono text-slate-300 mb-1.5 sm:mb-2">
          <span id="splash-loading-text" class="flex items-center gap-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-orange-400 animate-ping"></span>
            Memuat simulasi 3D...
          </span>
          <span id="splash-loading-pct" class="text-orange-400 font-bold">0%</span>
        </div>
        <div class="w-full h-0.5 bg-white/10 rounded-full overflow-hidden">
          <div id="splash-progress-bar" class="h-full bg-orange-500 transition-all duration-300" style="width: 0%"></div>
        </div>
      </div>

      <!-- Minimalist Scroll Cue (Clickable or Scrollable) -->
      <button id="splash-scroll-hint" type="button" class="hidden opacity-0 group flex items-center justify-center gap-2 px-4 py-2 rounded-full border border-white/20 bg-slate-950/75 hover:bg-white hover:text-slate-950 text-slate-200 text-xs font-semibold tracking-wide transition-all duration-300 backdrop-blur-md cursor-pointer shadow-lg whitespace-nowrap">
        <span>Gulir untuk Mendaki</span>
        <span class="material-symbols-outlined text-xs sm:text-sm group-hover:translate-y-0.5 transition-transform">arrow_downward</span>
      </button>
    </div>

    <!-- Hidden dummy container for JS reference compatibility -->
    <div id="splash-action-box" class="hidden">
      <button id="btn-start-exploration" type="button" class="hidden"></button>
    </div>
  </div>

  <!-- 3D Hotspots Overlay Projected in Crater View -->
  <div id="crater-hotspots-container" class="absolute inset-0 pointer-events-none transition-opacity duration-700 opacity-0 z-30 overflow-hidden">
    <div id="hotspot-kawah" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-orange-500/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-orange-400 group-hover:scale-105 transition-all">
        <span class="material-symbols-outlined text-sm text-orange-400">volcano</span>
        <span>Kawah Utama</span>
      </div>
    </div>
    <div id="hotspot-lava" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-red-500/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-red-400 group-hover:scale-105 transition-all">
        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping absolute -left-0.5"></span>
        <span class="material-symbols-outlined text-sm text-red-400">local_fire_department</span>
        <span>Lava Pijar</span>
      </div>
    </div>
    <div id="hotspot-gas" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-amber-500/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-amber-400 group-hover:scale-105 transition-all">
        <span class="material-symbols-outlined text-sm text-amber-400">air</span>
        <span>Gas Vulkanik</span>
      </div>
    </div>
    <div id="hotspot-fumarol" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-teal-500/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-teal-400 group-hover:scale-105 transition-all">
        <span class="material-symbols-outlined text-sm text-teal-400">heat</span>
        <span>Fumarol</span>
      </div>
    </div>
    <div id="hotspot-material" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-slate-500/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-slate-400 group-hover:scale-105 transition-all">
        <span class="material-symbols-outlined text-sm text-slate-300">terrain</span>
        <span>Material Erupsi</span>
      </div>
    </div>
    <div id="hotspot-magma" class="hotspot-item absolute -translate-x-1/2 -translate-y-1/2 pointer-events-auto cursor-pointer group" style="top: 0; left: 0;">
      <div class="relative flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-950/90 border border-amber-600/70 text-white text-[11px] font-semibold shadow-lg group-hover:border-amber-500 group-hover:scale-105 transition-all">
        <span class="material-symbols-outlined text-sm text-amber-500">electric_bolt</span>
        <span>Dapur Magma</span>
      </div>
    </div>
  </div>

  <!-- Educational Crater Panel (National Geographic / Geological Field Dossier) -->
  <aside id="crater-edu-panel" class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-auto sm:right-8 sm:w-[460px] md:w-[490px] max-h-[82vh] overflow-y-auto bg-slate-950/95 border border-slate-800 rounded-2xl p-4 sm:p-6 text-white shadow-2xl backdrop-blur-md transition-all duration-700 opacity-0 translate-y-6 pointer-events-none z-40">
    <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-3.5">
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
        <span class="text-[11px] font-mono font-bold tracking-widest uppercase text-slate-300">ANALISIS GEOLOGI KAWAH</span>
      </div>
      <span class="text-[10px] px-2 py-0.5 rounded border border-amber-500/40 bg-amber-500/10 text-amber-400 font-mono font-bold">STATUS: SIAGA (LVL III)</span>
    </div>
    <h2 class="text-base sm:text-lg font-bold text-white tracking-tight flex items-center gap-2 mb-3.5 font-headline-lg">
      <span>Karakteristik &amp; Bahaya Vulkanik</span>
    </h2>
    <!-- Tab Navigation -->
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-1 p-1 rounded-xl bg-slate-900 border border-slate-800 mb-3 sm:mb-4">
      <button type="button" data-tab="kawah" class="edu-tab-btn active px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 bg-orange-600 text-white shadow-sm">
        <span class="material-symbols-outlined text-sm">volcano</span>
        <span class="truncate w-full text-[10px]">Kawah</span>
      </button>
      <button type="button" data-tab="lava" class="edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60">
        <span class="material-symbols-outlined text-sm">local_fire_department</span>
        <span class="truncate w-full text-[10px]">Lava</span>
      </button>
      <button type="button" data-tab="gas" class="edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60">
        <span class="material-symbols-outlined text-sm">air</span>
        <span class="truncate w-full text-[10px]">Gas</span>
      </button>
      <button type="button" data-tab="fumarol" class="edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60">
        <span class="material-symbols-outlined text-sm">heat</span>
        <span class="truncate w-full text-[10px]">Fumarol</span>
      </button>
      <button type="button" data-tab="material" class="edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60">
        <span class="material-symbols-outlined text-sm">terrain</span>
        <span class="truncate w-full text-[10px]">Material</span>
      </button>
      <button type="button" data-tab="magma" class="edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60">
        <span class="material-symbols-outlined text-sm">electric_bolt</span>
        <span class="truncate w-full text-[10px]">Magma</span>
      </button>
    </div>
    <!-- Tab Content -->
    <div id="edu-tab-content" class="min-h-[84px] text-xs sm:text-[13px] text-slate-300 leading-relaxed mb-4 bg-slate-900/60 border border-slate-800/80 rounded-xl p-3.5">
      <div id="edu-title" class="font-bold text-white text-sm mb-1.5 flex items-center gap-2">
        <span class="material-symbols-outlined text-base text-orange-400">volcano</span>
        <span>Kawah Utama (Crater Vent)</span>
      </div>
      <p id="edu-desc" class="text-slate-300 text-xs sm:text-[13px] leading-relaxed">Bukaan melingkar di puncak gunung api yang menjadi saluran utama keluarnya magma, gas bertekanan, dan material piroklastik dari kedalaman bumi menuju permukaan.</p>
    </div>
    <!-- Action Buttons -->
    <div class="flex flex-col gap-2 pt-1">
      <a href="eksplorasi-gunung.php" id="btn-explore-interior" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-orange-600 via-amber-600 to-orange-500 hover:from-orange-500 hover:to-amber-400 text-white font-bold text-xs tracking-wider uppercase transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-orange-950/60 cursor-pointer ring-1 ring-orange-400/40 hover:scale-[1.01] text-decoration-none">
        <span class="material-symbols-outlined text-base">travel_explore</span>
        <span>Jelajahi Interior Gunung (Sesi 2)</span>
        <span class="material-symbols-outlined text-sm">arrow_forward</span>
      </a>
      <div class="flex items-center gap-2">
        <button id="btn-edu-dashboard" type="button" class="flex-1 py-2 px-3 rounded-lg border border-white/15 bg-slate-900/90 hover:bg-white hover:text-slate-950 text-slate-300 text-xs font-semibold transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer">
          <span class="material-symbols-outlined text-sm">dashboard</span>
          <span>Masuk ke Dashboard</span>
        </button>
        <button id="btn-scroll-top" type="button" class="px-3 py-2 rounded-lg border border-slate-700/80 bg-slate-900 hover:bg-slate-800 text-slate-300 hover:text-white text-xs font-semibold transition-all flex items-center justify-center cursor-pointer" title="Kembali ke Kaki Gunung">
          <span class="material-symbols-outlined text-base">north</span>
        </button>
      </div>
    </div>
  </aside>
</div>

<!-- ==================== TOP NAV BAR (Shared Component Execution) ==================== -->
<header id="mainHeader" class="fixed top-3 sm:top-4 left-1/2 -translate-x-1/2 w-[calc(100%-1.5rem)] sm:w-[calc(100%-2rem)] max-w-7xl rounded-2xl md:rounded-full z-50 bg-surface/90 dark:bg-inverse-surface/90 backdrop-blur-md border border-outline-variant/30 shadow-md transition-all duration-300">
  <div class="flex justify-between items-center px-4 sm:px-space-lg py-2.5 sm:py-space-sm w-full">
    <!-- Logo SafeSiaga with literal icon shield_with_heart -->
    <a class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary flex items-center gap-space-xs tracking-tight" href="#home">
      <img alt="SafeSiaga Logo" class="h-8 md:h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAqzzYYnkkofHV4NzWgEzxU4xByJPzm-Nbr5M6Do783UT1a3M8GDufQYIPBkGoYEooDDXsgp90ePf1XguIuaHKO6_zoPcwacTF4h1q43P1-bi8MLEEIRxDFGuG29e-fZ0d17KnXenNK5ur0rtQx9B1pAG20kE0XXpmLewdDwAKu52-A6I58HKsTARFuJfvjf0k0iZTquRItdDnbcF2tV2y-Mc-fX69ZUau-GKps_rRQAMCfkUvAUoCEIfaNyg5CcJuRNQ">
    </a>

    <!-- Navigation Links Desktop -->
    <nav class="hidden md:flex items-center gap-6">
      <a class="text-primary dark:text-inverse-primary font-bold border-b-2 border-primary dark:border-inverse-primary pb-1 font-label-btn text-label-btn transition-colors" href="#home">Beranda</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#ingat-kembali">Ayo Ingat</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#ciri-ciri">Ciri-ciri</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#peta-siaga">Peta Siaga</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#antisipasi">Panduan</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#evaluasi">Fase Evaluasi</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#inspirasi">Kisah</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#tim">Tim</a>
      <a class="text-black dark:text-white hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200 font-label-btn text-label-btn" href="#saran">Saran</a>
      <a class="ml-1 px-3.5 py-1.5 rounded-full bg-primary hover:bg-primary/90 text-white font-bold font-label-btn text-xs shadow-xs transition-colors flex items-center gap-1.5" href="quiz.php">
        <span class="material-symbols-outlined text-sm">quiz</span>
        <span>Uji Kesiapsiagaan</span>
      </a>
    </nav>

    <!-- Mobile Hamburger Menu Button -->
    <button id="mobileMenuBtn" type="button" aria-label="Buka Menu Navigasi" onclick="toggleMobileMenu()" class="md:hidden w-9 h-9 rounded-full bg-surface-container-high/80 hover:bg-surface-container flex items-center justify-center text-on-surface transition-colors focus:outline-none">
      <span class="material-symbols-outlined text-2xl" id="menuIcon">menu</span>
    </button>
  </div>

  <!-- Mobile Menu Dropdown Panel -->
  <div id="mobileMenuDropdown" class="hidden md:hidden px-4 pb-4 pt-1 border-t border-outline-variant/20 flex flex-col gap-1.5 font-label-btn text-sm">
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-primary font-bold bg-primary/10 flex items-center justify-between" href="#home">
      <span>Beranda</span>
      <span class="material-symbols-outlined text-base">home</span>
    </a>
    <a class="px-3 py-2 rounded-xl text-white font-bold bg-primary hover:bg-primary/90 flex items-center justify-between shadow-xs transition-colors" href="quiz.php">
      <span class="flex items-center gap-2">
        <span class="material-symbols-outlined text-base">quiz</span>
        <span>Uji Kesiapsiagaan Bencana</span>
      </span>
      <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded-full uppercase font-semibold">Sertifikat</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#ingat-kembali">
      <span>Ayo Ingat</span>
      <span class="material-symbols-outlined text-base">history</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#ciri-ciri">
      <span>Ciri-ciri</span>
      <span class="material-symbols-outlined text-base">warning</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#peta-siaga">
      <span>Peta Siaga &amp; Posko</span>
      <span class="material-symbols-outlined text-base">map</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#antisipasi">
      <span>Panduan</span>
      <span class="material-symbols-outlined text-base">shield</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#evaluasi">
      <span>Fase Evaluasi</span>
      <span class="material-symbols-outlined text-base">analytics</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#inspirasi">
      <span>Kisah &amp; Inspirasi</span>
      <span class="material-symbols-outlined text-base">format_quote</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#tim">
      <span>Tim Pengembang</span>
      <span class="material-symbols-outlined text-base">group</span>
    </a>
    <a onclick="closeMobileMenu()" class="px-3 py-2 rounded-xl text-on-surface hover:bg-surface-container flex items-center justify-between transition-colors" href="#saran">
      <span>Kirim Saran</span>
      <span class="material-symbols-outlined text-base">send</span>
    </a>
  </div>
</header>

<!-- ==================== SEKSI 1: BERANDA / HERO (#home) ==================== -->
<section class="relative pt-24 pb-12 sm:pt-28 md:pt-44 md:pb-32 overflow-hidden bg-slate-950 text-on-primary" id="home">
  <!-- Dynamic Background Banner Carousel / Crossfade Layer (Atmospheric on Mobile, Panoramic on Desktop) -->
  <div class="absolute inset-0 z-0 overflow-hidden" id="heroBannerContainer">
    <?php if (!empty($banners)): ?>
      <?php foreach ($banners as $bIdx => $bItem): 
        $bImg = !empty($bItem['gambar_url']) ? $bItem['gambar_url'] : '';
      ?>
        <div class="hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-1000 ease-in-out <?= $bIdx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' ?> blur-sm md:blur-none opacity-40 md:opacity-100" 
             style="background-image: url('<?= htmlspecialchars($bImg) ?>');"
             data-title="<?= htmlspecialchars($bItem['judul']) ?>"
             data-desc="<?= htmlspecialchars($bItem['deskripsi']) ?>">
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="absolute inset-0 bg-slate-950"></div>
    <?php endif; ?>
    
    <!-- Sophisticated Dark Vignette & Gradient for True Image Clarity & Sharp Readability -->
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-950/50 to-slate-950/90"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_transparent_35%,_rgba(2,6,23,0.7)_100%)]"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop relative z-10 text-center">
    <!-- Badge Pill -->
    <div class="inline-flex items-center gap-2 px-3.5 py-1 sm:px-4 sm:py-1.5 rounded-full bg-white/20 backdrop-blur-md border border-white/35 text-white font-label-badge text-xs uppercase tracking-wider mb-3 md:mb-6 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-secondary-fixed animate-pulse"></span>
      <span>Edukasi Mitigasi Bencana Nasional</span>
    </div>

    <!-- Headline -->
    <h1 class="font-display-hero text-2xl sm:text-3xl md:text-display-hero max-w-4xl mx-auto mb-2.5 md:mb-6 text-white leading-tight drop-shadow-md transition-all duration-500" id="heroHeadline">
      <?= !empty($banners) ? htmlspecialchars($banners[0]['judul']) : 'Indonesia Siaga & Tangguh Menghadapi Bencana Alam' ?>
    </h1>

    <!-- Subtitle -->
    <p class="font-body-md text-xs sm:text-sm md:text-body-lg text-blue-50 max-w-2xl mx-auto mb-4 md:mb-8 leading-relaxed drop-shadow transition-all duration-500" id="heroSubtitle">
      <?= !empty($banners) ? htmlspecialchars($banners[0]['deskripsi']) : 'Platform interaktif terpadu untuk memahami langkah pencegahan, evakuasi dini, dan tanggap darurat bencana alam di seluruh Indonesia.' ?>
    </p>

    <!-- Mobile Dedicated Banner Image Frame (16:9 Aspect Ratio - 0% Crop, perfectly fits camera & banner photos) -->
    <div class="block md:hidden my-4 relative w-full aspect-video rounded-2xl overflow-hidden shadow-2xl border border-white/25 bg-slate-900" id="heroMobileBannerBox">
      <?php if (!empty($banners)): ?>
        <?php foreach ($banners as $bIdx => $bItem): 
          $bImg = !empty($bItem['gambar_url']) ? $bItem['gambar_url'] : '';
        ?>
          <div class="hero-mobile-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $bIdx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' ?>" data-idx="<?= $bIdx ?>">
            <img src="<?= htmlspecialchars($bImg) ?>" alt="<?= htmlspecialchars($bItem['judul']) ?>" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/20"></div>
            <div class="absolute bottom-2.5 left-3 right-3 text-left flex items-center justify-between pointer-events-none">
              <span class="inline-block px-2 py-0.5 rounded bg-primary/90 text-white text-[10px] font-bold shadow">
                Slide <?= $bIdx + 1 ?> / <?= count($banners) ?>
              </span>
              <span class="text-[11px] text-blue-100 font-medium drop-shadow bg-black/40 px-2 py-0.5 rounded backdrop-blur-sm">
                SafeSiaga Info
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Slide dots for multiple banners -->
    <?php if (!empty($banners) && count($banners) > 1): ?>
      <div class="flex items-center justify-center gap-2 mb-5 md:mb-0 md:mt-8 z-20 relative" id="heroBannerDots">
        <?php foreach ($banners as $bIdx => $bItem): ?>
          <button type="button" onclick="setHeroSlide(<?= $bIdx ?>)" class="hero-dot h-2.5 rounded-full transition-all duration-300 <?= $bIdx === 0 ? 'bg-white w-8 shadow' : 'bg-white/40 w-2.5 hover:bg-white/70' ?>" aria-label="Slide <?= $bIdx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Quick Highlights & Statistical Bento Blocks (Ergonomic Swipeable Row on Mobile, 3-Col Grid on Desktop) -->
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-3 pb-2 px-1 scrollbar-none md:grid md:grid-cols-3 md:gap-6 md:px-0 max-w-4xl mx-auto">
      <div class="min-w-[240px] max-w-[280px] snap-center shrink-0 p-4 md:p-6 rounded-2xl bg-white/15 backdrop-blur-xl border border-white/30 hover:bg-white/25 shadow-lg transition-all text-left md:min-w-0 md:max-w-none md:shrink">
        <div class="font-label-stat text-2xl md:text-label-stat text-white mb-1">24+</div>
        <div class="font-headline-sm text-sm md:text-headline-sm text-white font-semibold mb-1">Ragam Bencana Terdata</div>
        <p class="font-body-sm text-xs md:text-body-sm text-blue-100">Katalogisasi geologis dan hidrometeorologi terlengkap.</p>
      </div>
      <div class="min-w-[240px] max-w-[280px] snap-center shrink-0 p-4 md:p-6 rounded-2xl bg-white/15 backdrop-blur-xl border border-white/30 hover:bg-white/25 shadow-lg transition-all text-left md:min-w-0 md:max-w-none md:shrink">
        <div class="font-label-stat text-2xl md:text-label-stat text-secondary-container mb-1">100%</div>
        <div class="font-headline-sm text-sm md:text-headline-sm text-white font-semibold mb-1">Edukasi Terbuka &amp; Gratis</div>
        <p class="font-body-sm text-xs md:text-body-sm text-blue-100">Akses terbuka untuk warga, sekolah, dan relawan relawan.</p>
      </div>
      <div class="min-w-[240px] max-w-[280px] snap-center shrink-0 p-4 md:p-6 rounded-2xl bg-white/15 backdrop-blur-xl border border-white/30 hover:bg-white/25 shadow-lg transition-all text-left md:min-w-0 md:max-w-none md:shrink">
        <div class="font-label-stat text-2xl md:text-label-stat text-tertiary-fixed mb-1">38</div>
        <div class="font-headline-sm text-sm md:text-headline-sm text-white font-semibold mb-1">Provinsi Terjangkau</div>
        <p class="font-body-sm text-xs md:text-body-sm text-blue-100">Sinkronisasi data wilayah rawan dari Sabang hingga Merauke.</p>
      </div>
    </div>
    <div class="block md:hidden text-center mt-2 text-[11px] text-blue-200/70 font-medium">← Geser untuk statistik lainnya →</div>
  </div>
</section>

<!-- ==================== SEKSI AYO INGAT KEMBALI ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#0b1930] via-[#16294d] to-[#0d1f3c] text-on-primary relative overflow-hidden" id="ingat-kembali">
<div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(#38bdf8 1px, transparent 1px); background-size: 32px 32px;"></div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop relative z-10">
  <div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
    <span class="inline-block px-3.5 py-1 rounded-full bg-cyan-500/20 text-cyan-200 font-label-badge text-label-badge uppercase tracking-widest mb-3 border border-cyan-400/30">MEMORI KEBENCANAAN NASIONAL</span>
    <h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-white mb-3 md:mb-4 font-bold">Ayo Ingat Kembali: Kilas Jejak Bencana Indonesia</h2>
    <p class="font-body-md text-xs sm:text-sm md:text-body-md text-blue-100 leading-relaxed">Mengenang peristiwa kebencanaan besar yang pernah menguji ketangguhan bangsa Indonesia sebagai refleksi pentingnya mitigasi dan kesiapsiagaan terpadu.</p>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
  <?php 
  $themes = [
    'aceh' => [
      'btn' => 'bg-sky-600 hover:bg-sky-500 text-white shadow-xs',
      'border' => 'hover:border-sky-400/50',
      'badge' => 'bg-sky-700 text-white',
      'dampak_label' => 'text-sky-300'
    ],
    'merapi' => [
      'btn' => 'bg-rose-600 hover:bg-rose-500 text-white shadow-xs',
      'border' => 'hover:border-rose-400/50',
      'badge' => 'bg-rose-700 text-white',
      'dampak_label' => 'text-rose-300'
    ],
    'palu' => [
      'btn' => 'bg-teal-600 hover:bg-teal-500 text-white shadow-xs',
      'border' => 'hover:border-teal-400/50',
      'badge' => 'bg-teal-700 text-white',
      'dampak_label' => 'text-teal-300'
    ],
    'bantul' => [
      'btn' => 'bg-slate-700 hover:bg-slate-600 text-white shadow-xs',
      'border' => 'hover:border-slate-500/50',
      'badge' => 'bg-slate-800 text-slate-100',
      'dampak_label' => 'text-slate-300'
    ],
  ];

  $fallback_themes = [
    ['btn' => 'bg-sky-600 hover:bg-sky-500 text-white shadow-xs', 'border' => 'hover:border-sky-400/50', 'badge' => 'bg-sky-700 text-white', 'dampak_label' => 'text-sky-300'],
    ['btn' => 'bg-rose-600 hover:bg-rose-500 text-white shadow-xs', 'border' => 'hover:border-rose-400/50', 'badge' => 'bg-rose-700 text-white', 'dampak_label' => 'text-rose-300'],
    ['btn' => 'bg-teal-600 hover:bg-teal-500 text-white shadow-xs', 'border' => 'hover:border-teal-400/50', 'badge' => 'bg-teal-700 text-white', 'dampak_label' => 'text-teal-300'],
    ['btn' => 'bg-slate-700 hover:bg-slate-600 text-white shadow-xs', 'border' => 'hover:border-slate-500/50', 'badge' => 'bg-slate-800 text-slate-100', 'dampak_label' => 'text-slate-300'],
  ];

  $known_clean_thumbs = [
    'aceh' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
    'merapi' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80',
    'palu' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=800&q=80',
    'bantul' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80'
  ];

  foreach ($sejarahs as $idx => $sej): 
    $t = isset($themes[$sej['slug']]) ? $themes[$sej['slug']] : $fallback_themes[$idx % count($fallback_themes)];
    $thumb_img = !empty($sej['thumbnail_url']) && strpos($sej['thumbnail_url'], 'photo-1578328819058') === false && strpos($sej['thumbnail_url'], 'photo-1517649763962') === false 
      ? $sej['thumbnail_url'] 
      : ($known_clean_thumbs[$sej['slug']] ?? get_dummy_image($sej['slug']));
  ?>
  <div class="rounded-2xl bg-white/[0.08] hover:bg-white/[0.14] backdrop-blur-xl border border-white/20 <?= $t['border'] ?> transition-all duration-300 flex flex-col overflow-hidden group hover:-translate-y-1 shadow-lg">
    <div class="relative aspect-[16/10] sm:aspect-video md:h-48 w-full overflow-hidden bg-slate-900">
      <img alt="<?= htmlspecialchars($sej['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars($thumb_img) ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80';">
      <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
      <span class="absolute top-2.5 right-2.5 sm:top-3 sm:right-3 px-2.5 py-1 rounded-md <?= $t['badge'] ?> font-label-badge text-xs font-bold shadow"><?= htmlspecialchars($sej['tanggal']) ?></span>
      <span class="absolute bottom-2.5 left-2.5 sm:bottom-3 sm:left-3 px-2.5 py-1 rounded-md bg-black/60 backdrop-blur-md text-white text-xs font-semibold"><?= htmlspecialchars($sej['lokasi']) ?></span>
    </div>
    <div class="p-4 sm:p-5 flex flex-col flex-1 justify-between">
      <div>
        <h3 class="font-headline-sm text-base font-bold text-white mb-2 group-hover:text-white transition-colors"><?= htmlspecialchars($sej['judul']) ?></h3>
        <p class="font-body-sm text-xs text-blue-100/90 mb-4 leading-relaxed line-clamp-2"><?= htmlspecialchars($sej['kronologi']) ?></p>
        <div class="bg-white/10 p-3 rounded-xl mb-4 border border-white/15">
          <div class="text-xs <?= $t['dampak_label'] ?> font-semibold mb-1">Dampak Tercatat:</div>
          <p class="text-xs text-white/90"><?= htmlspecialchars($sej['korban']) ?></p>
        </div>
      </div>
      <button class="w-full py-2.5 px-4 rounded-xl <?= $t['btn'] ?> text-white font-label-btn text-xs font-semibold shadow-lg transition-all duration-300 flex items-center justify-center gap-1.5 hover:gap-2.5 active:scale-95 group/btn" onclick="openHistoryModal('<?= $sej['slug'] ?>')">
        <span>Pelajari Selengkapnya (Learn More)</span>
        <span class="material-symbols-outlined text-base transition-transform group-hover/btn:translate-x-0.5">arrow_forward</span>
      </button>
    </div>
  </div>
  <?php endforeach; ?>
</div></div></section>
<!-- ==================== SEKSI 2: CIRI-CIRI BENCANA ALAM (#ciri-ciri) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#e0f2fe] via-[#f0f9ff] to-surface relative" id="ciri-ciri">
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop">
<!-- Section Header -->
<div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
  <span class="inline-block px-3.5 py-1 rounded-full bg-primary/10 text-primary font-label-badge text-label-badge uppercase tracking-widest mb-3">
    MATERI EDUKASI UTAMA
  </span>
  <h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-on-surface mb-3 md:mb-4 font-bold">
    Mengenal Ciri &amp; Gejala Awal Bencana Alam di Indonesia
  </h2>
  <p class="font-body-md text-xs sm:text-sm md:text-body-md text-on-surface-variant leading-relaxed">
    Pahami tanda-tanda alamiah sebelum bencana terjadi demi menyelamatkan diri dan keluarga dengan respon sedini mungkin. Klik pada kartu untuk membuka panduan komprehensif.
  </p>
</div>

<!-- Disaster Grid Bento Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">

<?php foreach ($bencanas as $bencana): ?>
<div class="rounded-2xl bg-surface-container-lowest/90 backdrop-blur-md border border-outline-variant/30 hover:border-primary/50 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group">
  <div class="relative aspect-[16/10] sm:aspect-video md:h-48 w-full overflow-hidden bg-surface-container">
    <img alt="<?= htmlspecialchars($bencana["nama_bencana"]); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= !empty($bencana["foto_url"]) ? htmlspecialchars($bencana["foto_url"]) : get_dummy_image($bencana["slug"] . "ciri") ?>">
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
    <span class="absolute top-2.5 right-2.5 sm:top-3 sm:right-3 px-2.5 py-1 rounded-md bg-error text-on-error font-label-badge text-label-badge shadow-md">Tingkat: Tinggi</span>
    <div class="absolute bottom-2.5 left-2.5 sm:bottom-3 sm:left-3 flex items-center gap-2 text-white">
      <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-primary/80 backdrop-blur-sm flex items-center justify-center text-white">
        <span class="material-symbols-outlined text-base sm:text-lg">warning</span>
      </div>
      <span class="text-xs font-semibold drop-shadow"><?= htmlspecialchars($bencana["nama_bencana"]); ?></span>
    </div>
  </div>
  <div class="p-4 sm:p-space-lg flex flex-col flex-1 justify-between">
    <div>
      <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2"><?= htmlspecialchars($bencana["nama_bencana"]); ?></h3>
      <p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant mb-4 line-clamp-3 leading-relaxed">
        <?= htmlspecialchars($bencana["deskripsi_umum"]); ?>
      </p>
      <?php if (!empty($bencana["deskripsi_ciri"])): ?>
      <div class="space-y-2 mb-4 bg-surface-container-low p-3 rounded-xl border border-outline-variant/20">
        <div class="text-xs font-semibold text-primary">Ciri-ciri Utama:</div>
        <ul class="text-xs text-on-surface-variant space-y-1 list-disc list-inside leading-relaxed">
          <?php 
            $ciri_lines = array_filter(array_map('trim', explode("\n", $bencana["deskripsi_ciri"])));
            foreach (array_slice($ciri_lines, 0, 3) as $cl):
          ?>
            <li><?= htmlspecialchars($cl) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <div class="pt-3 border-t border-outline-variant/20 flex flex-col gap-3">
      <div class="flex items-center justify-between text-xs text-primary font-semibold">
        <span>Tindakan: Siaga &amp; Responsif</span>
        <span class="material-symbols-outlined text-sm">shield</span>
      </div>
      <button class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-btn text-xs font-semibold transition-all duration-200 shadow-sm hover:shadow flex items-center justify-center gap-1.5 active:scale-95" onclick="openDisasterModal('<?= htmlspecialchars($bencana['slug']) ?>')">
        <span>Pelajari Selengkapnya (Learn More)</span>
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </button>
    </div>
  </div>
</div>
<?php endforeach; ?>

</div>
</div>
</section>

<!-- ==================== POP-UP MODAL KILAS SEJARAH BENCANA ==================== -->
<div aria-hidden="true" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 opacity-0 pointer-events-none transition-opacity duration-300 ease-out" id="historyModal">
  <!-- Backdrop Blur Layer -->
  <div class="fixed inset-0 bg-black/75 backdrop-blur-md transition-opacity duration-300" onclick="closeHistoryModal()"></div>
  <!-- Modal Window -->
  <div class="relative w-full max-w-4xl max-h-[92vh] flex flex-col bg-surface-container-lowest rounded-3xl shadow-2xl border border-outline-variant/40 overflow-hidden transform scale-95 transition-all duration-300 ease-out z-10" id="historyModalBox">
    <!-- Modal Header -->
    <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-outline-variant/30 flex items-center justify-between bg-surface-container-low/60 backdrop-blur-md sticky top-0 z-20">
      <div class="flex items-center gap-2.5 sm:gap-3">
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0" id="histIconWrap">
          <span class="material-symbols-outlined text-xl sm:text-2xl" id="histIcon">history_edu</span>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h3 class="font-headline-md text-base sm:text-xl md:text-2xl font-bold text-on-surface" id="histTitle">Kilas Sejarah Bencana</h3>
            <span class="px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-bold bg-error text-on-error" id="histYear">2004</span>
          </div>
          <p class="text-[11px] sm:text-xs text-on-surface-variant" id="histLocation">Lokasi Kejadian Bencana</p>
        </div>
      </div>
      <button aria-label="Tutup Dialog" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors" onclick="closeHistoryModal()">
        <span class="material-symbols-outlined text-xl sm:text-2xl">close</span>
      </button>
    </div>

    <!-- Modal Scrollable Content -->
    <div class="overflow-y-auto px-4 py-4 sm:px-6 sm:py-6 space-y-4 sm:space-y-6 flex-1 text-on-surface">
      <!-- 1. Video Autoplay Container -->
      <div class="w-full rounded-2xl overflow-hidden bg-black/10 aspect-video relative shadow-sm border border-outline-variant/20" id="histVideoContainer">
        <!-- Video injected dynamically by openHistoryModal() -->
      </div>

      <!-- 2. Metrics Bento Row -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4" id="histMetrics">
        <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low border border-outline-variant/20">
          <div class="text-[11px] sm:text-xs text-on-surface-variant mb-1">Kekuatan / Skala</div>
          <div class="font-headline-sm text-base sm:text-lg font-bold text-primary" id="metricMagnitude">M 9.1 - 9.3</div>
        </div>
        <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low border border-outline-variant/20">
          <div class="text-[11px] sm:text-xs text-on-surface-variant mb-1">Korban Jiwa / Terdampak</div>
          <div class="font-headline-sm text-base sm:text-lg font-bold text-error" id="metricCasualties">&gt;220.000 Jiwa</div>
        </div>
        <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low border border-outline-variant/20">
          <div class="text-[11px] sm:text-xs text-on-surface-variant mb-1">Waktu &amp; Tanggal</div>
          <div class="font-headline-sm text-base sm:text-lg font-bold text-secondary" id="metricDate">26 Desember 2004</div>
        </div>
      </div>

      <!-- 3. Kronologi Peristiwa -->
      <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/20">
        <h4 class="font-headline-sm text-sm font-bold text-primary mb-2 flex items-center gap-1.5">
          <span class="material-symbols-outlined text-base">schedule</span>
          <span>Kronologi Peristiwa Bencana</span>
        </h4>
        <p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant leading-relaxed" id="histChronology">Kronologi kejadian terperinci.</p>
      </div>

      <!-- 4. Pelajaran Berharga -->
      <div class="p-4 sm:p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/40 shadow-sm">
        <h4 class="font-headline-sm text-sm sm:text-base font-bold text-on-surface mb-2 sm:mb-3 flex items-center gap-2">
          <span class="material-symbols-outlined text-secondary">lightbulb</span>
          <span>Pelajaran Berharga &amp; Tonggak Mitigasi Modern</span>
        </h4>
        <ul class="text-xs text-on-surface-variant space-y-1.5 sm:space-y-2 list-disc list-inside leading-relaxed" id="histLessons">
          <li>Pelajaran mitigasi dari peristiwa bencana terkait.</li>
        </ul>
      </div>

      <!-- 5. Dokumentasi Foto Lapangan (Expandable Gallery) -->
      <div id="histGallerySection" class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/20">
        <button type="button" onclick="toggleGallery()" class="w-full flex items-center justify-between text-on-surface font-semibold text-xs sm:text-sm hover:text-primary transition-colors focus:outline-none">
          <span class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-lg sm:text-xl">photo_library</span>
            <span>Dokumentasi Foto Lapangan</span>
          </span>
          <span id="histGalleryToggleIcon" class="material-symbols-outlined text-lg sm:text-xl transition-transform duration-200">keyboard_arrow_down</span>
        </button>
        <div id="histGalleryContent" class="hidden mt-4 pt-4 border-t border-outline-variant/20">
          <div id="histGalleryContainer" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <!-- Dynamic Gallery Images injected by JS -->
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="px-4 py-3 sm:px-6 sm:py-4 border-t border-outline-variant/30 flex items-center justify-between bg-surface-container-low/40">
      <span class="text-[11px] sm:text-xs text-on-surface-variant">Arsip Sejarah &amp; Edukasi SafeSiaga</span>
      <button type="button" class="px-4 sm:px-5 py-2 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold shadow transition-all" onclick="closeHistoryModal()">Tutup Kilas Sejarah</button>
    </div>
  </div>
</div>

<div aria-hidden="true" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 opacity-0 pointer-events-none transition-opacity duration-300 ease-out" id="disasterModal">
<!-- Backdrop Blur Layer -->
<div class="fixed inset-0 bg-black/70 backdrop-blur-md transition-opacity duration-300" onclick="closeDisasterModal()"></div>
<!-- Modal Window -->
<div class="relative w-full max-w-4xl max-h-[92vh] flex flex-col bg-surface-container-lowest rounded-3xl shadow-2xl border border-outline-variant/40 overflow-hidden transform scale-95 transition-all duration-300 ease-out z-10" id="disasterModalBox">
<!-- Modal Header -->
<div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-outline-variant/30 flex items-center justify-between bg-surface-container-low/60 backdrop-blur-md sticky top-0 z-20">
<div class="flex items-center gap-2.5 sm:gap-3">
<div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0" id="modalIconWrap">
<span class="material-symbols-outlined text-xl sm:text-2xl" id="modalIcon">earthquake</span>
</div>
<div>
<div class="flex items-center gap-2">
<h3 class="font-headline-md text-base sm:text-xl md:text-2xl font-bold text-on-surface" id="modalTitle">Gempa Bumi (Tektonik &amp; Vulkanik)</h3>
<span class="px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-bold" id="modalRiskBadge">Tinggi</span>
</div>
<p class="text-[11px] sm:text-xs text-on-surface-variant" id="modalCategory">Kategori Bahaya Geologis Nasional</p>
</div>
</div>
<button aria-label="Tutup Dialog" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors" onclick="closeDisasterModal()">
<span class="material-symbols-outlined text-xl sm:text-2xl">close</span>
</button>
</div>
<!-- Modal Scrollable Content -->
<div class="overflow-y-auto px-4 py-4 sm:px-6 sm:py-6 space-y-4 sm:space-y-6 flex-1 text-on-surface">
<!-- Media Gallery Banner (Responsive 16:9 Aspect Ratios - 0% Crop) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3">
<div class="md:col-span-2 aspect-video md:h-64 rounded-2xl overflow-hidden relative shadow-sm bg-slate-900">
<img alt="Dokumentasi Bencana Utama" class="w-full h-full object-cover" id="modalMainImg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCFG9ycD6ehRNUFGsAJylqxPhmg8sjAUm9Ehf_Qblg0Ttfd2XHH7f45fpSAaQAbPvVqzXMaot6tZo0_M8Jnc-P4FefUGbIULFF8B7vevs68ZAp3pifJNC5iBxPsuz13uj3KgtaT5HFwMt4WvRztgGfqzyshxeOCzw6gOEP2Ib6LqHWLCKqgJrQsmhyRxy9fjqVW1jPC_VKF3nFJnSSDpKC7pLBB6ixskddegtv30xY6g6WZjShZK-t">
<div class="absolute bottom-2 left-2 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md text-white text-[11px] sm:text-xs" id="modalMainImgCaption">Dokumentasi Kerusakan &amp; Situasi Lapangan</div>
</div>
<div class="aspect-video md:h-64 rounded-2xl overflow-hidden relative shadow-sm bg-slate-900">
<img alt="Penanganan dan Protokol Lapangan" class="w-full h-full object-cover" id="modalSecondaryImg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzsf1FTLrpq5emPUNps6xTCIQaN29QWKC7XaavdVwo3X93TSUoRo6YMAZ0asvxK86uBfpjPb2b_AkKJyd22xo_QB1OoZTteGMxgqXUhN8ThEO2QIImnB8fCqibbOSsBU42CacGJwowK1MXYWoUJD5J92-czqJSV4i3EQdPrIHSUMANealIto5e4z41KP7c9J_CjrXeP-M9sjC67IQ4NEv-6IhMrUGLyMSKWLQ4oJCurrU5MXe5c1xK">
<div class="absolute bottom-2 left-2 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md text-white text-[11px] sm:text-xs" id="modalSecImgCaption">Protokol Evakuasi Lapangan</div>
</div>
</div>
<!-- Deskripsi Lengkap & Penyebab Ilmiah -->
<div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/20">
<h4 class="font-headline-sm text-sm font-bold text-primary mb-2 flex items-center gap-1.5">
<span class="material-symbols-outlined text-base">info</span>
<span>Deskripsi Ilmiah &amp; Karakteristik Terjadinya</span>
</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed" id="modalScientificDesc">
          Gempa bumi di Indonesia didominasi oleh pergerakan lempeng Indo-Australia yang menunjam ke bawah lempeng Eurasia dengan kecepatan 5-7 cm per tahun di sepanjang zona subduksi barat Sumatera, selatan Jawa, hingga Nusa Tenggara dan Busur Banda.
        </p>
</div>
<!-- Bento 2 Kolom: Ciri Awal vs Faktor Pemicu -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="p-5 rounded-2xl bg-surface-container-low/80 border border-outline-variant/20">
<h4 class="font-headline-sm text-sm font-bold text-on-surface mb-3 flex items-center gap-1.5 text-secondary">
<span class="material-symbols-outlined text-base">warning</span>
<span>Ciri-ciri &amp; Gejala Awal Terperinci</span>
</h4>
<ul class="text-xs text-on-surface-variant space-y-2 list-disc list-inside leading-relaxed" id="modalDetailedSigns">
<li>Perilaku gelisah tiba-tiba pada hewan ternak, unggas, serta serangga yang berhamburan.</li>
<li>Fluktuasi air sumur (tiba-tiba berbau lumpur, keruh, atau debit air mendadak turun drastis).</li>
<li>Suara dentuman frekuensi rendah dari dasar tanah beberapa detik sebelum getaran primer tiba.</li>
</ul>
</div>
<div class="p-5 rounded-2xl bg-surface-container-low/80 border border-outline-variant/20">
<h4 class="font-headline-sm text-sm font-bold text-on-surface mb-3 flex items-center gap-1.5 text-tertiary">
<span class="material-symbols-outlined text-base">hub</span>
<span>Faktor Pemicu Geologis &amp; Klimatologi</span>
</h4>
<ul class="text-xs text-on-surface-variant space-y-2 list-disc list-inside leading-relaxed" id="modalCauses">
<li>Pelepasan energi elastis dari akumulasi regangan tektonik pada patahan aktif darat.</li>
<li>Aktivitas migrasi magma pada dapur magma gunung api aktif yang memicu tremor vulkanik.</li>
<li>Runtuhan gua bawah tanah atau aktivitas peledakan berskala industri masif.</li>
</ul>
</div>
</div>
<!-- Protokol Langkah Evakuasi Terjadwal -->
<div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/40 shadow-sm">
<h4 class="font-headline-sm text-base font-bold text-on-surface mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">timer</span>
<span>Protokol Respon Darurat Berdasarkan Menit Kritis</span>
</h4>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="modalTimelineGrid">
<div class="p-3.5 rounded-xl bg-primary/5 border-l-4 border-primary">
<div class="text-xs font-bold text-primary mb-1">Menit 0 - 2 (Detik Awal)</div>
<p class="text-xs text-on-surface-variant" id="modalTime0">Merunduk di bawah meja kokoh, lindungi kepala dan leher (Drop, Cover, Hold On). Jauhi kaca jendela.</p>
</div>
<div class="p-3.5 rounded-xl bg-tertiary/5 border-l-4 border-tertiary">
<div class="text-xs font-bold text-tertiary mb-1">Menit 2 - 15 (Setelah Guncangan)</div>
<p class="text-xs text-on-surface-variant" id="modalTime2">Matikan kompor &amp; MCB listrik. Keluar dengan tenang memakai tangga darurat membawa Tas Siaga.</p>
</div>
<div class="p-3.5 rounded-xl bg-secondary/5 border-l-4 border-secondary">
<div class="text-xs font-bold text-secondary mb-1">Fase Evakuasi Lapangan</div>
<p class="text-xs text-on-surface-variant" id="modalTimeEvac">Berkumpul di titik kumpul terbuka bebas tiang listrik. Pantau peringatan tsunami BMKG selama 30 menit.</p>
</div>
</div>
</div>
<!-- Informasi Zona Rawan & Hotline BNPB -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 rounded-2xl bg-surface-container-high/60 gap-4">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-2xl">pin_drop</span>
<div>
<div class="text-xs font-bold text-on-surface" id="modalZoneTitle">Wilayah Paling Rawan di Indonesia:</div>
<div class="text-xs text-on-surface-variant" id="modalZoneDesc">Sumatera Barat, Selatan Jawa, Bali-Lombok, Flores, Sulawesi Tengah, Maluku, &amp; Papua.</div>
</div>
</div>
<div class="flex items-center gap-2">
<a class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold flex items-center gap-1.5 shadow hover:bg-primary-container transition-all" href="tel:117">
<span class="material-symbols-outlined text-sm">call</span>
<span>Call Center BNPB (117)</span>
</a>
</div>
</div>
</div>
<!-- Modal Footer Actions -->
<div class="px-6 py-4 border-t border-outline-variant/30 flex items-center justify-between bg-surface-container-low/40">
<span class="text-xs text-on-surface-variant">Sumber Data: BNPB &amp; BMKG Republik Indonesia</span>
<div class="flex items-center gap-3">
<button class="px-4 py-2 rounded-xl border border-outline-variant hover:bg-surface-container text-xs font-semibold text-on-surface transition-colors" onclick="navigator.clipboard?.writeText(window.location.href); alert('Tautan panduan mitigasi telah disalin!');">
            Bagikan Panduan
          </button>
<button class="px-5 py-2 rounded-xl bg-primary hover:bg-primary-container text-on-primary text-xs font-semibold shadow transition-all" onclick="closeDisasterModal()">
            Tutup Panduan
          </button>
</div>
</div>
</div>
</div>
<!-- ==================== SEKSI PETA INTERAKTIF SIAGA & LIVE BMKG (#peta-siaga) ==================== -->
<section class="py-16 md:py-24 bg-slate-950 text-white relative overflow-hidden border-t border-b border-white/10 scroll-mt-20" id="peta-siaga">
  <!-- Ambient Grid & Atmospheric Glow -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-8 md:mb-12">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/30 text-blue-400 font-label-badge text-xs uppercase tracking-widest mb-3">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
        <span>SISTEM GEOSPASIAL &amp; MITIGASI REAL-TIME</span>
      </div>
      <h2 class="font-headline-lg text-2xl sm:text-3xl md:text-4xl text-white mb-3 font-bold tracking-tight">
        Peta Siaga: Radar Cuaca, Gunung Berapi &amp; Posko Evakuasi
      </h2>
      <p class="font-body-md text-xs sm:text-sm md:text-base text-slate-300 leading-relaxed">
        Pantau real-time sebaran gempa BMKG, gunung api aktif (Level III Siaga PVMBG), radar cuaca presipitasi hujan &amp; angin satelit live, serta sebaran 40+ posko evakuasi dan RS rujukan nasional.
      </p>
    </div>

    <!-- LIVE BMKG QUICK BANNER & STATS BAR -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-6">
      
      <!-- Card Gempa Terkini Utama (8 Kolom di LG) -->
      <div id="bmkgLiveCard" class="lg:col-span-8 bg-slate-900/90 backdrop-blur-xl border border-white/15 rounded-2xl p-4 sm:p-5 shadow-2xl relative overflow-hidden flex flex-col justify-between">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-white/10">
          <div class="flex items-center gap-2.5">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
            </span>
            <span class="text-xs font-bold text-rose-400 uppercase tracking-wider">GEMPA TERKINI (LIVE BMKG)</span>
            <span id="bmkgUpdateTime" class="text-[11px] text-slate-400 bg-white/5 px-2 py-0.5 rounded-md">Memuat data...</span>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" onclick="refreshBmkgData()" class="text-[11px] text-blue-400 hover:text-blue-300 flex items-center gap-1 bg-blue-500/10 hover:bg-blue-500/20 px-2.5 py-1 rounded-lg transition" title="Perbarui Data BMKG">
              <span class="material-symbols-outlined text-sm" id="bmkgRefreshIcon">sync</span>
              <span>Segarkan</span>
            </button>
            <a id="bmkgShakemapBtn" href="#" target="_blank" class="hidden text-[11px] text-amber-400 hover:text-amber-300 sm:flex items-center gap-1 bg-amber-500/10 hover:bg-amber-500/20 px-2.5 py-1 rounded-lg transition">
              <span class="material-symbols-outlined text-sm">image</span>
              <span>Peta Guncangan (Shakemap)</span>
            </a>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 py-3 items-center">
          <!-- Magnitude Badge (Large) -->
          <div class="sm:col-span-3 flex sm:flex-col items-center justify-center bg-gradient-to-br from-rose-500/20 to-orange-500/20 border border-rose-500/30 rounded-xl p-3 sm:py-4">
            <span class="text-3xl sm:text-4xl font-black text-rose-400" id="bmkgMag">-</span>
            <span class="text-[11px] text-slate-300 font-semibold uppercase tracking-wider mt-0.5">Magnitudo</span>
          </div>
          <!-- Detail Kejadian -->
          <div class="sm:col-span-9 space-y-1.5 text-xs">
            <div class="text-sm sm:text-base font-bold text-white flex items-center gap-1.5" id="bmkgWilayah">
              Pusat gempa sedang dimuat dari server BMKG...
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-[11px] text-slate-300 pt-1">
              <div>
                <span class="text-slate-400 block">Kedalaman:</span>
                <span class="font-semibold text-white" id="bmkgKedalaman">-</span>
              </div>
              <div>
                <span class="text-slate-400 block">Koordinat:</span>
                <span class="font-semibold text-white" id="bmkgKoor">-</span>
              </div>
              <div class="col-span-2 sm:col-span-1">
                <span class="text-slate-400 block">Waktu Kejadian:</span>
                <span class="font-semibold text-white" id="bmkgWaktu">-</span>
              </div>
            </div>
            <div class="pt-1.5 flex flex-wrap items-center gap-2">
              <span class="text-[11px] px-2 py-0.5 rounded font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30" id="bmkgPotensi">
                Memeriksa potensi...
              </span>
              <button type="button" onclick="focusToLatestEarthquake()" class="text-[11px] text-blue-400 hover:text-blue-300 underline font-semibold flex items-center gap-0.5">
                <span>Lihat di Peta</span>
                <span class="material-symbols-outlined text-xs">near_me</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Metrics Bento Cards (4 Kolom di LG) -->
      <div class="lg:col-span-4 grid grid-cols-2 gap-3">
        <!-- Posko & RS Nasional -->
        <div class="bg-slate-900/90 border border-white/10 rounded-2xl p-3.5 sm:p-4 flex flex-col justify-between cursor-pointer hover:border-blue-500/40 transition" onclick="filterMapLayer('posko')">
          <div class="flex items-center justify-between mb-2">
            <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">home_pin</span>
            </div>
            <span class="text-[10px] text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-1.5 py-0.5 rounded font-bold" id="statKapasitasTotal">87.950+ Jiwa</span>
          </div>
          <div>
            <div class="text-2xl font-black text-white" id="statTotalPosko">41</div>
            <div class="text-[11px] text-slate-400">Posko &amp; RS Terdata</div>
          </div>
        </div>

        <!-- Gunung Api Aktif Siaga -->
        <div class="bg-slate-900/90 border border-white/10 rounded-2xl p-3.5 sm:p-4 flex flex-col justify-between cursor-pointer hover:border-rose-500/40 transition" onclick="filterMapLayer('gunung')">
          <div class="flex items-center justify-between mb-2">
            <div class="w-8 h-8 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center text-sm font-bold">
              🌋
            </div>
            <span class="text-[10px] text-rose-300 bg-rose-500/10 border border-rose-500/20 px-1.5 py-0.5 rounded font-bold">PVMBG</span>
          </div>
          <div>
            <div class="text-2xl font-black text-rose-400" id="statGunungSiaga">7 Siaga</div>
            <div class="text-[11px] text-slate-400">11 Waspada (Radius Aktif)</div>
          </div>
        </div>

        <!-- Gempa BMKG M5.0+ -->
        <div class="bg-slate-900/90 border border-white/10 rounded-2xl p-3.5 sm:p-4 flex flex-col justify-between cursor-pointer hover:border-orange-500/40 transition" onclick="filterMapLayer('gempa')">
          <div class="flex items-center justify-between mb-2">
            <div class="w-8 h-8 rounded-lg bg-orange-500/20 text-orange-400 flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">sensors</span>
            </div>
            <span class="text-[10px] text-orange-300 bg-orange-500/10 border border-orange-500/20 px-1.5 py-0.5 rounded font-bold">BMKG</span>
          </div>
          <div>
            <div class="text-2xl font-black text-orange-400" id="statGempaM5">15</div>
            <div class="text-[11px] text-slate-400">Gempa Terkini M5.0+</div>
          </div>
        </div>

        <!-- Deteksi Lokasi Saya -->
        <div class="bg-slate-900/90 border border-white/10 rounded-2xl p-3.5 sm:p-4 flex flex-col justify-between hover:border-purple-500/40 transition">
          <div class="flex items-center justify-between mb-2">
            <div class="w-8 h-8 rounded-lg bg-purple-500/20 text-purple-400 flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">my_location</span>
            </div>
            <span class="text-[10px] text-purple-300 bg-purple-500/10 border border-purple-500/20 px-1.5 py-0.5 rounded font-bold">GPS</span>
          </div>
          <button type="button" onclick="locateUser()" class="w-full text-left focus:outline-none">
            <div class="text-xs font-bold text-blue-400 flex items-center gap-1 hover:text-blue-300">
              <span>Lokasi Saya</span>
              <span class="material-symbols-outlined text-sm">navigation</span>
            </div>
            <div class="text-[11px] text-slate-400 mt-0.5">Cek Posko Terdekat</div>
          </button>
        </div>
      </div>

    </div>


    <!-- CUACA & ANGIN REAL-TIME WILAYAH RAWAN BENCANA (OPEN-METEO & WINDY LIVE) -->
    <div class="bg-slate-900/90 backdrop-blur-xl border border-white/15 rounded-2xl p-4 sm:p-5 mb-4 shadow-xl">
      <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-white/10">
        <div class="flex items-center gap-2.5">
          <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-500"></span>
          </span>
          <span class="text-xs font-bold text-cyan-400 uppercase tracking-wider">CUACA &amp; ANGIN WILAYAH RAWAN (LIVE SATELIT)</span>
          <span id="weatherUpdateTime" class="text-[11px] text-slate-400 bg-white/5 px-2 py-0.5 rounded-md hidden sm:inline">Pembaruan otomatis tiap 10 mnt</span>
        </div>
        
        <!-- Action Buttons: RainViewer Radar & Windy Live -->
        <div class="flex items-center gap-2">
          <button type="button" id="btnToggleRainRadar" onclick="toggleRainRadar()" class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/15 hover:border-cyan-500/50 flex items-center gap-1.5 transition" title="Tampilkan/Sembunyikan Lapisan Radar Hujan pada Peta">
            <span class="material-symbols-outlined text-sm text-cyan-400">water_drop</span>
            <span id="radarBtnText">Radar Hujan (Live)</span>
          </button>
          <button type="button" onclick="openWindyModal()" class="text-xs font-semibold px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white shadow-lg shadow-cyan-500/20 flex items-center gap-1.5 transition" title="Buka Peta Satelit Angin & Badai Interaktif Windy.com">
            <span class="material-symbols-outlined text-sm">cyclone</span>
            <span>Satelit Angin (Windy Live)</span>
          </button>
        </div>
      </div>

      <!-- Horizontal scrolling weather cards -->
      <div id="weatherCardsContainer" class="flex items-stretch gap-3 overflow-x-auto py-2.5 scrollbar-none">
        <div class="min-w-[200px] p-3 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-400 flex items-center gap-2 animate-pulse">
          <span class="material-symbols-outlined text-cyan-400">cloud_sync</span>
          <span>Mengambil data cuaca satelit...</span>
        </div>
      </div>
    </div>

    <!-- FILTER BAR & SEARCH CONTROLS -->
    <div class="bg-slate-900/80 backdrop-blur-md border border-white/10 rounded-2xl p-3 sm:p-4 mb-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
      
      <!-- Filter Buttons (Horizontal scroll on mobile) -->
      <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none text-xs font-semibold">
        <button type="button" onclick="filterMapLayer('all')" id="btnFilterAll" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-blue-600 text-white shadow-lg transition">
          Semua Titik
        </button>
        <button type="button" onclick="filterMapLayer('gunung')" id="btnFilterGunung" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition flex items-center gap-1.5">
          <span class="text-sm">🌋</span>
          <span>Gunung Api (7 Siaga)</span>
        </button>
        <button type="button" onclick="filterMapLayer('gempa')" id="btnFilterGempa" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-rose-500"></span>
          <span>Gempa BMKG</span>
        </button>
        <button type="button" onclick="filterMapLayer('posko')" id="btnFilterPosko" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-blue-500"></span>
          <span>Posko Evakuasi</span>
        </button>
        <button type="button" onclick="filterMapLayer('rs')" id="btnFilterRs" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>RS Rujukan</span>
        </button>
        <button type="button" onclick="filterMapLayer('bpbd')" id="btnFilterBpbd" class="filter-map-btn shrink-0 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-purple-500"></span>
          <span>Kantor BPBD / SAR</span>
        </button>
      </div>

      <!-- Search Box & Reset Button -->
      <div class="flex items-center gap-2 shrink-0">
        <div class="relative flex-1 md:w-60">
          <input type="text" id="mapSearchInput" onkeyup="handleMapSearch(event)" placeholder="Cari kota / posko..." class="w-full bg-white/5 border border-white/15 rounded-xl pl-9 pr-3 py-2 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
          <span class="material-symbols-outlined text-slate-400 text-sm absolute left-3 top-2.5">search</span>
        </div>
        <button type="button" onclick="resetMapView()" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-xl text-xs text-slate-300 flex items-center gap-1 transition" title="Reset Pandangan Peta Indonesia">
          <span class="material-symbols-outlined text-sm">restart_alt</span>
          <span class="hidden sm:inline">Reset Peta</span>
        </button>
      </div>

    </div>

    <!-- PETA INTERAKTIF CONTAINER (LEAFLET.JS) -->
    <div class="relative w-full rounded-2xl md:rounded-3xl overflow-hidden border border-white/20 shadow-2xl bg-slate-900">
      
      <!-- Leaflet Map Mount Point -->
      <div id="disasterMap" class="w-full h-[420px] sm:h-[500px] md:h-[600px] z-10"></div>

      <!-- Map Overlay Legend (Bottom Left) -->
      <div class="absolute bottom-4 left-4 z-20 bg-slate-950/90 backdrop-blur-md border border-white/15 rounded-xl p-3 text-[11px] text-slate-300 shadow-xl hidden sm:block pointer-events-none">
        <div class="font-bold text-white mb-2 flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sm text-blue-400">layers</span>
          <span>Legenda Titik Peta</span>
        </div>
        <div class="space-y-1.5">
          <div class="flex items-center gap-2">
            <span class="text-xs">🌋</span>
            <span>Gunung Api Siaga (Radius Bahaya)</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-rose-500 border border-white/60 inline-block shrink-0 animate-pulse"></span>
            <span>Gempa Terkini BMKG</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-blue-500 border border-white/60 inline-block shrink-0"></span>
            <span>Posko Evakuasi Utama</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white/60 inline-block shrink-0"></span>
            <span>Rumah Sakit Rujukan</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-purple-500 border border-white/60 inline-block shrink-0"></span>
            <span>Kantor BPBD &amp; SAR</span>
          </div>
        </div>
      </div>

    </div>

    <!-- QUICK LIST SLIDER / BENTO CARDS OF EVACUATION POINTS -->
    <div class="mt-6">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400 text-lg">near_me</span>
          <h3 class="text-sm font-bold text-white">Daftar Titik Posko Siaga Terdata</h3>
          <span class="text-xs text-slate-400">(Klik untuk menuju lokasi di peta)</span>
        </div>
      </div>
      
      <div id="poskoQuickList" class="flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2 scrollbar-none">
        <!-- Injected via JavaScript from api_posko.php -->
        <div class="min-w-[260px] p-4 rounded-xl bg-slate-900 border border-white/10 text-xs text-slate-400 animate-pulse">
          Memuat daftar posko siaga...
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ==================== SEKSI 3: PANDUAN ANTISIPASI & KESIAPSIAGAAN (#antisipasi) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#fef3c7] via-[#ecfdf5] to-[#eff6ff] relative" id="antisipasi">
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop">
<div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
<span class="inline-block px-3.5 py-1 rounded-full bg-secondary/15 text-secondary font-label-badge text-label-badge uppercase tracking-widest mb-3">
          KESIAPSIAGAAN KELUARGA
        </span>
<h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-on-surface mb-3 md:mb-4 font-bold">
          Panduan Antisipasi &amp; Aksi Nyata Kesiapsiagaan
        </h2>
<p class="font-body-md text-xs sm:text-sm md:text-body-md text-on-surface-variant">
          Struktur mitigasi berkesinambungan sebelum, saat, hingga setelah bencana melanda wilayah tempat tinggal Anda.
        </p>
</div>
<!-- 3 Stages Timeline Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 md:gap-8 mb-12 md:mb-20">
<!-- Pra-Bencana -->
<div class="p-5 sm:p-space-lg rounded-2xl bg-surface-container-lowest/80 backdrop-blur-md border border-outline-variant/40 shadow-sm relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full flex items-start justify-end p-4">
<span class="font-display-hero text-2xl text-primary/30">01</span>
</div>
<div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center mb-4">
<span class="material-symbols-outlined">rule</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Pra-Bencana</h3>
<p class="text-xs text-primary font-bold uppercase tracking-wider mb-4">Fase Mitigasi &amp; Pencegahan</p>
<ul class="space-y-3 font-body-sm text-xs sm:text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-base">check_circle</span>
<span>Identifikasi jalur evakuasi resmi dan tentukan titik kumpul aman keluarga.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-base">check_circle</span>
<span>Kencangkan furnitur berat (lemari, rak) ke dinding agar tidak mudah tumbang.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-base">check_circle</span>
<span>Siapkan Tas Siaga Bencana (72 jam) di dekat pintu keluar utama rumah.</span>
</li>
</ul>
</div>
<!-- Saat Terjadi Bencana -->
<div class="p-5 sm:p-space-lg rounded-2xl bg-surface-container-lowest/80 backdrop-blur-md border border-outline-variant/40 shadow-sm relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-tertiary/5 rounded-bl-full flex items-start justify-end p-4">
<span class="font-display-hero text-2xl text-tertiary/30">02</span>
</div>
<div class="w-10 h-10 rounded-lg bg-tertiary text-on-tertiary flex items-center justify-center mb-4">
<span class="material-symbols-outlined">crisis_alert</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Saat Bencana</h3>
<p class="text-xs text-tertiary font-bold uppercase tracking-wider mb-4">Fase Tanggap Darurat</p>
<ul class="space-y-3 font-body-sm text-xs sm:text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-base">check_circle</span>
<span>Tetap tenang dan kendalikan kepanikan agar pikiran jernih mengambil keputusan.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-base">check_circle</span>
<span>Padamkan saklar listrik utama serta kompor gas sebelum meninggalkan tempat.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-base">check_circle</span>
<span>Jangan gunakan lift; selalu gunakan tangga darurat saat keluar dari gedung bertingkat.</span>
</li>
</ul>
</div>
<!-- Pasca-Bencana -->
<div class="p-5 sm:p-space-lg rounded-2xl bg-surface-container-lowest/80 backdrop-blur-md border border-outline-variant/40 shadow-sm relative overflow-hidden">
<div class="absolute top-0 right-0 w-24 h-24 bg-secondary/5 rounded-bl-full flex items-start justify-end p-4">
<span class="font-display-hero text-2xl text-secondary/30">03</span>
</div>
<div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center mb-4">
<span class="material-symbols-outlined">health_and_safety</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Pasca-Bencana</h3>
<p class="text-xs text-secondary font-bold uppercase tracking-wider mb-4">Fase Pemulihan Awal</p>
<ul class="space-y-3 font-body-sm text-xs sm:text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Periksa kondisi fisik diri sendiri dan orang sekitar terhadap potensi luka robek.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Waspadai korsleting kabel terkelupas serta retakan dinding struktur rapuh.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Dengarkan saluran komunikasi resmi radio/BMKG untuk perkembangan informasi lanjutan.</span>
</li>
</ul>
</div>
</div>
<!-- Tas Siaga Bencana Interactive Checklist Module -->
<div class="rounded-2xl sm:rounded-3xl bg-surface-container-lowest/90 backdrop-blur-xl border border-outline-variant/30 p-5 sm:p-8 md:p-10 shadow-lg">
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 sm:gap-6 mb-6 sm:mb-8">
<div>
<div class="inline-flex items-center gap-2 text-secondary font-bold text-xs uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-lg">backpack</span>
<span>Standar BNPB &amp; Palang Merah</span>
</div>
<h3 class="font-headline-md text-xl sm:text-headline-md text-on-surface font-bold">Daftar Tas Siaga Bencana (72 Hours Survival Kit)</h3>
<p class="font-body-md text-xs sm:text-body-md text-on-surface-variant">Pastikan ransel tahan air Anda berisi 6 kompartemen esensial ini sebelum keadaan darurat:</p>
</div>
<div class="px-4 py-2 sm:px-5 sm:py-3 rounded-xl sm:rounded-2xl bg-secondary-container/30 text-on-secondary-container font-label-btn text-xs sm:text-label-btn flex items-center gap-2">
<span class="material-symbols-outlined text-base sm:text-xl">verified</span>
<span>Wajib Diperiksa Tiap 6 Bulan</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
<!-- Item 1 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Dokumen Penting Kedap Air</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">KTP, KK, Ijazah, Polis Asuransi, serta sertifikat tanah yang dibungkus plastik zippel.</div>
</div>
</label>
<!-- Item 2 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Kotak P3K &amp; Obat Rutin Pribadi</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">Plester, betadine, perban, parasetamol, serta persediaan obat resep bagi lansia.</div>
</div>
</label>
<!-- Item 3 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Makanan Siap Santap &amp; Air Minum</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">Biskuit berkalori tinggi, makanan kaleng ringkas, dan air mineral botol steril minimal 3 liter.</div>
</div>
</label>
<!-- Item 4 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Senter &amp; Baterai Cadangan</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">Penerangan darurat LED tahan guncangan saat jaringan kelistrikan padam total.</div>
</div>
</label>
<!-- Item 5 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Peluit Penyelamat (Rescue Whistle)</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">Alat pemancar sinyal suara darurat berfrekuensi tinggi untuk menarik atensi tim SAR.</div>
</div>
</label>
<!-- Item 6 -->
<label class="flex items-start gap-3 p-3.5 sm:p-4 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer border border-outline-variant/20">
<input checked="" class="mt-1 rounded text-primary focus:ring-primary h-4 w-4" type="checkbox">
<div>
<div class="font-headline-sm text-xs sm:text-sm text-on-surface font-semibold">Powerbank &amp; Radio Saku FM/AM</div>
<div class="text-[11px] sm:text-xs text-on-surface-variant">Menjaga perangkat gawai tetap aktif serta menyimak siaran darurat frekuensi darat.</div>
</div>
</label>
</div>
</div>
</div>
</section>
<!-- ==================== SEKSI 4: FASE EVALUASI & PEMULIHAN (#evaluasi) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#e0e7ff] via-[#f3e8ff] to-[#f8fafc] relative" id="evaluasi">
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop">
<div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
<span class="inline-block px-3.5 py-1 rounded-full bg-primary-container/10 text-primary font-label-badge text-label-badge uppercase tracking-widest mb-3">
          PASCABENCANA &amp; TANGGUNG JAWAB SOSIAL
        </span>
<h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-on-surface mb-3 md:mb-4 font-bold">
          Fase Evaluasi &amp; Rekonstruksi Berkelanjutan
        </h2>
<p class="font-body-md text-xs sm:text-sm md:text-body-md text-on-surface-variant">
          Empat pilar pemulihan pascabencana untuk mengembalikan kestabilan sosial ekonomi dan membangun ketahanan masyarakat yang lebih adaptif.
        </p>
</div>
<!-- 4 Core Pillars (Styling matching reference aesthetic cleanly) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 max-w-5xl mx-auto">
<!-- Pillar 1: Impact -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest/85 backdrop-blur-md border border-outline-variant/30 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-start gap-4 sm:gap-5">
<div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-2xl sm:text-3xl">view_in_ar</span>
</div>
<div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1.5 sm:mb-2 font-bold">Impact</h3>
<p class="font-body-md text-xs sm:text-body-md text-on-surface-variant leading-relaxed mb-3">
              Evaluasi mendalam mengenai dampak sosial, psikologis, dan kerugian ekonomi yang ditimbulkan serta pemetaan komprehensif bagi kebutuhan primer pengungsi.
            </p>
<div class="text-xs text-primary font-semibold flex items-center gap-1">
<span>Audit Kerusakan &amp; Kerugian Wilayah</span>
<span class="material-symbols-outlined text-sm">trending_flat</span>
</div>
</div>
</div>
<!-- Pillar 2: Response -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest/85 backdrop-blur-md border border-outline-variant/30 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-start gap-4 sm:gap-5">
<div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-tertiary-fixed/60 text-tertiary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-2xl sm:text-3xl">ecg_heart</span>
</div>
<div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1.5 sm:mb-2 font-bold">Response</h3>
<p class="font-body-md text-xs sm:text-body-md text-on-surface-variant leading-relaxed mb-3">
              Evaluasi kecepatan tanggap darurat, efektivitas rantai logistik bantuan pangan, serta koordinasi lintas lembaga medis lapangan dan tim SAR.
            </p>
<div class="text-xs text-tertiary font-semibold flex items-center gap-1">
<span>Kecepatan Distribusi Logistik</span>
<span class="material-symbols-outlined text-sm">trending_flat</span>
</div>
</div>
</div>
<!-- Pillar 3: Preparedness -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest/85 backdrop-blur-md border border-outline-variant/30 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-start gap-4 sm:gap-5">
<div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-secondary-fixed/60 text-secondary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-2xl sm:text-3xl">assignment</span>
</div>
<div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1.5 sm:mb-2 font-bold">Preparedness</h3>
<p class="font-body-md text-xs sm:text-body-md text-on-surface-variant leading-relaxed mb-3">
              Penyempurnaan sistem sensor peringatan dini (Early Warning System), kurikulum simulasi bencana bagi sekolah, serta literasi mitigasi warga.
            </p>
<div class="text-xs text-secondary font-semibold flex items-center gap-1">
<span>Peningkatan Ketangguhan Komunitas</span>
<span class="material-symbols-outlined text-sm">trending_flat</span>
</div>
</div>
</div>
<!-- Pillar 4: Recovery -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest/85 backdrop-blur-md border border-outline-variant/30 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col sm:flex-row items-start gap-4 sm:gap-5">
<div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#ede9fe] text-[#6d28d9] flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-2xl sm:text-3xl">home_repair_service</span>
</div>
<div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1.5 sm:mb-2 font-bold">Recovery</h3>
<p class="font-body-md text-xs sm:text-body-md text-on-surface-variant leading-relaxed mb-3">
              Rekonstruksi hunian tetap bersertifikasi tahan gempa, pemulihan sarana air bersih, dan pendampingan trauma healing bagi anak-anak terdampak.
            </p>
<div class="text-xs text-[#6d28d9] font-semibold flex items-center gap-1">
<span>Pembangunan Kembali yang Lebih Baik</span>
<span class="material-symbols-outlined text-sm">trending_flat</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ==================== SEKSI 5: KISAH, REFLEKSI & INSPIRASI (#inspirasi) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#0f172a] via-[#1e293b] to-[#0f172a] text-on-primary relative overflow-hidden" id="inspirasi">
<!-- Subtle Isometric Grid Pattern Overlay -->
<div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#38bdf8 1px, transparent 1px); background-size: 32px 32px;"></div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop relative z-10">
<div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
<span class="inline-block px-3.5 py-1 rounded-full bg-primary-container/30 text-surface-variant font-label-badge text-label-badge uppercase tracking-widest mb-3 border border-surface-container-lowest/15">
          REFLEKSI &amp; NILAI KEMANUSIAAN
        </span>
<h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-surface-container-lowest mb-3 md:mb-4 font-bold">
          Suara Kemanusiaan &amp; Refleksi Bersama
        </h2>
<p class="font-body-md text-xs sm:text-sm md:text-body-md text-surface-variant leading-relaxed">
          Kutipan bermakna yang memperkuat komitmen kita untuk senantiasa hadir dan saling menguatkan dalam menghadapi ujian alam.
        </p>
</div>
<!-- Inspirational Quotes Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6 max-w-6xl mx-auto">

<?php foreach ($quotes as $quote): ?>

<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest/5 backdrop-blur-xl border border-surface-container-lowest/15 hover:border-primary-fixed/40 transition-all duration-300 flex flex-col justify-between">
<div>
<span class="material-symbols-outlined text-3xl sm:text-4xl text-primary-fixed mb-3 sm:mb-4">format_quote</span>
<p class="font-headline-sm text-sm sm:text-headline-sm font-normal italic text-surface-container-high mb-6 sm:mb-8 leading-relaxed">
              "<?php echo htmlspecialchars($quote["quote_text"]); ?>"
            </p>
</div>
<div class="flex items-center gap-3.5 sm:gap-4 pt-3.5 sm:pt-4 border-t border-surface-container-lowest/10">
<div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center text-xs sm:text-sm shadow-md shrink-0">
              <?php echo strtoupper(substr($quote["quote_author"],0,2)); ?>
            </div>
<div>
<div class="font-headline-sm text-xs sm:text-sm text-surface-bright font-semibold"><?php echo htmlspecialchars($quote["quote_author"]); ?></div>
<div class="text-xs text-secondary-fixed"></div>
</div>
</div>
</div>

<?php endforeach; ?>

</div>
</div>
</section>

<!-- ==================== SEKSI 6: TIM PENGEMBANG (#tim) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#f8fafc] via-[#eef2ff] to-[#f0f4f8] relative" id="tim">
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop">
<div class="text-center max-w-3xl mx-auto mb-10 md:mb-16">
<span class="inline-block px-3.5 py-1 rounded-full bg-primary/10 text-primary font-label-badge text-label-badge uppercase tracking-widest mb-3">
          DI BALIK LAYAR
        </span>
<h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-on-surface mb-3 md:mb-4 font-bold">
          Tim Pengembang SafeSiaga
        </h2>
<p class="font-body-md text-xs sm:text-sm md:text-body-md text-on-surface-variant">
          Mahasiswa Sistem Informasi yang berdedikasi membangun platform edukasi mitigasi bencana demi masyarakat Indonesia yang lebih tangguh dan berdaya.
        </p>
</div>
<!-- Developer Team Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 max-w-5xl mx-auto">
<!-- Member 1: Yuma Eka -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest shadow-sm hover:shadow-xl border border-outline-variant/30 text-center transition-all duration-300 group">
<div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full overflow-hidden mb-4 sm:mb-6 p-1 bg-gradient-to-tr from-primary to-secondary-container shadow-md group-hover:scale-105 transition-transform duration-300">
<img class="w-full h-full object-cover rounded-full" src="assets/yuma.jpeg" alt="Foto Profil Yuma Eka">
</div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1 font-bold">Yuma Eka</h3>
<span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mb-3 sm:mb-4">Lead Developer</span>
<p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant mb-4 sm:mb-6 leading-relaxed">
            Pengembangan backend, arsitektur frontend interaktif, integrasi database darurat, dan keandalan performa sistem.
          </p>
<div class="flex items-center justify-center gap-3 text-on-surface-variant">
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">code</span>
</a>
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">share</span>
</a>
</div>
</div>
<!-- Member 2: Thaqif Haris -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest shadow-sm hover:shadow-xl border border-outline-variant/30 text-center transition-all duration-300 group">
<div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full overflow-hidden mb-4 sm:mb-6 p-1 bg-gradient-to-tr from-primary-container to-tertiary-fixed shadow-md group-hover:scale-105 transition-transform duration-300">
<img class="w-full h-full object-cover rounded-full" src="assets/thaqep.jpeg" alt="Foto Profil Thaqif Haris">
</div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1 font-bold">Thaqif Haris</h3>
<span class="inline-block px-3 py-1 rounded-full bg-secondary/10 text-secondary text-xs font-semibold mb-3 sm:mb-4">UI/UX Designer</span>
<p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant mb-4 sm:mb-6 leading-relaxed">
            Riset pengguna, perancangan desain antarmuka responsif, kurasi visual, perancangan prototipe interaktif, dan identitas merek.
          </p>
<div class="flex items-center justify-center gap-3 text-on-surface-variant">
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">brush</span>
</a>
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">share</span>
</a>
</div>
</div>
<!-- Member 3: Latiful Qolbi -->
<div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-container-lowest shadow-sm hover:shadow-xl border border-outline-variant/30 text-center transition-all duration-300 group">
<div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full overflow-hidden mb-4 sm:mb-6 p-1 bg-gradient-to-tr from-tertiary to-secondary shadow-md group-hover:scale-105 transition-transform duration-300">
<img class="w-full h-full object-cover rounded-full" src="assets/obi.jpeg" alt="Foto Profil Latiful Qolbi (Obi)">
</div>
<h3 class="font-headline-md text-lg sm:text-headline-md text-on-surface mb-1 font-bold">Latiful Qolbi</h3>
<span class="inline-block px-3 py-1 rounded-full bg-tertiary/10 text-tertiary text-xs font-semibold mb-3 sm:mb-4">Content Writer</span>
<p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant mb-4 sm:mb-6 leading-relaxed">
            Penyusunan materi edukasi berbasis riset resmi BMKG dan BNPB, standarisasi komunikasi krisis, serta penulisan panduan mitigasi.
          </p>
<div class="flex items-center justify-center gap-3 text-on-surface-variant">
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-tertiary hover:text-on-tertiary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">edit_note</span>
</a>
<a class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-tertiary hover:text-on-tertiary flex items-center justify-center transition-colors" href="#tim">
<span class="material-symbols-outlined text-sm">share</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- ==================== SEKSI 7: FORM SARAN & MASUKAN (#saran) ==================== -->
<section class="py-16 md:py-32 bg-gradient-to-b from-[#f0f4f8] via-[#e2e8f0] to-[#cbd5e1] relative" id="saran">
<div class="max-w-4xl mx-auto px-4 sm:px-gutter">
<!-- Dark Elevated Glass Container matching style rules -->
<div class="rounded-2xl sm:rounded-3xl bg-[#0f172a] text-on-primary p-5 sm:p-8 md:p-14 shadow-2xl border border-surface-container-lowest/15 relative overflow-hidden">
<div class="relative z-10 text-center max-w-2xl mx-auto mb-6 sm:mb-10">
<h2 class="font-headline-lg text-2xl sm:text-3xl md:text-headline-lg text-surface-container-lowest mb-2 sm:mb-3 font-bold">Ada Saran untuk Kami?</h2>
<p class="font-body-md text-xs sm:text-sm md:text-body-md text-surface-variant">
            Kami terus berkembang. Sampaikan kritik, tanggapan, atau rekomendasi fitur edukasi Anda untuk melindungi masyarakat lebih baik lagi.
          </p>
</div>
<form id="saranForm" class="relative z-10 space-y-4 sm:space-y-6 max-w-2xl mx-auto" method="POST" action="kirim_saran.php">
<?php if (isset($_GET['submitted'])): ?>
  <script>
    alert('Terima kasih! Pesan dan saran Anda telah tersimpan untuk peningkatan SafeSiaga.');
    if (window.history.replaceState) {
      window.history.replaceState(null, '', window.location.pathname + '#saran');
    }
  </script>
  <div class="p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 flex items-center gap-2 mb-4 animate-fade-in">
    <span class="material-symbols-outlined text-base sm:text-lg text-emerald-400">check_circle</span>
    <span>Terima kasih! Pesan dan saran Anda telah tersimpan untuk peningkatan SafeSiaga.</span>
  </div>
<?php elseif (isset($_GET['error'])): ?>
  <script>
    alert('Gagal mengirim saran. Pastikan semua data terisi dengan benar.');
    if (window.history.replaceState) {
      window.history.replaceState(null, '', window.location.pathname + '#saran');
    }
  </script>
  <div class="p-3.5 sm:p-4 rounded-xl text-xs sm:text-sm font-medium bg-rose-500/20 border border-rose-400/40 text-rose-200 flex items-center gap-2 mb-4 animate-fade-in">
    <span class="material-symbols-outlined text-base sm:text-lg text-rose-400">error</span>
    <span>Mohon lengkapi nama, email valid, dan pesan Anda sebelum mengirim.</span>
  </div>
<?php endif; ?>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
<div>
<label class="block font-headline-sm text-xs font-semibold text-surface-container-high mb-1.5 sm:mb-2" for="name">Nama Lengkap</label>
<input class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl bg-surface-container-lowest/10 border border-surface-container-lowest/20 text-on-primary placeholder-surface-variant/50 focus:border-primary-container focus:ring-2 focus:ring-primary-container/40 outline-none transition-all text-xs sm:text-sm" id="name" name="nama" placeholder="Masukkan nama Anda..." required="" type="text">
</div>
<div>
<label class="block font-headline-sm text-xs font-semibold text-surface-container-high mb-1.5 sm:mb-2" for="email">Email</label>
<input class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl bg-surface-container-lowest/10 border border-surface-container-lowest/20 text-on-primary placeholder-surface-variant/50 focus:border-primary-container focus:ring-2 focus:ring-primary-container/40 outline-none transition-all text-xs sm:text-sm" id="email" name="email" placeholder="nama@email.com" required="" type="email">
</div>
</div>
<div>
<label class="block font-headline-sm text-xs font-semibold text-surface-container-high mb-1.5 sm:mb-2" for="message">Pesan &amp; Saran</label>
<textarea class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl bg-surface-container-lowest/10 border border-surface-container-lowest/20 text-on-primary placeholder-surface-variant/50 focus:border-primary-container focus:ring-2 focus:ring-primary-container/40 outline-none transition-all resize-none text-xs sm:text-sm" id="message" name="pesan" placeholder="Tuliskan masukan Anda di sini..." required="" rows="4"></textarea>
</div>
<button id="saranSubmitBtn" class="w-full py-3 sm:py-3.5 px-6 sm:px-8 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-btn text-xs sm:text-label-btn shadow-lg hover:shadow-xl transition-all duration-200 active:scale-98 flex items-center justify-center gap-2" type="submit">
<span>Kirim Pesan</span>
<span class="material-symbols-outlined text-base sm:text-lg">send</span>
</button>
</form>
</div>
</div>
</section>
<!-- ==================== FOOTER (Shared Component Execution) ==================== -->
<footer class="bg-surface-container-high dark:bg-inverse-surface border-t border-outline-variant/30">
<!-- Main Footer Information & Contact Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop py-10 md:py-space-xl grid grid-cols-1 md:grid-cols-4 gap-6 sm:gap-8">
<div class="md:col-span-2">
<a class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary flex items-center gap-space-xs mb-3" href="#home"><img alt="SafeSiaga Logo" class="h-8 md:h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuADKdxB2muk-XCGJEeU42vublY6sVk_od3GaeDvxf5DoqHthgsQhs3FB1sylZwG4AjFjmiml3jkk-OY6zeFdHZ4jesklRGyOp0Ig2lZwVpHQTEG_9At4mJuWKPUJf7oBO6ljhPn3nLxZpX2NYnVTav0ifkoVgsV7koKl6xSMrq1qeTylAzsg7zeql5EX4rJM5-kh13N9-ooqRT1rnY5T9bTOXURrgT_RnrnIz6cfgtMMF1QmjsyOEQ-MZZCvjJUp6P0Rg"></a>
<p class="font-body-sm text-xs sm:text-body-sm text-on-surface-variant dark:text-surface-variant max-w-sm mb-4 leading-relaxed">
          Pusat literasi terbuka mitigasi bencana berbasis web independen untuk mendampingi keluarga Indonesia agar senantiasa siap siaga, tenang, dan selamat.
        </p>
<div class="flex items-center gap-3">
<span class="px-2.5 py-1 rounded bg-secondary-container/40 text-on-secondary-container text-xs font-semibold">Siaga Bencana 24/7</span>
<span class="px-2.5 py-1 rounded bg-primary-fixed text-on-primary-fixed text-xs font-semibold">Inklusif &amp; Gratis</span>
</div>
</div>
<!-- Quick Links -->
<div>
<h4 class="font-headline-sm text-sm font-bold text-primary dark:text-inverse-primary mb-3">Navigasi Utama</h4>
<ul class="space-y-2 font-body-sm text-xs sm:text-body-sm">
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#home">Beranda</a></li>
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#ingat-kembali">Ayo Ingat</a></li>
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#ciri-ciri">Ciri Bencana</a></li>
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#antisipasi">Panduan Antisipasi</a></li>
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#evaluasi">Fase Evaluasi</a></li>
  <li><a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#tim">Tim Pengembang</a></li>
  <li><a class="text-primary font-bold hover:underline flex items-center gap-1" href="quiz.php"><span>Kuis AI &amp; E-Sertifikat</span> <span class="text-[10px] bg-primary/15 text-primary px-1.5 py-0.2 rounded-full uppercase">Baru</span></a></li>
</ul>
</div>
<!-- Emergency Hotlines -->
<div>
<h4 class="font-headline-sm text-sm font-bold text-primary dark:text-inverse-primary mb-3">Kontak Darurat BNPB</h4>
<ul class="space-y-2 font-body-sm text-xs sm:text-body-sm text-on-surface-variant dark:text-surface-variant">
<li class="flex items-center justify-between py-1 border-b border-outline-variant/20">
<span>BNPB Pusat</span>
<span class="font-bold text-primary dark:text-inverse-primary">117</span>
</li>
<li class="flex items-center justify-between py-1 border-b border-outline-variant/20">
<span>Basarnas (SAR)</span>
<span class="font-bold text-primary dark:text-inverse-primary">115</span>
</li>
<li class="flex items-center justify-between py-1 border-b border-outline-variant/20">
<span>Polisi Darurat</span>
<span class="font-bold text-primary dark:text-inverse-primary">110</span>
</li>
<li class="flex items-center justify-between py-1">
<span>Ambulans Medis</span>
<span class="font-bold text-primary dark:text-inverse-primary">118 / 119</span>
</li>
</ul>
</div>
</div>
<!-- Bottom Copyright Shell Layout from JSON -->
<div class="border-t border-outline-variant/30">
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-gutter-desktop py-space-md flex flex-col md:flex-row justify-between items-center gap-space-md font-body-sm text-xs sm:text-body-sm text-on-surface-variant dark:text-surface-variant">
<div>
          © 2025 SafeSiaga Indonesia. Bersama Membangun Negeri Siaga Bencana.
        </div>
<div class="flex items-center gap-6 text-xs">
<a class="hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#home"><img alt="SafeSiaga Logo" class="h-8 md:h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuADKdxB2muk-XCGJEeU42vublY6sVk_od3GaeDvxf5DoqHthgsQhs3FB1sylZwG4AjFjmiml3jkk-OY6zeFdHZ4jesklRGyOp0Ig2lZwVpHQTEG_9At4mJuWKPUJf7oBO6ljhPn3nLxZpX2NYnVTav0ifkoVgsV7koKl6xSMrq1qeTylAzsg7zeql5EX4rJM5-kh13N9-ooqRT1rnY5T9bTOXURrgT_RnrnIz6cfgtMMF1QmjsyOEQ-MZZCvjJUp6P0Rg"></a>
<a class="hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#home"><img alt="SafeSiaga Logo" class="h-8 md:h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuADKdxB2muk-XCGJEeU42vublY6sVk_od3GaeDvxf5DoqHthgsQhs3FB1sylZwG4AjFjmiml3jkk-OY6zeFdHZ4jesklRGyOp0Ig2lZwVpHQTEG_9At4mJuWKPUJf7oBO6ljhPn3nLxZpX2NYnVTav0ifkoVgsV7koKl6xSMrq1qeTylAzsg7zeql5EX4rJM5-kh13N9-ooqRT1rnY5T9bTOXURrgT_RnrnIz6cfgtMMF1QmjsyOEQ-MZZCvjJUp6P0Rg"></a>
<a class="hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#saran">Pusat Bantuan Mitigasi</a>
</div>
</div>
</div>
</footer>
<!-- Vanilla JavaScript for Navigation & Interactive Modal Dialog -->
<script>
    // Data Kamus Edukasi Lengkap untuk Pop-up Modal Interaktif
    const disasterDatabase = {
      'gempa': {
        title: 'Gempa Bumi (Tektonik & Vulkanik)',
        riskBadge: 'Tingkat: Tinggi',
        riskClass: 'bg-error text-on-error',
        category: 'Kategori Bahaya Geologis & Ring of Fire',
        icon: 'earthquake',
        iconBg: 'bg-primary text-on-primary',
        mainImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBCFG9ycD6ehRNUFGsAJylqxPhmg8sjAUm9Ehf_Qblg0Ttfd2XHH7f45fpSAaQAbPvVqzXMaot6tZo0_M8Jnc-P4FefUGbIULFF8B7vevs68ZAp3pifJNC5iBxPsuz13uj3KgtaT5HFwMt4WvRztgGfqzyshxeOCzw6gOEP2Ib6LqHWLCKqgJrQsmhyRxy9fjqVW1jPC_VKF3nFJnSSDpKC7pLBB6ixskddegtv30xY6g6WZjShZK-t',
        mainImgCap: 'Dokumentasi Kerusakan Struktur Jalan & Pemukiman',
        secImg: 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Simulasi Evakuasi Perlindungan Kepala Mandiri',
        desc: 'Indonesia dilalui tiga lempeng tektonik utama dunia: Indo-Australia, Eurasia, dan Pasifik. Energi tektonik yang terkumpul di zona subduksi dan sesar geser darat (seperti Sesar Semangko dan Palu-Koro) terlepas mendadak menghasilkan getaran gempa destruktif.',
        signs: [
          'Hewan peliharaan dan ternak menunjukkan kegelisahan ekstrem sebelum getaran terasa.',
          'Suara gemuruh berfrekuensi rendah mendahului gelombang P (primer) beberapa detik.',
          'Lampu gantung berayun, perabotan berderit keras, dan air di wadah bergelombang.',
          'Turunnya level air sumur atau berubah menjadi keruh berlumpur mendadak.'
        ],
        causes: [
          'Tumbukan lempeng tektonik laut menunjam lempeng benua (Megathrust).',
          'Patahan atau sesar aktif dangkal di daratan (menghasilkan kerusakan lokal sangat tinggi).',
          'Pergerakan magma cair di bawah tubuh gunung api aktif menjelang letusan.'
        ],
        time0: 'Merunduk (Drop), Lindungi kepala dan leher di bawah meja kokoh (Cover), dan Bertahan pegang kaki meja (Hold On). Jauhi kaca, cermin, dan lemari tinggi.',
        time2: 'Setelah guncangan mereda, segera matikan sekering listrik dan cabut regulator gas elpiji. Keluar gedung dengan tertib melewati tangga darurat, jangan gunakan lift!',
        timeEvac: 'Kumpul di lapangan terbuka lapang, hindari tiang listrik, pohon rapuh, atau dinding miring. Bila berada di dekat pantai dan gempa >20 detik, segera evakuasi ke bukit tanpa menunggu sirine.',
        zoneTitle: 'Zona Risiko Sesar & Megathrust Tinggi:',
        zoneDesc: 'Pesisir barat Sumatera, selatan Pulau Jawa, Bali, NTB, NTT, Selat Makassar, Sesar Palu, serta busur kepulauan Maluku.'
      },
      'tsunami': {
        title: 'Tsunami Samudera & Pesisir',
        riskBadge: 'Tingkat: Kritis',
        riskClass: 'bg-error text-on-error',
        category: 'Gelombang Kejut Hidrologis Laut Lepas',
        icon: 'tsunami',
        iconBg: 'bg-secondary text-on-secondary',
        mainImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCiN0jUwYbJ8e9zqWMfJ0nYSRyw-ETUy5up35bE-U9zXdRloKaNJcXX3kySUFR1egD404uWL6HiNo25kNP-9Kpo4QcKzppuq8zCkpjz1f0hyFAVcj-6Ons52hbJ0oj4jiZSEXabXc_Hg8sL-xUQPYXMbkSnJkHN_PysDjHmcoN0XtOh1YUUCqvr-vQjwJiOd_rI39Blkgr4_QP1M3QBCtHM17M5ExOtfQAckknpl1zPZPDftRE9Ga8A',
        mainImgCap: 'Dokumentasi Terjangan Gelombang Tsunami Pesisir',
        secImg: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Rute Jalur Evakuasi Khusus Tsunami Pesisir',
        desc: 'Tsunami terjadi ketika deformasi vertikal dasar laut berskala besar menggeser volume massa air laut secara mendadak. Di perairan dalam kecepatannya melebihi 700 km/jam, namun melambat dan membubung puluhan meter saat memasuki garis pantai dangkal.',
        signs: [
          'Diawali dengan gempa bumi kuat (di atas 7.0 SR) atau gempa ayunan lambat yang berlangsung lama (>60 detik).',
          'Air laut pesisir surut sangat cepat dan jauh hingga ribuan meter hingga terumbu karang terekspos.',
          'Aroma belerang dan garam laut yang menusuk hidung sangat tajam.',
          'Suara dentuman gemuruh seperti suara pesawat jet supersonik atau ribuan kereta api melaju kencang.'
        ],
        causes: [
          'Gempa tektonik dasar laut dengan pergerakan sesar naik/turun (thrust fault) berkekuatan besar.',
          'Longsoran batuan masif bawah laut atau runtuhnya dinding gunung api laut (seperti Anak Krakatau).',
          'Erupsi kaldera bawah laut yang memicu gelombang desakan massa air kolosal.'
        ],
        time0: 'Terapkan rumus 20-20-20: Jika gempa terasa selama 20 detik, Anda punya waktu 20 menit untuk lari ke tempat dengan ketinggian minimal 20 meter.',
        time2: 'Tinggalkan semua harta benda! Hanya bawa Tas Siaga berukuran ringkas di punggung, bergerak cepat berjalan kaki ke dataran tinggi yang telah ditentukan.',
        timeEvac: 'Tetap berada di bukit atau bangunan evakuasi tsunami vertikal (TES) selama minimal 2 jam. Gelombang tsunami biasanya terdiri dari 3 hingga 5 gelombang berturut-turut yang seringkali gelombang kedua atau ketiga justru lebih tinggi.',
        zoneTitle: 'Wilayah Rentan Tsunami Indonesia:',
        zoneDesc: 'Mentawai, Pesisir Lampung, Selatan Banten, Pangandaran, Pantai Selatan DI Yogyakarta & Jatim, Banyuwangi, serta pesisir Papua barat.'
      },
      'gunung-meletus': {
        title: 'Gunung Meletus (Erupsi Vulkanik)',
        riskBadge: 'Tingkat: Waspada / Siaga',
        riskClass: 'bg-tertiary-container text-on-tertiary-container',
        category: 'Erupsi Magmatik & Awan Panas',
        icon: 'volcano',
        iconBg: 'bg-tertiary text-on-tertiary',
        mainImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCwJwPD6OJdOjQkufDakICGwGU4hqwZ5W4_cXiODSuHw2XwUEmHjKX7o63h-eMIgfhaBk_CNGoLg0JtP0xF8ZqEZwtF1MtSz3T-__UpmSoUm0Zp5bCEOC5QUb2yKSllI_95GdQCgjHejOS3st44LuU1YJ3EzAOLDUFW7u3n3n-t5biZ7Jar-KfM3Rq3fRbkM-pdfnLM5mTD1tMnhCETpI83EBPWPNtHYSCyq8MjbnHBXFryLQ2AJKQE',
        mainImgCap: 'Dokumentasi Awan Panas Guguran (Wedhus Gembel)',
        secImg: 'https://images.unsplash.com/photo-1578328819058-b69f3a3b0f6b?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Persiapan Masker N95 & Kacamata Pelindung Debu',
        desc: 'Indonesia memiliki 127 gunung api aktif tipe A. Erupsi melepaskan material piroklastik berupa bom vulkanik, pasir, gas beracun (CO2, SO2), dan awan panas berkecepatan 200 km/jam dengan suhu mencapai 600°C.',
        signs: [
          'Frekuensi gempa tremor vulkanik vulkano-tektonik meningkat drastis setiap jamnya.',
          'Suhu di sekitar lereng memanas secara signifikan, sumber-sumber mata air mengering.',
          'Hewan-hewan liar di hutan puncak berlarian turun menuju pemukiman warga lereng.',
          'Hembusan asap solfatara putih tebal berubah menjadi abu-abu pekat membumbung tinggi.'
        ],
        causes: [
          'Akumulasi tekanan gas vulkanik tinggi di kantong dapur magma akibat kristalisasi mineral.',
          'Pencampuran magma baru yang lebih panas dari mantel bumi bagian dalam.',
          'Runtuhnya kubah lava (lava dome) akibat gravitasi memicu luncuran piroklastik awan panas.'
        ],
        time0: 'Saat sirine level AWAS dibunyikan, segera pasang masker N95 atau kain basah ganda, gunakan kacamata google tertutup untuk mencegah iritasi kornea.',
        time2: 'Evakuasi menggunakan kendaraan bermotor sesuai rute shelter yang diinstruksikan BPBD. Tutup rapat tempat penampungan air minum keluarga.',
        timeEvac: 'Tetap berada di luar Kawasan Rawan Bencana (KRB III dan II). Jauhi aliran lembah sungai yang berhulu dari puncak untuk menghindari bahaya lahar dingin sekunder saat hujan turun.',
        zoneTitle: 'Gunung Api Paling Aktif Indonesia:',
        zoneDesc: 'Gunung Merapi (DIY/Jateng), Sinabung (Sumut), Semeru (Jatim), Ruang & Lokon (Sulut), serta Lewotobi & Ile Lewotolok (NTT).'
      },
      'banjir': {
        title: 'Banjir Bandang & Limpasan Hulu',
        riskBadge: 'Tingkat: Tinggi',
        riskClass: 'bg-primary text-on-primary',
        category: 'Bencana Hidrometeorologi Basah',
        icon: 'flood',
        iconBg: 'bg-primary text-on-primary',
        mainImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCjgSwOgx0e7AJjFzakm7U6avSVCD8tFOZUH8ZCENXDO5dMJor0uRQggEMJr6rypcRFmZGRa-NDLLhkvEvL1LbTJLwxJgk6Ca2jWo_DffXDUVE-OWqSLyP2A-mO2FhlLYnNO1CLTgwoGUY-BTbKhy9NIO5LDP2p8_tDuM-i8obfeQahU3X0doTBdv6PHBDW2-mUzodxiEhOc4oBoLKhzD6lM6IDet8zBe5UkRXoS6tscre1xbC2RlE_',
        mainImgCap: 'Evakuasi Warga Terjebak Aliran Arus Deras Banjir',
        secImg: 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Penyelamatan Tim SAR Gabungan Menggunakan Tali',
        desc: 'Banjir bandang dipicu oleh hujan intensitas ekstrem di area tangkapan air (hulu) yang terhambat sumbatan sedimentasi kayu atau longsor alami, sebelum jebol mendadak dan menerjang permukiman di hilir dalam hitungan menit.',
        signs: [
          'Hujan deras turun berjam-jam tanpa henti di pegunungan hulu meski di hilir cuaca gerimis.',
          'Aliran sungai tiba-tiba mengecil atau terhenti (indikasi bendung alam di hulu terbentuk).',
          'Air sungai mendadak berubah warna menjadi cokelat pekat pekat dan berbuih membawa potongan gelondongan kayu.',
          'Gemuruh benturan batu-batu kali besar dan bau tanah basah menyengat tercium dari kejauhan.'
        ],
        causes: [
          'Hujan lebat tipe orografis ekstrem dari siklon tropis atau bibit monsun.',
          'Degradasi daerah resapan hulu akibat deforestasi dan alih fungsi lahan.',
          'Jebolnya bendungan darurat alami (natural landslide dam) di lereng atas sungai.'
        ],
        time0: 'Tinggalkan tepian sungai sesegera mungkin. Jangan mencoba menyeberang genangan air deras meski setinggi betis, karena arus 15 cm mampu menjatuhkan orang dewasa.',
        time2: 'Putuskan aliran sakelar listrik rumah untuk mencegah risiko tersetrum arus bocor dalam genangan. Bawa Tas Siaga ke lantai dua atau bukit terdekat.',
        timeEvac: 'Hubungi posko SAR dan pantau status debit bendung pengawas. Jangan mengonsumsi air sumur yang tercemar banjir sebelum direbus atau menggunakan tablet purifikasi.',
        zoneTitle: 'Wilayah Rentan Banjir Bandang:',
        zoneDesc: 'Daerah Aliran Sungai (DAS) Ciliwung-Citarum, Garut, Wasior Papua, Sentani Jayapura, Batu Jawa Timur, dan pesisir Luwu Utara Sulawesi.'
      },
      'longsor': {
        title: 'Tanah Longsor (Gerakan Tanah)',
        riskBadge: 'Tingkat: Tinggi',
        riskClass: 'bg-error text-on-error',
        category: 'Geomorfologi Lereng & Gravitasi',
        icon: 'landslide',
        iconBg: 'bg-tertiary text-on-tertiary',
        mainImg: 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=900&q=80',
        mainImgCap: 'Dampak Keruntuhan Lereng Tanah Menimpa Jalan',
        secImg: 'https://images.unsplash.com/photo-1517649763962-0c623266ddc0?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Penghijauan Akar Wangi (Vetiver) Penahan Longsor',
        desc: 'Tanah longsor terjadi karena hilangnya kekuatan geser tanah penahan akibat jenuhnya massa tanah oleh air hujan lebat yang terus meresap hingga lapisan batuan kedap air (bidang gelincir).',
        signs: [
          'Munculnya retakan-retakan tapal kuda (tarikan) baru di pekarangan, dinding rumah, atau jalan lereng.',
          'Pintu rumah atau jendela mendadak macet atau miring akibat pergeseran pondasi tanah.',
          'Tiang listrik, tiang lampu jalan, dan pohon berakar dangkal tampak condong miring ke arah lembah.',
          'Mata air baru merembes keluar dari celah dinding lereng bukit yang sebelumnya kering.'
        ],
        causes: [
          'Curah hujan tinggi pada lereng berkemiringan curam (>30 derajat) tanpa tanaman berakar tunjang dalam.',
          'Beban bangunan berlebih di bibir tebing dan pemotongan lereng bawah tanpa dinding penahan tanah (talud).',
          'Getaran gempa bumi lokal yang melemahkan ikatan antar butir partikel tanah lereng.'
        ],
        time0: 'Jika mendengar suara gemuruh lereng atau melihat pohon mulai bergerak miring, segera lari tegak lurus (ke samping) menjauhi arah runtuhan longsoran.',
        time2: 'Bantu lansia dan anak-anak evakuasi menuju tanah datar yang stabil jauh dari radius lontaran material tanah dan batu.',
        timeEvac: 'Jangan kembali ke rumah meskipun longsoran pertama berhenti, karena longsor susulan seringkali jauh lebih besar terutama jika hujan masih turun.',
        zoneTitle: 'Wilayah Rawan Longsor Nasional:',
        zoneDesc: 'Jalur Puncak Bogor, Cianjur, Majalengka, Banjarnegara, Kulonprogo, Wonosobo, Bukittinggi, dan Toraja.'
      },
      'puting-beliung': {
        title: 'Angin Puting Beliung (Tornado Mikro)',
        riskBadge: 'Tingkat: Lokal Ekstrem',
        riskClass: 'bg-surface-variant text-on-surface',
        category: 'Fenomena Dinamika Atmosfer Tropis',
        icon: 'cyclone',
        iconBg: 'bg-on-surface text-surface',
        mainImg: 'https://images.unsplash.com/photo-1527482797697-8795b05a13fe?auto=format&fit=crop&w=900&q=80',
        mainImgCap: 'Corong Belalai Angin Puting Beliung Dari Awan Cb',
        secImg: 'https://images.unsplash.com/photo-1516912481808-3406841bd33c?auto=format&fit=crop&w=600&q=80',
        secImgCap: 'Perlindungan Diri di Ruangan Inti Kokoh',
        desc: 'Puting beliung merupakan kolom pusaran udara vertikal berputar sangat kencang (kecepatan >63 km/jam) dengan radius kecil (50-200 meter) yang biasanya berlangsung singkat (5-10 menit) di fase pergantian musim (pancaroba).',
        signs: [
          'Udara pada malam hingga pagi hari terasa luar biasa gerah, pengap, dan lembap menyengat.',
          'Tumbuhnya awan Cumulus putih berlapis yang cepat menghitam pekat membentuk bongkahan kol raksasa (Cumulonimbus).',
          'Dahan-dahan pohon tiba-tiba bergoyang ditiup angin kencang bersuhu dingin secara mendadak.',
          'Tampak pusaran corong belalai menggantung dan berputar dari dasar awan hitam menuju permukaan tanah.'
        ],
        causes: [
          'Pemanasan radiasi matahari lokal intensif yang menciptakan arus konveksi udara panas naik kuat.',
          'Pertemuan massa udara hangat lembap dengan udara dingin bertekanan tinggi di sekitarnya.',
          'Kondisi instabilitas atmosfer ekstrem saat fase musim peralihan (pancaroba).'
        ],
        time0: 'Segera berlindung ke dalam bangunan permanen berdinding beton kokoh. Jauhi jendela kaca yang rentan meledak akibat perubahan tekanan angin drastis.',
        time2: 'Tiarap di bagian tengah rumah (lorong, kamar mandi, atau di bawah meja tebal) sambil menutupi kepala dan tengkuk dengan bantal atau kedua tangan.',
        timeEvac: 'Bila sedang berkendara di jalan, segera hentikan mobil dan keluar mencari shelter kokoh. Jangan sekali-kali berteduh di bawah pohon rindang, baliho besar, atau atap seng yang rawan terbang terlempar.',
        zoneTitle: 'Wilayah Sering Terdampak:',
        zoneDesc: 'Dataran rendah Pulau Jawa (Sidoarjo, Bekasi, Sleman), Sumatera Selatan, pesisir Sulawesi Selatan, dan NTB.'
      }
    };

    // Fungsi Buka Modal Pop-up Interaktif
    function openDisasterModal(key) {
      const data = disasterDatabase[key];
      if (!data) return;

      document.getElementById('modalTitle').textContent = data.title;
      const riskBadge = document.getElementById('modalRiskBadge');
      riskBadge.textContent = data.riskBadge;
      riskBadge.className = 'px-2.5 py-0.5 rounded-full text-xs font-bold ' + data.riskClass;

      document.getElementById('modalCategory').textContent = data.category;
      document.getElementById('modalIcon').textContent = data.icon;
      document.getElementById('modalIconWrap').className = 'w-10 h-10 rounded-xl flex items-center justify-center ' + data.iconBg;

      document.getElementById('modalMainImg').src = data.mainImg;
      document.getElementById('modalMainImgCaption').textContent = data.mainImgCap;
      document.getElementById('modalSecondaryImg').src = data.secImg;
      document.getElementById('modalSecImgCaption').textContent = data.secImgCap;

      document.getElementById('modalScientificDesc').textContent = data.desc;

      // Ciri-ciri
      const signsList = document.getElementById('modalDetailedSigns');
      signsList.innerHTML = '';
      data.signs.forEach(item => {
        const li = document.createElement('li');
        li.textContent = item;
        signsList.appendChild(li);
      });

      // Penyebab
      const causesList = document.getElementById('modalCauses');
      causesList.innerHTML = '';
      data.causes.forEach(item => {
        const li = document.createElement('li');
        li.textContent = item;
        causesList.appendChild(li);
      });

      // Timeline Langkah
      document.getElementById('modalTime0').textContent = data.time0;
      document.getElementById('modalTime2').textContent = data.time2;
      document.getElementById('modalTimeEvac').textContent = data.timeEvac;

      document.getElementById('modalZoneDesc').textContent = data.zoneDesc;

      // Animasi Tampil Modal
      const modal = document.getElementById('disasterModal');
      const modalBox = document.getElementById('disasterModalBox');
      
      modal.classList.remove('opacity-0', 'pointer-events-none');
      modal.classList.add('opacity-100', 'pointer-events-auto');
      modal.setAttribute('aria-hidden', 'false');

      modalBox.classList.remove('scale-95');
      modalBox.classList.add('scale-100');

      document.body.style.overflow = 'hidden'; // Kunci scroll
    }

    // Fungsi Tutup Modal
    function closeDisasterModal() {
      const modal = document.getElementById('disasterModal');
      const modalBox = document.getElementById('disasterModalBox');

      modalBox.classList.remove('scale-100');
      modalBox.classList.add('scale-95');

      modal.classList.remove('opacity-100', 'pointer-events-auto');
      modal.classList.add('opacity-0', 'pointer-events-none');
      modal.setAttribute('aria-hidden', 'true');

      document.body.style.overflow = ''; // Kembalikan scroll
    }

    
    // Merge dynamic database data into disasterDatabase
    <?php foreach($bencanas as $b): ?>
    <?php 
      $b_signs = !empty($b['deskripsi_ciri']) ? array_values(array_filter(array_map('trim', explode("\n", $b['deskripsi_ciri'])))) : ['Perilaku tidak lazim pada hewan', 'Tanda-tanda perubahan alamiah di sekitar'];
      $b_causes = ['Akumulasi pergerakan geologis atau tektonik aktif di wilayah terkait.', 'Kondisi hidrometeorologis ekstrem dan perubahan musim drastis.'];
      $b_ant = !empty($b['deskripsi_antisipasi']) ? $b['deskripsi_antisipasi'] : 'Siapkan perbekalan darurat keluarga dan kenali rute evakuasi terdekat.';
      $b_eva = !empty($b['deskripsi_evaluasi']) ? $b['deskripsi_evaluasi'] : 'Segera menuju titik kumpul aman dan jauhi zona bahaya.';
      $b_main = !empty($b['foto_url']) ? $b['foto_url'] : get_dummy_image($b['slug'] . 'main');
      $b_sec = !empty($b['foto_antisipasi']) ? $b['foto_antisipasi'] : get_dummy_image($b['slug'] . 'sec');
    ?>
    disasterDatabase['<?= $b['slug'] ?>'] = {
      title: <?= json_encode($b['nama_bencana']) ?>,
      riskBadge: 'Tingkat: Tinggi',
      riskClass: 'bg-error text-on-error',
      category: 'Kategori Bahaya Edukasi Nasional',
      icon: 'warning',
      iconBg: 'bg-primary text-on-primary',
      mainImg: <?= json_encode($b_main) ?>,
      mainImgCap: <?= json_encode('Dokumentasi Penanganan ' . $b['nama_bencana']) ?>,
      secImg: <?= json_encode($b_sec) ?>,
      secImgCap: 'Prosedur Evakuasi dan Penyelamatan Mandiri',
      desc: <?= json_encode($b['deskripsi_umum']) ?>,
      signs: <?= json_encode($b_signs) ?>,
      causes: <?= json_encode($b_causes) ?>,
      time0: <?= json_encode($b_eva) ?>,
      time2: <?= json_encode($b_ant) ?>,
      timeEvac: 'Ikuti jalur evakuasi menuju assembly point dan tunggu instruksi resmi petugas.',
      zoneDesc: 'Kawasan pemukiman dan wilayah rawan bahaya di sekitar lokasi bencana.'
    };
    <?php endforeach; ?>

    // Hero Background Banner Rotation
    (function() {
      const slides = document.querySelectorAll('.hero-slide');
      const mobileSlides = document.querySelectorAll('.hero-mobile-slide');
      const dots = document.querySelectorAll('.hero-dot');
      const headline = document.getElementById('heroHeadline');
      const subtitle = document.getElementById('heroSubtitle');
      if (!slides.length && !mobileSlides.length) return;

      let currentSlide = 0;
      let slideInterval = null;

      window.setHeroSlide = function(index) {
        // Desktop slides
        if (slides[currentSlide]) {
          slides[currentSlide].classList.remove('opacity-100');
          slides[currentSlide].classList.add('opacity-0', 'pointer-events-none');
        }
        // Mobile slides
        if (mobileSlides[currentSlide]) {
          mobileSlides[currentSlide].classList.remove('opacity-100');
          mobileSlides[currentSlide].classList.add('opacity-0', 'pointer-events-none');
        }
        // Dots
        if (dots[currentSlide]) {
          dots[currentSlide].classList.remove('bg-white', 'w-8', 'shadow');
          dots[currentSlide].classList.add('bg-white/40', 'w-2.5');
        }

        const totalSlides = Math.max(slides.length, mobileSlides.length);
        currentSlide = (index + totalSlides) % totalSlides;

        // Desktop slides
        if (slides[currentSlide]) {
          slides[currentSlide].classList.remove('opacity-0', 'pointer-events-none');
          slides[currentSlide].classList.add('opacity-100');
        }
        // Mobile slides
        if (mobileSlides[currentSlide]) {
          mobileSlides[currentSlide].classList.remove('opacity-0', 'pointer-events-none');
          mobileSlides[currentSlide].classList.add('opacity-100');
        }
        // Dots
        if (dots[currentSlide]) {
          dots[currentSlide].classList.remove('bg-white/40', 'w-2.5');
          dots[currentSlide].classList.add('bg-white', 'w-8', 'shadow');
        }

        if (slides[currentSlide]) {
          const t = slides[currentSlide].getAttribute('data-title');
          const d = slides[currentSlide].getAttribute('data-desc');
          if (headline && t) headline.textContent = t;
          if (subtitle && d) subtitle.textContent = d;
        }

        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 6000);
      };

      function nextSlide() {
        window.setHeroSlide(currentSlide + 1);
      }

      slideInterval = setInterval(nextSlide, 6000);

      // Touch swipe on mobile banner box
      const mobileBox = document.getElementById('heroMobileBannerBox');
      if (mobileBox) {
        let touchStartX = 0;
        let touchEndX = 0;
        mobileBox.addEventListener('touchstart', e => {
          touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        mobileBox.addEventListener('touchend', e => {
          touchEndX = e.changedTouches[0].screenX;
          if (touchEndX < touchStartX - 40) {
            nextSlide();
          } else if (touchEndX > touchStartX + 40) {
            window.setHeroSlide(currentSlide - 1);
          }
        }, { passive: true });
      }
    })();

    // Mobile Navbar Menu Functions
    function toggleMobileMenu() {
      const menu = document.getElementById('mobileMenuDropdown');
      const icon = document.getElementById('menuIcon');
      if (!menu) return;
      const isHidden = menu.classList.contains('hidden');
      if (isHidden) {
        menu.classList.remove('hidden');
        if (icon) icon.textContent = 'close';
      } else {
        menu.classList.add('hidden');
        if (icon) icon.textContent = 'menu';
      }
    }
    function closeMobileMenu() {
      const menu = document.getElementById('mobileMenuDropdown');
      const icon = document.getElementById('menuIcon');
      if (menu) menu.classList.add('hidden');
      if (icon) icon.textContent = 'menu';
    }
    document.addEventListener('click', (e) => {
      const header = document.getElementById('mainHeader');
      if (header && !header.contains(e.target)) {
        closeMobileMenu();
      }
    });

    // Listeners untuk ESC key & Scroll highlight
    document.addEventListener('DOMContentLoaded', () => {
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          closeDisasterModal();
        }
      });

      const navLinks = document.querySelectorAll('header nav a');
      const sections = document.querySelectorAll('section');

      window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
          const sectionTop = section.offsetTop - 150;
          if (window.pageYOffset >= sectionTop) {
            current = section.getAttribute('id');
          }
        });

        navLinks.forEach(link => {
          if (link.getAttribute('href') === `#${current}`) {
            link.classList.remove('text-black', 'dark:text-white', 'text-on-surface-variant', 'dark:text-surface-variant');
            link.classList.add('text-primary', 'dark:text-inverse-primary', 'font-bold', 'border-b-2', 'border-primary', 'dark:border-inverse-primary', 'pb-1');
          } else {
            link.classList.remove('text-primary', 'dark:text-inverse-primary', 'font-bold', 'border-b-2', 'border-primary', 'dark:border-inverse-primary', 'pb-1', 'text-on-surface-variant', 'dark:text-surface-variant');
            link.classList.add('text-black', 'dark:text-white');
          }
        });
      });
    });
  </script>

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
    lessons: <?= !empty($sej['pelajaran']) && json_decode($sej['pelajaran']) ? $sej['pelajaran'] : json_encode([]) ?>,
    fotos: <?= json_encode(isset($sejarah_fotos[$sej['id']]) ? $sejarah_fotos[$sej['id']] : []) ?>
  },
<?php endforeach; ?>
};

function openHistoryModal(key) {
  try {
    const data = historyDatabase[key];
    if (!data) return;

    if (document.getElementById('histTitle')) document.getElementById('histTitle').textContent = data.title || '';
    if (document.getElementById('histYear')) document.getElementById('histYear').textContent = data.year || '';
    if (document.getElementById('histLocation')) document.getElementById('histLocation').textContent = data.location || '';
    if (document.getElementById('histIcon')) document.getElementById('histIcon').textContent = data.icon || 'history_edu';
    if (document.getElementById('metricMagnitude')) document.getElementById('metricMagnitude').textContent = data.magnitude || '-';
    if (document.getElementById('metricCasualties')) document.getElementById('metricCasualties').textContent = data.casualties || '-';
    if (document.getElementById('metricDate')) document.getElementById('metricDate').textContent = data.date || '-';
    if (document.getElementById('histChronology')) document.getElementById('histChronology').textContent = data.chronology || '';

    const lessonsList = document.getElementById('histLessons');
    if (lessonsList) {
      lessonsList.innerHTML = '';
      if (Array.isArray(data.lessons)) {
        data.lessons.forEach(l => {
          const li = document.createElement('li');
          li.textContent = l;
          lessonsList.appendChild(li);
        });
      }
    }

    // Set Video Player with Autoplay
    const videoContainer = document.getElementById('histVideoContainer');
    if (videoContainer) {
      if (data.videoUrl && data.videoUrl.trim() !== '') {
        let embedUrl = data.videoUrl.trim();
        const match = embedUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
        if (match && match[1]) {
          embedUrl = `https://www.youtube.com/embed/${match[1]}?autoplay=1&rel=0`;
        }
        videoContainer.innerHTML = `<iframe class="w-full h-full object-cover" src="${embedUrl}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`;
      } else {
        videoContainer.innerHTML = '<div class="w-full h-full min-h-[220px] bg-surface-container flex items-center justify-center text-on-surface-variant text-sm">Tidak ada video dokumentasi</div>';
      }
    }

    // Set Gallery
    const gallerySection = document.getElementById('histGallerySection');
    const galleryContainer = document.getElementById('histGalleryContainer');
    const galleryContent = document.getElementById('histGalleryContent');
    const toggleIcon = document.getElementById('histGalleryToggleIcon');

    if (galleryContainer) {
      galleryContainer.innerHTML = '';
      if (data.fotos && Array.isArray(data.fotos) && data.fotos.length > 0) {
        data.fotos.forEach(fotoUrl => {
          if (!fotoUrl) return;
          const cleanUrl = (fotoUrl.startsWith('http') || fotoUrl.startsWith('uploads/')) ? fotoUrl : 'uploads/' + fotoUrl;
          const img = document.createElement('img');
          img.src = cleanUrl;
          img.alt = data.title || 'Dokumentasi Bencana';
          img.className = 'w-full h-32 object-cover rounded-xl border border-outline-variant/30 shadow-sm hover:scale-105 transition-transform duration-200 cursor-pointer';
          img.onclick = () => window.open(cleanUrl, '_blank');
          galleryContainer.appendChild(img);
        });
        if (gallerySection) gallerySection.classList.remove('hidden');
        if (galleryContent) galleryContent.classList.add('hidden'); // hidden by default
        if (toggleIcon) toggleIcon.textContent = 'keyboard_arrow_down';
      } else {
        if (gallerySection) gallerySection.classList.add('hidden');
      }
    }

    const modal = document.getElementById('historyModal');
    const modalBox = document.getElementById('historyModalBox');
    if (modal && modalBox) {
      modal.classList.remove('opacity-0', 'pointer-events-none');
      modal.classList.add('opacity-100', 'pointer-events-auto');
      modal.setAttribute('aria-hidden', 'false');
      modalBox.classList.remove('scale-95');
      modalBox.classList.add('scale-100');
      document.body.style.overflow = 'hidden';
    }
  } catch (err) {
    console.error('Error in openHistoryModal:', err);
  }
}

function closeHistoryModal() {
  const modal = document.getElementById('historyModal');
  const modalBox = document.getElementById('historyModalBox');
  if (modalBox) {
    modalBox.classList.remove('scale-100');
    modalBox.classList.add('scale-95');
  }
  if (modal) {
    modal.classList.remove('opacity-100', 'pointer-events-auto');
    modal.classList.add('opacity-0', 'pointer-events-none');
    modal.setAttribute('aria-hidden', 'true');
  }
  document.body.style.overflow = '';

  // Stop video by clearing container
  const videoContainer = document.getElementById('histVideoContainer');
  if (videoContainer) videoContainer.innerHTML = '';
}

function toggleGallery() {
  const content = document.getElementById('histGalleryContent');
  const icon = document.getElementById('histGalleryToggleIcon');
  if (content) {
    if (content.classList.contains('hidden')) {
      content.classList.remove('hidden');
      if (icon) icon.textContent = 'keyboard_arrow_up';
    } else {
      content.classList.add('hidden');
      if (icon) icon.textContent = 'keyboard_arrow_down';
    }
  }
}

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeHistoryModal();
});
</script>

<!-- ==================== MODAL WINDY.COM LIVE RADAR & SATELLITE ==================== -->
<div id="windyModal" class="fixed inset-0 z-[9999] flex items-center justify-center p-3 sm:p-6 bg-black/85 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-300">
  <div class="relative w-full max-w-5xl bg-slate-900 border border-white/20 rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92vh]">
    <!-- Modal Header -->
    <div class="flex items-center justify-between px-4 py-3 border-b border-white/10 bg-slate-950/90">
      <div class="flex items-center gap-2.5">
        <span class="text-xl">🛰️</span>
        <div>
          <h3 class="text-sm font-bold text-white flex items-center gap-2">
            <span>Satelit Cuaca, Awan &amp; Pergerakan Angin (Windy Live)</span>
            <span class="text-[10px] bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 px-2 py-0.5 rounded-full font-medium">Interaktif Real-time</span>
          </h3>
          <p class="text-[11px] text-slate-400">Pantau arah angin siklon, badai tropis, suhu permukaan laut, dan akumulasi curah hujan</p>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <a href="https://www.windy.com" target="_blank" class="hidden sm:flex text-xs text-slate-400 hover:text-white items-center gap-1 bg-white/5 hover:bg-white/10 px-2.5 py-1.5 rounded-lg transition">
          <span>Buka di Windy.com</span>
          <span class="material-symbols-outlined text-xs">open_in_new</span>
        </a>
        <button type="button" onclick="closeWindyModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
    </div>
    <!-- Modal Body: Windy Embed Iframe -->
    <div class="w-full flex-1 min-h-[420px] sm:min-h-[520px] bg-slate-950 relative">
      <iframe id="windyIframe" class="w-full h-full min-h-[420px] sm:min-h-[520px] border-0" src="about:blank" title="Windy Live Weather Radar" allowfullscreen></iframe>
    </div>
  </div>
</div>

<!-- ==================== LEAFLET.JS & PETA SIAGA GEOSPASIAL ENGINE ==================== -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
let disasterMap = null;
let layerGroupGempa = null;
let layerGroupPosko = null;
let layerGroupRs = null;
let layerGroupBpbd = null;
let layerGroupGunung = null;
let userMarker = null;
let currentDangerCircle = null;
let rainRadarLayer = null;
let isRadarActive = false;

let allPoskoData = [];
let allGunungData = [];
let allGempaData = { autogempa: null, gempaterkini: [] };
let mapMarkers = [];

function initDisasterMap() {
  const mapElement = document.getElementById('disasterMap');
  if (!mapElement || disasterMap) return;

  // Inisialisasi Peta Leaflet (Pusat di Kepulauan Indonesia)
  disasterMap = L.map('disasterMap', {
    center: [-2.5, 118],
    zoom: 5,
    minZoom: 4,
    maxZoom: 18,
    zoomControl: true,
    attributionControl: true
  });

  // Layer Tile Peta ESRI World Dark Gray Canvas (Resmi, Cepat, Tanpa Watermark)
  L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; Esri, DeLorme, NAVTEQ',
    maxZoom: 16
  }).addTo(disasterMap);

  // Inisialisasi Layer Groups
  layerGroupGempa = L.layerGroup().addTo(disasterMap);
  layerGroupPosko = L.layerGroup().addTo(disasterMap);
  layerGroupRs = L.layerGroup().addTo(disasterMap);
  layerGroupBpbd = L.layerGroup().addTo(disasterMap);
  layerGroupGunung = L.layerGroup().addTo(disasterMap);

  // Ambil Data BMKG, Posko, Gunung Api & Cuaca
  loadBmkgData();
  loadPoskoData();
  loadGunungData();
  loadCuacaData();

  // Pastikan ukuran peta terhitung ulang saat jendela berubah
  window.addEventListener('resize', () => {
    if (disasterMap) disasterMap.invalidateSize();
  });
  setTimeout(() => {
    if (disasterMap) disasterMap.invalidateSize();
  }, 500);
}

// 1. Load Data Gempa BMKG Real-time
function loadBmkgData() {
  const refreshIcon = document.getElementById('bmkgRefreshIcon');
  if (refreshIcon) refreshIcon.classList.add('animate-spin');

  fetch('api_gempa.php')
    .then(r => r.json())
    .then(data => {
      if (refreshIcon) refreshIcon.classList.remove('animate-spin');
      if (!data) return;

      allGempaData = data;
      renderBmkgLiveCard(data.autogempa);
      renderGempaMarkers(data);

      const m5Count = data.gempaterkini ? data.gempaterkini.length : 0;
      const statGempa = document.getElementById('statGempaM5');
      if (statGempa) statGempa.textContent = m5Count;
    })
    .catch(err => {
      if (refreshIcon) refreshIcon.classList.remove('animate-spin');
      console.error('Gagal mengambil data BMKG:', err);
    });
}

function renderBmkgLiveCard(auto) {
  if (!auto) return;
  const magEl = document.getElementById('bmkgMag');
  const wilayahEl = document.getElementById('bmkgWilayah');
  const kedalamanEl = document.getElementById('bmkgKedalaman');
  const koorEl = document.getElementById('bmkgKoor');
  const waktuEl = document.getElementById('bmkgWaktu');
  const potensiEl = document.getElementById('bmkgPotensi');
  const updateEl = document.getElementById('bmkgUpdateTime');
  const shakemapBtn = document.getElementById('bmkgShakemapBtn');

  if (magEl) magEl.textContent = auto.magnitude || '-';
  if (wilayahEl) wilayahEl.textContent = auto.wilayah || 'Indonesia';
  if (kedalamanEl) kedalamanEl.textContent = auto.kedalaman || '-';
  if (koorEl) koorEl.textContent = (auto.lintang && auto.bujur) ? `${auto.lintang}, ${auto.bujur}` : '-';
  if (waktuEl) waktuEl.textContent = (auto.tanggal && auto.jam) ? `${auto.tanggal} ${auto.jam}` : '-';
  if (potensiEl) potensiEl.textContent = auto.potensi || 'Tidak berpotensi tsunami';
  if (updateEl) updateEl.textContent = auto.jam ? `Diperbarui ${auto.jam}` : 'Live BMKG';

  if (shakemapBtn && auto.shakemap) {
    shakemapBtn.href = auto.shakemap;
    shakemapBtn.classList.remove('hidden');
    shakemapBtn.classList.add('flex');
  }
}

function renderGempaMarkers(data) {
  if (!layerGroupGempa) return;
  layerGroupGempa.clearLayers();

  // Gempa Terbaru (Autogempa) dengan Efek Animasi Radar Pulsing
  if (data.autogempa && data.autogempa.latitude && data.autogempa.longitude) {
    const auto = data.autogempa;
    const pulseHtml = `
      <div class="relative flex items-center justify-center w-8 h-8 group cursor-pointer" title="${auto.wilayah}">
        <div class="pulsing-ring"></div>
        <div class="pulsing-ring-secondary"></div>
        <div class="w-7 h-7 rounded-full bg-rose-600 border-2 border-white text-white font-black text-xs flex items-center justify-center shadow-xl">
          ${Math.round(auto.magnitude)}
        </div>
      </div>
    `;
    const pulseIcon = L.divIcon({
      html: pulseHtml,
      className: 'custom-leaflet-pulse',
      iconSize: [32, 32],
      iconAnchor: [16, 16]
    });

    const popupHtml = `
      <div class="p-3 space-y-2 max-w-[280px] text-xs">
        <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-1.5">
          <span class="px-2 py-0.5 rounded font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[10px]">GEMPA TERBARU</span>
          <span class="text-[10px] text-slate-400">${auto.jam || ''}</span>
        </div>
        <div class="font-bold text-sm text-white">${auto.wilayah}</div>
        <div class="text-slate-300 space-y-0.5 text-[11px]">
          <div>Magnitudo: <strong class="text-rose-400 font-bold">${auto.magnitude}</strong></div>
          <div>Kedalaman: <strong>${auto.kedalaman}</strong></div>
          <div>Waktu: ${auto.tanggal} ${auto.jam}</div>
          <div class="text-emerald-400 font-medium mt-1">${auto.potensi}</div>
        </div>
        ${auto.shakemap ? `<a href="${auto.shakemap}" target="_blank" class="block text-center py-1.5 px-3 bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/30 rounded-lg font-semibold text-[11px] transition">Lihat Peta Guncangan (Shakemap)</a>` : ''}
      </div>
    `;

    const marker = L.marker([auto.latitude, auto.longitude], { icon: pulseIcon }).bindPopup(popupHtml);
    layerGroupGempa.addLayer(marker);
    mapMarkers.push({ type: 'gempa', marker: marker, title: auto.wilayah, lat: auto.latitude, lng: auto.longitude });
  }

  // 15 Gempa Terkini Lainnya
  if (data.gempaterkini && Array.isArray(data.gempaterkini)) {
    data.gempaterkini.forEach((gempa, idx) => {
      if (!gempa.latitude || !gempa.longitude) return;

      const dotHtml = `
        <div class="w-5 h-5 rounded-full bg-orange-500/90 border border-white text-white text-[10px] font-bold flex items-center justify-center shadow-md hover:scale-125 transition-transform cursor-pointer" title="${gempa.wilayah} (M${gempa.magnitude})">
          ${Math.round(gempa.magnitude)}
        </div>
      `;
      const dotIcon = L.divIcon({
        html: dotHtml,
        className: 'custom-gempa-m5',
        iconSize: [20, 20],
        iconAnchor: [10, 10]
      });

      const popupHtml = `
        <div class="p-3 space-y-1.5 max-w-[260px] text-xs">
          <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-1">
            <span class="px-2 py-0.5 rounded font-bold bg-orange-500/20 text-orange-400 border border-orange-500/30 text-[10px]">M ${gempa.magnitude}</span>
            <span class="text-[10px] text-slate-400">${gempa.jam}</span>
          </div>
          <div class="font-bold text-sm text-white">${gempa.wilayah}</div>
          <div class="text-slate-300 text-[11px] space-y-0.5">
            <div>Kedalaman: <strong>${gempa.kedalaman}</strong></div>
            <div>Waktu: ${gempa.tanggal}</div>
            <div class="text-slate-400 text-[10px] mt-1">${gempa.potensi}</div>
          </div>
        </div>
      `;

      const marker = L.marker([gempa.latitude, gempa.longitude], { icon: dotIcon }).bindPopup(popupHtml);
      layerGroupGempa.addLayer(marker);
      mapMarkers.push({ type: 'gempa', marker: marker, title: gempa.wilayah, lat: gempa.latitude, lng: gempa.longitude });
    });
  }
}

// 2. Load Data Posko Evakuasi dari Database SafeSiaga
function loadPoskoData() {
  fetch('api_posko.php')
    .then(r => r.json())
    .then(res => {
      if (!res.success) return;
      allPoskoData = res.data || [];
      renderPoskoMarkers(allPoskoData);
      renderPoskoQuickList(allPoskoData);

      const statPosko = document.getElementById('statTotalPosko');
      if (statPosko) statPosko.textContent = res.total;
    })
    .catch(err => {
      console.error('Gagal mengambil data posko:', err);
    });
}

function renderPoskoMarkers(list) {
  if (!layerGroupPosko || !layerGroupRs || !layerGroupBpbd) return;
  layerGroupPosko.clearLayers();
  layerGroupRs.clearLayers();
  layerGroupBpbd.clearLayers();

  list.forEach(item => {
    if (!item.latitude || !item.longitude) return;

    let iconSymbol = 'home_pin';
    let iconBg = 'bg-blue-600';
    let targetLayer = layerGroupPosko;
    let typeKey = 'posko';

    if (item.kategori === 'RS Rujukan') {
      iconSymbol = 'local_hospital';
      iconBg = 'bg-emerald-600';
      targetLayer = layerGroupRs;
      typeKey = 'rs';
    } else if (item.kategori === 'Kantor BPBD/SAR') {
      iconSymbol = 'shield';
      iconBg = 'bg-purple-600';
      targetLayer = layerGroupBpbd;
      typeKey = 'bpbd';
    } else {
      iconSymbol = 'home_pin';
      iconBg = 'bg-blue-600';
      targetLayer = layerGroupPosko;
      typeKey = 'posko';
    }

    const poskoHtml = `
      <div class="w-7 h-7 rounded-xl ${iconBg} border border-white text-white flex items-center justify-center shadow-lg hover:scale-110 transition-transform cursor-pointer" title="${item.nama} (${item.kategori})">
        <span class="material-symbols-outlined text-sm">${iconSymbol}</span>
      </div>
    `;
    const poskoIcon = L.divIcon({
      html: poskoHtml,
      className: 'custom-posko-marker',
      iconSize: [28, 28],
      iconAnchor: [14, 14]
    });

    const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}`;
    const popupHtml = `
      <div class="p-3.5 space-y-2 max-w-[280px] text-xs">
        <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-1.5">
          <span class="px-2 py-0.5 rounded font-bold bg-white/10 text-slate-300 border border-white/20 text-[10px]">${item.kategori}</span>
          <span class="text-[10px] text-emerald-400 font-semibold">${item.status_operasional}</span>
        </div>
        <div class="font-bold text-sm text-white">${item.nama}</div>
        <div class="text-[11px] text-slate-300">${item.alamat}, ${item.wilayah}</div>
        <div class="grid grid-cols-2 gap-2 pt-1 border-t border-white/5 text-[11px]">
          <div>
            <span class="text-slate-400 block text-[10px]">Kapasitas:</span>
            <strong class="text-white">${Number(item.kapasitas).toLocaleString('id-ID')} jiwa</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">Kontak:</span>
            <strong class="text-blue-400">${item.kontak_darurat || '-'}</strong>
          </div>
        </div>
        <div class="pt-2 flex gap-2">
          <a href="${googleMapsUrl}" target="_blank" class="flex-1 py-1.5 px-3 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-semibold text-center transition flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-xs">directions</span>
            <span>Rute Google Maps</span>
          </a>
        </div>
      </div>
    `;

    const marker = L.marker([item.latitude, item.longitude], { icon: poskoIcon }).bindPopup(popupHtml);
    targetLayer.addLayer(marker);
    mapMarkers.push({ type: typeKey, marker: marker, title: item.nama + ' ' + item.wilayah, lat: item.latitude, lng: item.longitude });
  });
}

// 3. Load Data Gunung Api PVMBG / MAGMA Indonesia
function loadGunungData() {
  fetch('api_gunung.php')
    .then(r => r.json())
    .then(res => {
      if (!res.success) return;
      allGunungData = res.data || [];
      const statGunung = document.getElementById('statGunungSiaga');
      if (statGunung) statGunung.textContent = (res.count_siaga || 7) + ' Siaga';
      renderGunungMarkers(allGunungData);
    })
    .catch(err => console.error('Gagal mengambil data gunung api:', err));
}

function renderGunungMarkers(list) {
  if (!layerGroupGunung) return;
  layerGroupGunung.clearLayers();

  list.forEach(item => {
    if (!item.latitude || !item.longitude) return;

    const isSiaga = item.level_status.includes('Level III') || item.level_status.includes('Siaga');
    const isAwas = item.level_status.includes('Level IV') || item.level_status.includes('Awas');

    let iconHtml = '';
    if (isAwas || isSiaga) {
      iconHtml = `
        <div class="relative flex items-center justify-center w-8 h-8 group cursor-pointer" title="${item.nama} - ${item.level_status}">
          <div class="pulsing-ring-volcano"></div>
          <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-rose-600 to-amber-500 border-2 border-white text-white flex items-center justify-center text-sm shadow-xl hover:scale-110 transition-transform">
            🌋
          </div>
        </div>
      `;
    } else {
      iconHtml = `
        <div class="relative flex items-center justify-center w-7 h-7 group cursor-pointer" title="${item.nama} - ${item.level_status}">
          <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-amber-600 to-yellow-500 border-2 border-white text-white flex items-center justify-center text-xs shadow-lg hover:scale-110 transition-transform">
            🌋
          </div>
        </div>
      `;
    }

    const vIcon = L.divIcon({
      html: iconHtml,
      className: isSiaga ? 'custom-volcano-siaga' : 'custom-volcano-waspada',
      iconSize: [32, 32],
      iconAnchor: [16, 16]
    });

    const badgeColor = isAwas 
      ? 'bg-rose-900/60 text-rose-200 border-rose-500' 
      : (isSiaga ? 'bg-rose-500/20 text-rose-300 border-rose-500/40' : 'bg-amber-500/20 text-amber-300 border-amber-500/40');

    const popupHtml = `
      <div class="p-3.5 space-y-2 max-w-[320px] text-xs">
        <div class="flex items-start justify-between gap-2 border-b border-white/10 pb-2">
          <div>
            <div class="font-bold text-sm text-white flex items-center gap-1.5">
              <span>🌋</span>
              <span>${item.nama}</span>
            </div>
            <div class="text-[11px] text-slate-400">${item.wilayah}</div>
          </div>
          <span class="px-2 py-0.5 rounded text-[10px] font-bold border ${badgeColor} shrink-0">
            ${item.level_status}
          </span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-300 py-1 bg-white/5 rounded-lg p-2">
          <div>
            <span class="text-slate-400 block text-[10px]">Ketinggian:</span>
            <strong class="text-white">${item.tinggi_mdpl} mdpl</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">Radius Bahaya:</span>
            <strong class="text-rose-400">${item.radius_bahaya_km} km</strong>
          </div>
          <div class="col-span-2">
            <span class="text-slate-400 block text-[10px]">Terakhir Erupsi:</span>
            <span class="text-white">${item.terakhir_erupsi || '-'}</span>
          </div>
        </div>

        <div class="text-[11px] text-slate-300 leading-relaxed">
          <strong class="text-white">Aktivitas Terkini:</strong> ${item.keterangan_aktivitas}
        </div>

        <div class="p-2.5 rounded-lg bg-rose-950/40 border border-rose-500/30 text-[10px] text-rose-200 leading-relaxed">
          <strong class="text-rose-300 block mb-0.5">⚠️ Rekomendasi PVMBG:</strong>
          ${item.rekomendasi}
        </div>

        <div class="pt-1 flex gap-2">
          <button type="button" onclick="showDangerZone(${item.latitude}, ${item.longitude}, ${item.radius_bahaya_km}, '${item.level_status}', '${item.nama.replace(/'/g, "\'")}')" class="flex-1 py-1.5 px-2 bg-rose-600 hover:bg-rose-500 text-white rounded-lg font-semibold text-center transition flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-xs">radio_button_checked</span>
            <span>Radius ${item.radius_bahaya_km} km</span>
          </button>
          <a href="https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}" target="_blank" class="py-1.5 px-3 bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white rounded-lg transition flex items-center justify-center" title="Buka Rute">
            <span class="material-symbols-outlined text-sm">directions</span>
          </a>
        </div>
      </div>
    `;

    const marker = L.marker([item.latitude, item.longitude], { icon: vIcon }).bindPopup(popupHtml);
    
    // Klik marker otomatis memicu lingkaran zona bahaya
    marker.on('click', () => {
      showDangerZone(item.latitude, item.longitude, item.radius_bahaya_km, item.level_status, item.nama);
    });

    layerGroupGunung.addLayer(marker);
    mapMarkers.push({
      type: 'gunung',
      marker: marker,
      title: item.nama + ' ' + item.wilayah,
      lat: item.latitude,
      lng: item.longitude
    });
  });
}

function showDangerZone(lat, lng, radiusKm, level, nama) {
  if (!disasterMap) return;
  if (currentDangerCircle) {
    disasterMap.removeLayer(currentDangerCircle);
    currentDangerCircle = null;
  }

  const isSiaga = level.includes('Level III') || level.includes('Siaga') || level.includes('Level IV');
  const color = isSiaga ? '#f43f5e' : '#f59e0b';

  currentDangerCircle = L.circle([lat, lng], {
    radius: radiusKm * 1000,
    color: color,
    fillColor: color,
    fillOpacity: 0.22,
    weight: 2,
    dashArray: '5, 5'
  }).addTo(disasterMap);

  currentDangerCircle.bindTooltip(`⚠️ Zona Bahaya ${nama} (${radiusKm} km) - Dilarang Beraktivitas`, {
    permanent: false,
    direction: 'top',
    className: 'bg-slate-900 text-white text-xs border border-rose-500/40 px-2 py-1 rounded shadow-lg'
  });

  disasterMap.flyTo([lat, lng], 10, { duration: 1.2 });
}

// 4. Load Data Cuaca Real-Time Multi-City (Open-Meteo)
function loadCuacaData() {
  const container = document.getElementById('weatherCardsContainer');
  if (!container) return;

  fetch('api_cuaca.php')
    .then(r => r.json())
    .then(res => {
      if (!res.data || res.data.length === 0) return;
      
      const updateEl = document.getElementById('weatherUpdateTime');
      if (updateEl && res.updated_at) {
        updateEl.textContent = 'Data per ' + (res.updated_at.split(' ')[1] || res.updated_at) + ' WIB';
      }

      container.innerHTML = res.data.map(item => `
        <div onclick="focusToCoordinates(${item.latitude}, ${item.longitude})" class="min-w-[190px] sm:min-w-[210px] p-3 rounded-xl bg-slate-950/80 border border-white/10 hover:border-cyan-500/40 transition-all duration-200 cursor-pointer group flex flex-col justify-between">
          <div class="flex items-center justify-between gap-1 mb-1.5">
            <span class="font-bold text-xs text-white group-hover:text-cyan-400 transition truncate">${item.kota}</span>
            <span class="material-symbols-outlined text-lg ${item.color_class}">${item.icon}</span>
          </div>
          <div class="flex items-baseline justify-between">
            <span class="text-xl font-black text-white">${item.suhu}</span>
            <span class="text-[10px] ${item.color_class} font-semibold">${item.kondisi}</span>
          </div>
          <div class="flex items-center justify-between text-[10px] text-slate-400 pt-2 mt-2 border-t border-white/5">
            <span class="flex items-center gap-1" title="Kecepatan Angin">
              <span class="material-symbols-outlined text-xs text-cyan-400">air</span>
              ${item.kecepatan_angin}
            </span>
            <span class="flex items-center gap-1" title="Kelembaban Udara">
              <span class="material-symbols-outlined text-xs text-blue-400">humidity_mid</span>
              ${item.kelembaban}
            </span>
          </div>
        </div>
      `).join('');
    })
    .catch(err => console.error('Gagal mengambil data cuaca:', err));
}

function focusToCoordinates(lat, lng) {
  if (!disasterMap) return;
  disasterMap.flyTo([lat, lng], 11, { duration: 1.2 });
}

// 5. Toggle RainViewer Weather Radar Layer
function toggleRainRadar() {
  if (!disasterMap) return;
  const btn = document.getElementById('btnToggleRainRadar');
  const btnText = document.getElementById('radarBtnText');

  if (isRadarActive && rainRadarLayer) {
    disasterMap.removeLayer(rainRadarLayer);
    rainRadarLayer = null;
    isRadarActive = false;
    if (btn) {
      btn.classList.remove('bg-cyan-500/20', 'text-cyan-300', 'border-cyan-500/50');
      btn.classList.add('bg-white/5', 'text-slate-300', 'border-white/15');
    }
    if (btnText) btnText.textContent = 'Radar Hujan (Live)';
    return;
  }

  // Fetch frame radar RainViewer terkini
  if (btnText) btnText.textContent = 'Memuat Radar...';
  fetch('https://api.rainviewer.com/public/weather-maps.json')
    .then(r => r.json())
    .then(data => {
      if (data && data.radar && data.radar.past && data.radar.past.length > 0) {
        const latestTime = data.radar.past[data.radar.past.length - 1].time;
        const radarUrl = `https://tilecache.rainviewer.com/v2/radar/${latestTime}/512/{z}/{x}/{y}/2/1_1.png`;

        if (rainRadarLayer) disasterMap.removeLayer(rainRadarLayer);
        rainRadarLayer = L.tileLayer(radarUrl, {
          opacity: 0.65,
          zIndex: 100,
          attribution: '&copy; <a href="https://www.rainviewer.com" target="_blank">RainViewer</a>'
        }).addTo(disasterMap);

        isRadarActive = true;
        if (btn) {
          btn.classList.remove('bg-white/5', 'text-slate-300', 'border-white/15');
          btn.classList.add('bg-cyan-500/20', 'text-cyan-300', 'border-cyan-500/50');
        }
        if (btnText) btnText.textContent = 'Radar Hujan (Aktif)';
      }
    })
    .catch(err => {
      console.error('Gagal memuat radar RainViewer:', err);
      if (btnText) btnText.textContent = 'Radar Hujan (Live)';
      alert('Radar cuaca RainViewer sedang memuat ulang server.');
    });
}

// 6. Windy Modal Open / Close
function openWindyModal() {
  const modal = document.getElementById('windyModal');
  const iframe = document.getElementById('windyIframe');
  if (!modal || !iframe) return;

  const windyUrl = "https://embed.windy.com/embed2.html?lat=-2.5&lon=118&detailLat=-2.5&detailLon=118&width=100%25&height=550&zoom=5&level=surface&overlay=wind&product=ecmwf&menu=&message=&marker=&calendar=now&pressure=&type=map&location=coordinates&detail=&metricWind=default&metricTemp=default&radarRange=-1";
  if (!iframe.src || !iframe.src.includes('windy.com')) {
    iframe.src = windyUrl;
  }

  modal.classList.remove('opacity-0', 'pointer-events-none');
  modal.classList.add('opacity-100', 'pointer-events-auto');
  document.body.style.overflow = 'hidden';
}

function closeWindyModal() {
  const modal = document.getElementById('windyModal');
  if (modal) {
    modal.classList.remove('opacity-100', 'pointer-events-auto');
    modal.classList.add('opacity-0', 'pointer-events-none');
  }
  document.body.style.overflow = '';
}

// Event listener close modal on backdrop click & ESC
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeWindyModal();
});
document.addEventListener('DOMContentLoaded', () => {
  const windyModalEl = document.getElementById('windyModal');
  if (windyModalEl) {
    windyModalEl.addEventListener('click', (e) => {
      if (e.target === windyModalEl) closeWindyModal();
    });
  }
});

// 7. Render Daftar Cepat Posko (Swipeable Row)
function renderPoskoQuickList(list) {
  const container = document.getElementById('poskoQuickList');
  if (!container) return;

  if (list.length === 0) {
    container.innerHTML = `<div class="p-4 text-xs text-slate-400">Tidak ada titik posko yang ditemukan.</div>`;
    return;
  }

  container.innerHTML = list.map(item => {
    let catBg = 'bg-blue-500/10 text-blue-400 border-blue-500/20';
    if (item.kategori === 'RS Rujukan') catBg = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20';
    if (item.kategori === 'Kantor BPBD/SAR') catBg = 'bg-purple-500/10 text-purple-400 border-purple-500/20';

    return `
      <div onclick="focusToPosko(${item.latitude}, ${item.longitude})" class="min-w-[260px] max-w-[290px] shrink-0 snap-start bg-slate-900 border border-white/10 hover:border-blue-500/50 rounded-2xl p-4 cursor-pointer transition-all duration-200 hover:-translate-y-1 shadow-lg group flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-[10px] font-bold px-2 py-0.5 rounded border ${catBg}">${item.kategori}</span>
            <span class="text-[10px] text-slate-400 flex items-center gap-0.5">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              ${item.status_operasional}
            </span>
          </div>
          <h4 class="font-bold text-sm text-white group-hover:text-blue-400 transition-colors line-clamp-1">${item.nama}</h4>
          <p class="text-[11px] text-slate-400 mt-1 line-clamp-2">${item.alamat}, ${item.wilayah}</p>
        </div>
        <div class="mt-3 pt-2.5 border-t border-white/5 flex items-center justify-between text-[11px] text-slate-300">
          <span>Kapasitas: <strong class="text-white">${Number(item.kapasitas).toLocaleString('id-ID')}</strong></span>
          <span class="text-blue-400 font-semibold group-hover:underline flex items-center gap-0.5 text-xs">
            <span>Lihat</span>
            <span class="material-symbols-outlined text-xs">arrow_forward</span>
          </span>
        </div>
      </div>
    `;
  }).join('');
}

// 8. Interaksi Peta: Filter Layer
function filterMapLayer(type) {
  // Update button classes
  document.querySelectorAll('.filter-map-btn').forEach(btn => {
    btn.classList.remove('bg-blue-600', 'text-white', 'shadow-lg');
    btn.classList.add('bg-white/5', 'text-slate-300', 'border-white/10');
  });

  const activeBtnId = {
    'all': 'btnFilterAll',
    'gunung': 'btnFilterGunung',
    'gempa': 'btnFilterGempa',
    'posko': 'btnFilterPosko',
    'rs': 'btnFilterRs',
    'bpbd': 'btnFilterBpbd'
  }[type];

  const activeBtn = document.getElementById(activeBtnId);
  if (activeBtn) {
    activeBtn.classList.remove('bg-white/5', 'text-slate-300', 'border-white/10');
    activeBtn.classList.add('bg-blue-600', 'text-white', 'shadow-lg');
  }

  if (!disasterMap) return;

  if (currentDangerCircle && type !== 'gunung' && type !== 'all') {
    disasterMap.removeLayer(currentDangerCircle);
    currentDangerCircle = null;
  }

  if (type === 'all') {
    if (layerGroupGunung && !disasterMap.hasLayer(layerGroupGunung)) disasterMap.addLayer(layerGroupGunung);
    if (!disasterMap.hasLayer(layerGroupGempa)) disasterMap.addLayer(layerGroupGempa);
    if (!disasterMap.hasLayer(layerGroupPosko)) disasterMap.addLayer(layerGroupPosko);
    if (!disasterMap.hasLayer(layerGroupRs)) disasterMap.addLayer(layerGroupRs);
    if (!disasterMap.hasLayer(layerGroupBpbd)) disasterMap.addLayer(layerGroupBpbd);
    renderPoskoQuickList(allPoskoData);
  } else if (type === 'gunung') {
    if (layerGroupGunung && !disasterMap.hasLayer(layerGroupGunung)) disasterMap.addLayer(layerGroupGunung);
    if (disasterMap.hasLayer(layerGroupGempa)) disasterMap.removeLayer(layerGroupGempa);
    if (disasterMap.hasLayer(layerGroupPosko)) disasterMap.removeLayer(layerGroupPosko);
    if (disasterMap.hasLayer(layerGroupRs)) disasterMap.removeLayer(layerGroupRs);
    if (disasterMap.hasLayer(layerGroupBpbd)) disasterMap.removeLayer(layerGroupBpbd);
  } else if (type === 'gempa') {
    if (layerGroupGunung && disasterMap.hasLayer(layerGroupGunung)) disasterMap.removeLayer(layerGroupGunung);
    if (!disasterMap.hasLayer(layerGroupGempa)) disasterMap.addLayer(layerGroupGempa);
    if (disasterMap.hasLayer(layerGroupPosko)) disasterMap.removeLayer(layerGroupPosko);
    if (disasterMap.hasLayer(layerGroupRs)) disasterMap.removeLayer(layerGroupRs);
    if (disasterMap.hasLayer(layerGroupBpbd)) disasterMap.removeLayer(layerGroupBpbd);
  } else if (type === 'posko') {
    if (layerGroupGunung && disasterMap.hasLayer(layerGroupGunung)) disasterMap.removeLayer(layerGroupGunung);
    if (disasterMap.hasLayer(layerGroupGempa)) disasterMap.removeLayer(layerGroupGempa);
    if (!disasterMap.hasLayer(layerGroupPosko)) disasterMap.addLayer(layerGroupPosko);
    if (disasterMap.hasLayer(layerGroupRs)) disasterMap.removeLayer(layerGroupRs);
    if (disasterMap.hasLayer(layerGroupBpbd)) disasterMap.removeLayer(layerGroupBpbd);
    renderPoskoQuickList(allPoskoData.filter(p => p.kategori === 'Posko Utama' || p.kategori === 'Titik Kumpul'));
  } else if (type === 'rs') {
    if (layerGroupGunung && disasterMap.hasLayer(layerGroupGunung)) disasterMap.removeLayer(layerGroupGunung);
    if (disasterMap.hasLayer(layerGroupGempa)) disasterMap.removeLayer(layerGroupGempa);
    if (disasterMap.hasLayer(layerGroupPosko)) disasterMap.removeLayer(layerGroupPosko);
    if (!disasterMap.hasLayer(layerGroupRs)) disasterMap.addLayer(layerGroupRs);
    if (disasterMap.hasLayer(layerGroupBpbd)) disasterMap.removeLayer(layerGroupBpbd);
    renderPoskoQuickList(allPoskoData.filter(p => p.kategori === 'RS Rujukan'));
  } else if (type === 'bpbd') {
    if (layerGroupGunung && disasterMap.hasLayer(layerGroupGunung)) disasterMap.removeLayer(layerGroupGunung);
    if (disasterMap.hasLayer(layerGroupGempa)) disasterMap.removeLayer(layerGroupGempa);
    if (disasterMap.hasLayer(layerGroupPosko)) disasterMap.removeLayer(layerGroupPosko);
    if (disasterMap.hasLayer(layerGroupRs)) disasterMap.removeLayer(layerGroupRs);
    if (!disasterMap.hasLayer(layerGroupBpbd)) disasterMap.addLayer(layerGroupBpbd);
    renderPoskoQuickList(allPoskoData.filter(p => p.kategori === 'Kantor BPBD/SAR'));
  }
}

// 9. Pencarian Lokasi, Posko & Gunung Api
function handleMapSearch(e) {
  const query = e.target.value.toLowerCase().trim();
  if (!query) {
    renderPoskoQuickList(allPoskoData);
    return;
  }

  const filteredPosko = allPoskoData.filter(p => 
    p.nama.toLowerCase().includes(query) || 
    p.wilayah.toLowerCase().includes(query) || 
    p.alamat.toLowerCase().includes(query)
  );

  renderPoskoQuickList(filteredPosko);

  if (e.key === 'Enter') {
    // Cari di semua marker aktif (gunung atau posko)
    const matched = mapMarkers.find(m => m.title.toLowerCase().includes(query));
    if (matched) {
      disasterMap.flyTo([matched.lat, matched.lng], 11, { duration: 1.2 });
      setTimeout(() => matched.marker.openPopup(), 600);
    } else if (filteredPosko.length > 0) {
      focusToPosko(filteredPosko[0].latitude, filteredPosko[0].longitude);
    }
  }
}

// 10. Navigasi & Focus Helper
function focusToPosko(lat, lng) {
  if (!disasterMap) return;
  disasterMap.flyTo([lat, lng], 14, { duration: 1.2 });
  mapMarkers.forEach(m => {
    if (m.lat === lat && m.lng === lng) {
      setTimeout(() => m.marker.openPopup(), 600);
    }
  });
}

function focusToLatestEarthquake() {
  if (!allGempaData.autogempa || !disasterMap) return;
  const lat = allGempaData.autogempa.latitude;
  const lng = allGempaData.autogempa.longitude;
  disasterMap.flyTo([lat, lng], 8, { duration: 1.5 });
  mapMarkers.forEach(m => {
    if (m.type === 'gempa') {
      setTimeout(() => m.marker.openPopup(), 700);
    }
  });
}

function resetMapView() {
  if (!disasterMap) return;
  if (currentDangerCircle) {
    disasterMap.removeLayer(currentDangerCircle);
    currentDangerCircle = null;
  }
  disasterMap.flyTo([-2.5, 118], 5, { duration: 1.2 });
  const searchInput = document.getElementById('mapSearchInput');
  if (searchInput) searchInput.value = '';
  filterMapLayer('all');
}

// 11. Geolocation Pengguna ("Lokasi Saya")
function locateUser() {
  if (!navigator.geolocation) {
    alert('Perangkat Anda tidak mendukung fitur lokasi otomatis.');
    return;
  }

  if (userMarker && disasterMap) disasterMap.removeLayer(userMarker);

  navigator.geolocation.getCurrentPosition(
    (pos) => {
      const uLat = pos.coords.latitude;
      const uLng = pos.coords.longitude;

      const userBeaconHtml = `
        <div class="relative flex items-center justify-center w-8 h-8">
          <div class="w-8 h-8 rounded-full bg-blue-500 opacity-75 animate-ping absolute"></div>
          <div class="w-6 h-6 rounded-full bg-blue-600 border-2 border-white text-white flex items-center justify-center shadow-2xl">
            <span class="material-symbols-outlined text-xs">my_location</span>
          </div>
        </div>
      `;
      const userIcon = L.divIcon({
        html: userBeaconHtml,
        className: 'custom-user-beacon',
        iconSize: [32, 32],
        iconAnchor: [16, 16]
      });

      userMarker = L.marker([uLat, uLng], { icon: userIcon }).bindPopup(`
        <div class="text-xs p-1">
          <div class="font-bold text-blue-400">Lokasi Anda Saat Ini</div>
          <div class="text-[10px] text-slate-300">Peta memusatkan posisi Anda</div>
        </div>
      `);
      userMarker.addTo(disasterMap).openPopup();

      disasterMap.flyTo([uLat, uLng], 12, { duration: 1.5 });
    },
    (err) => {
      alert('Izin akses lokasi tidak diizinkan atau tidak dapat mendeteksi koordinat.');
    },
    { enableHighAccuracy: true, timeout: 8000 }
  );
}

function refreshBmkgData() {
  loadBmkgData();
}

// Inisialisasi peta saat DOM selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
  initDisasterMap();
});
</script>
<!-- SafeSiaga 3D Interactive Landing / Splash Screen Module -->
<script type="module" src="assets/js/splash-3d.js?v=<?= file_exists('assets/js/splash-3d.js') ? filemtime('assets/js/splash-3d.js') : time() ?>"></script>
</body>
</html>
<!-- deploy-test-2026 -->
