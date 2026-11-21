<?php
// Buy Me a Coffee: payments are pushed to bmac-webhook.php and stored here, one JSON per line
define('BMAC_LOG', $_SERVER['DOCUMENT_ROOT'] . '/data/bmac_payments.jsonl');

function get_total_amount_this_month() {
    $lines = is_file(BMAC_LOG) ? file(BMAC_LOG, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    $seen = [];
    $total = 0;
    foreach ($lines as $line) {
        $p = json_decode($line, true);
        if (!$p || $p['time'] < strtotime('first day of this month 00:00')) continue;
        // BMC repeats events, so each key counts once; rows saved before 2026-11-21 used "type:id"
        // keys, mapped here to "kind:id" so started+updated of one membership count once
        $k = preg_replace('/^(\w+)\.(?!refunded)\w+:/', '$1:', $p['key']);
        if (isset($seen[$k])) continue;
        $seen[$k] = true;
        $total += $p['amount'];
    }
    // shortcut: currencies are summed as-is, fine while the BMC page is in EUR
    return number_format($total, 0) . ' €';
}

$total_amount = get_total_amount_this_month();
