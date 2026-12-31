<?php
// Name, URL, logo file in /img/references, country code (ISO, lowercase). Keep at least 3, that's how many fit at once.
$references = [
    ['Radio Hey', 'https://heyradio.cz/', 'radio-hey.png', 'cz'],
    ['Color Music Radio', 'https://radiocolor.cz/', 'color-music-radio.png', 'cz'],
    ['Rádio Orlicko', 'https://radioorlicko.cz/', 'radio-orlicko.webp', 'cz'],
    ['Max FM Jagodina', 'https://maxfm.rs/', 'maxfm-rs.png', 'rs'],
];
shuffle($references);
?>
<section class="panel mission-banner chips references">
    <h2>Who uses our projects</h2>
    <div class="references-slider">
        <button type="button" data-dir="-1" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
        <ul>
            <?php foreach ($references as [$name, $url, $logo, $country]): ?>
            <li>
                <a href="<?= $url ?>" target="_blank">
                    <img class="references-logo" src="/img/references/<?= $logo ?>" alt="">
                    <span><img src="https://cdnjs.cloudflare.com/ajax/libs/flag-icons/7.2.3/flags/4x3/<?= $country ?>.svg" width="20" height="15" alt="<?= strtoupper($country) ?>"> <?= $name ?></span>
                    <div class="color-gray text-small-12"><?= parse_url($url, PHP_URL_HOST) ?></div>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <button type="button" data-dir="1" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</section>
