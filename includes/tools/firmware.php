<?php
// ESP32 firmware for the web flasher. Browsers can't download GitHub release files themselves (no CORS), so they go through here.
//   firmware.php?project=tef                                  -> [{"tag", "name", "beta", "build"}, ...], newest first
//   firmware.php?project=tef&tag=v300&file=esp32/firmware.bin -> one file from that release's zip
require_once __DIR__ . '/get_counts.php';

// zip: which release files to offer. files: what may be read from them.
// TEF v2 has a zip per kind of radio ("build", empty for the normal one). Newer zips are for all radios, their build is null.
const FIRMWARE_PROJECTS = [
    'tef' => [
        'repo' => 'PE5PVB/TEF6686_ESP32',
        'zip' => '~^TEF6686_ESP32_((release|beta)_.*|(?<v2>v2\d\d)[._]?(?<build>ARS|DP666)?)\.zip$~D',
        'files' => '~^(boot_app0\.bin|coredump_blank\.bin|(esp32|dp666|attaky)/(bootloader|partitions|firmware)\.bin|(bootloader|partitions|TEF6686_ESP32\.(ino|spiffs))\.bin)$~D',
    ],
    'dab' => [
        'repo' => 'PE5PVB/SI4684-DAB-Receiver',
        'zip' => '~^SI4684\.DAB\..*\.zip$~D',
        'files' => '~^(boot_app0|bootloader|partitions|SI4684-DAB-Receiver\.ino)\.bin$~D',
    ],
];

function firmware_fail(int $code, string $message) {
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    exit($message);
}

function firmware_releases(string $name, array $project): array {
    $json = cached_count("{$name}_builds", 600, "https://api.github.com/repos/{$project['repo']}/releases", function ($body) use ($project) {
        $releases = [];
        foreach (json_decode($body, true) ?: [] as $release) {
            foreach ($release['assets'] ?? [] as $asset) {
                if (!preg_match($project['zip'], $asset['name'], $match)) continue;
                $build = empty($match['v2']) ? null : $match['build'] ?? '';
                $releases[] = [
                    'tag' => $release['tag_name'] . ($build ? "-$build" : ''), 'build' => $build, 'name' => $release['name'], 'beta' => $release['prerelease'],
                    'url' => $asset['browser_download_url'], 'size' => $asset['size'], 'digest' => $asset['digest'] ?? null,
                ];
            }
        }
        return $releases ? json_encode($releases) : null;
    });
    return json_decode($json, true) ?: [];
}

// Path of the release zip in the cache, downloaded on first use. Null if that fails.
function firmware_zip(array $release): ?string {
    $path = sys_get_temp_dir() . '/fmdx_fw_' . md5($release['url'] . $release['size'] . $release['digest']) . '.zip';
    if (is_file($path)) return $path;

    set_time_limit(120);
    $tmp = tempnam(sys_get_temp_dir(), 'fmdx');
    $ok = @copy($release['url'], $tmp, stream_context_create(['http' => ['timeout' => 30, 'user_agent' => 'php']]))
        && filesize($tmp) === $release['size']
        && (!$release['digest'] || $release['digest'] === 'sha256:' . hash_file('sha256', $tmp))
        && @rename($tmp, $path);
    if (!$ok) @unlink($tmp);
    return is_file($path) ? $path : null; // another visitor may have finished the same download first
}

$name = $_GET['project'] ?? '';
$project = is_string($name) ? FIRMWARE_PROJECTS[$name] ?? null : null;
if (!$project) firmware_fail(404, 'Unknown project.');

$releases = firmware_releases($name, $project);
if (!$releases) firmware_fail(502, 'Could not get the list of releases from GitHub.');

if (!isset($_GET['tag'])) {
    header('Content-Type: application/json');
    exit(json_encode(array_map(fn($r) => ['tag' => $r['tag'], 'name' => $r['name'], 'beta' => $r['beta'], 'build' => $r['build']], $releases)));
}

$release = array_column($releases, null, 'tag')[(string)(is_string($_GET['tag']) ? $_GET['tag'] : '')] ?? null;
$file = $_GET['file'] ?? '';
if (!$release || !is_string($file) || !preg_match($project['files'], $file)) firmware_fail(404, 'Unknown firmware file.');

$path = firmware_zip($release);
if (!$path) firmware_fail(502, 'Could not download the firmware from GitHub.');

$data = false;
try {
    // PharData is always part of PHP, unlike ZipArchive. Most zips have one top folder, named after the release. Some have none.
    $folders = [''];
    foreach (new PharData($path) as $entry) if ($entry->isDir()) $folders[] = $entry->getFilename() . '/';
    foreach ($folders as $folder) {
        if (!is_file("phar://$path/$folder$file")) continue;
        $data = file_get_contents("phar://$path/$folder$file");
        break;
    }
} catch (Throwable $error) {
    error_log('Web flasher: ' . $error->getMessage());
    firmware_fail(502, 'Could not read the firmware package.');
}
if ($data === false) firmware_fail(404, 'This release has no firmware for this radio.');

header('Content-Type: application/octet-stream');
header('Content-Length: ' . strlen($data));
echo $data;
