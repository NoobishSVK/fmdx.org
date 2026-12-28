<?php
// Number of public webservers, cached for 5 minutes (the server list is a 300 KB download)
function get_webserver_count(): string {
    $cache = sys_get_temp_dir() . '/fmdx_webserver_count.txt';
    if (!is_file($cache) || time() - filemtime($cache) >= 300) {
        @touch($cache); // everyone else keeps getting the last count while this visitor refreshes it, or while the API is down
        $response = @file_get_contents('https://servers.fmdx.org/api/', false, stream_context_create(['http' => ['timeout' => 3]]));
        $servers = json_decode($response ?: '', true)['dataset'] ?? null;
        if (is_array($servers)) @file_put_contents($cache, count($servers), LOCK_EX);
    }
    return @file_get_contents($cache) ?: '?';
}
