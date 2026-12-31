<?php
// Old direct links (/articles/x.php) redirect to the article page
if (basename(dirname(realpath($_SERVER['SCRIPT_FILENAME']))) === 'articles') {
    header('Location: /article.php?article=' . basename($_SERVER['SCRIPT_FILENAME'], '.php'), true, 301);
    exit;
}

// Every file in /articles sets $article to a class extending this one
abstract class Article {
    public $title, $author, $date, $emoji, $description, $cover;

    abstract public function body();

    // Captioned images side by side, click opens full size. $images = ['url' => 'caption HTML', ...]
    protected function gallery(array $images) {
        ?>
        <div class="flex-container article-gallery">
            <?php foreach ($images as $src => $caption): $src = htmlspecialchars($src); ?>
                <div>
                    <a href="<?= $src ?>" target="_blank"><img src="<?= $src ?>" alt="<?= htmlspecialchars(strip_tags($caption), ENT_QUOTES, 'UTF-8', false) ?>"></a>
                    <p class="text-small"><?= $caption ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }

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
            <div class="article-content">
                <div class="article-body">
                    <?php $this->body(); ?>
                </div>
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
    foreach (glob(__DIR__ . '/../articles/[!_]*.php') as $path) { // names starting with _ are drafts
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
