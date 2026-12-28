<?php // End of every page, from </main>. Set $showChips = true before including to show the projects + Discord section. ?>
                </main>
                <?php include __DIR__ . '/sidepanels.php'; ?>
            </div>
            <?php if (!empty($showChips)) include __DIR__ . '/chips.php'; ?>
        </div>
        <footer>
            <div class="flex-container" style="justify-content: center">     
                <div class="footer-menu">
                    <h4>About</h4>
                    <ul>
                        <?= menu_links($menu['About']) ?>
                    </ul>
                </div>

                <div class="footer-menu">
                    <h4>Projects</h4>
                    <ul>
                        <li class="text-bold color-main">Hardware</li>
                        <?= menu_links($menu['Projects']['Hardware']) ?>
                        <li>&nbsp;</li>
                        <li class="text-bold color-main">Software</li>
                        <?= menu_links($menu['Projects']['Software']) ?>
                    </ul>
                </div>

                <div class="footer-menu">
                    <h4>Community</h4>
                    <ul>
                        <?= menu_links($menu['Community']) ?>
                    </ul>

                    <h4>Miscellaneous</h4>
                    <ul>
                        <?= menu_links($menu['Miscellaneous']) ?>
                    </ul> 
                </div>

                <div class="footer-menu">
                    <h4>Credits</h4>
                    <ul>
                        <li>Background by <a href="https://unsplash.com/@lucasgallone" target="_blank" class="color-main">Lucas Gallone</a> &copy;</li>
                    </ul>
                </div>
                <div class="footer-menu">
                    <div class="tx-icon"></div>
                </div>
            </div>

            <div class="text-center">
                <img src="/img/logo.png" alt="Logo" height="32px">
                <p class="m-0">Website content is licensed under the <a href="https://creativecommons.org/licenses/by/4.0/deed.en" target="_blank">Creative Commons Attribution 4.0</a> license</p>
                <p class="m-0 text-small color-gray p-bottom-20">FMDX.org • since 2024</p>
            </div>
        </footer>
    </body>
</html>
