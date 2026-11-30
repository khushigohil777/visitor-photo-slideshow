<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Welcome · Visitor Moments';
$errors = [];
$name = trim($_POST['full_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Please enter your name (maximum 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Please enter a valid email address.';
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name FROM visitors WHERE email = ?');
        $stmt->execute([$email]);
        $visitor = $stmt->fetch();
        if ($visitor) {
            $pdo->prepare('UPDATE visitors SET full_name = ?, last_seen_at = NOW() WHERE id = ?')->execute([$name, $visitor['id']]);
            $_SESSION['visitor_id'] = $visitor['id'];
            set_flash('success', 'Welcome back, ' . $name . '! Your earlier photos will be included.');
        } else {
            $pdo->prepare('INSERT INTO visitors (full_name, email) VALUES (?, ?)')->execute([$name, $email]);
            $_SESSION['visitor_id'] = (int)$pdo->lastInsertId();
            set_flash('success', 'Welcome, ' . $name . '! Your visitor profile is ready.');
        }
        redirect('upload.php');
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="form-layout">
 <div class="form-aside"><span class="eyebrow">WELCOME IN</span><h1>Let's make this visit memorable.</h1><p>First time here or coming back? Use your email so we can keep your memories together.</p><div class="aside-quote">“The best souvenirs are the moments we share.”</div></div>
 <section class="form-card"><span class="eyebrow">VISITOR DETAILS</span><h2>Who is visiting?</h2><p class="muted">Just two details to get started.</p>
 <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endforeach; ?>
 <form method="post" class="stack-form">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
  <label>Full name<input type="text" name="full_name" maxlength="100" placeholder="e.g. Aanya Shah" value="<?= h($name) ?>" required></label>
  <label>Email address<input type="email" name="email" maxlength="190" placeholder="you@example.com" value="<?= h($email) ?>" required><small>We use this to recognise returning visitors.</small></label>
  <button class="btn btn-primary btn-full" type="submit">Continue to photo upload →</button>
 </form><p class="form-foot">Your details are used only to organise your shared photos.</p></section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>