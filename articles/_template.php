<?php
/*
 * Article boilerplate. Copy it, remove the blocks you don't need and rename it, the file name becomes the link:
 * articles/my-article.php -> /article.php?article=my-article
 * Files that start with _ are drafts: they open with their link, but don't show up in the news.
 */
require_once __DIR__ . '/../includes/article-base.php';

$article = new class extends Article {
    public $title = 'Article title';
    public $author = 'Noobish';
    public $date = '31 Dec 2026'; // the news are sorted by this
    public $emoji = '📻';
    public $description = 'One or two sentences about the article. They show up in the news list and as the first paragraph.';
    public $cover = '/img/og-image.jpg'; // wide picture behind the title

    public function body() {
        ?>
                <p><?= htmlspecialchars($this->description) ?></p>

                <h3>Section</h3>
                <p>Text with something <strong>important</strong> and a <a href="https://fmdx.org" class="color-main" target="_blank">link</a>.</p>

                <h4>Smaller section</h4>
                <ul>
                    <li>First point</li>
                    <li>Second point</li>
                </ul>

                <h3>Pictures</h3>
                <?php $this->gallery([ // one picture is shown whole, more are placed side by side
                    '/img/og-image.jpg' => 'Caption of the first picture.',
                    '/img/bg.jpg' => 'Caption of the second picture.',
                ]); ?>

                <h3>Step by step</h3>
                <ol class="steps">
                    <li><span>Do <strong>this</strong> first.</span></li>
                    <li><span>Then do that.</span></li>
                </ol>

                <h3>Notes</h3>
                <div class="box note"><i class="fa-solid fa-circle-info"></i><p>Something good to know.</p></div>
                <div class="box note note-error"><i class="fa-solid fa-triangle-exclamation"></i><p>Something that can go wrong.</p></div>
                <details class="box"><summary>Longer info that not everyone needs</summary>
                    <p>It stays closed until someone clicks it.</p>
                </details>

                <h3>Buttons</h3>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
                    <a href="/"><button class="btn-small">Main button</button></a>
                    <a href="/"><button class="btn-small btn-second">Second button</button></a>
                </div>

                <br>
                <img src="/img/logo.png" width="100" alt="FMDX.org logo">
                <p class="text-center">If you have any feedback (positive or negative), please let us know through our Discord server or via e-mail to founders!</p>
        <?php
    }
};
