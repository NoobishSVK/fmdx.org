<?php
function get_muf() {
    $cache_file = __DIR__ . '/muf_info.json';
    if (is_file($cache_file) && time() - filemtime($cache_file) < 300) {
        $cached = json_decode(file_get_contents($cache_file), true);
        if ($cached) return $cached;
    }
    $data = @file_get_contents('https://www.fmlist.org/livemuf.txt', false, stream_context_create(['http' => ['timeout' => 3]]));
    $response = $data === false ? ['error' => 'Failed to fetch the file.'] : parse_muf($data);

    file_put_contents($cache_file, json_encode($response), LOCK_EX);
    return $response;
}

function parse_muf($data) {
    $regions = [     // First two characters of the receiver's QTH locator, from-to
        'north_america' => ['CK', 'GP'],
        'europe' => ['HM', 'LQ'],
        'australia' => ['QF', 'RK'],
    ];
    $utc = new DateTimeZone('UTC');
    $now = time();
    $freqs = $last = [];

    foreach (explode("\n", trim($data)) as $line) {
        $parts = explode('|', $line);         // datetime | name | receiver QTH | transmitter | transmitter QTH | frequency (kHz) | propagation
        if (count($parts) != 7) continue;
        $date = date_create($parts[0], $utc);
        if (!$date) continue;
        $time = $date->getTimestamp();
        if ($time < $now - 3600 || $time > $now) continue;

        $prefix = substr($parts[2], 0, 2);
        foreach ($regions as $region => [$from, $to]) {
            if ($prefix >= $from && $prefix <= $to) {
                $freqs[$region][] = $parts[5];
                $last[$region] = max($last[$region] ?? 0, $time);
            }
        }
    }

    $response = [];
    foreach ($regions as $region => $_) {
        $max = isset($freqs[$region]) ? max($freqs[$region]) : null;
        $ago = isset($last[$region]) ? $now - $last[$region] : null;
        $response[$region] = [
            'max_frequency' => is_numeric($max) ? round($max / 1000) : 'No data',
            'last_log' => $ago === null ? 'No data' : ($ago < 60 ? 'a minute ago' : floor($ago / 60) . ' minutes ago'),
        ];
    }
    return $response;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Content-Type: application/json');
    echo json_encode(get_muf());
}
