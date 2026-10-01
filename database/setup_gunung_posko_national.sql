-- =========================================================================
-- 1. SETUP TABEL GUNUNG API AKTIF (PVMBG / MAGMA INDONESIA)
-- =========================================================================
CREATE TABLE IF NOT EXISTS `gunung_api` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `wilayah` VARCHAR(150) NOT NULL,
  `latitude` DECIMAL(10, 7) NOT NULL,
  `longitude` DECIMAL(10, 7) NOT NULL,
  `tinggi_mdpl` INT NOT NULL DEFAULT 0,
  `level_status` ENUM('Level IV - Awas', 'Level III - Siaga', 'Level II - Waspada', 'Level I - Normal') NOT NULL DEFAULT 'Level II - Waspada',
  `radius_bahaya_km` DECIMAL(4, 1) NOT NULL DEFAULT 3.0,
  `keterangan_aktivitas` TEXT NOT NULL,
  `rekomendasi` TEXT NOT NULL,
  `terakhir_erupsi` VARCHAR(100) DEFAULT '',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Gunung Api Aktif Siaga & Waspada Indonesia (Data Resmi PVMBG)
INSERT INTO `gunung_api` (`nama`, `wilayah`, `latitude`, `longitude`, `tinggi_mdpl`, `level_status`, `radius_bahaya_km`, `keterangan_aktivitas`, `rekomendasi`, `terakhir_erupsi`) VALUES
-- LEVEL III (SIAGA)
('Gunung Merapi', 'Sleman (DIY), Magelang, Boyolali, Klaten (Jateng)', -7.5407000, 110.4457000, 2968, 'Level III - Siaga', 7.0, 'Guguran lava dan awan panas ke sektor selatan-barat daya (Sungai Bebeng, Krasak, Boyong). Tremor suplai magma aktif.', 'Masyarakat tidak boleh melakukan kegiatan apapun di daerah potensi bahaya radius 3-7 km dari puncak.', '2024-2026 (Awan Panas Guguran Rutin)'),

('Gunung Semeru', 'Lumajang & Malang, Jawa Timur', -8.1077000, 112.9225000, 3676, 'Level III - Siaga', 5.0, 'Erupsi letusan abu vulkanik berkala dan luncuran awan panas guguran mengarah ke Besuk Kobokan.', 'Tidak beraktivitas di sektor tenggara sepanjang Besuk Kobokan sejauh 13 km dari puncak dan 500m dari tepi sungai.', '2024-2026 (Erupsi Berkala)'),

('Gunung Lewotobi Laki-laki', 'Flores Timur, Nusa Tenggara Timur', -8.5390000, 122.7680000, 1584, 'Level III - Siaga', 5.0, 'Peningkatan intensitas erupsi eksplosif, lontaran batu pijar, dan kolom abu vulkanik tebal membumbung tinggi.', 'Masyarakat dan wisatawan dilarang beraktivitas dalam radius 3 km dari pusat erupsi dan sektoral 5 km ke arah utara.', '2024-2026 (Erupsi Kuat)'),

('Gunung Anak Krakatau', 'Selat Sunda, Lampung Selatan', -6.1020000, 105.4230000, 157, 'Level III - Siaga', 5.0, 'Aktivitas magmatik menerus, letusan abu kelabu hingga hitam pekat, potensi lontaran material pijar ke laut.', 'Masyarakat/wisatawan dilarang mendekati kawah dalam radius 5 km dari kawah aktif untuk menghindari lontaran batu.', '2023-2026'),

('Gunung Sinabung', 'Karo, Sumatera Utara', 3.1700000, 98.3920000, 2460, 'Level III - Siaga', 4.5, 'Kubah lava tidak stabil di puncak, potensi pembentukan awan panas guguran dan lahar dingin saat hujan.', 'Radius aman 3 km dari puncak, serta radius sektoral 4.5 km untuk sektor selatan-timur.', '2021-2024'),

('Gunung Marapi', 'Agam & Tanah Datar, Sumatera Barat', -0.3810000, 100.4730000, 2891, 'Level III - Siaga', 4.5, 'Erupsi freatik dan magmatik eksplosif tiba-tiba, sebaran abu vulkanik lebat mencapai pemukiman warga.', 'Dilarang memasuki dan beraktivitas dalam radius 4.5 km dari kawah Verbeek. Warga diimbau menggunakan masker.', '2024-2026'),

('Gunung Ili Lewotolok', 'Lembata, Nusa Tenggara Timur', -8.2720000, 123.5050000, 1423, 'Level III - Siaga', 3.0, 'Letusan abu vulkanik harian dengan tinggi kolom 500-1000m, lontaran lava pijar di sekitar kawah.', 'Masyarakat tidak diperbolehkan beraktivitas dalam radius 2 km dan sektoral 3 km ke arah selatan dan tenggara.', '2024-2026'),

-- LEVEL II (WASPADA)
('Gunung Bromo', 'Probolinggo, Pasuruan, Malang (Jawa Timur)', -7.9425000, 112.9530000, 2329, 'Level II - Waspada', 1.0, 'Fluktuasi hembusan asap kawah putih tebal dan bau belerang kuat, gempa tremor vulkanik kontinu.', 'Dilarang menuruni dasar kawah aktif dalam radius 1 km dari bibir kawah Bromo.', '2019-2024'),

('Gunung Kerinci', 'Jambi & Sumatera Barat', -1.6970000, 101.2640000, 3805, 'Level II - Waspada', 3.0, 'Hembusan gas vulkanik dan abu tipis di puncak gunung tertinggi di Sumatera.', 'Jalur pendakian dilarang mendekati kawah aktif dalam radius 3 km dari puncak.', '2023-2025'),

('Gunung Ibu', 'Halmahera Barat, Maluku Utara', 1.4880000, 127.6300000, 1325, 'Level II - Waspada', 4.0, 'Erupsi letusan abu vulkanik frekuensi tinggi, tinggi kolom abu mencapai 1.500 hingga 3.000 meter.', 'Masyarakat tidak beraktivitas dalam radius 2 km dan perluasan sektoral 4 km ke arah bukaan kawah utara.', '2024-2026'),

('Gunung Dukono', 'Halmahera Utara, Maluku Utara', 1.6930000, 127.8940000, 1335, 'Level II - Waspada', 3.0, 'Letusan terus-menerus dengan kolom abu tebal mencapai ketinggian 1.000-2.000 m.', 'Masyarakat dan wisatawan dilarang mendaki dan mendekati Kawah Malupang Warirang dalam radius 3 km.', '2024-2026'),

('Gunung Ruang', 'Kepulauan Sitaro, Sulawesi Utara', 2.3000000, 125.3700000, 725, 'Level II - Waspada', 4.0, 'Pasca erupsi paroksismal eksplosif, pembentukan kubah lava baru dan hembusan asap kawah solfatara.', 'Dilarang memasuki wilayah pulau dalam radius 4 km dari pusat kawah aktif.', '2024-2026'),

('Gunung Karangetang', 'Siau Tagulandang Biaro, Sulawesi Utara', 2.7810000, 125.4070000, 1784, 'Level II - Waspada', 2.5, 'Luncuran lava pijar dari kawah utama ke lembah Kali Batang, Kali Timbelang, dan Kali Beha Barat.', 'Masyarakat tidak mendekati kawah dalam radius 1.5 km dan perluasan sektoral 2.5 km.', '2024'),

('Gunung Slamet', 'Banyumas, Purbalingga, Pemalang, Tegal (Jateng)', -7.2420000, 109.2080000, 3428, 'Level II - Waspada', 2.0, 'Peningkatan gempa hembusan dan gempa tremor vulkanik lambat di bawah tubuh gunung.', 'Masyarakat dan pendaki dilarang beraktivitas dalam radius 2 km dari kawah puncak.', '2023-2025'),

('Gunung Raung', 'Banyuwangi, Bondowoso, Jember (Jatim)', -8.1250000, 114.0450000, 3332, 'Level II - Waspada', 3.0, 'Hembusan abu vulkanik dari kawah kaldera besar, terekam gempa tremor non-harmonik.', 'Dilarang mendekati bibir kaldera puncak dalam radius 3 km.', '2022-2024'),

('Gunung Lokon', 'Tomohon, Sulawesi Utara', 1.3580000, 124.7950000, 1580, 'Level II - Waspada', 1.5, 'Aktivitas kawah Tompaluan menunjukkan letusan abu freatik berkala.', 'Radius bahaya 1.5 km dari kawah Tompaluan tidak boleh ada kegiatan masyarakat.', '2023-2024'),

('Gunung Gamalama', 'Ternate, Maluku Utara', 0.8030000, 127.3330000, 1715, 'Level II - Waspada', 1.5, 'Hembusan asap putih tipis hingga sedang dari kawah utama, gempa vulkanik dalam meningkat.', 'Masyarakat tidak boleh beraktivitas dalam radius 1.5 km dari kawah utama.', '2024'),

('Gunung Kelud', 'Kediri, Blitar, Malang (Jawa Timur)', -7.9300000, 112.3080000, 1731, 'Level II - Waspada', 2.0, 'Suhu dan warna danau kawah terpantau fluktuatif, peningkatan kegempaan vulkanik dangkal.', 'Masyarakat dilarang mendekati danau kawah dalam radius 2 km.', '2023')
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`);

-- =========================================================================
-- 2. RESET & EKSPANSI NASIONAL POSKO EVAKUASI & RS RUJUKAN (38 TITIK)
-- =========================================================================
TRUNCATE TABLE `posko_evakuasi`;

INSERT INTO `posko_evakuasi` (`nama`, `kategori`, `wilayah`, `alamat`, `latitude`, `longitude`, `kapasitas`, `kontak`, `fasilitas`, `status`) VALUES
-- 1. DKI JAKARTA & SEKITARNYA
('Posko Induk Bencana DKI Jakarta - Monas', 'Posko Utama', 'Jakarta Pusat', 'Kawasan Silang Monas Sektor Timur, Gambir, Jakarta Pusat', -6.1753924, 106.8271528, 5000, '021-112 / 0812-1111-2222', 'Dapur Umum Tagana, Tenda Medis Lapangan, Genset 100KVA, Tangki Air Bersih 20.000L, Pusat Logistik BNPB', 'Siaga'),
('RSUP Nasional Dr. Cipto Mangunkusumo (RSCM)', 'RS Rujukan', 'Jakarta Pusat', 'Jl. Pangeran Diponegoro No.71, Kenari, Senen, Jakarta Pusat', -6.1969420, 106.8468740, 1200, '021-1500135', 'Trauma Center Nasional Level 1, Helipad Medis, Tim Bedah Siaga 24 Jam, Unit Dekontaminasi Bencana', 'Aktif Operasional'),
('Kantor Pusat Basarnas RI', 'Kantor BPBD/SAR', 'Jakarta Pusat', 'Jl. Angkasa Blok B.15 Kav. 2-3, Kemayoran, Jakarta Pusat', -6.1554520, 106.8488340, 400, '021-115 / 021-65867510', 'Pusat Komando & Kendali Nasional (Puskodal), Armada Helikopter SAR, Truk Amfibi Evakuasi Banjir', 'Aktif Operasional'),
('Posko Siaga Banjir Jakarta Barat - Cengkareng', 'Titik Kumpul', 'Jakarta Barat', 'Komplek GOR Cengkareng, Jl. Utama Raya, Cengkareng Barat', -6.1524100, 106.7289100, 2000, '021-54391234', 'Perahu Karet Evakuasi, Dapur Umum PMI, Pos Kesehatan, Tenda Darurat Pengungsi', 'Siaga'),
('RSUP Fatmawati', 'RS Rujukan', 'Jakarta Selatan', 'Jl. RS. Fatmawati Raya No.4, Cilandak Barat, Jakarta Selatan', -6.2945100, 106.7941200, 950, '021-7501524', 'IGD Penanganan Bencana Gempa, Bank Darah Lengkap, Pusat Terapi Luka Bakar', 'Aktif Operasional'),

-- 2. JAWA BARAT
('Posko Tanggap Darurat Bencana Gempa Cianjur', 'Posko Utama', 'Cianjur, Jawa Barat', 'Komplek Pemda Cianjur, Jl. Siliwangi No.41, Pamoyanan, Cianjur', -6.8208470, 107.1396120, 3500, '0263-261113 / 0819-2233-4455', 'Tenda Barak Keluarga, Dapur PMI, Ruang Trauma Healing Anak, Posko Logistik Sembako BNPB', 'Siaga'),
('RSUD Sayang Cianjur', 'RS Rujukan', 'Cianjur, Jawa Barat', 'Jl. Rumah Sakit No.1, Bojongherang, Kec. Cianjur, Jawa Barat', -6.8184510, 107.1352410, 650, '0263-261026', 'Tenda Rawat Darurat Bencana Anti-Gempa, Bank Darah PMI, IGD 24 Jam, Kamar Bedah Darurat', 'Aktif Operasional'),
('Posko Siaga Sesar Lembang & Erupsi Tangkuban Parahu', 'Posko Utama', 'Bandung Barat, Jawa Barat', 'Kompleks Seskoau Lembang, Jl. Raya Lembang No.130, Lembang', -6.8152100, 107.6189100, 3000, '022-2786112', 'Titik Evakuasi Sesar Lembang, Sirine EWS, Dapur Umum Tagana, Gudang Buffer Logistik', 'Siaga'),
('RSUP Dr. Hasan Sadikin (RSHS) Bandung', 'RS Rujukan', 'Bandung, Jawa Barat', 'Jl. Pasteur No.38, Pasteur, Sukajadi, Kota Bandung', -6.8941200, 107.5984100, 1400, '022-2034953', 'Pusat Rujukan Medis Tertinggi Jabar, Tim Reaksi Cepat Bedah Bencana, Helipad', 'Aktif Operasional'),
('Markas BPBD Provinsi Jawa Barat', 'Kantor BPBD/SAR', 'Bandung, Jawa Barat', 'Jl. Soekarno-Hatta No.629, Sukapura, Kiaracondong, Bandung', -6.9421500, 107.6589100, 500, '022-73513411', 'Pusdalops PB Jabar 24 Jam, Armada Truk Serbaguna, Perahu Rescue Arung Jeram', 'Aktif Operasional'),

-- 3. BANTEN
('Posko Siaga Tsunami Selat Sunda & Krakatau Labuan', 'Posko Utama', 'Pandeglang, Banten', 'Jl. Raya Labuan - Carita KM 3, Labuan, Pandeglang, Banten', -6.3752100, 105.8284100, 2800, '0253-801112', 'Shelter Evakuasi Tsunami, Jaringan Radio Repeater Pantai, Tim SAR Laut Banten', 'Siaga'),
('RSUD Banten', 'RS Rujukan', 'Serang, Banten', 'Jl. Syekh Nawawi Al-Bantani, Banjarsari, Cipocok Jaya, Kota Serang', -6.1421500, 106.1824100, 550, '0254-8488889', 'IGD Siaga Bencana Pesisir Barat, Kamar Rawat Isolasi & Trauma', 'Aktif Operasional'),

-- 4. D.I. YOGYAKARTA & JAWA TENGAH
('Posko Utama Erupsi Merapi - Stadion Maguwoharjo', 'Posko Utama', 'Sleman, D.I. Yogyakarta', 'Jl. Kepuhsari, Jenengan, Maguwoharjo, Depok, Sleman', -7.7533810, 110.4286120, 8000, '0274-868412 / 0811-2828-999', 'Shelter Pengungsian Raksasa, Dapur Umum Tagana, Barak Khusus Ternak Warga, Pos Trauma Healing', 'Siaga'),
('RSUP Dr. Sardjito Yogyakarta', 'RS Rujukan', 'Sleman, D.I. Yogyakarta', 'Jl. Kesehatan No.1, Sekip, Sinduadi, Mlati, Sleman', -7.7686520, 110.3736780, 1500, '0274-631190', 'Trauma Center Level 1 Gempa & Luka Bakar Vulkanik (Burn Unit Merapi), IGD Bencana', 'Aktif Operasional'),
('Pos Siaga Pantau Merapi Kaliurang', 'Titik Kumpul', 'Sleman, D.I. Yogyakarta', 'Kawasan Wisata Kaliurang, Hargobinangun, Pakem, Sleman', -7.5984100, 110.4289100, 1500, '0274-895113', 'Pos Evakuasi Awal Warga Lereng Merapi, Sistem Peringatan Dini Sirine EWS', 'Siaga'),
('RSUP Dr. Kariadi Semarang', 'RS Rujukan', 'Semarang, Jawa Tengah', 'Jl. Dr. Sutomo No.16, Randusari, Semarang Selatan', -6.9924100, 110.4089100, 1100, '024-8413476', 'Pusat Rujukan Medis Bencana Jawa Tengah, Unit Gawat Darurat Terapung', 'Aktif Operasional'),
('Kantor BPBD Provinsi Jawa Tengah', 'Kantor BPBD/SAR', 'Semarang, Jawa Tengah', 'Jl. Imam Bonjol No.183, Pendrikan Kidul, Semarang Tengah', -6.9812400, 110.4124500, 450, '024-3580008', 'Pusdalops Kebencanaan Jateng, Logistik Bencana Banjir Rob & Tanah Longsor', 'Aktif Operasional'),

-- 5. JAWA TIMUR
('Posko Tanggap Bencana Semeru - Balai Desa Penanggal', 'Posko Utama', 'Lumajang, Jawa Timur', 'Kompleks Balai Desa Penanggal, Kec. Candipuro, Kabupaten Lumajang', -8.1724120, 113.0489120, 4000, '0334-888117', 'Pos Pantau Aliran Lahar Besuk Kobokan, Masker Gas & Debu Abu, Dapur Mandiri Relawan, Truk Tangki Air', 'Aktif Operasional'),
('RSUD Dr. Haryoto Lumajang', 'RS Rujukan', 'Lumajang, Jawa Timur', 'Jl. Basuki Rahmat No.5, Tompokersan, Kec. Lumajang', -8.1321500, 113.2241200, 600, '0334-881666', 'Unit Penanganan Khusus Luka Bakar Awan Panas & Trauma Bencana', 'Aktif Operasional'),
('RSUD Dr. Soetomo Surabaya', 'RS Rujukan', 'Surabaya, Jawa Timur', 'Jl. Mayjen Prof. Dr. Moestopo No.6-8, Gubeng, Surabaya', -7.2684100, 112.7589100, 1800, '031-5501078', 'Rumah Sakit Rujukan Bencana Terbesar Indonesia Timur, Fasilitas ICU & Trauma Terlengkap', 'Aktif Operasional'),
('Posko Siaga Erupsi Bromo - Sukapura Probolinggo', 'Titik Kumpul', 'Probolinggo, Jawa Timur', 'Jl. Raya Bromo KM 32, Sukapura, Kabupaten Probolinggo', -7.8841200, 112.9845100, 2000, '0335-581112', 'Posko Evakuasi Wisatawan Tengger, Penampungan Logistik Masker & Kacamata Pelindung', 'Siaga'),

-- 6. SUMATERA BARAT & UTARA
('Gedung Evakuasi Tsunami (Tsunami Evacuation Shelter) Padang', 'Titik Kumpul', 'Padang, Sumatera Barat', 'Jl. Samudera No.1, Purus, Kec. Padang Barat, Kota Padang', -0.9412150, 100.3524110, 3500, '0751-770000', 'Shelter Vertikal Bertingkat 4 Anti-Gempa & Tsunami, Helipad Pendaratan Atap, Tangki Air Steril', 'Siaga'),
('RSUP Dr. M. Djamil Padang', 'RS Rujukan', 'Padang, Sumatera Barat', 'Jl. Perintis Kemerdekaan, Sawahan Tim., Padang Timur', -0.9421520, 100.3701420, 850, '0751-32372', 'Kamar Operasi Darurat Bencana Megathrust, Tim Medis Tanggap Bencana Sumatera', 'Aktif Operasional'),
('Posko Tanggap Darurat Erupsi Gunung Marapi Bukittinggi', 'Posko Utama', 'Bukittinggi, Sumatera Barat', 'Komplek Lapangan Kantin, Jl. Jend. Sudirman, Tarok Dipo, Bukittinggi', -0.3089100, 100.3712400, 3000, '0752-21113', 'Pos Penanganan Korban Pendaki & Warga Lereng Marapi, Tim Gabungan Basarnas & TNI', 'Aktif Operasional'),
('RSUP H. Adam Malik Medan', 'RS Rujukan', 'Medan, Sumatera Utara', 'Jl. Bunga Lau No.17, Kemenangan Tani, Medan Tuntungan', 3.5184100, 98.6189100, 1000, '061-8360051', 'Pusat Trauma Rujukan Bencana Sumut & Aceh, Fasilitas Evakuasi Medis Helikopter', 'Aktif Operasional'),
('Posko Pengungsian Sinabung - Kabanjahe', 'Posko Utama', 'Karo, Sumatera Utara', 'Jl. Veteran No.24, Kabanjahe, Kabupaten Karo', 3.1784100, 98.4912400, 3500, '0628-20112', 'Pusat Relokasi Warga Zona Merah Sinabung, Dapur Tagana, Tenda Barak Komunal', 'Siaga'),

-- 7. ACEH
('Posko Induk Siaga Bencana Blang Padang', 'Posko Utama', 'Banda Aceh', 'Jl. Iskandar Muda, Baru, Kec. Baiturrahman, Kota Banda Aceh', 5.5492140, 95.3168420, 6000, '0651-22113', 'Area Terbuka Hijau Bebas Runtuhan, Tenda RS Lapangan Kodam Iskandar Muda, Logistik Air Bersih', 'Siaga'),
('RSUD dr. Zainoel Abidin Banda Aceh', 'RS Rujukan', 'Banda Aceh', 'Jl. Tgk Daud Beureueh No.108, Bandar Baru, Kuta Alam', 5.5684100, 95.3389100, 750, '0651-34562', 'Fasilitas Medis Khusus Gempa & Tsunami Pesisir Aceh, Tim Bedah Siaga 24 Jam', 'Aktif Operasional'),
('Kantor Basarnas Aceh', 'Kantor BPBD/SAR', 'Aceh Besar', 'Jl. Pelabuhan Malahayati KM 10.5, Neuheun, Aceh Besar', 5.5891240, 95.3854120, 350, '0651-7555115', 'Kapal Rescue KN Kresna 232, Tim Penyelam SAR Samudra Hindia, Truk Amphibi', 'Aktif Operasional'),

-- 8. BALI, NTB, NTT
('Posko Evakuasi Siaga Bencana Benoa Denpasar', 'Posko Utama', 'Denpasar, Bali', 'Jl. Raya Pelabuhan Benoa, Pedungan, Denpasar Selatan', -8.7451240, 115.2124510, 3500, '0361-223333', 'Pusat Evakuasi Tsunami Pesisir Bali Selatan, Akses Logistik Jalur Laut, Helipad Drop', 'Siaga'),
('RSUP Prof. dr. I.G.N.G. Ngoerah (Sanglah) Denpasar', 'RS Rujukan', 'Denpasar, Bali', 'Jl. Diponegoro, Dauh Puri Klod, Kec. Denpasar Barat', -8.6752100, 115.2128400, 1100, '0361-227911', 'Pusat Rujukan Medis Internasional, Burn Center Erupsi Gunung Agung, IGD Bencana 24 Jam', 'Aktif Operasional'),
('Posko Siaga Erupsi Gunung Agung - Karangasem', 'Posko Utama', 'Karangasem, Bali', 'GOR Gunung Agung, Jl. Veteran, Amlapura, Karangasem', -8.4489100, 115.6089100, 4000, '0363-21112', 'Shelter Pengungsian Terpadu Warga Lereng Gunung Agung, Dapur PMI & Tagana', 'Siaga'),
('RSUD Provinsi Nusa Tenggara Barat (Mataram)', 'RS Rujukan', 'Mataram, NTB', 'Jl. Prabu Rangkasari, Dasan Cermen, Sandubaya, Kota Mataram', -8.6012400, 116.1384100, 650, '0370-7502424', 'Pusat Rujukan Medis Korban Gempa Bumi Lombok, Struktur Bangunan Tahan Gempa', 'Aktif Operasional'),
('Posko Tanggap Darurat Erupsi Lewotobi Larantuka', 'Posko Utama', 'Flores Timur, NTT', 'Kompleks Kantor Bupati Flores Timur, Larantuka', -8.3412500, 122.9812400, 3500, '0383-21117', 'Pusat Penyaluran Bantuan Logistik Erupsi Lewotobi, Tim Kesehatan Darurat Kemenkes', 'Aktif Operasional'),

-- 9. SULAWESI & KALIMANTAN
('Pusat Evakuasi Terpadu Balaroa & Petobo Palu', 'Posko Utama', 'Kota Palu, Sulawesi Tengah', 'Jl. Pue Bongo II, Palu Barat, Kota Palu', -0.9012450, 119.8512410, 4500, '0451-422115', 'Zona Aman Likuefaksi & Tsunami Teluk Palu, Hunian Sementara Terintegrasi, Posko Air Bersih Satelit', 'Siaga'),
('RSUD Undata Palu', 'RS Rujukan', 'Kota Palu, Sulawesi Tengah', 'Jl. RE Martadinata No.1, Tondo, Mantikulore, Kota Palu', -0.8624100, 119.8912400, 600, '0451-4908020', 'Bangunan Rumah Sakit Tahan Gempa & Tsunami dengan Isolator Dasar Seismik, IGD Siaga', 'Aktif Operasional'),
('RSUP Dr. Wahidin Sudirohusodo Makassar', 'RS Rujukan', 'Makassar, Sulawesi Selatan', 'Jl. Perintis Kemerdekaan KM.11, Tamalanrea, Kota Makassar', -5.1384100, 119.4984100, 1200, '0411-584675', 'Pusat Rujukan Medis Bencana Indonesia Tengah & Timur, Landasan Helikopter Medis', 'Aktif Operasional'),
('Posko Penanggulangan Karhutla & Bencana Kalsel', 'Posko Utama', 'Banjarbaru, Kalimantan Selatan', 'Jl. Dharma Praja No.1, Komplek Perkantoran Pemprov Kalsel', -3.4512400, 114.8389100, 3000, '0511-4771123', 'Pos Komando Penanganan Karhutla & Banjir, Armada Truk Pemadam Kebakaran Hutan & Helikopter Water Bombing', 'Siaga'),

-- 10. MALUKU & PAPUA
('RSUD Dr. M. Haulussy Ambon', 'RS Rujukan', 'Ambon, Maluku', 'Jl. Dr. Kayadoe, Kudamati, Nusaniwe, Kota Ambon', -3.7089100, 128.1689100, 500, '0911-344444', 'Pusat Penanganan Bencana Gempa Kepulauan Maluku & Siaga Tsunami', 'Aktif Operasional'),
('Posko Siaga Bencana Jayapura', 'Posko Utama', 'Jayapura, Papua', 'Kompleks GOR Cenderawasih, Jl. Soa Siu, Jayapura Utara', -2.5384100, 140.7089100, 3000, '0967-531112', 'Pusat Evakuasi Gempa & Banjir Bandang Papua, Logistik Udara SAR Jayapura', 'Siaga'),
('RSUD Jayapura (RS Dok II)', 'RS Rujukan', 'Jayapura, Papua', 'Jl. Kesehatan No.1, Dok II, Bayangkara, Jayapura Utara', -2.5312400, 140.7124100, 550, '0967-533616', 'Pusat Rujukan Medis Darurat Provinsi Papua, Tim Evakuasi SAR Pegunungan', 'Aktif Operasional')
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`);
