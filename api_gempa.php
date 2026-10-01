<?php
// api_gempa.php - SafeSiaga Real-time BMKG Earthquake API Proxy & Cache
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$cache_dir = __DIR__ . '/uploads';
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0777, true);
}
$cache_file = $cache_dir . '/bmkg_cache.json';
$cache_time = 180; // 3 menit cache

// Cek cache apakah masih valid
if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_time)) {
    $cached_data = file_get_contents($cache_file);
    if (!empty($cached_data)) {
        echo $cached_data;
        exit();
    }
}

// Helper untuk fetch aman
function fetch_bmkg($url) {
    $options = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: SafeSiaga-Mitigasi/1.0\r\nAccept: application/json\r\n",
            "timeout" => 4
        ],
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false
        ]
    ];
    $ctx = stream_context_create($options);
    $res = @file_get_contents($url, false, $ctx);
    if ($res !== false) {
        return json_decode($res, true);
    }
    
    // Fallback cURL
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 4);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, "SafeSiaga-Mitigasi/1.0");
        $curl_res = curl_exec($ch);
        curl_close($ch);
        if ($curl_res) {
            return json_decode($curl_res, true);
        }
    }
    return null;
}

$autogempa_raw = fetch_bmkg("https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json");
$gempaterkini_raw = fetch_bmkg("https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.json");

// Jika gagal koneksi tapi cache lama ada, gunakan cache lama
if (!$autogempa_raw && file_exists($cache_file)) {
    echo file_get_contents($cache_file);
    exit();
}

$response = [
    'success' => true,
    'source' => 'Badan Meteorologi, Klimatologi, dan Geofisika (BMKG)',
    'last_updated' => date('Y-m-d H:i:s'),
    'autogempa' => null,
    'gempaterkini' => []
];

// Format autogempa (gempa terbaru)
if (!empty($autogempa_raw['Infogempa']['gempa'])) {
    $g = $autogempa_raw['Infogempa']['gempa'];
    $coords = explode(',', $g['Coordinates'] ?? '0,0');
    $lat = isset($coords[0]) ? floatval(trim($coords[0])) : 0;
    $lng = isset($coords[1]) ? floatval(trim($coords[1])) : 0;

    $shakemap_url = !empty($g['Shakemap']) 
        ? "https://data.bmkg.go.id/DataMKG/TEWS/" . $g['Shakemap'] 
        : null;

    $response['autogempa'] = [
        'tanggal' => $g['Tanggal'] ?? '',
        'jam' => $g['Jam'] ?? '',
        'datetime' => $g['DateTime'] ?? '',
        'coordinates' => $g['Coordinates'] ?? '',
        'latitude' => $lat,
        'longitude' => $lng,
        'lintang' => $g['Lintang'] ?? '',
        'bujur' => $g['Bujur'] ?? '',
        'magnitude' => floatval($g['Magnitude'] ?? 0),
        'kedalaman' => $g['Kedalaman'] ?? '',
        'wilayah' => $g['Wilayah'] ?? '',
        'potensi' => $g['Potensi'] ?? '',
        'dirasakan' => $g['Dirasakan'] ?? '-',
        'shakemap' => $shakemap_url
    ];
}

// Format daftar 15 gempa terkini
if (!empty($gempaterkini_raw['Infogempa']['gempa']) && is_array($gempaterkini_raw['Infogempa']['gempa'])) {
    foreach ($gempaterkini_raw['Infogempa']['gempa'] as $item) {
        $coords = explode(',', $item['Coordinates'] ?? '0,0');
        $lat = isset($coords[0]) ? floatval(trim($coords[0])) : 0;
        $lng = isset($coords[1]) ? floatval(trim($coords[1])) : 0;

        $response['gempaterkini'][] = [
            'tanggal' => $item['Tanggal'] ?? '',
            'jam' => $item['Jam'] ?? '',
            'datetime' => $item['DateTime'] ?? '',
            'coordinates' => $item['Coordinates'] ?? '',
            'latitude' => $lat,
            'longitude' => $lng,
            'lintang' => $item['Lintang'] ?? '',
            'bujur' => $item['Bujur'] ?? '',
            'magnitude' => floatval($item['Magnitude'] ?? 0),
            'kedalaman' => $item['Kedalaman'] ?? '',
            'wilayah' => $item['Wilayah'] ?? '',
            'potensi' => $item['Potensi'] ?? ''
        ];
    }
}

$output_json = json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

// Simpan ke cache
@file_put_contents($cache_file, $output_json);

echo $output_json;
