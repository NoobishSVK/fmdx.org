<?php
// Old direct links (/articles/x.php) redirect to the article page
if (basename(dirname(realpath($_SERVER['SCRIPT_FILENAME']))) === 'articles') {
    header('Location: /article.php?article=' . basename($_SERVER['SCRIPT_FILENAME'], '.php'), true, 301);
    exit;
}

// Every file in /articles sets $article to a class extending this one
abstract class Article {
    public $title, $author, $date, $emoji, $description, $cover;
    public $prose = false; // true = easier-to-read body text (.article-prose)

    abstract public function body();

    private function banner() {
        ?>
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
        <?php
    }

    // Full article (article.php)
    public function render() {
        ?>
        <article class="panel panel-big text-center">
            <?php $this->banner(); ?>
            <div class="article-content<?= $this->prose ? ' article-prose' : '' ?>">
                <?php $this->body(); ?>
                <br>
                <hr>
                <?php $author = 'Marek Farkaš (Noobish)'; $donate = 'noobish'; include __DIR__ . '/author.php'; ?>
            </div>
        </article>
        <?php
    }

    // Preview in the news list
    public function card(string $slug) {
        ?>
        <article class="panel panel-big">
            <?php $this->banner(); ?>
            <div style="padding: 20px 40px;">
                <p><?= htmlspecialchars($this->description) ?></p>
            </div>

            <a href="article.php?article=<?= htmlspecialchars($slug) ?>">
                <div class="link-external-button">
                    <i class="fa-solid fa-chevron-right p-5"></i>
                </div>
            </a>
        </article>
        <?php
    }
}

// Draws previews of the newest articles (sorted by $date), skipping $offset. Returns the total article count.
function draw_latest_articles(int $limit = 5, int $offset = 0): int {
    $articles = $dates = [];
    foreach (glob(__DIR__ . '/../articles/*.php') as $path) {
        include $path;
        $slug = basename($path, '.php');
        $articles[$slug] = $article;
        $dates[$slug] = strtotime($article->date) ?: 0;
    }
    arsort($dates);
    foreach (array_slice(array_keys($dates), $offset, $limit) as $slug) {
        $articles[$slug]->card($slug);
    }
    return count($dates);
}
