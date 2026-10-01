import os

php_logic = """<?php
// Menghubungkan ke database
require_once 'admin/config.php'; // Pastikan path ke file config.php benar

        // *** PERUBAHAN: Query baru dengan LEFT JOIN untuk mengambil data foto dan teks singkat secara langsung ***
        $sql = "SELECT 
            b.id, b.nama_bencana, b.slug, b.deskripsi_umum,
            c.deskripsi_ciri,
            cf.foto_url, cf.deskripsi_foto AS deskripsi_singkat_ciri,
            a.deskripsi_antisipasi, a.foto_url AS foto_antisipasi,
            e.deskripsi_evaluasi, e.foto_url AS foto_evaluasi
        FROM bencana b
        LEFT JOIN bencana_ciri c ON b.id = c.id_bencana
        LEFT JOIN bencana_ciri_foto cf ON c.id = cf.id_ciri
        LEFT JOIN bencana_antisipasi a ON b.id = a.id_bencana
        LEFT JOIN bencana_evaluasi e ON b.id = e.id_bencana
        ORDER BY b.nama_bencana";

        $result = $conn->query($sql);
        $bencanas = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $fotos = [];
                if (!empty($row['foto_url'])) $fotos[] = $row['foto_url'];
                
                $row['fotos_ciri'] = $fotos;
                $bencanas[] = $row;
            }
        }

// Query untuk mengambil data banner
 $banner_result = $conn->query("SELECT judul, deskripsi, gambar_url FROM banner ORDER BY urutan ASC");
 $banners = [];
if ($banner_result->num_rows > 0) {
    while($row = $banner_result->fetch_assoc()){
        $banners[] = $row;
    }
}

// Query untuk mengambil data Ayo Peka
 $ayo_peka_result = $conn->query("SELECT * FROM ayo_peka ORDER BY created_at DESC");
 $ayo_peka_items = [];
if ($ayo_peka_result->num_rows > 0) {
    while($row = $ayo_peka_result->fetch_assoc()){
        $ayo_peka_items[] = $row;
    }
}

// Query untuk mengambil data quotes
 $quotes_result = $conn->query("SELECT quote_text, quote_author, gambar_url FROM quotes ORDER BY id ASC");
 $quotes = [];
if ($quotes_result->num_rows > 0) {
    while($row = $quotes_result->fetch_assoc()){
        $quotes[] = $row;
    }
}

 $conn->close();
?>
"""

html_head = """<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/logo.png" type="image/x-icon">
    <title>SafeSiaga - Edukasi Bencana Alam Profesional</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: '#0f172a', /* slate-900 */
                        secondary: '#3b82f6', /* blue-500 */
                        accent: '#f59e0b', /* amber-500 */
                        surface: '#f8fafc',
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js for lightweight interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
        
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 58, 138, 0.8) 100%);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Custom Animated Gradient */
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .bg-animated-gradient {
            background-size: 200% 200%;
            animation: gradientFlow 15s ease infinite;
        }
    </style>
</head>
<body class="font-sans text-slate-800 bg-gradient-to-br from-sky-100 via-purple-50 to-blue-100 bg-animated-gradient min-h-screen antialiased selection:bg-secondary selection:text-white" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
"""

html_nav = """
    <!-- Navbar -->
    <nav :class="{'glass shadow-sm py-3': scrolled, 'bg-transparent py-5': !scrolled}" class="fixed w-full top-0 z-50 transition-all duration-300" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#home" class="flex items-center gap-2">
                        <!-- Replace with your actual logo if needed -->
                        <span class="text-2xl font-heading font-bold" :class="{'text-primary': scrolled, 'text-white': !scrolled}">Safe<span class="text-secondary">Siaga</span></span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#home" class="font-medium text-sm transition-colors hover:text-secondary" :class="{'text-slate-600': scrolled, 'text-slate-200': !scrolled}">Beranda</a>
                    <a href="#ciri-ciri" class="font-medium text-sm transition-colors hover:text-secondary" :class="{'text-slate-600': scrolled, 'text-slate-200': !scrolled}">Ciri-ciri</a>
                    <a href="#antisipasi" class="font-medium text-sm transition-colors hover:text-secondary" :class="{'text-slate-600': scrolled, 'text-slate-200': !scrolled}">Antisipasi</a>
                    <a href="#evaluasi" class="font-medium text-sm transition-colors hover:text-secondary" :class="{'text-slate-600': scrolled, 'text-slate-200': !scrolled}">Evaluasi</a>
                    <a href="#suggestion" class="px-5 py-2 rounded-full font-medium text-sm transition-all shadow-md hover:shadow-lg" :class="{'bg-primary text-white hover:bg-slate-800': scrolled, 'bg-white text-primary hover:bg-slate-100': !scrolled}">Hubungi Kami</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="focus:outline-none" :class="{'text-slate-800': scrolled, 'text-white': !scrolled}">
                        <i data-feather="menu"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white shadow-xl absolute w-full left-0 top-full flex flex-col p-4 space-y-4 rounded-b-2xl border-t border-slate-100">
            <a href="#home" @click="mobileMenuOpen = false" class="font-medium text-slate-700 hover:text-secondary px-2 py-1">Beranda</a>
            <a href="#ciri-ciri" @click="mobileMenuOpen = false" class="font-medium text-slate-700 hover:text-secondary px-2 py-1">Ciri-ciri</a>
            <a href="#antisipasi" @click="mobileMenuOpen = false" class="font-medium text-slate-700 hover:text-secondary px-2 py-1">Antisipasi</a>
            <a href="#evaluasi" @click="mobileMenuOpen = false" class="font-medium text-slate-700 hover:text-secondary px-2 py-1">Evaluasi</a>
            <a href="#suggestion" @click="mobileMenuOpen = false" class="font-medium text-primary hover:text-secondary px-2 py-1">Hubungi Kami</a>
        </div>
    </nav>
"""

html_hero = """
    <!-- Hero Section -->
    <section id="home" class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden" x-data="{ currentSlide: 0, slides: [
        <?php if (!empty($banners)): foreach ($banners as $index => $banner): ?>
            { image: '<?php echo htmlspecialchars($banner['gambar_url']); ?>', title: '<?php echo htmlspecialchars(addslashes($banner['judul'])); ?>', desc: '<?php echo htmlspecialchars(addslashes($banner['deskripsi'])); ?>' }<?php echo ($index < count($banners)-1) ? ',' : ''; ?>
        <?php endforeach; else: ?>
            { image: 'assets/banjir sumatra trending.jpg', title: 'Selamat Datang di SafeSiaga', desc: 'Portal Edukasi Bencana Alam Indonesia.' }
        <?php endif; ?>
    ] }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % slides.length }, 5000)">
        
        <!-- Background Slider -->
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="currentSlide === index" 
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-1000"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-105"
                 class="absolute inset-0 w-full h-full">
                <img :src="slide.image" class="absolute inset-0 w-full h-full object-cover" alt="Hero Background">
                <div class="absolute inset-0 hero-gradient"></div>
            </div>
        </template>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <template x-for="(slide, index) in slides" :key="'text-'+index">
                <div x-show="currentSlide === index"
                     x-transition:enter="transition ease-out duration-700 delay-300"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="text-white">
                    <span class="inline-block py-1 px-3 rounded-full bg-secondary/30 backdrop-blur-sm border border-secondary/50 text-secondary-50 text-xs font-semibold tracking-wider uppercase mb-6 shadow-sm">
                        Edukasi Mitigasi Bencana
                    </span>
                    <h1 class="font-heading font-bold text-5xl md:text-7xl leading-tight mb-6 drop-shadow-lg" x-text="slide.title"></h1>
                    <p class="text-lg md:text-xl text-slate-200 mb-10 font-light drop-shadow-md" x-text="slide.desc"></p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="#ciri-ciri" class="bg-secondary hover:bg-blue-600 text-white px-8 py-4 rounded-full font-medium transition-all shadow-lg shadow-blue-500/30 flex items-center justify-center gap-2">
                            Mulai Belajar <i data-feather="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="#antisipasi" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-full font-medium transition-all flex items-center justify-center gap-2">
                            Panduan Antisipasi
                        </a>
                    </div>
                </div>
            </template>
        </div>

        <!-- Slider Indicators -->
        <div class="absolute bottom-8 left-0 right-0 flex justify-center gap-3 z-20">
            <template x-for="(slide, index) in slides" :key="'indicator-'+index">
                <button @click="currentSlide = index" 
                        class="w-3 h-3 rounded-full transition-all"
                        :class="currentSlide === index ? 'bg-secondary w-8' : 'bg-white/50 hover:bg-white/80'"></button>
            </template>
        </div>
    </section>
"""

html_ayo_peka = """
    <!-- Ayo Peka Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="lg:w-5/12">
                    <h2 class="font-heading text-4xl md:text-5xl font-bold text-primary mb-6 leading-tight">Ayo Ingat <span class="text-secondary">Kembali</span></h2>
                    <p class="text-slate-600 text-lg leading-relaxed mb-8">
                        Ini adalah salah satu bencana terparah yang pernah terjadi dalam sejarah Indonesia. Mari kita berusaha bersama-sama agar bencana alam seperti ini tidak terjadi dan terulang kembali dengan kesadaran seluruh rakyat indonesia.
                    </p>
                    <div class="flex gap-4">
                        <div class="flex flex-col gap-2">
                            <span class="text-4xl font-bold text-secondary">24+</span>
                            <span class="text-sm text-slate-500 font-medium">Jenis Bencana</span>
                        </div>
                        <div class="w-px bg-slate-200"></div>
                        <div class="flex flex-col gap-2">
                            <span class="text-4xl font-bold text-secondary">100%</span>
                            <span class="text-sm text-slate-500 font-medium">Edukasi Gratis</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-7/12 w-full">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (!empty($ayo_peka_items)): ?>
                            <?php foreach ($ayo_peka_items as $item): ?>
                                <div class="bg-surface rounded-2xl overflow-hidden border border-slate-100 card-hover group" x-data="{ open: false }">
                                    <div class="relative h-48 overflow-hidden">
                                        <img src="<?php echo htmlspecialchars($item['gambar_url']); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php echo htmlspecialchars($item['judul']); ?>">
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                                        <h3 class="absolute bottom-4 left-4 right-4 text-white font-heading font-semibold text-xl leading-tight"><?php echo htmlspecialchars($item['judul']); ?></h3>
                                    </div>
                                    <div class="p-6">
                                        <p class="text-slate-600 text-sm mb-4 line-clamp-3" x-show="!open"><?php echo htmlspecialchars($item['deskripsi_singkat']); ?></p>
                                        <div class="text-slate-600 text-sm mb-4 space-y-2" x-show="open" x-transition>
                                            <?php echo nl2br(htmlspecialchars($item['deskripsi_lengkap'])); ?>
                                        </div>
                                        <button @click="open = !open" class="text-secondary font-semibold text-sm flex items-center gap-1 hover:text-primary transition-colors">
                                            <span x-text="open ? 'Tutup' : 'Selengkapnya'"></span>
                                            <i :data-feather="open ? 'chevron-up' : 'chevron-right'" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-full text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                                <p class="text-slate-500">Belum ada konten historis saat ini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
"""

html_bencana = """
    <!-- Bencana Alam Section -->
    <section id="ciri-ciri" class="py-24 bg-slate-50 relative">
        <!-- Decorative element -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-amber-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 -translate-x-1/2 translate-y-1/2"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-secondary font-semibold tracking-wider uppercase text-sm mb-2 block">Materi Edukasi</span>
                <h2 class="font-heading text-4xl md:text-5xl font-bold text-primary mb-6">Mengenal Bencana Alam</h2>
                <p class="text-slate-600 text-lg">Pelajari ciri-ciri, karakteristik, dan informasi lengkap mengenai berbagai bencana alam yang sering terjadi di Indonesia untuk meningkatkan kewaspadaan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php if (!empty($bencanas)): ?>
                    <?php foreach ($bencanas as $bencana): ?>
                        <?php 
                        $image_url = !empty($bencana['gambar_utama']) ? htmlspecialchars($bencana['gambar_utama']) : 
                                          (!empty($bencana['fotos_ciri']) ? htmlspecialchars($bencana['fotos_ciri'][0]) : 
                                          'https://picsum.photos/seed/' . htmlspecialchars($bencana['slug']) . '/600/400.jpg');
                        ?>
                        <div class="bg-white rounded-3xl overflow-hidden shadow-lg shadow-slate-200/50 card-hover flex flex-col h-full" x-data="{ modalOpen: false }">
                            <div class="relative h-64 overflow-hidden">
                                <img src="<?php echo $image_url; ?>" class="w-full h-full object-cover transition-transform duration-700 hover:scale-110" alt="<?php echo htmlspecialchars($bencana['nama_bencana']); ?>">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent"></div>
                                <h3 class="absolute bottom-6 left-6 text-2xl font-heading font-bold text-white"><?php echo htmlspecialchars($bencana['nama_bencana']); ?></h3>
                            </div>
                            <div class="p-6 flex-grow flex flex-col">
                                <p class="text-slate-600 text-sm mb-6 line-clamp-3"><?php echo htmlspecialchars($bencana['deskripsi_umum']); ?></p>
                                
                                <div class="mt-auto pt-4 border-t border-slate-100 flex justify-between items-center">
                                    <button @click="modalOpen = true" class="text-primary font-semibold text-sm hover:text-secondary transition-colors flex items-center gap-2">
                                        Pelajari Materi <i data-feather="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Alpine.js Modal for Disaster Details -->
                            <template x-teleport="body">
                                <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-transition.opacity>
                                    <!-- Backdrop -->
                                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="modalOpen = false"></div>
                                    
                                    <!-- Modal Content -->
                                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col relative z-10" x-show="modalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                                        
                                        <!-- Header with Image -->
                                        <div class="relative h-48 sm:h-64 flex-shrink-0">
                                            <img src="<?php echo $image_url; ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($bencana['nama_bencana']); ?>">
                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 to-slate-900/20"></div>
                                            <button @click="modalOpen = false" class="absolute top-4 right-4 bg-white/20 hover:bg-white/40 backdrop-blur text-white p-2 rounded-full transition-colors">
                                                <i data-feather="x" class="w-5 h-5"></i>
                                            </button>
                                            <h2 class="absolute bottom-6 left-6 text-3xl sm:text-4xl font-heading font-bold text-white drop-shadow-md"><?php echo htmlspecialchars($bencana['nama_bencana']); ?></h2>
                                        </div>

                                        <!-- Scrollable Body -->
                                        <div class="overflow-y-auto p-6 sm:p-8 space-y-8">
                                            
                                            <!-- Definisi -->
                                            <div>
                                                <h4 class="text-xl font-heading font-bold text-primary mb-3 flex items-center gap-2"><i data-feather="book-open" class="text-secondary w-5 h-5"></i> Definisi Umum</h4>
                                                <p class="text-slate-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($bencana['deskripsi_umum'])); ?></p>
                                            </div>

                                            <!-- Ciri-ciri -->
                                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                                                <h4 class="text-xl font-heading font-bold text-primary mb-4 flex items-center gap-2"><i data-feather="alert-circle" class="text-secondary w-5 h-5"></i> Ciri-ciri & Tanda Alam</h4>
                                                
                                                <?php if (!empty($bencana['fotos_ciri']) && count($bencana['fotos_ciri']) > 0): ?>
                                                <div class="flex gap-4 overflow-x-auto pb-4 mb-4 no-scrollbar">
                                                    <?php foreach ($bencana['fotos_ciri'] as $foto): ?>
                                                        <img src="<?php echo htmlspecialchars($foto); ?>" class="h-32 w-48 object-cover rounded-xl shadow-sm flex-shrink-0" alt="Ciri bencana">
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php endif; ?>

                                                <ul class="space-y-3">
                                                    <?php
                                                    $ciri_points = explode("\\n", $bencana['deskripsi_ciri']);
                                                    foreach ($ciri_points as $point) {
                                                        $trimmed = trim($point);
                                                        if (!empty($trimmed)) {
                                                            echo '<li class="flex items-start gap-3 text-slate-700"><i data-feather="check-circle" class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0"></i> <span>' . htmlspecialchars($trimmed) . '</span></li>';
                                                        }
                                                    }
                                                    ?>
                                                </ul>
                                                
                                                <?php if (!empty($bencana['deskripsi_singkat_ciri'])): ?>
                                                    <div class="mt-4 pt-4 border-t border-slate-200">
                                                        <p class="text-sm font-medium text-slate-800 mb-1">Catatan Tambahan:</p>
                                                        <p class="text-sm text-slate-600"><?= nl2br(htmlspecialchars($bencana['deskripsi_singkat_ciri'])); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Footer Action -->
                                        <div class="p-6 border-t border-slate-100 bg-white flex justify-end">
                                            <button @click="modalOpen = false" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl transition-colors">Tutup Materi</button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-20">
                        <p class="text-slate-500 text-lg">Materi edukasi belum tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
"""

html_antisipasi = """
    <!-- Antisipasi & Evaluasi Section -->
    <section id="antisipasi" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16">
                <!-- Left Column: Antisipasi -->
                <div class="lg:w-1/2">
                    <span class="text-secondary font-semibold tracking-wider uppercase text-sm mb-2 block">Kesiapsiagaan</span>
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary mb-8">Panduan Antisipasi</h2>
                    
                    <div class="space-y-6">
                        <?php if (!empty($bencanas)): ?>
                            <?php $count = 0; foreach ($bencanas as $bencana): if($count > 3) break; $count++; ?>
                                <div class="group bg-surface rounded-2xl p-6 border border-slate-100 hover:border-secondary/30 transition-all card-hover" x-data="{ open: false }">
                                    <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-secondary/10 flex items-center justify-center text-secondary">
                                                <i data-feather="shield" class="w-6 h-6"></i>
                                            </div>
                                            <h3 class="font-heading font-bold text-lg text-slate-800"><?php echo htmlspecialchars($bencana['nama_bencana']); ?></h3>
                                        </div>
                                        <i :data-feather="open ? 'minus' : 'plus'" class="text-slate-400 group-hover:text-secondary transition-colors"></i>
                                    </div>
                                    <div x-show="open" x-collapse>
                                        <div class="pt-4 mt-4 border-t border-slate-100">
                                            <p class="text-slate-600 text-sm leading-relaxed"><?php echo nl2br(htmlspecialchars($bencana['deskripsi_antisipasi'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right Column: Evaluasi -->
                <div class="lg:w-1/2" id="evaluasi">
                    <span class="text-accent font-semibold tracking-wider uppercase text-sm mb-2 block">Pascabencana</span>
                    <h2 class="font-heading text-3xl md:text-4xl font-bold text-primary mb-8">Fase Evaluasi & Pemulihan</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
                        <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                            <i data-feather="box" class="w-8 h-8 text-blue-500 mb-4"></i>
                            <h4 class="font-heading font-bold text-primary mb-2">Impact</h4>
                            <p class="text-sm text-slate-600">Evaluasi dampak sosial-ekonomi yang ditimbulkan.</p>
                        </div>
                        <div class="bg-amber-50 rounded-2xl p-6 border border-amber-100">
                            <i data-feather="activity" class="w-8 h-8 text-amber-500 mb-4"></i>
                            <h4 class="font-heading font-bold text-primary mb-2">Response</h4>
                            <p class="text-sm text-slate-600">Evaluasi efektivitas tindakan awal pasca-bencana.</p>
                        </div>
                        <div class="bg-green-50 rounded-2xl p-6 border border-green-100">
                            <i data-feather="clipboard" class="w-8 h-8 text-green-500 mb-4"></i>
                            <h4 class="font-heading font-bold text-primary mb-2">Preparedness</h4>
                            <p class="text-sm text-slate-600">Persiapan peringatan dini & edukasi.</p>
                        </div>
                        <div class="bg-purple-50 rounded-2xl p-6 border border-purple-100">
                            <i data-feather="home" class="w-8 h-8 text-purple-500 mb-4"></i>
                            <h4 class="font-heading font-bold text-primary mb-2">Recovery</h4>
                            <p class="text-sm text-slate-600">Rekonstruksi & pemulihan fasilitas masyarakat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
"""

html_quotes = """
    <!-- Quotes Section -->
    <section class="py-20 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php if (!empty($quotes)): ?>
                    <?php foreach ($quotes as $quote): ?>
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 p-8 rounded-3xl relative">
                            <i data-feather="message-circle" class="absolute top-6 left-6 w-12 h-12 text-secondary/30"></i>
                            <div class="relative z-10 pl-6 pt-6">
                                <p class="text-xl md:text-2xl font-heading font-light italic mb-6 leading-relaxed">"<?php echo htmlspecialchars($quote['quote_text']); ?>"</p>
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-slate-300 overflow-hidden">
                                        <img src="<?php echo !empty($quote['gambar_url']) ? htmlspecialchars($quote['gambar_url']) : 'https://ui-avatars.com/api/?name='.urlencode($quote['quote_author']); ?>" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg"><?php echo htmlspecialchars($quote['quote_author']); ?></p>
                                        <p class="text-secondary text-sm">Tokoh Inspiratif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
"""

html_team = """
    <!-- Team Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-secondary font-semibold tracking-wider uppercase text-sm mb-2 block">Di Balik Layar</span>
            <h2 class="font-heading text-4xl md:text-5xl font-bold text-primary mb-6">Tim Pengembang</h2>
            <p class="text-slate-600 text-lg max-w-2xl mx-auto mb-16">Mahasiswa Sistem Informasi yang berdedikasi membangun platform edukasi mitigasi bencana demi masyarakat Indonesia yang lebih tangguh.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Team Member 1 -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 card-hover">
                    <img src="assets/yuma.jpeg" alt="Yuma" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-slate-50 shadow-md mb-6">
                    <h3 class="font-heading font-bold text-xl text-primary">Yuma Eka</h3>
                    <p class="text-secondary font-medium text-sm mb-4">Lead Developer</p>
                    <p class="text-slate-600 text-sm mb-6">Pengembangan backend, frontend, integrasi database & arsitektur sistem.</p>
                    <a href="https://instagram.com/yuma.eka" target="_blank" class="inline-flex items-center gap-2 text-slate-400 hover:text-pink-500 transition-colors"><i data-feather="instagram" class="w-5 h-5"></i></a>
                </div>
                <!-- Team Member 2 -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 card-hover">
                    <img src="assets/thaqep.jpeg" alt="Thaqif" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-slate-50 shadow-md mb-6">
                    <h3 class="font-heading font-bold text-xl text-primary">Thaqif Haris</h3>
                    <p class="text-secondary font-medium text-sm mb-4">UI/UX Designer</p>
                    <p class="text-slate-600 text-sm mb-6">Desain antarmuka, pengalaman pengguna, kurasi aset visual & identitas merek.</p>
                    <a href="https://instagram.com/ar.rafie_" target="_blank" class="inline-flex items-center gap-2 text-slate-400 hover:text-pink-500 transition-colors"><i data-feather="instagram" class="w-5 h-5"></i></a>
                </div>
                <!-- Team Member 3 -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 card-hover">
                    <img src="assets/obi.jpeg" alt="Latiful" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-slate-50 shadow-md mb-6">
                    <h3 class="font-heading font-bold text-xl text-primary">Latiful Qolbi</h3>
                    <p class="text-secondary font-medium text-sm mb-4">Content Writer</p>
                    <p class="text-slate-600 text-sm mb-6">Penulisan materi edukasi, riset informasi bencana & penyusunan konten faktual.</p>
                    <a href="https://instagram.com/lq.fansyuri" target="_blank" class="inline-flex items-center gap-2 text-slate-400 hover:text-pink-500 transition-colors"><i data-feather="instagram" class="w-5 h-5"></i></a>
                </div>
            </div>
        </div>
    </section>
"""

html_footer = """
    <!-- Contact / Suggestion Section -->
    <section id="suggestion" class="py-24 bg-white relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-primary to-slate-800 rounded-3xl p-8 md:p-12 shadow-2xl text-white overflow-hidden relative">
                <!-- Decorative circles -->
                <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-64 h-64 bg-secondary/30 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/4 w-48 h-48 bg-accent/30 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 text-center mb-10">
                    <h2 class="font-heading text-3xl md:text-4xl font-bold mb-4">Ada Saran untuk Kami?</h2>
                    <p class="text-slate-300 text-lg">Kami terus berkembang. Sampaikan kritik dan saran Anda untuk edukasi yang lebih baik.</p>
                </div>
                
                <div x-data="{ success: false, error: false, message: '', loading: false }" class="relative z-10">
                    <div x-show="success" class="bg-green-500/20 border border-green-500/50 text-green-100 p-4 rounded-xl mb-6 text-center" x-text="message" x-transition></div>
                    <div x-show="error" class="bg-red-500/20 border border-red-500/50 text-red-100 p-4 rounded-xl mb-6 text-center" x-text="message" x-transition></div>
                    
                    <form @submit.prevent="
                        loading = true;
                        fetch('proses_saran.php', { method: 'POST', body: new FormData($event.target) })
                        .then(res => res.json())
                        .then(data => { 
                            loading = false;
                            if(data.success) { success = true; error = false; $event.target.reset(); }
                            else { error = true; success = false; }
                            message = data.message;
                            setTimeout(() => { success = false; error = false; }, 3000);
                        })
                        .catch(() => { loading = false; error = true; message = 'Terjadi kesalahan jaringan.'; setTimeout(() => error = false, 3000); })
                    " class="space-y-6 bg-white/5 p-6 md:p-8 rounded-2xl border border-white/10 backdrop-blur-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-colors" placeholder="Masukkan nama Anda">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                                <input type="email" name="email" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-colors" placeholder="nama@email.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Pesan & Saran</label>
                            <textarea name="pesan" rows="4" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-colors" placeholder="Tulis masukan Anda di sini..."></textarea>
                        </div>
                        <button type="submit" :disabled="loading" class="w-full bg-secondary hover:bg-blue-600 text-white font-bold py-4 rounded-xl transition-colors flex justify-center items-center gap-2 shadow-lg shadow-secondary/30 disabled:opacity-50">
                            <span x-show="!loading">Kirim Pesan</span>
                            <span x-show="loading">Mengirim...</span>
                            <i data-feather="send" class="w-5 h-5" x-show="!loading"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-slate-400 py-12 border-t border-slate-800 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-center gap-4">
                <span class="text-2xl font-heading font-bold text-white">Safe<span class="text-secondary">Siaga</span></span>
                <p>&copy; 2025 SafeSiaga. Proyek Edukasi Mitigasi Bencana Alam Indonesia.</p>
                <div class="flex gap-4 mt-4">
                    <a href="#" class="hover:text-white transition-colors"><i data-feather="facebook"></i></a>
                    <a href="#" class="hover:text-white transition-colors"><i data-feather="twitter"></i></a>
                    <a href="#" class="hover:text-white transition-colors"><i data-feather="instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Feather Icons
        feather.replace();
    </script>
</body>
</html>
"""

full_content = php_logic + html_head + html_nav + html_hero + html_ayo_peka + html_bencana + html_antisipasi + html_quotes + html_team + html_footer

with open("C:/xampp/htdocs/safesiaga/index.php", "w", encoding="utf-8") as f:
    f.write(full_content)

print("index.php written successfully")
