<?php
// api_cuaca.php - SafeSiaga Multi-City Weather & Wind Forecast API
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$cache_file = __DIR__ . '/uploads/cuaca_cache.json';
$cache_time = 600; // 10 menit

if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_time)) {
    $cached = file_get_contents($cache_file);
    if (!empty($cached)) {
        echo $cached;
        exit();
    }
}

// Daftar kota-kota strategis bencana Indonesia
$cities = [
    ['nama' => 'DKI Jakarta', 'lat' => -6.1754, 'lng' => 106.8272],
    ['nama' => 'Bandung (Sesar Lembang)', 'lat' => -6.9175, 'lng' => 107.6191],
    ['nama' => 'Yogyakarta (Merapi)', 'lat' => -7.7956, 'lng' => 110.3695],
    ['nama' => 'Lumajang (Semeru)', 'lat' => -8.1322, 'lng' => 113.2241],
    ['nama' => 'Padang (Megathrust)', 'lat' => -0.9471, 'lng' => 100.4172],
    ['nama' => 'Flores Timur (Lewotobi)', 'lat' => -8.3413, 'lng' => 122.9812],
    ['nama' => 'Denpasar (Bali Selatan)', 'lat' => -8.6705, 'lng' => 115.2126],
    ['nama' => 'Palu (Sesar Palu-Koro)', 'lat' => -0.9003, 'lng' => 119.8780],
    ['nama' => 'Banda Aceh', 'lat' => 5.5483, 'lng' => 95.3238]
];

// Helper WMO Weather Code to Indonesian text & icon
function getWeatherDesc($code) {
    switch ($code) {
        case 0: return ['Cerah', 'wb_sunny', 'text-amber-400'];
        case 1: case 2: return ['Cerah Berawan', 'partly_cloudy_day', 'text-amber-300'];
        case 3: return ['Berawan Tebal', 'cloud', 'text-slate-300'];
        case 45: case 48: return ['Berkabut', 'foggy', 'text-slate-400'];
        case 51: case 53: case 55: return ['Gerimis Ringan', 'rainy', 'text-blue-300'];
        case 61: case 63: return ['Hujan Sedang', 'rainy', 'text-blue-400'];
        case 65: return ['Hujan Lebat (Waspada)', 'weather_hail', 'text-blue-500'];
        case 80: case 81: case 82: return ['Hujan Guyur Deras', 'water_drop', 'text-blue-500'];
        case 95: case 96: case 99: return ['Hujan Petir & Badai', 'thunderstorm', 'text-rose-400'];
        default: return ['Berawan', 'cloud', 'text-slate-300'];
    }
}

$weather_data = [];

// Fetch all cities in a single multi-location query for instant execution (<300ms)
$lats = implode(',', array_column($cities, 'lat'));
$lngs = implode(',', array_column($cities, 'lng'));
$url = "https://api.open-meteo.com/v1/forecast?latitude={$lats}&longitude={$lngs}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=Asia%2FJakarta";

$options = [
    "http" => ["header" => "User-Agent: SafeSiaga-Weather/1.0\r\n", "timeout" => 5],
    "ssl" => ["verify_peer" => false, "verify_peer_name" => false]
];

$res = @file_get_contents($url, false, stream_context_create($options));

if ($res) {
    $json = json_decode($res, true);
    if (is_array($json)) {
        // Multi-location returns array of objects
        $results = isset($json[0]) ? $json : [$json];
        foreach ($results as $idx => $r) {
            if (isset($cities[$idx]) && !empty($r['current'])) {
                $curr = $r['current'];
                $wInfo = getWeatherDesc($curr['weather_code'] ?? 0);
                $weather_data[] = [
                    'kota' => $cities[$idx]['nama'],
                    'latitude' => $cities[$idx]['lat'],
                    'longitude' => $cities[$idx]['lng'],
                    'suhu' => round($curr['temperature_2m'] ?? 28) . '°C',
                    'kelembaban' => ($curr['relative_humidity_2m'] ?? 75) . '%',
                    'kecepatan_angin' => round($curr['wind_speed_10m'] ?? 10) . ' km/jam',
                    'kondisi' => $wInfo[0],
                    'icon' => $wInfo[1],
                    'color_class' => $wInfo[2]
                ];
            }
        }
    }
}

// Fallback jika Open-Meteo offline
if (empty($weather_data)) {
    if (file_exists($cache_file)) {
        echo file_get_contents($cache_file);
        exit();
    }
    // Static fallback
    foreach ($cities as $c) {
        $weather_data[] = [
            'kota' => $c['nama'],
            'latitude' => $c['lat'],
            'longitude' => $c['lng'],
            'suhu' => '28°C',
            'kelembaban' => '78%',
            'kecepatan_angin' => '12 km/jam',
            'kondisi' => 'Berawan',
            'icon' => 'cloud',
            'color_class' => 'text-slate-300'
        ];
    }
}

$now = date('Y-m-d H:i:s');
$output = json_encode([
    'success' => true,
    'total' => count($weather_data),
    'updated_at' => $now,
    'last_updated' => $now,
    'data' => $weather_data
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

@file_put_contents($cache_file, $output);
echo $output;
