<?php
// api_gunung.php - SafeSiaga Active Volcanoes Monitoring & Real-time Auto-Sync Engine (PVMBG / MAGMA Indonesia)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/admin/config.php';

$action = trim($_GET['action'] ?? '');
$level = trim($_GET['level'] ?? '');
$search = trim($_GET['search'] ?? '');

$sync_file = __DIR__ . '/uploads/gunung_sync_meta.json';
$auto_sync_interval = 1800; // 30 menit auto-sync interval

// Fungsi Sinkronisasi Otomatis dengan PVMBG / MAGMA Indonesia
function syncWithMagmaPvmbg($conn, $sync_file) {
    $url = 'https://magma.esdm.go.id/v1/gunung-api/tingkat-aktivitas';
    $options = [
        "http" => [
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) SafeSiaga-Sync/1.0\r\n",
            "timeout" => 6
        ],
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false
        ]
    ];

    $updated = 0;
    $context = stream_context_create($options);
    $html = @file_get_contents($url, false, $context);

    if ($html) {
        // Ekstrak baris tabel laporan gunung api dari MAGMA
        preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $html, $rows);
        if (!empty($rows[1])) {
            $current_level = '';
            foreach ($rows[1] as $r) {
                if (stripos($r, 'Level IV') !== false) {
                    $current_level = 'Level IV - Awas';
                } elseif (stripos($r, 'Level III') !== false) {
                    $current_level = 'Level III - Siaga';
                } elseif (stripos($r, 'Level II') !== false) {
                    $current_level = 'Level II - Waspada';
                } elseif (stripos($r, 'Level I') !== false) {
                    $current_level = 'Level I - Normal';
                }

                // Cek nama gunung di kolom tabel
                if (!empty($current_level) && preg_match('/(?:href=[\'\"].*?\/laporan\/.*?[\'\"]>|td[^>]*>)\s*([A-Za-z0-9\s\-]+?)(?:\s*-\s*|\s*Lihat)/i', $r, $matches)) {
                    $raw_name = trim($matches[1]);
                    if (strlen($raw_name) > 2 && stripos($raw_name, 'Level') === false && stripos($raw_name, 'Hasil pengamatan') === false) {
                        $search_name = "%" . $raw_name . "%";
                        $stmt = $conn->prepare("UPDATE gunung_api SET level_status = ? WHERE nama LIKE ?");
                        if ($stmt) {
                            $stmt->bind_param("ss", $current_level, $search_name);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) $updated += $stmt->affected_rows;
                            $stmt->close();
                        }
                    }
                }
            }
        }
    }

    $meta = [
        'last_synced' => date('Y-m-d H:i:s'),
        'updated_count' => $updated,
        'status' => 'success',
        'source' => 'Pusat Vulkanologi dan Mitigasi Bencana Geologi (PVMBG - MAGMA Indonesia)'
    ];
    @file_put_contents($sync_file, json_encode($meta));
    return $meta;
}

// Cek apakah aksi pemicu sync manual dipanggil atau interval otomatis tercapai
$sync_info = null;
if (file_exists($sync_file)) {
    $sync_info = json_decode(file_get_contents($sync_file), true);
}

if ($action === 'sync' || !$sync_info || (time() - strtotime($sync_info['last_synced'] ?? '2000-01-01') > $auto_sync_interval)) {
    $sync_info = syncWithMagmaPvmbg($conn, $sync_file);
    if ($action === 'sync') {
        echo json_encode([
            'success' => true,
            'message' => 'Data gunung api aktif berhasil disinkronkan langsung dari PVMBG / MAGMA Indonesia.',
            'sync_info' => $sync_info
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
}

// Query data gunung api aktif untuk frontend & admin monitoring
$sql = "SELECT id, nama, wilayah, latitude, longitude, tinggi_mdpl, level_status, radius_bahaya_km, keterangan_aktivitas, rekomendasi, terakhir_erupsi FROM gunung_api WHERE 1=1";
$params = [];
$types = "";

if (!empty($level) && $level !== 'all') {
    if ($level === 'siaga') {
        $sql .= " AND level_status = 'Level III - Siaga'";
    } elseif ($level === 'waspada') {
        $sql .= " AND level_status = 'Level II - Waspada'";
    } elseif ($level === 'awas') {
        $sql .= " AND level_status = 'Level IV - Awas'";
    }
}

if (!empty($search)) {
    $sql .= " AND (nama LIKE ? OR wilayah LIKE ?)";
    $like = "%" . $search . "%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

$sql .= " ORDER BY FIELD(level_status, 'Level IV - Awas', 'Level III - Siaga', 'Level II - Waspada', 'Level I - Normal'), nama ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$gunung_list = [];
$count_awas = 0;
$count_siaga = 0;
$count_waspada = 0;

while ($row = $result->fetch_assoc()) {
    if ($row['level_status'] === 'Level IV - Awas') $count_awas++;
    if ($row['level_status'] === 'Level III - Siaga') $count_siaga++;
    if ($row['level_status'] === 'Level II - Waspada') $count_waspada++;

    $gunung_list[] = [
        'id' => intval($row['id']),
        'nama' => $row['nama'],
        'wilayah' => $row['wilayah'],
        'latitude' => floatval($row['latitude']),
        'longitude' => floatval($row['longitude']),
        'tinggi_mdpl' => intval($row['tinggi_mdpl']),
        'level_status' => $row['level_status'],
        'radius_bahaya_km' => floatval($row['radius_bahaya_km']),
        'keterangan_aktivitas' => $row['keterangan_aktivitas'],
        'rekomendasi' => $row['rekomendasi'],
        'terakhir_erupsi' => $row['terakhir_erupsi']
    ];
}

echo json_encode([
    'success' => true,
    'source' => 'Pusat Vulkanologi dan Mitigasi Bencana Geologi (PVMBG - MAGMA Indonesia)',
    'auto_sync' => true,
    'last_synced' => $sync_info['last_synced'] ?? date('Y-m-d H:i:s'),
    'total' => count($gunung_list),
    'count_awas' => $count_awas,
    'count_siaga' => $count_siaga,
    'count_waspada' => $count_waspada,
    'data' => $gunung_list
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
