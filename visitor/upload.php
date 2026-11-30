<?php
require_once __DIR__ . '/../includes/functions.php';
$visitor = current_visitor();
if (!$visitor) redirect('register.php');
$pageTitle = 'Upload photos · Visitor Moments';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (empty($_POST['consent'])) {
        $errors[] = 'Consent is required before photos can be displayed publicly.';
    }

    $files = $_FILES['photos'] ?? null;
    if (!$files || !isset($files['name']) || !is_array($files['name']) || count(array_filter($files['name'])) === 0) {
        $errors[] = 'Choose at least one photo.';
    } elseif (count(array_filter($files['name'])) > 10) {
        $errors[] = 'You can upload a maximum of 10 photos per upload.';
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $uploadDir = __DIR__ . '/../uploads/photos/';
    $saved = [];

    if (!$errors) {
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            $errors[] = 'The photo storage folder could not be created.';
        }
    }

    if (!$errors) {
        foreach ($files['name'] as $i => $originalName) {
            if ($originalName === '') continue;

            $errorCode = $files['error'][$i] ?? UPLOAD_ERR_NO_FILE;
            if ($errorCode !== UPLOAD_ERR_OK) {
                $messages = [
                    UPLOAD_ERR_INI_SIZE => 'A photo exceeds the server upload limit.',
                    UPLOAD_ERR_FORM_SIZE => 'A photo exceeds the form upload limit.',
                    UPLOAD_ERR_PARTIAL => 'A photo was only partially uploaded.',
                    UPLOAD_ERR_NO_FILE => 'A selected photo was not received.',
                    UPLOAD_ERR_NO_TMP_DIR => 'The server temporary folder is missing.',
                    UPLOAD_ERR_CANT_WRITE => 'The server could not write an uploaded photo.',
                    UPLOAD_ERR_EXTENSION => 'A server extension stopped an upload.'
                ];
                $errors[] = $messages[$errorCode] ?? 'An upload error occurred.';
                break;
            }

            if (($files['size'][$i] ?? 0) > 5 * 1024 * 1024) {
                $errors[] = basename($originalName) . ' is larger than the 5 MB limit.';
                break;
            }

            $tmp = $files['tmp_name'][$i] ?? '';
            if (!is_uploaded_file($tmp)) {
                $errors[] = 'The uploaded file could not be verified.';
                break;
            }

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            $imageInfo = @getimagesize($tmp);
            if (!isset($allowed[$mime]) || !$imageInfo) {
                $errors[] = basename($originalName) . ' is not a valid JPG, PNG, or WEBP image.';
                break;
            }

            // Avoid unexpectedly huge pixel dimensions.
            if (($imageInfo[0] * $imageInfo[1]) > 40000000) {
                $errors[] = basename($originalName) . ' has too many pixels (maximum 40 megapixels).';
                break;
            }

            $filename = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($tmp, $uploadDir . $filename)) {
                $errors[] = 'The server could not save an uploaded photo.';
                break;
            }
            $saved[] = [
                'filename' => $filename,
                'original' => mb_substr(basename($originalName), 0, 255)
            ];
        }
    }

    if (!$errors && $saved) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO photos (visitor_id, filename, original_name, consent_status, display_status)
                 VALUES (?, ?, ?, 1, 'approved')"
            );
            foreach ($saved as $photo) {
                $stmt->execute([$visitor['id'], $photo['filename'], $photo['original']]);
            }
            $pdo->commit();

            set_flash('success', count($saved) . ' photo(s) uploaded. They will join the live slideshow within a few seconds.');
            redirect('success.php?count=' . count($saved));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'The photos could not be recorded in the database. Please try again.';
        }
    }

    if ($errors) {
        foreach ($saved as $photo) {
            @unlink($uploadDir . $photo['filename']);
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="narrow-page">
 <div class="page-intro"><span class="eyebrow">YOUR MOMENTS</span><h1>Share a few favourites, <?= h($visitor['full_name']) ?>.</h1><p>Choose up to 10 photos. Each image can be up to 5 MB.</p></div>
 <section class="upload-card">
  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" id="uploadForm">
   <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
   <label class="drop-zone" id="dropZone"><input type="file" id="photoInput" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden><span class="upload-icon">↑</span><strong>Drop your photos here</strong><span>or <u>browse files</u></span><small>JPG, PNG or WEBP · Up to 5 MB each · Maximum 10 photos</small></label>
   <div id="selectionMessage" class="selection-message" aria-live="polite">No photos selected yet.</div>
   <div id="previewGrid" class="preview-grid"></div>
   <label class="consent-row"><input type="checkbox" name="consent" value="1" required><span>I understand these photos may be displayed publicly on a shared screen. I confirm that I have permission from the people shown to share them, and I agree to this display.</span></label>
   <button class="btn btn-primary btn-full" type="submit">Upload my photos →</button>
  </form>
  <p class="privacy-note">Only photos with your consent are added to the public slideshow. You can review and remove your own uploaded photos from <a href="my_photos.php">My photos</a>.</p>
 </section>
 <p class="center muted">Not you? <a href="../logout.php">Switch visitor</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>