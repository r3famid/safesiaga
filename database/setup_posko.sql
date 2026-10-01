-- Setup Tabel Posko Evakuasi & Titik Siaga SafeSiaga
CREATE TABLE IF NOT EXISTS `posko_evakuasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(255) NOT NULL,
  `kategori` ENUM('Posko Utama', 'Titik Kumpul', 'RS Rujukan', 'Kantor BPBD/SAR') NOT NULL DEFAULT 'Posko Utama',
  `wilayah` VARCHAR(150) NOT NULL,
  `alamat` TEXT NOT NULL,
  `latitude` DECIMAL(10, 7) NOT NULL,
  `longitude` DECIMAL(10, 7) NOT NULL,
  `kapasitas` INT DEFAULT 0,
  `kontak` VARCHAR(100) DEFAULT '',
  `fasilitas` TEXT DEFAULT '',
  `status` ENUM('Siaga', 'Aktif Operasional', 'Standby') DEFAULT 'Siaga',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Titik Posko di Wilayah Strategis Indonesia
INSERT INTO `posko_evakuasi` (`nama`, `kategori`, `wilayah`, `alamat`, `latitude`, `longitude`, `kapasitas`, `kontak`, `fasilitas`, `status`) VALUES
-- Wilayah Jakarta & Jawa Barat (Rawan Banjir & Gempa Sesar)
('Posko Induk Bencana DKI Jakarta - Monas', 'Posko Utama', 'DKI Jakarta', 'Kawasan Silang Monas Sektor Timur, Gambir, Jakarta Pusat', -6.1753924, 106.8271528, 5000, '021-112 / 0812-1111-2222', 'Dapur Umum Lapangan, Tenda Medis Darurat, Logistik BNPB, Genset 100KVA, Tangki Air Bersih 20.000L', 'Siaga'),
('RSUP Nasional Dr. Cipto Mangunkusumo (RSCM)', 'RS Rujukan', 'DKI Jakarta', 'Jl. Pangeran Diponegoro No.71, Kenari, Senen, Jakarta Pusat', -6.1969420, 106.8468740, 1200, '021-1500135', 'IGD Bencana Trauma Center, Helipad Medis, Tim Bedah Siaga 24 Jam, Unit Dekontaminasi', 'Aktif Operasional'),
('Kantor Pusat Basarnas RI', 'Kantor BPBD/SAR', 'DKI Jakarta', 'Jl. Angkasa Blok B.15 Kav. 2-3, Kemayoran, Jakarta Pusat', -6.1554520, 106.8488340, 400, '021-115 / 021-65867510', 'Pusat Komando & Kendali Nasional (Puskodal), Armada Helikopter SAR, Truk Amfibi Evakuasi', 'Aktif Operasional'),
('Posko Tanggap Darurat Bencana Cianjur', 'Posko Utama', 'Cianjur, Jawa Barat', 'Komplek Pemda Cianjur, Jl. Siliwangi No.41, Pamoyanan, Cianjur', -6.8208470, 107.1396120, 2500, '0263-261113 / 0819-2233-4455', 'Tenda Pengungsi Keluarga, Dapur PMI, Trauma Healing Anak, Posko Logistik Bahan Pokok', 'Siaga'),
('RSUD Sayang Cianjur', 'RS Rujukan', 'Cianjur, Jawa Barat', 'Jl. Rumah Sakit No.1, Bojongherang, Kec. Cianjur, Jawa Barat', -6.8184510, 107.1352410, 600, '0263-261026', 'Tenda Rawat Darurat Bencana, Bank Darah PMI, IGD 24 Jam, Ruang Operasi Darurat', 'Aktif Operasional'),

-- Wilayah D.I. Yogyakarta & Jawa Tengah (Sesar Opak & Merapi)
('Posko Utama Siaga Erupsi Merapi - Stadion Maguwoharjo', 'Posko Utama', 'Sleman, D.I. Yogyakarta', 'Jl. Kepuhsari, Jenengan, Maguwoharjo, Depok, Sleman', -7.7533810, 110.4286120, 8000, '0274-868412 / 0811-2828-999', 'Shelter Pengungsian Luas, Sanitasi Mobile, Dapur Umum Tagana, Gudang Buffer Stock BPBD, Parkir Barak Khusus Ternak', 'Siaga'),
('RSUP Dr. Sardjito Yogyakarta', 'RS Rujukan', 'Sleman, D.I. Yogyakarta', 'Jl. Kesehatan No.1, Sekip, Sinduadi, Mlati, Sleman', -7.7686520, 110.3736780, 1500, '0274-631190', 'Trauma Center Level 1, Burn Unit Merapi, IGD Siaga Gempa, Helipad', 'Aktif Operasional'),
('Markas Komando BPBD D.I. Yogyakarta', 'Kantor BPBD/SAR', 'Yogyakarta', 'Jl. Kenari No.14A, Semaki, Umbulharjo, Kota Yogyakarta', -7.7984120, 110.3887120, 350, '0274-555585', 'Pusdalops PB 24/7, Armada Rescue Truk, Perahu Karet, Radio Komunikasi Repeater Darurat', 'Aktif Operasional'),

-- Wilayah Sumatera Barat (Megathrust Mentawai & Gempa Darat)
('Gedung Evakuasi Tsunami (Tsunami Evacuation Shelter) Padang', 'Titik Kumpul', 'Padang, Sumatera Barat', 'Jl. Samudera No.1, Purus, Kec. Padang Barat, Kota Padang', -0.9412150, 100.3524110, 3000, '0751-770000', 'Shelter Vertikal Anti-Gempa & Tsunami 4 Lantai, Helipad Atap, Tangki Air Darurat, Genset Solar', 'Siaga'),
('Kantor BPBD Provinsi Sumatera Barat', 'Kantor BPBD/SAR', 'Padang, Sumatera Barat', 'Jl. Jenderal Sudirman No.47, Padang Pasir, Padang Barat', -0.9482120, 100.3601540, 500, '0751-8951234', 'Pusdalops Siaga Pesisir Barat, Sistem Sirene Tsunami EWS, Logistik Tenda Pleton', 'Aktif Operasional'),
('RSUP Dr. M. Djamil Padang', 'RS Rujukan', 'Padang, Sumatera Barat', 'Jl. Perintis Kemerdekaan, Sawahan Tim., Padang Timur', -0.9421520, 100.3701420, 800, '0751-32372', 'Ruang Rawat Darurat Bencana Tsunami/Gempa, Laboratorium Bencana, Tim Reaksi Cepat Bedah', 'Aktif Operasional'),

-- Wilayah Aceh (Pesisir Samudra Hindia)
('Posko Induk Siaga Bencana Blang Padang', 'Posko Utama', 'Banda Aceh', 'Jl. Iskandar Muda, Baru, Kec. Baiturrahman, Kota Banda Aceh', 5.5492140, 95.3168420, 6000, '0651-22113', 'Lapangan Luas Anti Reruntuhan, Pos Kesehatan Terpadu, Dapur Lapangan Kodam, Titik Drop Helikopter', 'Siaga'),
('Kantor SAR Banda Aceh (Basarnas Aceh)', 'Kantor BPBD/SAR', 'Aceh Besar', 'Jl. Pelabuhan Malahayati KM 10.5, Neuheun, Aceh Besar', 5.5891240, 95.3854120, 300, '0651-7555115', 'Kapal Rescue Basarnas KN Kresna 232, Tim Selam Evakuasi Laut, Kendaraan All-Terrain Rescue', 'Aktif Operasional'),

-- Wilayah Jawa Timur (Gunung Semeru & Pesisir Selatan)
('Posko Pengungsian Bencana Lumajang (Semeru)', 'Posko Utama', 'Lumajang, Jawa Timur', 'Kompleks Balai Desa Penanggal, Kec. Candipuro, Kabupaten Lumajang', -8.1724120, 113.0489120, 3500, '0334-888117', 'Masker Gas & Abu Vulkanik, Pos Pemantauan CCTV Lahar, Dapur Mandiri Relawan, Pengolahan Air Bersih', 'Aktif Operasional'),

-- Wilayah Sulawesi Tengah (Sesar Palu-Koro)
('Pusat Evakuasi Terpadu Balaroa & Petobo Palu', 'Posko Utama', 'Kota Palu, Sulawesi Tengah', 'Jl. Pue Bongo II, Palu Barat, Kota Palu', -0.9012450, 119.8512410, 4000, '0451-422115', 'Zona Aman Likuefaksi, Hunian Sementara Siaga, Puskesmas Tanggap Bencana, Jaringan Satelit Darurat', 'Siaga'),
('Kantor BPBD Provinsi Sulawesi Tengah', 'Kantor BPBD/SAR', 'Kota Palu, Sulawesi Tengah', 'Jl. MT Haryono No.11, Besusu Tengah, Kec. Palu Timur', -0.8924510, 119.8751240, 450, '0451-411211', 'Pusdalops Sesar Palu-Koro, Peringatan Dini Gempa Darat, Truk Tangki Air', 'Aktif Operasional'),

-- Wilayah Bali & Nusa Tenggara
('Posko Evakuasi Siaga Bencana Pelabuhan Benoa', 'Posko Utama', 'Denpasar, Bali', 'Jl. Raya Pelabuhan Benoa, Pedungan, Denpasar Selatan', -8.7451240, 115.2124510, 3000, '0361-223333', 'Pusat Logistik Laut Pulau Bali, Kesiapsiagaan Tsunami Selat Badung, Pos SAR Laut Denpasar', 'Siaga')
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`);
