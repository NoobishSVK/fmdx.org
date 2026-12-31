<?php
// Whole page of the TEF guide. Set before including:
//   $pageTitle - heading and browser title
//   $intro     - intro HTML
//   $type      - product type from tuners.json to list (optional)
//   $showCodes - true to show the table of promo codes (optional)
$dir = $_SERVER['DOCUMENT_ROOT'] . '/projects/guide';
$products = json_decode(file_get_contents("$dir/tuners.json"), true);
['prices_checked' => $checked, 'codes' => $codes] = json_decode(file_get_contents("$dir/codes.json"), true);
$codes = array_filter($codes, fn($c) => $c['until'] >= date('Y-m-d')); // expired codes hide themselves
$listed = array_filter($products, fn($p) => $p['type'] === ($type ?? null));

include __DIR__ . '/header.php';
$inStock = fn($p) => ($p['out_of_stock'] ?? '') !== 'true';
$available = array_filter($listed, $inStock);
$count = array_count_values(array_column(array_filter($products, $inStock), 'type'));
$tabs = [ // file => icon, badge
    'guide' => ['book-open', ''],
    'receivers.php' => ['walkie-talkie', $count['receiver'] ?? 0],
    'accessories.php' => ['suitcase', 'Soon'],
    'spareparts.php' => ['screwdriver-wrench', $count['spare_part'] ?? 0],
];
?>
                    <div class="panel panel-big text-center panel-page guide">
                        <h2><?= $pageTitle ?></h2>
                        <nav class="guide-tabs" aria-label="Guide sections">
                            <?php foreach ($menu['Guide'] as $label => $url): [$icon, $badge] = $tabs[basename($url)]; ?>
                            <a href="<?= $url ?>" class="btn-small"<?= $url === str_replace('index.php', '', $_SERVER['SCRIPT_NAME']) ? ' aria-current="page"' : '' ?>>
                                <i class="fa-solid fa-<?= $icon ?>"></i> <?= $label ?>
                                <?php if ($badge): ?><small><?= $badge ?></small><?php endif; ?>
                            </a>
                            <?php endforeach; ?>
                        </nav>
                        <p class="text-left"><?= $intro ?></p>

                        <?php if (!empty($showCodes)): ?>
                        <h3 class="color-main">Promo codes</h3>
                        <?php if ($codes): ?>
                        <table class="m-auto text-left">
                            <tr class="color-main"><th>Code</th><th>Discount</th><th>Valid until</th></tr>
                            <?php foreach ($codes as $c): ?>
                            <tr><td class="text-bold"><?= htmlspecialchars($c['code']) ?></td><td><?= htmlspecialchars($c['discount']) ?></td><td><?= date('j M Y', strtotime($c['until'])) ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                        <?php else: ?>
                        <p>There are no active codes right now.</p>
                        <?php endif; endif; ?>

                        <?php if ($listed): ?>
                        <p class="text-bold">Prices are listed in € and include EU VAT. Last checked: <?= date('j M Y', strtotime($checked)) ?></p>
                        <p class="text-small-12">The Buy buttons are affiliate links. If you use uBlock Origin, you might need to click <strong>Proceed</strong> to open AliExpress.</p>
                        <?php if ($soldOutCount = count($listed) - count($available)): ?>
                        <label><input type="checkbox" id="show-sold-out"> Show out of stock (<?= $soldOutCount ?>)</label>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php foreach ($listed as $i => $p): ?>
                        <details<?= $i === array_key_first($available) ? ' open' : '' ?><?= $inStock($p) ? '' : ' class="sold-out"' ?>>
                            <summary>
                                <img src="img/tuners/<?= $p['name'] ?>.webp" alt="">
                                <div class="guide-name">
                                    <h3 class="m-0 text-bold color-main"><?= $p['name_full'] ?></h3>
                                    <?= $p['desc'] ?>
                                </div>
                                <div>
                                    <div class="guide-price text-bold color-main"><?= $p['price_full'] ?></div>
                                    <?php if ($p['rating']): ?>
                                    <div class="guide-stars" role="img" aria-label="Rated <?= $p['rating'] ?> out of 5"><?= str_repeat('<i class="fa-solid fa-star"></i>', $p['rating']) . str_repeat('<i class="fa-regular fa-star"></i>', 5 - $p['rating']) ?></div>
                                    <?php else: ?>
                                    <div class="guide-stars">Not rated yet</div>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= htmlspecialchars($p['link']) ?>" target="_blank" rel="sponsored" class="btn-small">Buy</a>
                                <i class="fa-solid fa-chevron-down text-medium color-main"></i>
                            </summary>
                            <div class="guide-body text-left">
                                <img src="img/tuners/<?= $p['name'] ?>.webp" alt="<?= htmlspecialchars($p['name_full']) ?>" loading="lazy">
                                <div>
                                    <?= $p['desc_full'] ?>
                                    <?php if ($p['type'] === 'receiver'): ?>
                                    <div class="guide-specs">
                                        <?php foreach (['Battery' => 'battery', 'Firmware' => 'firmware', 'PC connection' => 'pc_support', 'Seller' => 'seller'] as $label => $key): ?>
                                        <span><b class="color-main"><?= $label ?>:</b> <?= $p[$key] ?: 'Unknown' ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="guide-lists">
                                        <?php foreach (['pros' => 'check', 'cons' => 'xmark'] as $list => $icon): if ($p[$list]): ?>
                                        <ul class="guide-<?= $list ?>" aria-label="<?= ucfirst($list) ?>">
                                            <?php foreach ($p[$list] as $item): ?>
                                            <li><i class="fa-li fa-solid fa-<?= $icon ?>"></i><?= $item ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php endif; endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </details>
                        <?php endforeach; ?>
                        <br>
                        <hr>
                        <?php $author = 'Marek Farkaš (Noobish)'; $donate = 'noobish'; include __DIR__ . '/author.php'; ?>
                    </div>
<?php include __DIR__ . '/footer.php'; ?>
