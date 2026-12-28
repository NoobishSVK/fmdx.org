<?php
// The one list of site links, used by the desktop menu, the phone menu and the footer
$menu = [
    'About' => [
        'Our mission' => '/ourmission.php',
        'Founders' => '/founders.php',
        'Support us!' => '/supportus.php',
    ],
    'Projects' => [
        'Hardware' => [
            'ESP32 DAB+ Tuner' => '/projects/esp32-dab.php',
            'ESP32 TEF FM Tuner' => '/projects/tef6686-esp32.php',
            'Headless TEF Tuner' => '/projects/headless-tef.php',
        ],
        'Software' => [
            'FM-DX Webserver' => '/projects/webserver.php',
            'XDR-GTK' => '/projects/xdr-gtk.php',
            'xdrd' => '/projects/xdrd.php',
        ],
    ],
    'Community' => [
        'Discord <i class="fa-brands fa-discord m-left-10 text-small"></i>' => 'https://discord.gg/ZAVNdS74mC',
        'Facebook <i class="fa-brands fa-facebook m-left-10 text-small"></i>' => 'https://www.facebook.com/fmdx.org',
    ],
    'Guide' => [
        'Summary' => '/projects/guide/',
        'TEF Receivers' => '/projects/guide/receivers.php',
        'Accessories' => '/projects/guide/accessories.php',
        'Spare parts' => '/projects/guide/spareparts.php',
    ],
    'Miscellaneous' => [
        'Transmitter Map' => 'https://maps.fmdx.org',
        'Blog' => 'https://pl.fmdx.org',
    ],
];

function menu_links(array $links): string {
    $html = '';
    foreach ($links as $label => $url) {
        $html .= "<li><a href=\"$url\"" . ($url[0] === '/' ? '' : ' target="_blank"') . ">$label</a></li>\n";
    }
    return $html;
}
?>
<nav>
    <ul class="hide-phone">
        <li style="margin-right: 32px;"><a href="/index.php" class="flex-container"><img src="/img/logo.png" alt="Logo" height="32px"></a></li>
        <?php foreach ($menu as $title => $links): ?>
        <li><?= $title ?> <i class="fa-solid fa-chevron-down m-left-10 text-small"></i>
            <ul>
                <?php if ($title !== 'Projects') echo menu_links($links); else foreach ($links as $group => $sublinks): ?>
                <li><?= $group ?> <i class="fa-solid fa-chevron-right text-small" style="right: 15px; top:15px; position:absolute;"></i>
                    <ul><?= menu_links($sublinks) ?></ul>
                </li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endforeach; ?>
        <li class="disabled">Login</li>
    </ul>

    <!--phone nav-->

    <div id="menuLogo" class="hide-desktop"></div>
    <div id="menuToggle" class="hide-desktop">
    <!-- A fake / hidden checkbox as a click receiver -->
    <input type="checkbox"/>
    <span></span>
    <span></span>
    <span></span>
    <ul id="menu">
        <li><a href="/index.php">Home</a></li>
        <?php foreach ($menu as $title => $links): ?>
        <li class="menu-item">
            <div class="onclick-menu"><?= $title ?>  <i class="fa-solid fa-chevron-down m-left-10"></i></div>
            <ul class="onclick-menu-content">
                <?= $title === 'Projects' ? implode('<li></li>', array_map('menu_links', $links)) : menu_links($links) ?>
            </ul>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

</nav>
<script src="/js/main.js"></script>
