<?php
// Start of every page, up to <main>. Set before including:
//   $pageTitle   - browser title (optional)
//   $pageHeading - big heading HTML (optional)
//   $pageQuery   - query string that belongs to the canonical URL (optional)
if (PHP_SAPI !== 'cli-server') ini_set('display_errors', '0'); // visitors never see PHP errors; the local dev server does

// Each page's own address, so search engines index it separately
$canonical = 'https://fmdx.org' . preg_replace('~/index\.php$~', '/', $_SERVER['SCRIPT_NAME']) . ($pageQuery ?? '');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title><?php echo isset($pageTitle) ? $pageTitle.' - FMDX.org - the Open FM DX Hub!' : 'FMDX.org - the Open FM DX Hub!'; ?></title>
        <meta name="description" content="Welcome to FMDX.org, the hub for our worldwide community of DXers dedicated to open-source projects. Join us to make DXing easy, collaborative, and open for all.">
        <meta name="keywords" content="FMDX, FM DXing, open-source, DXers, radio, projects, community, ESP32, TEF, software, hardware">
        <meta name="author" content="FMDX.org Team">
        <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
        
        <meta property="og:title" content="<?php echo isset($pageTitle) ? $pageTitle.' - FMDX.org - the Open FM DX Hub!' : 'FMDX.org - the Open FM DX Hub!'; ?>">
        <meta property="og:description" content="Join the global DXers community dedicated to open-source projects. Discover hardware and software solutions for DXing.">
        <meta property="og:image" content="https://fmdx.org/img/og-image.jpg">
        <meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
        <meta property="og:type" content="website">
        
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="FMDX.org - The Open FM DX Hub">
        <meta name="twitter:description" content="Explore the community-driven projects and solutions for FM DXing. Join us today!">
        <meta name="twitter:image" content="https://fmdx.org/img/og-image.jpg">
        
        <link rel="icon" href="/img/favicon.png" type="image/png">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <?php
        // ?v=<file mtime> busts the browser cache whenever a stylesheet changes
        foreach (['main', 'navbar', 'panels', 'buttons', 'articles', 'breadcrumbs', 'helpers'] as $css) {
            echo "    <link rel=\"stylesheet\" href=\"/css/$css.css?v=" . filemtime($_SERVER['DOCUMENT_ROOT'] . "/css/$css.css") . "\">\n";
        }
        ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    </head>
    <body>
        <?php include __DIR__ . '/navigation.php'; ?>
        <div id="wrapper">
            <div class="flex-container flex-center">
                <div class="tx-icon"></div>
                <?= $pageHeading ?? '<h1 class="m-0"><span class="color-main text-bold">FMDX.org</span></h1>' ?>

            </div>
            <div class="flex-container">
                <main>
