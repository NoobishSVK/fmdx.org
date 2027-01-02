<?php
require_once __DIR__ . '/../includes/article-base.php';

$article = new class extends Article {
    public $title = 'Easy updates for your receivers!';
    public $author = 'Noobish';
    public $date = '31 Dec 2026';
    public $emoji = '📻';
    public $description = 'We have one more surprise for you right before the end of the year. We made it easier to update your devices! Come take a look at how it works.';
    public $cover = 'https://i.postimg.cc/zBBk88XL/webflasher.jpg';

    public function body() {
        ?>
                <p><?= htmlspecialchars($this->description) ?></p>

                <h3>Web Flasher</h3>
                <p>So, how does it work exactly? In the past, you always had to go to GitHub or another source to get the firmware. With this latest addition, you can do everything right here, right now.</p>
                <p>The long search for files is over and updating your firmware is accessible like never before. It's as simple as this:</p>
                <ol class="steps">
                    <li><span>Choose your <strong>device</strong>.</span></li>
                    <li><span>Choose the <strong>firmware</strong> you'd like to use.</span></li>
                    <li><span><strong>Connect</strong> it with a USB cable, and the flasher does the rest.</span></li>
                </ol>
                <div class="box note"><i class="fa-solid fa-computer"></i><p>Use <strong>Chrome or Edge on a computer</strong>. Firefox works for ESP32 receivers too, but not for Headless TEFs. Safari and phones aren't supported.</p></div>
                <a href="/projects/web-flasher.php"><button class="btn-small m-auto">Open the Web Flasher</button></a>

                <h3>Features</h3>
                <ul>
                    <li><strong>Official releases</strong> straight from GitHub, including older versions.</li>
                    <li><strong>Backup and restore:</strong> save your current firmware with all its settings, and put it back at any time.</li>
                    <li><strong>Your own files:</strong> you can also use third-party firmware if you already have the binary file.</li>
                    <li><strong>Safety checks:</strong> firmware made for a different chip is refused before anything is written.</li>
                </ul>

                <h3>Supported devices</h3>
                <ul>
                    <li><strong>TEF6686-ESP32</strong> desktop & portable receivers (PE5PVB and FM-DX Tuner firmware)</li>
                    <li><strong>DAB-ESP32</strong> (PE5PVB firmware)</li>
                    <li><strong>Headless TEFs</strong> (FM-DX Tuner firmware)</li>
                </ul>
                <p>On Attaky receivers, FM-DX Tuner only works with your own build for now.</p>

                <h3>Before you start</h3>
                <div class="box note"><i class="fa-solid fa-floppy-disk"></i><p><strong>Make a backup first</strong>, so you can always go back. Don't share the file, it can contain your Wi-Fi password.</p></div>
                <div class="box note note-error"><i class="fa-solid fa-triangle-exclamation"></i><p>Switching a portable receiver to <strong>FM-DX Tuner</strong> deletes its settings and memory channels. Its screen and buttons won't work either, as you control it from a computer.</p></div>
                <details class="box"><summary>What if something goes wrong?</summary>
                    <p>If the cable falls out or the flashing stops halfway, your device is not broken. Just connect it again and repeat the flashing. The web flasher is currently in its beta state and may contain bugs. If the flasher doesn't work, report it to us and we will fix it as soon as possible.</p>
                </details>

                <h3>Thank you!</h3>
                <p>None of this would be possible without the people behind the firmware: <strong>PE5PVB</strong> (Sjef Verhoeven) for the TEF and DAB firmware, and <strong>Konrad Kosmatka</strong> for FM-DX Tuner.</p>

                <br>
                <img src="/img/logo.png" width="100" alt="FMDX.org logo">
                <p class="text-center">If you have any feedback (positive or negative), please let us know through our Discord server or via e-mail to founders!</p>
        <?php
    }
};
