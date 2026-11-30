<?php
require_once __DIR__ . '/../includes/functions.php';
$visitor = current_visitor();
if (!$visitor) redirect('register.php');
$pageTitle = 'Upload complete · Visitor Moments';
$count = max(0, (int)($_GET['count'] ?? 0));
require_once __DIR__ . '/../includes/header.php';
?>
<div class="success-wrap"><div class="success-icon">✓</div><span class="eyebrow">ALL SET</span><h1>Your memories are in, <?= h($visitor['full_name']) ?>!</h1><p><?= $count ?> new photo(s) have joined the shared slideshow queue.</p><div class="success-actions"><a class="btn btn-primary" href="upload.php">Upload more photos</a><a class="btn btn-light" href="../slideshow/display.php" target="_blank">View slideshow ↗</a></div><a class="text-link" href="../index.php">Back to home</a></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>