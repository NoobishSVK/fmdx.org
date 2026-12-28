<?php
$slug = $_GET['article'] ?? '';

// Only safe filenames (letters, numbers, dash, underscore) that exist
if (!is_string($slug) || !preg_match('/^[a-zA-Z0-9_-]+$/D', $slug) || !is_file(__DIR__ . "/articles/$slug.php")) {
    header('Location: /');
    exit;
}

include __DIR__ . "/articles/$slug.php";

$pageTitle = $article->title;
$pageQuery = "?article=$slug";
include 'includes/header.php';
$article->render();
include 'includes/footer.php';
