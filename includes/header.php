<?php $base = (str_contains($_SERVER['PHP_SELF'], '/visitor/') || str_contains($_SERVER['PHP_SELF'], '/slideshow/')) ? '../' : ''; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle ?? 'Visitor Moments') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= $base ?>index.php"><span class="brand-mark">✳</span><span>visitor<span class="brand-light">moments</span></span></a>
  <nav><a href="<?= $base ?>index.php#how">How it works</a><a href="<?= $base ?>slideshow/display.php" target="_blank">Live display ↗</a><?php if (current_visitor()): ?><a href="<?= $base ?>visitor/my_photos.php">My photos</a><?php endif; ?><a class="nav-cta" href="<?= $base ?>visitor/register.php">Share photos</a></nav>
</header>
<main class="site-main">
<?php if ($flash = get_flash()): ?><div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>