<?php
// A number from another site, cached for $ttl seconds. $parse gets the response body and returns the number, or null if it isn't there
function cached_count(string $name, int $ttl, string $url, callable $parse): string {
    $cache = sys_get_temp_dir() . "/fmdx_{$name}_count.txt";
    if (!is_file($cache) || time() - filemtime($cache) >= $ttl) {
        @touch($cache); // everyone else keeps getting the last count while this visitor refreshes it, or while the API is down
        $response = @file_get_contents($url, false, stream_context_create(['http' => [
            'timeout' => 3,
            'user_agent' => 'php', // Facebook sends a login page without one
            'header' => 'Accept-Language: en-US',
        ]]));
        $count = $parse($response ?: '');
        if ($count !== null) @file_put_contents($cache, $count, LOCK_EX);
    }
    return @file_get_contents($cache) ?: '?';
}

function get_webserver_count(): string {
    return cached_count('webserver', 300, 'https://servers.fmdx.org/api/', function ($body) {
        $servers = json_decode($body, true)['dataset'] ?? null;
        return is_array($servers) ? count($servers) : null;
    });
}

function get_discord_members(): string {
    return cached_count('discord', 3600, 'https://discord.com/api/v10/invites/ZAVNdS74mC?with_counts=true', function ($body) {
        $members = json_decode($body, true)['approximate_member_count'] ?? null;
        return is_int($members) ? number_format($members) : null;
    });
}

// shortcut: reads the page's public link preview, switch to the Graph API (needs a page token) if Facebook blocks it
function get_facebook_followers(): string {
    return cached_count('facebook', 3600, 'https://www.facebook.com/fmdx.org', fn($body) =>
        preg_match('/<meta property="og:description" content="[^"]*?(\d[\d.,]*[KM]?) followers/', $body, $m) ? $m[1] : null);
}
