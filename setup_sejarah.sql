DROP TABLE IF EXISTS `sejarah_foto`;
DROP TABLE IF EXISTS `sejarah`;

CREATE TABLE `sejarah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tahun` varchar(10) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `kekuatan` varchar(100) NOT NULL,
  `korban` varchar(100) NOT NULL,
  `tanggal` varchar(100) NOT NULL,
  `kronologi` text NOT NULL,
  `pelajaran` text NOT NULL,
  `video_url` varchar(500) NOT NULL,
  `thumbnail_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sejarah_foto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sejarah_id` int(11) NOT NULL,
  `foto_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`sejarah_id`) REFERENCES `sejarah`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert clean initial data
INSERT INTO `sejarah` (`slug`, `judul`, `tahun`, `lokasi`, `icon`, `kekuatan`, `korban`, `tanggal`, `kronologi`, `pelajaran`, `video_url`, `thumbnail_url`) VALUES
('aceh', 'Tsunami Samudra Hindia Aceh & Nias', '2004', 'Banda Aceh, Meulaboh, Nias & Wilayah Pesisir', 'tsunami', 'M 9.1 - 9.3', '> 220.000 Korban Jiwa', '26 Desember 2004', 'Pada Minggu pagi pukul 07.58 WIB, gempa berkekuatan dahsyat mengguncang dasar laut Samudra Hindia di sebelah barat Sumatra. Selang 15-20 menit kemudian, gelombang tsunami setinggi 20-30 meter menyapu daratan hingga jarak beberapa kilometer ke pedalaman, meluluhlantakkan ratusan ribu hunian dan infrastruktur publik dalam sekejap.', '["Memicu lahirnya Undang-Undang No. 24 Tahun 2007 tentang Penanggulangan Bencana serta pembentukan BNPB.", "Pemasangan Indonesia Tsunami Early Warning System (InaTEWS) yang terkoneksi langsung dengan sensor BMKG.", "Kewajiban simulasi evakuasi mandiri (rumus 20-20-20) bagi seluruh komunitas pesisir pantai Indonesia."]', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80'),
('merapi', 'Letusan Eksplosif Gunung Merapi', '2010', 'D.I. Yogyakarta (Sleman) & Jawa Tengah (Magelang, Boyolali, Klaten)', 'volcano', 'VEI 4 (Sangat Eksplosif)', '353 Korban Jiwa', '26 Oktober - Awal November 2010', 'Aktivitas Merapi meningkat tajam sejak awal Oktober 2010. Letusan eksplosif terbesar terjadi pada 5 November dini hari ketika luncuran awan panas guguran (wedhus gembel) mencapai Kali Gendol hingga radius 15-18 km, menghancurkan Desa Kinahrejo dan pemukiman lereng selatan.', '["Pentingnya kepatuhan warga pada rekomendasi jarak aman Kawasan Rawan Bencana (KRB).", "Model komunikasi radio komunitas (Jalin Merapi) menjadi percontohan mitigasi partisipatif masyarakat dunia.", "Penataan kembali hunian tetap (Huntap) warga di luar zona bahaya langsung piroklastik."]', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80'),
('palu', 'Gempa, Likuifaksi & Tsunami Palu-Donggala', '2018', 'Kota Palu, Kabupaten Donggala, Sigi & Parigi Moutong', 'landslide', 'M 7.4 Dangkal (10 km)', '4.340 Korban Jiwa', '28 September 2018', 'Gempa dangkal akibat aktivitas Sesar Palu-Koro memicu fenomena likuifaksi ekstrem, di mana tanah kehilangan kekuatan dan mengalir seperti cairan di Petobo dan Balaroa. Beberapa menit kemudian, tsunami setinggi 3-5 meter menerjang Teluk Palu akibat longsoran sedimen bawah laut.', '["Penetapan Zona Ruang Rawan Bencana (ZRB) yang melarang pembangunan hunian di jalur patahan aktif dan area rentan likuifaksi.", "Perlunya sensor pengukur pasang surut (tide gauge) di perairan teluk sempit dan tertutup.", "Edukasi publik mengenai tanda fisik likuifaksi dan keselamatan struktur pondasi bangunan."]', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=800&q=80'),
('bantul', 'Gempa Tektonik Dangkal Bantul & DIY', '2006', 'Kabupaten Bantul, D.I. Yogyakarta & Kabupaten Klaten, Jateng', 'earthquake', 'M 5.9 Dangkal (Sesar Opak)', '6.234 Korban Jiwa', '27 Mei 2006 (05.54 WIB)', 'Guncangan gempa dangkal berdurasi 57 detik terjadi saat sebagian besar warga masih berada di dalam rumah pada pagi hari. Struktur bangunan tanpa kolom pengikat beton dan pondasi rapuh runtuh seketika, merusak lebih dari 300.000 bangunan di wilayah Bantul dan Klaten.', '["Penerapan standar konstruksi Rumah Tahan Gempa (RTG) dengan tulangan besi dan sloof saling mengikat.", "Pentingnya kebiasaan Drop, Cover, and Hold On saat guncangan gempa pertama terjadi.", "Kekuatan modal sosial gotong royong warga mempercepat pemulihan rekonstruksi pascabencana tercepat di Indonesia."]', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80');
