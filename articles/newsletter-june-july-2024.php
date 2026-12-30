<?php
require_once __DIR__ . '/../includes/article-base.php';

$article = new class extends Article {
    public $title = 'Newsletter - June/July 2024';
    public $author = 'Noobish';
    public $date = '8th July 2024';
    public $emoji = '✨';
    public $description = 'Hot summer for European DXers, cold winter for the DXers down under. Lots of sporadic E, and of course, news from the FMDX team.';
    public $cover = 'https://i.imgur.com/TZf635l.png';

    public function body() {
        ?>
                        <p>Hot summer for European DXers, cold winter for the DXers down under. Lots of sporadic E, and of course, news from the FMDX team.</p>

                        <p>This newsletter may be longer than usual, which is why I’m combining two months into one. All of us are also traveling during the summer, which has slowed down the development of things, but we’re still offering community support for our projects.</p>
                        
                        <p>Nevertheless, we have progressed through some huge milestones:
                        <ul>
                            <li><strong>1000</strong> – That’s the milestone we have crossed on our Discord server. How great!</li>
                            <li><strong>100</strong> – The number of public webservers online at the same time. Incredible stuff!</li>
                        </ul>

                        <p>We’re grateful for every single user, webserver maintainer, tester, plugin developer, and team member!</p>
                        <h3>HAM RADIO Friedrichshafen</h3>
                        <p>The <strong>FMLIST.org admins</strong> (Günter and Oliver) met one of our founders, <strong>Sjef Verhoeven</strong>, who created the TEF ESP32 firmware. You can also see the <strong>FM-DX Webserver</strong> being presented for users to tune and test, along with some neat plugins made by <a href="https://github.com/highpoint2000/" target="_blank">HIGHPOINT</a>. Big thanks to FMLIST for the collaboration on HAM RADIO!</p> 
                        
                        <?php $this->gallery([
                            '/img/articles/HamRadio2024-4.jpg' => 'Sjef is on the left, with Günter and Oliver on the right. They’re having fun – and that’s what DXing is all about!',
                        ]); ?>

                        <p>These amazing pictures were taken by <a href="https://ratzer.at/" target="_blank">Christoph Ratzer</a>. Check the full album <a href="https://ratzer.at/galerien/ham-radio-2024" target="_blank" class="color-main">here</a>. Pictures uploaded with their permission. Thank you!</p>

                        <h3>Project news</h3>
                        <h4>OpenRadio collaborative projects</h4>
                        <p>The Headless TEF receiver is alive! We are currently in the testing phase, making adjustments to the hardware and software so it works as it’s supposed to.<br>From the first tests, it’s truly incredible what this device can do. Almost 100dB of dynamic range and 60dB isolation on the antenna switch. It will still take some time before the hardware schematics are released to the public, but we’re getting closer every day.</p>
                        <h4>Sjef's projects</h4>
                        <p>The TEF6686 ESP32 Firmware received a big update to v2.11, which brings many new functions, including full webserver support, extended XDR-GTK support, new themes, extra RDS functions, many bug fixes, and code optimization. You can download it <a href="https://github.com/PE5PVB/TEF6686_ESP32/releases" target="_blank">here</a>.</p>

                        <h3>What’s coming next?</h3>
                        <p>As mentioned above, the community as a whole is busy traveling during the summer, so development is a bit slower. However, you can expect many more updates on our projects very soon, including big content updates on the FMDX.org website itself.</p>
                        <br>
                        <img src="/img/logo.png" width="100" alt="OpenRadio Logo">
                        <p class="text-center">If you have any feedback (positive or negative), please let us know through our Discord server or via e-mail to founders! We will see you next month with more amazing news.</p>
        <?php
    }
};
