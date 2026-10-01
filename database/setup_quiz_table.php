<?php
require_once __DIR__ . '/../admin/config.php';

$sql = "CREATE TABLE IF NOT EXISTS `quiz_hasil` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_user` VARCHAR(255) NOT NULL,
  `no_ss` VARCHAR(100) NOT NULL,
  `skor` INT NOT NULL,
  `total_soal` INT NOT NULL DEFAULT 10,
  `jumlah_benar` INT NOT NULL DEFAULT 0,
  `jumlah_salah` INT NOT NULL DEFAULT 0,
  `status` ENUM('Lulus', 'Tidak Lulus') NOT NULL DEFAULT 'Tidak Lulus',
  `soal_json` LONGTEXT NOT NULL,
  `pdf_filename` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if ($conn->query($sql)) {
    echo "SUCCESS: Table `quiz_hasil` is ready.\n";
} else {
    echo "ERROR: " . $conn->error . "\n";
}

// Cek apakah tabel kosong, jika ya buat beberapa data contoh awal
$check = $conn->query("SELECT COUNT(*) as cnt FROM `quiz_hasil`");
$row = $check->fetch_assoc();
if ($row['cnt'] == 0) {
    $sampleQuestions = [
        [
            "bencana" => "Gempa Bumi",
            "kategori" => "Ciri & Gejala Awal",
            "pertanyaan" => "Manakah perilaku hewan yang sering teramati sebagai tanda alamiah sebelum terjadinya gempa bumi kuat?",
            "pilihan" => [
                "A. Hewan ternak dan unggas tampak panik, gelisah, serta bertingkah liar tanpa sebab",
                "B. Kucing dan anjing tidur lebih lelap dari biasanya sepanjang hari",
                "C. Burung terbang berbaris lurus menuju arah utara secara teratur",
                "D. Ikan air tawar melompat ke darat untuk mencari makan"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Hewan memiliki kepekaan sensorik terhadap getaran gelombang primer (P-wave) dan pelepasan gas radon sebelum gempa terasa oleh manusia."
        ],
        [
            "bencana" => "Tsunami",
            "kategori" => "Ciri & Gejala Awal",
            "pertanyaan" => "Tanda alamiah paling fatal dan jelas yang menandakan datangnya gelombang tsunami di tepi pantai setelah gempa bumi adalah...",
            "pilihan" => [
                "A. Air laut mendadak surut drastis hingga karang laut dan ikan terdampar terlihat jelas",
                "B. Air laut berubah warna menjadi biru kehijauan yang sangat jernih",
                "C. Angin pantai bertiup sepoi-sepoi dan ombak menghilang total selamanya",
                "D. Muncul buih putih tebal di permukaan air tanpa ada ombak"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Penurunan muka air laut mendadak merupakan fase tarikan air akibat patahan megathrust sebelum gelombang raksasa menerjang daratan."
        ],
        [
            "bencana" => "Gunung Meletus",
            "kategori" => "Faktor & Gejala",
            "pertanyaan" => "Fenomena 'Wedhus Gembel' pada erupsi Gunung Merapi sebenarnya merupakan istilah lokal untuk fenomena apa?",
            "pilihan" => [
                "A. Hujan abu vulkanik halus yang turun di malam hari",
                "B. Awan panas guguran berupa campuran gas pijar dan batuan bersuhu hingga 800°C yang meluncur berkecepatan tinggi",
                "C. Lahar dingin yang mengalir di sepanjang bantaran sungai berhulu gunung",
                "D. Gempa tremor terus menerus di bawah kawah aktif"
            ],
            "jawaban_user" => 1,
            "kunci" => 1,
            "is_benar" => true,
            "penjelasan" => "Wedhus gembel adalah awan panas piroklastik (pyroclastic flow) mematikan yang meluncur menuruni lereng hingga ratusan kilometer per jam."
        ],
        [
            "bencana" => "Banjir Bandang",
            "kategori" => "Faktor & Ciri",
            "pertanyaan" => "Jika Anda berada di dekat hulu sungai dan mendapati air sungai tiba-tiba mengecil drastis lalu berwarna cokelat pekat disertai ranting, apa artinya?",
            "pilihan" => [
                "A. Sungai sedang surut alami karena cuaca panas di atas gunung",
                "B. Telah terbentuk bendung alam yang tersumbat longsor di hulu dan rawan jebol menjadi banjir bandang",
                "C. Ikan sungai sedang berkembang biak di hulu",
                "D. Warga sedang memanen hasil hutan di tebing sungai"
            ],
            "jawaban_user" => 1,
            "kunci" => 1,
            "is_benar" => true,
            "penjelasan" => "Sumbatan material longsor di hulu menahan air sementara (bendung alam); ketika tekanan air melampaui ambang batas, bendungan akan jebol mendadak menjadi banjir bandang raksasa."
        ],
        [
            "bencana" => "Gempa Bumi",
            "kategori" => "Solusi & Evakuasi",
            "pertanyaan" => "Protokol keselamatan mandiri standar internasional yang wajib dilakukan saat merasakan guncangan gempa kuat di dalam ruangan adalah...",
            "pilihan" => [
                "A. Drop (Merunduk), Cover (Berlindung di bawah meja kuat), Hold On (Berpegangan)",
                "B. Berlari secepat mungkin menuju tangga darurat sambil membawa koper",
                "C. Segera menaiki lift untuk turun ke lantai dasar",
                "D. Berdiri diam di samping jendela kaca besar untuk melihat situasi luar"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Prinsip 'Drop, Cover, and Hold On' melindungi kepala dan organ vital dari puing runtuhan plafon atau benda jatuh."
        ],
        [
            "bencana" => "Kesiapsiagaan Mandiri",
            "kategori" => "Penanggulangan",
            "pertanyaan" => "Dalam konsep Tas Siaga Bencana (72 Hours Survival Kit), mengapa bekal yang disiapkan harus mencukupi kebutuhan selama minimal 72 jam (3 hari)?",
            "pilihan" => [
                "A. Karena 72 jam adalah masa kedaluwarsa dokumen penting",
                "B. Karena masa kritis penanganan darurat dan kedatangan tim SAR/bantuan logistik umumnya membutuhkan waktu 72 jam pertama",
                "C. Karena setelah 72 jam bencana otomatis dinyatakan selesai oleh pemerintah",
                "D. Karena ransel darurat hanya dirancang menampung makanan untuk 3 hari saja"
            ],
            "jawaban_user" => 1,
            "kunci" => 1,
            "is_benar" => true,
            "penjelasan" => "72 jam adalah 'Golden Time' penyelamatan mandiri sebelum jalur distribusi logistik dan evakuasi tim penyelamat tiba di lokasi terdampak."
        ],
        [
            "bencana" => "Tanah Longsor",
            "kategori" => "Ciri & Faktor",
            "pertanyaan" => "Tanda-tanda tanah di lereng atau bukit mulai tidak stabil dan berpotensi longsor saat musim hujan adalah...",
            "pilihan" => [
                "A. Muncul retakan melengkung tapal kuda di permukaan lereng serta tiang listrik/pohon tampak mulai miring",
                "B. Tanah lereng ditumbuhi lumut hijau yang tebal",
                "C. Mata air di kaki lereng mengalir sangat jernih dan tenang",
                "D. Udara di sekitar tebing terasa semakin hangat dan kering"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Retakan lereng dan kemiringan tiang menunjukkan tarikan gravitasi tanah yang mulai jenuh air dan siap bergeser."
        ],
        [
            "bencana" => "Angin Puting Beliung",
            "kategori" => "Ciri & Mitigasi",
            "pertanyaan" => "Awan jenis apakah yang biasanya menjadi tanda utama akan timbulnya angin puting beliung atau cuaca ekstrem mendadak?",
            "pilihan" => [
                "A. Awan Cirrus tipis yang menyerupai serat sutra putih",
                "B. Awan Cumulonimbus (Cb) pekat, gelap vertikal menjulang menyerupai bunga kol atau landasan",
                "C. Awan Stratus rendah abu-abu berkabut",
                "D. Awan Altocumulus bergumpal kecil di langit sore"
            ],
            "jawaban_user" => 1,
            "kunci" => 1,
            "is_benar" => true,
            "penjelasan" => "Awan Cumulonimbus (Cb) menyimpan energi konveksi raksasa, menghasilkan arus turbulensi kuat pemicu puting beliung, petir, dan hujan es."
        ],
        [
            "bencana" => "Likuifaksi",
            "kategori" => "Akibat & Sains",
            "pertanyaan" => "Fenomena hilangnya kekuatan lapisan tanah berpasir jenuh air saat diguncang gempa hingga tanah berubah berperilaku seperti cairan lumpur hisap disebut...",
            "pilihan" => [
                "A. Likuifaksi (Liquefaction)",
                "B. Subsiden Tanah (Land Subsidence)",
                "C. Intrusi Air Laut",
                "D. Erosi Glasial"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Likuifaksi terjadi ketika tekanan air pori meningkat drastis akibat siklus gempa hebat, meruntuhkan kontak antar-butir pasir padat menjadi bubur cair."
        ],
        [
            "bencana" => "Tsunami",
            "kategori" => "Solusi & Mitigasi",
            "pertanyaan" => "Rumus evakuasi mandiri tsunami '20 - 20 - 20' yang disosialisasikan oleh para ahli kebencanaan di wilayah pantai memiliki arti...",
            "pilihan" => [
                "A. Jika gempa terasa selama 20 detik, Anda punya waktu 20 menit evakuasi ke tempat berketinggian minimal 20 meter",
                "B. Membeli perahu karet berukuran 20 meter untuk menampung 20 orang selama 20 hari",
                "C. Berenang menjauhi pantai sejauh 20 kilometer dalam waktu 20 jam",
                "D. Menunggu sirene berbunyi 20 kali sebelum lari sejauh 20 meter"
            ],
            "jawaban_user" => 0,
            "kunci" => 0,
            "is_benar" => true,
            "penjelasan" => "Rumus 20-20-20: Gempa >20 detik, Anda punya sekitar 20 menit untuk lari ke tempat tinggi >20 meter."
        ]
    ];

    $sampleJson = json_encode($sampleQuestions, JSON_UNESCAPED_UNICODE);

    $samples = [
        [
            'nama' => 'Mochammad Yuma Eka Narendra',
            'no_ss' => 'SS-2026-4939',
            'skor' => 100,
            'benar' => 10,
            'salah' => 0,
            'status' => 'Lulus',
            'filename' => 'Mochammad_Yuma_Eka_Narendra_SS-2026-4939.pdf',
            'date' => '2026-09-25 14:15:00'
        ],
        [
            'nama' => 'Thaqif Harris Ar-Rafie',
            'no_ss' => 'SS-2026-3812',
            'skor' => 90,
            'benar' => 9,
            'salah' => 1,
            'status' => 'Lulus',
            'filename' => 'Thaqif_Harris_Ar-Rafie_SS-2026-3812.pdf',
            'date' => '2026-09-25 14:30:00'
        ],
        [
            'nama' => 'Latiful Qolbi Fansyuri',
            'no_ss' => 'SS-2026-7201',
            'skor' => 90,
            'benar' => 9,
            'salah' => 1,
            'status' => 'Lulus',
            'filename' => 'Latiful_Qolbi_Fansyuri_SS-2026-7201.pdf',
            'date' => '2026-09-25 14:45:00'
        ],
        [
            'nama' => 'Andi Pratama',
            'no_ss' => 'SS-2026-1102',
            'skor' => 70,
            'benar' => 7,
            'salah' => 3,
            'status' => 'Tidak Lulus',
            'filename' => null,
            'date' => '2026-09-25 15:00:00'
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO `quiz_hasil` (nama_user, no_ss, skor, total_soal, jumlah_benar, jumlah_salah, status, soal_json, pdf_filename, created_at) VALUES (?, ?, ?, 10, ?, ?, ?, ?, ?, ?)");
    foreach ($samples as $s) {
        $stmt->bind_param("ssiiissss", $s['nama'], $s['no_ss'], $s['skor'], $s['benar'], $s['salah'], $s['status'], $sampleJson, $s['filename'], $s['date']);
        $stmt->execute();
    }
    echo "SUCCESS: Seeded 4 sample quiz records.\n";
}
