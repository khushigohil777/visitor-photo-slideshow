<?php
require_once __DIR__ . '/../includes/functions.php';
$visitor = current_visitor();
if (!$visitor) redirect('register.php');
$pageTitle = 'My photos · Visitor Moments';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $photoId = (int)($_POST['photo_id'] ?? 0);
    $stmt = $pdo->prepare("SELECT id, filename FROM photos WHERE id = ? AND visitor_id = ? AND display_status <> 'deleted'");
    $stmt->execute([$photoId, $visitor['id']]);
    $photo = $stmt->fetch();

    if ($photo) {
        $pdo->prepare("UPDATE photos SET display_status = 'deleted' WHERE id = ? AND visitor_id = ?")
            ->execute([$photoId, $visitor['id']]);
        $path = __DIR__ . '/../uploads/photos/' . $photo['filename'];
        if (is_file($path)) @unlink($path);
        set_flash('success', 'Your photo has been removed from the slideshow.');
    } else {
        set_flash('error', 'That photo was not found in your account.');
    }
    redirect('my_photos.php');
}

$stmt = $pdo->prepare("SELECT id, filename, original_name, created_at FROM photos WHERE visitor_id = ? AND display_status <> 'deleted' ORDER BY created_at DESC");
$stmt->execute([$visitor['id']]);
$photos = $stmt->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<div class="narrow-page">
 <div class="page-intro"><span class="eyebrow">YOUR COLLECTION</span><h1>My photos</h1><p>Hi <?= h($visitor['full_name']) ?>. These are the photos connected to your visitor profile.</p></div>
 <?php if (!$photos): ?>
  <div class="empty-gallery"><h2>No photos yet</h2><p>Your uploaded photos will appear here.</p><a class="btn btn-primary" href="upload.php">Upload photos →</a></div>
 <?php else: ?>
  <div class="my-photo-grid">
   <?php foreach ($photos as $photo): ?>
    <article class="my-photo-card"><img src="../uploads/photos/<?= h(rawurlencode($photo['filename'])) ?>" alt="<?= h($photo['original_name']) ?>"><div class="my-photo-meta"><span><?= h($photo['original_name']) ?></span><form method="post" onsubmit="return confirm('Remove this photo from the slideshow?')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>"><button class="remove-photo" type="submit">Remove</button></form></div></article>
   <?php endforeach; ?>
  </div>
 <?php endif; ?>
 <p class="center"><a href="upload.php">← Back to upload</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>