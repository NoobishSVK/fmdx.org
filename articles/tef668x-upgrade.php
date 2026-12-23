<?php
// Old direct links (/articles/x.php) redirect to the article page
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { header('Location: /article.php?article=' . basename(__FILE__, '.php'), true, 301); exit; }

$article = new class {
    public $title = 'Newsletter Q4 2026 + A little surprise from us!';
    public $author = 'Noobish';
    public $date = '23 Dec 2026';
    public $emoji = '🎁';
    public $description = "Christmas is almost here, and so is the last article of the year. This quarter was mostly about things you don't see at first glance, with one big exception. That one gets its own wrapping paper further below, so grab a hot drink and let's get to it. ";
    public $cover = 'https://i.postimg.cc/GpLX1p8P/tefff.jpg';

    // Shown on the first and last slide, for all chip changes together
    public $credits = '<strong>Mateuszz</strong>, <strong>techkrzysiek</strong> (creator of MagicDAB) and <strong>PE5PVB</strong> (Sjef Verhoeven)';

    /*
     * One slide per feature, in this order. HTML allowed.
     * teaser: title shown until reveal. before: null = brand new feature (no before panel).
     * 'TODO' as author or before stays hidden on the page until filled in.
     * range (optional): bar chart in kHz. rows = [label, from, to, class]; class 'after' shows on reveal, 'gaps' is striped.
     * image (optional): file in /img/articles/tef668x/, shown on reveal.
     */
    public $groups = [
        '📻 Bands' => [
            ['teaser' => 'Going lower… and higher', 'title' => 'Extended AM range', 'author' => 'TODO',
             'before' => '144 kHz to 27 MHz', 'after' => '<strong>5 kHz to 32.766 MHz</strong>',
             'range' => ['log' => true, 'min' => 3, 'max' => 50000, 'ticks' => [10, 100, 1000, 10000],
                         'rows' => [['Before', 144, 27000, ''], ['After', 5, 32766, 'after']]]],
            ['teaser' => 'Going further', 'title' => 'Extended FM range', 'author' => 'TODO',
             'before' => '64 to 108 MHz', 'after' => '<strong>46 to 210 MHz</strong> without gaps<br>(tunes up to 327 MHz, with gaps)',
             'range' => ['log' => false, 'min' => 40000, 'max' => 340000, 'ticks' => [50000, 100000, 150000, 200000, 250000, 300000],
                         'rows' => [['Before', 64000, 108000, ''], ['After', 46000, 210000, 'after'], ['With gaps', 210000, 327000, 'after gaps']]]],
            ['teaser' => 'Something completely new…', 'title' => 'New VHF band', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>108 to 163.8 MHz</strong><br>AM (airband), USB, LSB and NFM',
             'image' => '20_band_3_vhf.png'],
        ],
        '🎛️ Modes and tuning' => [
            ['teaser' => 'More ways to listen', 'title' => 'USB, LSB and NFM on LW, MW and SW', 'author' => 'TODO',
             'before' => 'WFM / AM', 'after' => '<strong>USB, LSB and NFM</strong> on LW, MW and SW',
             'image' => '20_band_2_sw.png'],
            ['teaser' => 'Locked on', 'title' => 'Synchronous AM', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>SAM</strong> (synchronous AM), next to regular AM'],
            ['teaser' => 'Dots and dashes', 'title' => 'CW mode', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>CW</strong> with its own <strong>narrow filter</strong>'],
            ['teaser' => 'Words out of noise', 'title' => 'CW, RTTY and PSK31 decoders', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>CW, RTTY and PSK31</strong> decoded to text on the screen'],
            ['teaser' => 'Just the right width', 'title' => 'Many more filters', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>5 narrow FM filters</strong> (28 to 48 kHz)<br><strong>14 AM filters</strong> (1.8 to 17 kHz)'],
            ['teaser' => 'Closer than ever', 'title' => '10 Hz fine tuning', 'author' => 'TODO',
             'before' => '1 kHz steps on LW, MW and SW', 'after' => '<strong>10 Hz steps</strong> in SSB'],
            ['teaser' => 'Even closer', 'title' => '1 kHz steps on FM', 'author' => 'TODO',
             'before' => '10 kHz minimum step on FM', 'after' => '<strong>1 kHz steps</strong> on FM',
             'image' => '30_fm_step_0.png'],
            ['teaser' => 'In a blink', 'title' => 'Fast mode switching', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>Fast switching</strong> between AM, USB, LSB and NFM'],
            ['teaser' => 'Without a pause', 'title' => 'No more mute while tuning', 'author' => 'TODO',
             'before' => 'Sound cut off at every tuning step', 'after' => 'The sound is <strong>no longer cut off</strong> at every tuning step'],
        ],
        '🔊 Audio and stereo' => [
            ['teaser' => 'Quieter in between', 'title' => 'Smart SSB gain control', 'author' => 'TODO',
             'before' => null, 'after' => 'Gain <strong>follows the peaks</strong>, so less noise between words'],
            ['teaser' => 'Less hiss', 'title' => 'AM noise reduction', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>Noise reduction</strong> for AM'],
            ['teaser' => 'Straight from the East', 'title' => 'Polar stereo', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>Polar stereo</strong> support, as used on the OIRT band',
             'image' => 'polarstereo.png'],
        ],
        '📡 RDS and measurements' => [
            ['teaser' => 'Reading between the lines', 'title' => 'New RDS decoder', 'author' => 'TODO',
             'before' => 'TODO', 'after' => 'Decoded on the <strong>ESP32</strong>: faster PI, better PS and RadioText on weak signals, strict error filter'],
            ['teaser' => 'No more guessing', 'title' => 'Real C/N', 'author' => 'TODO',
             'before' => 'C/N calculated with a formula', 'after' => '<strong>Real measured</strong> C/N'],
            ['teaser' => 'Look inside', 'title' => 'MPX spectrum view', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>MPX spectrum</strong> on FM with the pilot, RDS and the MPX power<br>The modulation bar shows the <strong>real peak deviation</strong>, calibrated with a signal generator',
             'image' => 'mpxstereo.png'],
            ['teaser' => 'See the whole band', 'title' => 'Spectrum view', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>A sweep of the band</strong> on the screen, also during a DX scan'],
            ['teaser' => 'A world first', 'title' => 'RDS2 with logo decoding', 'author' => 'TODO',
             'before' => null, 'after' => '<strong>RDS2</strong> support, including <strong>station logo</strong> decoding<br>The first receiver on the market that can do it',
             'image' => 'slideshow.png'],
        ],
    ];

    public function render() {
        $total = array_sum(array_map('count', $this->groups));
        $n = 0;
        $fmt = fn($k) => $k >= 1000 ? rtrim(rtrim(number_format($k / 1000, 3, '.', ''), '0'), '.') . ' MHz' : $k . ' kHz';
        ?>
        <style>
            /* Scoped to this article only */
            /* Fixed frame: slides scroll inside .tef-stage, nav sits below it, page behind is locked */
            #tef-reveal { width: 100vw; height: 100vh; height: 100dvh; max-width: none; max-height: none; margin: 0; padding: 0; border: 0; background: var(--color-bg); backdrop-filter: blur(10px); color: white; overflow: hidden; }
            #tef-reveal[open] { display: flex; flex-direction: column; }
            #tef-reveal .tef-stage { flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: 80px 20px 20px; }
            body:has(#tef-reveal[open]) { overflow: hidden; }
            #tef-reveal::backdrop { background: transparent; }
            #tef-reveal .tef-close { position: fixed; top: 20px; right: 20px; z-index: 2; }
            #tef-reveal .tef-slide { display: none; flex-direction: column; max-width: 1000px; margin: 0 auto; text-align: center; }
            #tef-reveal .tef-slide.active { display: flex; animation: tef-in 0.5s ease both; }
            #tef-reveal .tef-hero { font-size: clamp(40px, 8vw, 96px); font-weight: 100; margin: 0.2em 0; line-height: 1; }
            #tef-reveal .tef-slide h2 { font-size: clamp(30px, 5vw, 56px); margin: 0.2em 0; }
            #tef-reveal .tef-real, #tef-reveal .revealed .tef-teaser { display: none; }
            #tef-reveal .revealed .tef-real { display: inline; animation: tef-pop 0.5s ease both; }
            #tef-reveal .tef-ba { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 30px; }
            #tef-reveal .tef-ba .panel { padding: 20px 30px; min-height: 180px; display: flex; flex-direction: column; justify-content: center; align-items: center; font-size: 20px; }
            #tef-reveal .tef-label { font-size: 13px; letter-spacing: 2px; text-transform: uppercase; opacity: 0.6; margin-bottom: 10px; }
            #tef-reveal .tef-after-text { display: none; }
            #tef-reveal .revealed .tef-after { border-color: var(--color-main); }
            #tef-reveal .revealed .tef-reveal-btn { display: none; }
            #tef-reveal .revealed .tef-after-text { display: block; animation: tef-pop 0.5s ease both; }
            /* Band range chart */
            #tef-reveal .tef-range { margin-top: 30px; text-align: left; }
            #tef-reveal .tef-row { display: flex; align-items: center; gap: 15px; margin: 10px 0; }
            #tef-reveal .tef-row > span { width: 90px; flex: none; text-align: right; font-size: 13px; text-transform: uppercase; opacity: 0.6; }
            #tef-reveal .tef-track { position: relative; flex: 1; height: 34px; background: var(--color-edge); border-radius: 8px; }
            #tef-reveal .tef-bar { position: absolute; top: 0; bottom: 0; border-radius: 8px; background: var(--color-disabled); display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; white-space: nowrap; }
            #tef-reveal .tef-row.after .tef-bar { background: var(--color-main); color: var(--color-1); transform-origin: left; }
            #tef-reveal .tef-row.gaps .tef-bar { background: repeating-linear-gradient(45deg, var(--color-main) 0 8px, transparent 8px 14px); color: white; }
            #tef-reveal .tef-slide:not(.revealed) .tef-row.after { visibility: hidden; }
            #tef-reveal .revealed .tef-row.after .tef-bar { animation: tef-grow 0.8s ease both; }
            #tef-reveal .tef-ticks { position: relative; height: 20px; margin-left: 105px; font-size: 12px; opacity: 0.5; }
            #tef-reveal .tef-ticks span { position: absolute; transform: translateX(-50%); }
            /* Screenshot sits in the before/after grid, as its own column once revealed */
            /* Screenshot row: space is reserved up front, so revealing it doesn't move the slide */
            #tef-reveal .tef-shot { visibility: hidden; max-width: 100%; height: 30vh; object-fit: contain; margin: 30px auto 0; border-radius: 15px; opacity: 0.85; }
            #tef-reveal .revealed .tef-shot { visibility: visible; animation: tef-pop 0.5s ease both; }
            /* Summary */
            #tef-reveal .tef-groups { display: grid; gap: 20px; text-align: left; }
            #tef-reveal .tef-groups .panel { padding: 5px 25px; }
            #tef-reveal .tef-groups h3 { margin: 0.6em 0 0.2em; }
            #tef-reveal .tef-groups ul { list-style: none; padding: 0; }
            #tef-reveal .tef-groups li { display: flex; justify-content: space-between; gap: 20px; padding: 6px 0; border-top: 1px solid var(--color-edge); }
            #tef-reveal li { margin: 0.5em 0; line-height: 1.4; }
            /* Navigation */
            #tef-reveal .tef-nav { flex: none; padding: 15px 20px 20px; display: flex; justify-content: center; align-items: center; gap: 30px; font-size: 20px; }
            #tef-reveal .tef-nav .btn-small { min-height: 64px; min-width: 110px; font-size: 26px; }
            #tef-reveal .tef-confetti { position: fixed; top: -20px; width: 8px; height: 14px; pointer-events: none; animation: tef-fall 2.5s linear forwards; }
            @keyframes tef-in { from { opacity: 0; transform: translateY(20px); } }
            @keyframes tef-pop { from { opacity: 0; transform: scale(0.8); } }
            @keyframes tef-grow { from { transform: scaleX(0); } }
            @keyframes tef-fall { to { transform: translateY(110vh) rotate(720deg); } }
            @media (prefers-reduced-motion: reduce) { #tef-reveal * { animation: none !important; } }
        </style>

        <article class="panel panel-big text-center">
            <div class="panel-title flex-container" style="background-image: url('<?= htmlspecialchars($this->cover) ?>');">
                <div style="width: 100%;">
                    <h2><?= htmlspecialchars($this->title) ?></h2>
                    <p class="text-small-12 m-0">by <?= htmlspecialchars($this->author) ?><br>
                    <?= htmlspecialchars($this->date) ?></p>
                </div>
                <div style="width: 100px;font-size:60px;" class="hide-phone">
                <?= $this->emoji ?>
                </div>
            </div>

            <div class="article-content article-prose">
                <p class="text-left"><?= htmlspecialchars($this->description) ?></p>

                <h3 class="color-main">Christmas giveaways on Discord</h3>
                <p class="text-left">Heads up! We are celebrating our <strong>4th birthday</strong> with <strong>two giveaways</strong> on our Discord server. This time we have partnered up with <strong>Attaky</strong>, who are providing a custom TEF receiver for each of them.</p>

                <a href="https://attaky.com" target="_blank"><img src="https://attaky.com/images/logo-horizontal-v1.png" width="260" style="max-width: 80%;" alt="Attaky"></a>

                <ul class="text-left">
                    <li><strong>Gift a TEF</strong> - tag a community member you'd like to win a custom TEF and tell us why. Enter in <strong>#gift-a-tef-2026</strong>.</li>
                    <li><strong>Create your TEF</strong> - pick your preferred Attaky receiver type and color combo, and share it with us. Enter in <strong>#create-your-tef-2026</strong>.</li>
                </ul>
                <p class="text-left">One entry per user per giveaway. We will also be giving away supporter tags and some Discord perks, and the results will be announced between Christmas and New Year's.</p>
                <p><a href="https://discord.gg/ZAVNdS74mC" target="_blank" class="color-main">Join the giveaways on our Discord 👈</a></p>

                <h3 class="color-main">TEF668x firmware v3.0.0</h3>
                <p class="text-left"><strong>PE5PVB's TEF668x firmware</strong> is moving to <strong>version 3.0.0</strong>, and it's a big one. It brings new features, a long list of bug fixes and much lower memory use with Wi-Fi on.</p>

                <h4 class="color-main">What's new around the radio</h4>
                <ul class="text-left">
                    <li><strong>EiBi shortwave schedule</strong> - shows which station is on the air on the tuned LW, MW or SW frequency.</li>
                    <li><strong>Touch screen</strong> - direct frequency entry and a new bandwidth selector with a preview.</li>
                    <li><strong>Theme editor</strong> - three themes of your own, plus the new Aurora, Ember and Glacier themes.</li>
                    <li><strong>Audio feedback</strong> - use the radio without looking at the screen, with morse as an option.</li>
                    <li><strong>Wi-Fi</strong> - a new setup page, with an optional static IP address.</li>
                    <li><strong>More hardware</strong> - support for Attaky (ESP32-S3) radios and a ready-made build for the DEEPELEC DP-66X.</li>
                    <li><strong>Languages</strong> - Swedish and Irish were added, making it 23 in total.</li>
                    <li><strong>Games</strong> - yes, really. Snake, TEFris and a few more are waiting in the main menu.</li>
                </ul>

                <h4 class="color-main">Before you update</h4>
                <p class="text-left">Use the <strong>complete flash package</strong> (bootloader, partitions and firmware), not only the firmware file, because the memory layout of the radio has changed.
                    The logbook, stored RDS logos and the EiBi schedule will start empty after the update, so <strong>back up your logbook first</strong> if you want to keep it.</p>
                <p>Releases are published on <a href="https://github.com/PE5PVB/TEF6686_ESP32/releases/" target="_blank" class="color-main">GitHub</a>.</p>

                <h4 class="color-main">And the best part?</h4>
                <p class="text-left">We left out what the update does with the TEF668x chip itself. No spoilers here, you have to unwrap that yourself.</p>

                <button type="button" id="tef-open" class="btn-small m-auto">
                    <i class="fa-solid fa-gift"></i> Unwrap the surprise
                </button>

                <h3 class="color-main">Project updates</h3>

                <h4 class="color-main">FM-DX Server list (servers.fmdx.org)</h4>
                <p class="text-left">After the bigger redesign of the side panel last time, we have made some small design changes on <a href="https://servers.fmdx.org" target="_blank" class="color-main">servers.fmdx.org</a>. Nothing you'd have to get used to again, just a bit more polish.</p>

                <h4 class="color-main">MagicDAB</h4>
                <p class="text-left">FM is not the only thing our community works on. <strong>MagicDAB</strong> is a separate project by our community member <strong>techkrzysiek</strong> - an open source DAB/DAB+ receiver with a web interface.
                    One receiver serves many listeners, and everyone can pick their own station right in the browser.</p>
                <p class="text-left">It's made with DXing in mind, with band and DX scans, a spectrum view and a map of the transmitters you receive. It runs on Windows, Linux, macOS, Android and Docker, and works with an RTL-SDR, among other receivers.</p>

                <a href="https://magicdab.org/" target="_blank"><img src="/img/articles/tef668x/magicdab.jpg" width="80%" alt="MagicDAB website with the receiver interface shown on a phone"></a>
                <p class="text-small">MagicDAB - your DAB+ radio, in every browser.</p>

                <p>Try it out here: <a href="https://magicdab.org/" class="color-main" target="_blank">magicdab.org</a></p>

                <h4 class="color-main">A security-heavy quarter</h4>
                <p class="text-left">A big part of this quarter went into <strong>security</strong>. It's not the most exciting thing to show off, but many people rely on the services we provide, and we want to keep them safe and reliable.</p>

                <h3 class="color-main">What's coming in the future?</h3>
                <p class="text-left">We are not done with security, and we will continue working on it in the future. As for the surprise above, it won't stay on portable receivers only, but more on that once you unwrap it.</p>

                <p>Thank you for being with us this year. We wish you a Merry Christmas and a lot of great DX in the new year!</p>
                <br>
                <img src="/img/logo.png" width="100" alt="FMDX.org Logo">
                <p>If you have any feedback (positive or negative), please let us know through our Discord server or via e-mail to founders!</p>
                <br><hr>
                <?php $author = 'Marek Farkaš (Noobish)'; $donate = 'noobish'; include($_SERVER["DOCUMENT_ROOT"]."/includes/author.php"); ?>
            </div>
        </article>

        <dialog id="tef-reveal" aria-label="TEF668x upgrade presentation">
            <form method="dialog"><button class="btn-small tef-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></form>

            <div class="tef-stage">
            <section class="tef-slide">
                <p class="color-main text-bold">TEF668x</p>
                <h1 class="tef-hero">Ready?</h1>
                <p class="text-medium">We've been busy. Your TEF is about to learn some new tricks.</p>
                <p>Made possible by <?= $this->credits ?></p>
                <p class="color-gray"><?= $total ?> surprises · use the arrows or ← → keys</p>
            </section>

            <?php foreach ($this->groups as $group => $features): foreach ($features as $f): $n++; ?>
                <section class="tef-slide">
                    <p class="color-main text-bold"><span class="tef-teaser">Feature <?= $n ?> / <?= $total ?></span><span class="tef-real"><?= $group ?> · <?= $n ?> / <?= $total ?></span></p>
                    <h2><span class="tef-teaser"><?= $f['teaser'] ?></span><span class="tef-real"><?= $f['title'] ?></span></h2>
                    <?php if ($f['author'] !== 'TODO'): ?>
                        <p class="color-gray m-0">by <span class="color-white text-bold"><?= $f['author'] ?></span></p>
                    <?php endif; ?>
                    <div class="tef-ba">
                        <?php if ($f['before'] !== null && $f['before'] !== 'TODO'): ?>
                            <div class="panel">
                                <div class="tef-label">Before</div>
                                <div><?= $f['before'] ?></div>
                            </div>
                        <?php endif; ?>
                        <div class="panel tef-after">
                            <div class="tef-label color-main"><?= $f['before'] === null ? 'Brand new' : 'After' ?></div>
                            <button type="button" class="btn-small tef-reveal-btn"><i class="fa-solid fa-wand-magic-sparkles"></i> Reveal</button>
                            <div class="tef-after-text"><?= $f['after'] ?></div>
                        </div>
                    </div>

                    <?php if (!empty($f['image'])): ?>
                        <img class="tef-shot" src="/img/articles/tef668x/<?= $f['image'] ?>" alt="<?= strip_tags($f['title']) ?> on the receiver screen" loading="lazy">
                    <?php endif; ?>

                    <?php if ($r = $f['range'] ?? null):
                        $pos = fn($v) => 100 * ($r['log'] ? log($v / $r['min']) / log($r['max'] / $r['min']) : ($v - $r['min']) / ($r['max'] - $r['min'])); ?>
                        <div class="tef-range">
                            <?php foreach ($r['rows'] as [$label, $from, $to, $class]): ?>
                                <div class="tef-row <?= $class ?>">
                                    <span><?= $label ?></span>
                                    <div class="tef-track">
                                        <div class="tef-bar" style="left:<?= $pos($from) ?>%;width:<?= $pos($to) - $pos($from) ?>%"><?= $fmt($from) ?> – <?= $fmt($to) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="tef-ticks">
                                <?php foreach ($r['ticks'] as $t): ?><span style="left:<?= $pos($t) ?>%"><?= $fmt($t) ?></span><?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; endforeach; ?>

            <section class="tef-slide">
                <h1 class="tef-hero">🎉 That's all of it.</h1>
                <p class="text-medium">All of this with a firmware update. <span class="color-main">No hardware changes needed.</span></p>
                <p class="text-medium">And it doesn't stop here: these new functions will come to <span class="color-main">Headless TEF</span> devices and <span class="color-main">FM-DX Webserver</span> afterwards.</p>
                <p>A huge thank you to <?= $this->credits ?> for making these changes happen.</p>
                <div class="tef-groups">
                    <?php foreach ($this->groups as $group => $features): ?>
                        <div class="panel">
                            <h3 class="color-main"><?= $group ?></h3>
                            <ul>
                                <?php foreach ($features as $f): ?>
                                    <li><span><?= str_replace('<br>', ' ', $f['after']) ?></span><?php if ($f['author'] !== 'TODO'): ?><span class="color-gray"><?= $f['author'] ?></span><?php endif; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            </div>

            <div class="tef-nav">
                <button type="button" class="btn-small" data-go="-1" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <span class="tef-count"></span>
                <button type="button" class="btn-small" data-go="1" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </dialog>

        <script>
            (() => {
                const dlg = document.getElementById('tef-reveal'), slides = dlg.querySelectorAll('.tef-slide'), count = dlg.querySelector('.tef-count'), stage = dlg.querySelector('.tef-stage');
                const colors = ['#4db691', '#ffffff', '#ffd166', '#ef476f', '#118ab2'];
                let cur = 0;

                const confetti = amount => {
                    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    for (let i = 0; i < amount; i++) {
                        const c = document.createElement('span');
                        c.className = 'tef-confetti';
                        c.style.cssText = `left:${Math.random() * 100}vw;background:${colors[i % colors.length]};animation-delay:${Math.random() * 0.6}s`;
                        c.onanimationend = () => c.remove();
                        dlg.append(c);
                    }
                };

                const go = i => {
                    i = Math.max(0, Math.min(slides.length - 1, i));
                    if (i === cur && dlg.querySelector('.tef-slide.active')) return; // already there: no repeat confetti
                    cur = i;
                    slides.forEach((s, n) => s.classList.toggle('active', n === cur));
                    stage.scrollTop = 0;
                    count.textContent = `${cur + 1} / ${slides.length}`;
                    if (cur === slides.length - 1) confetti(150);
                };

                document.getElementById('tef-open').onclick = () => { dlg.showModal(); go(0); };

                dlg.addEventListener('click', e => {
                    const b = e.target.closest('[data-go], .tef-reveal-btn');
                    if (!b) return;
                    if (b.dataset.go) return go(cur + +b.dataset.go);
                    b.closest('.tef-slide').classList.add('revealed');
                    confetti(60);
                });

                document.addEventListener('keydown', e => {
                    if (!dlg.open) return;
                    if (e.key === 'ArrowRight') go(cur + 1);
                    if (e.key === 'ArrowLeft') go(cur - 1);
                });
            })();
        </script>
        <?php
    }
};
