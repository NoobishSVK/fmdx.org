<?php
// Icon, name, description, URL (null = no page yet)
$projects = [
    ['globe', 'FM-DX Webserver', 'An amazing tool, that will get your FM tuner online in an instant.', '/projects/webserver.php'],
    ['microchip', 'Headless TEF Receiver', 'Embrace the revolution of standalone receivers with a modern & sleek module.', '/projects/headless-tef.php'],
    ['walkie-talkie', 'TEF ESP32 Receiver', 'Feature-rich firmware for powerful NXP TEF ESP32-based receivers.', '/projects/tef6686-esp32.php'],
    ['desktop', 'XDR-GTK', 'Compact tool that allows you to control your receiver from your computer.', '/projects/xdr-gtk.php'],
    ['terminal', 'xdrd', 'A TCP server that makes it possible to tune remotely using XDR-GTK.', '/projects/xdrd.php'],
    ['sliders', 'FM-DX Tuner', 'Lightweight firmware for TEF/XDR receivers with advanced RDS features.', null],
];
shuffle($projects);
?>

<section class="panel mission-banner chips">
    <h2>Explore our projects</h2>
    <div class="chips-projects">
        <?php foreach (array_slice($projects, 0, 3) as [$icon, $name, $description, $url]): ?>
        <a <?= $url ? "href=\"$url\"" : 'class="disabled" aria-disabled="true"' ?>>
            <i class="fa-solid fa-<?= $icon ?>"></i>
            <div>
                <h3><?= $name ?></h3>
                <p class="m-0"><?= htmlspecialchars($description) ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/references.php'; ?>

<section class="panel mission-banner chips">
    <h2>Join our community</h2>
    <div class="chips-join">
        <i class="fa-brands fa-discord text-big color-main"></i>
        <p class="m-0">It's free! You will also receive info about updates even faster!<br>
        On top of that, you’ll get to know the members! We’re an amazing bunch.</p>
        <a href="<?= $community['Discord'] ?>" target="_blank"><div class="btn-small">Join our Discord</div></a>
    </div>
</section>
