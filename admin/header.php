<?php
require_once 'auth.php';
require_once 'config.php';
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'Admin Dashboard';
$page_desc = $page_desc ?? 'SafeSiaga Panel';

$count_saran_badge = 0;
if (isset($conn)) {
    $res_badge = $conn->query("SELECT COUNT(*) as total FROM saran");
    if ($res_badge) {
        $count_saran_badge = (int)($res_badge->fetch_assoc()['total'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Admin Dashboard SafeSiaga - Tata Kelola Konten Edukasi Bencana</title>
<!-- Favicon (SafeSiaga Shield Logo Mark) -->
<link rel="icon" type="image/png" href="../assets/favicon.png?v=2">
<link rel="shortcut icon" href="../favicon.ico?v=2" type="image/x-icon">
<link rel="apple-touch-icon" href="../assets/favicon.png?v=2">
<!-- Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "on-error-container": "#93000a",
            "on-background": "#131b2e",
            "error-container": "#ffdad6",
            "on-secondary-fixed": "#00201d",
            "on-surface": "#131b2e",
            "tertiary-fixed": "#ffdcc3",
            "surface-bright": "#faf8ff",
            "on-primary-container": "#fefcff",
            "on-secondary-container": "#006f66",
            "on-surface-variant": "#424754",
            "secondary-container": "#86f2e4",
            "error": "#ba1a1a",
            "on-tertiary": "#ffffff",
            "surface-dim": "#d2d9f4",
            "on-primary-fixed-variant": "#004395",
            "outline-variant": "#c2c6d6",
            "surface-variant": "#dae2fd",
            "tertiary-fixed-dim": "#ffb77d",
            "on-tertiary-fixed": "#2f1500",
            "on-tertiary-container": "#fffbff",
            "inverse-on-surface": "#eef0ff",
            "primary": "#0058be",
            "on-primary-fixed": "#001a42",
            "secondary-fixed": "#89f5e7",
            "surface-container-lowest": "#ffffff",
            "background": "#faf8ff",
            "primary-fixed": "#d8e2ff",
            "primary-fixed-dim": "#adc6ff",
            "secondary": "#006a61",
            "surface": "#faf8ff",
            "surface-container-low": "#f2f3ff",
            "surface-container-highest": "#dae2fd",
            "surface-tint": "#005ac2",
            "surface-container-high": "#e2e7ff",
            "on-error": "#ffffff",
            "on-tertiary-fixed-variant": "#6e3900",
            "on-primary": "#ffffff",
            "inverse-primary": "#adc6ff",
            "tertiary": "#8d4b00",
            "tertiary-container": "#b15f00",
            "on-secondary": "#ffffff",
            "secondary-fixed-dim": "#6bd8cb",
            "outline": "#727785",
            "inverse-surface": "#283044",
            "primary-container": "#2170e4",
            "surface-container": "#eaedff",
            "on-secondary-fixed-variant": "#005049"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-xs": "0.25rem",
            "space-xl": "2.5rem",
            "margin-desktop": "4rem",
            "gutter": "1.5rem",
            "space-lg": "1.5rem",
            "gutter-desktop": "2rem",
            "space-sm": "0.5rem",
            "space-md": "1rem",
            "margin": "1.5rem"
          },
          "fontFamily": {
            "body-md": ["Inter"],
            "display-hero-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "label-badge": ["Plus Jakarta Sans"],
            "label-stat": ["Plus Jakarta Sans"],
            "headline-sm": ["Plus Jakarta Sans"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "headline-md": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "body-lg": ["Inter"],
            "label-btn": ["Plus Jakarta Sans"],
            "display-hero": ["Plus Jakarta Sans"]
          },
          "fontSize": {
            "body-md": ["15px", { "lineHeight": "24px", "fontWeight": "400" }],
            "display-hero-mobile": ["36px", { "lineHeight": "42px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
            "body-sm": ["13px", { "lineHeight": "20px", "fontWeight": "400" }],
            "label-badge": ["12px", { "lineHeight": "16px", "letterSpacing": "0.08em", "fontWeight": "700" }],
            "label-stat": ["32px", { "lineHeight": "36px", "fontWeight": "800" }],
            "headline-sm": ["18px", { "lineHeight": "26px", "fontWeight": "600" }],
            "headline-lg-mobile": ["28px", { "lineHeight": "34px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "headline-md": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
            "headline-lg": ["38px", { "lineHeight": "46px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
            "label-btn": ["15px", { "lineHeight": "20px", "fontWeight": "600" }],
            "display-hero": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.03em", "fontWeight": "800" }]
          }
        }
      }
    }
  </script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200');

    .material-symbols-outlined {
      font-family: 'Material Symbols Outlined' !important;
      font-weight: normal;
      font-style: normal;
      display: inline-block;
      line-height: 1;
      text-transform: none;
      letter-spacing: normal;
      word-wrap: normal;
      white-space: nowrap;
      direction: ltr;
      -webkit-font-smoothing: antialiased;
      text-rendering: optimizeLegibility;
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      vertical-align: middle;
    }
    .material-symbols-outlined.fill-icon {
      font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }
    /* Smooth custom scrollbar for dashboard tables */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #f2f3ff;
    }
    ::-webkit-scrollbar-thumb {
      background: #c2c6d6;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #727785;
    }
  </style>
</head>
<body class="bg-background text-on-background font-body-md text-body-md antialiased min-h-screen flex">
<!-- SIDEBAR NAVIGATION -->
<aside class="w-72 bg-surface-container-low border-r border-outline-variant/30 flex flex-col justify-between shrink-0 fixed inset-y-0 left-0 z-30 transition-all duration-300">
<!-- Brand Logo Header -->
<div class="p-space-lg border-b border-outline-variant/20">
<a class="block focus:outline-none" href="#">
<img alt="Logo SafeSiaga Portal Resmi" class="h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5j8vqZKkeMmptfdrrvIFleIXcUzYS2d09mSHsTc40TqTisoajV8MYSKnjoLI2KhC8GJQ4MmXj5WnNZfwC3Jc6EEXj4yZukw0kDW_bVi0Z44RUNGidIYP03Ps_enBnLgj-mJc96ONQjmOcXlf1Vz7H5QeuUIVRRL4werSv9M99f2Dm8raQTUGQhOCxKhh_3rOXxgOffFEGarGuGjcvvQVpz1ntUzPPsEt4rA7N27axLUCg5aDQ8af-bqhPqpx_qmoWZQ">
</a>
<div class="mt-space-sm flex items-center justify-between">
<span class="font-label-badge text-label-badge uppercase tracking-wider text-secondary font-bold bg-secondary-fixed/50 px-2 py-0.5 rounded">
          Admin Portal v2.4
        </span>
<span class="font-body-sm text-body-sm text-outline flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-secondary animate-ping inline-block"></span>
          Online
        </span>
</div>
</div>
<!-- Navigation Menu -->
<nav class="flex-1 px-space-md py-space-lg space-y-1.5 overflow-y-auto">
<div class="px-space-sm pb-2 font-label-badge text-label-badge uppercase text-outline tracking-wider">
        Modul Utama (CRUD)
      </div>
<!-- Menu 1: Saran Masuk (Set default active to reflect reference) -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_saran.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_saran.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined fill-icon text-lg">inbox</span>
<span>Kelola Saran Masuk</span>
</div>
<?php if ($count_saran_badge > 0): ?>
<span class="<?php echo ($current_page == 'manage_saran.php') ? 'bg-white/20 text-white' : 'bg-primary/10 text-primary'; ?> text-xs px-2 py-0.5 rounded-full font-bold"><?= $count_saran_badge ?> Baru</span>
<?php endif; ?>
</a>
<!-- Menu 2: Kelola Bencana -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_bencana.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_bencana.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">warning</span>
<span>Kelola Bencana</span>
</div>
<span class="material-symbols-outlined text-sm text-outline">chevron_right</span>
</a>
<!-- Menu 3: Kelola Banner Utama -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_banner.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_banner.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">view_carousel</span>
<span>Kelola Banner Utama</span>
</div>
<span class="material-symbols-outlined text-sm text-outline">chevron_right</span>
</a>
<!-- Menu 4: Kelola Suara Kemanusiaan -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_quotes.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_quotes.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">format_quote</span>
<span>Suara Kemanusiaan (Quotes)</span>
</div>
<span class="material-symbols-outlined text-sm text-outline">chevron_right</span>
</a>
<!-- Menu 5: Kelola Kilas Sejarah -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_sejarah.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_sejarah.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">history_edu</span>
<span>Kilas Sejarah Bencana</span>
</div>
<span class="material-symbols-outlined text-sm text-outline">chevron_right</span>
</a>
<!-- Menu 6: Monitoring Posko Evakuasi & RS -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_posko.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_posko.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">home_pin</span>
<span>Monitoring Posko &amp; RS</span>
</div>
<span class="text-[10px] <?php echo ($current_page == 'manage_posko.php') ? 'bg-white/20 text-white' : 'bg-blue-500/15 text-blue-600 dark:text-blue-400 border border-blue-500/20'; ?> px-1.5 py-0.5 rounded font-bold">Live</span>
</a>
<!-- Menu 7: Monitoring Status Gunung Api (PVMBG) -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_gunung.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_gunung.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">volcano</span>
<span>Monitoring Gunung Api</span>
</div>
<span class="text-[10px] <?php echo ($current_page == 'manage_gunung.php') ? 'bg-white/20 text-white' : 'bg-orange-500/15 text-orange-600 dark:text-orange-400 border border-orange-500/20'; ?> px-1.5 py-0.5 rounded font-bold">PVMBG</span>
</a>
<!-- Menu 8: Hasil Kuis AI & E-Sertifikat -->
<a class="nav-item w-full flex items-center justify-between px-space-md py-space-sm rounded-lg font-label-btn text-label-btn transition-all duration-200 <?php echo ($current_page == 'manage_quiz.php') ? 'bg-primary text-on-primary shadow-sm shadow-primary/20' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-primary'; ?>" href="manage_quiz.php">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-lg">workspace_premium</span>
<span>Data Kuis &amp; Sertifikat</span>
</div>
<span class="text-[10px] <?php echo ($current_page == 'manage_quiz.php') ? 'bg-white/20 text-white' : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20'; ?> px-1.5 py-0.5 rounded font-bold">AI Kuis</span>
</a>
<div class="pt-space-md px-space-sm pb-1 font-label-badge text-label-badge uppercase text-outline tracking-wider">
        Sistem &amp; Navigasi
      </div>
<!-- Kembali ke web utama -->
<a class="w-full flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-btn text-label-btn text-on-surface-variant hover:bg-surface-container-high hover:text-primary transition-colors" href="../index.php">
<span class="material-symbols-outlined text-lg">public</span>
<span>Kembali ke Website Utama</span>
</a>
<a class="w-full flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-btn text-label-btn text-on-surface-variant hover:bg-surface-container-high hover:text-primary transition-colors" href="#logs">
<span class="material-symbols-outlined text-lg">history</span>
<span>Audit Log Mitigasi</span>
</a>
</nav>
<!-- Admin Profile Footer Widget -->
<div class="p-space-md border-t border-outline-variant/20 bg-surface-container/50">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center shrink-0 border border-primary/20">
          AS
        </div>
<div class="flex-1 min-w-0">
<p class="font-headline-sm text-xs font-bold text-on-surface truncate">Administrator Siaga</p>
<p class="font-body-sm text-body-sm text-outline truncate">admin@safesiaga.id</p>
</div>
<a class="text-on-surface-variant hover:text-error p-1.5 rounded-lg hover:bg-error-container/40 transition-colors" title="Keluar Akun" href="logout.php">
<span class="material-symbols-outlined text-xl">logout</span>
</a>
</div>
</div>
</aside>
<!-- MAIN CONTENT WRAPPER -->
<div class="pl-72 flex-1 flex flex-col min-h-screen bg-background">
<!-- TOPBAR -->
<header class="h-20 bg-surface-container-lowest/80 backdrop-blur-md border-b border-outline-variant/20 px-space-xl flex items-center justify-between sticky top-0 z-20 shadow-sm">
<div class="flex items-center gap-space-md">
<div>
<h1 class="font-headline-md text-headline-md text-on-surface" id="page-heading"><?php echo $page_title; ?></h1>
<p class="font-body-sm text-body-sm text-on-surface-variant" id="page-subheading"><?php echo $page_desc; ?></p>
</div>
</div>
<!-- Quick Action Badges & Live Status -->
<div class="flex items-center gap-space-md">
<!-- Live Database Badge -->
<div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-secondary-fixed/40 border border-secondary/20 text-on-secondary-fixed text-xs font-semibold">
<span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
<span>DB SafeSiaga: Terhubung (MySQL Live)</span>
</div>
<!-- Quick Emergency Alert Toggle Indicator -->
<div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-full bg-tertiary-fixed/40 border border-tertiary/20 text-on-tertiary-fixed text-xs font-semibold">
<span class="material-symbols-outlined text-sm text-tertiary">notification_important</span>
<span>Status Siaga: Level 2 Waspada</span>
</div>
<!-- Notification Bell -->
<button class="relative p-2 rounded-full hover:bg-surface-container text-on-surface-variant transition-colors">
<span class="material-symbols-outlined text-2xl">notifications</span>
<span class="absolute top-1 right-1 w-2.5 h-2.5 bg-error rounded-full ring-2 ring-surface-container-lowest"></span>
</button>
</div>
</header>
<!-- CONTENT BODY -->
<main class="p-space-xl flex-1 max-w-7xl w-full mx-auto space-y-space-lg">