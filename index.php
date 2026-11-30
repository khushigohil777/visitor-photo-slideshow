<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Visitor Moments';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">A little place for big memories</span>
    <h1>Every visit deserves<br><span>a memory.</span></h1>
    <p>Share your favourite photos and let them become part of the memories playing on our big screen.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="visitor/register.php">Share your photos <span>→</span></a>
      <a class="btn btn-light" href="slideshow/display.php" target="_blank">View live slideshow ↗</a>
    </div>
    <div class="hero-note"><span class="status-dot"></span> New memories appear on the screen automatically</div>
  </div>
  <div class="hero-art">
    <div class="photo-stack">
      <div class="photo-card photo-back"><div class="photo-placeholder landscape">✦</div><small>little moments</small></div>
      <div class="photo-card photo-front"><div class="photo-placeholder portrait">☀</div><div class="photo-caption"><b>Good times, together.</b><small>Visitor Moments</small></div></div>
      <div class="floating-tag">♡ memories live here</div>
    </div>
  </div>
</section>
<section class="steps-section">
  <div class="section-heading"><span class="eyebrow">HOW IT WORKS</span><h2>Three steps. One shared story.</h2><p>It is simple, quick, and made for everyone.</p></div>
  <div class="steps-grid">
    <article class="step-card"><span class="step-number">01</span><div class="step-icon">☺</div><h3>Tell us your name</h3><p>Enter your name and email. If you have visited before, we will recognise you.</p></article>
    <article class="step-card"><span class="step-number">02</span><div class="step-icon">▧</div><h3>Choose your photos</h3><p>Select your favourite pictures, preview them, and give your consent to share.</p></article>
    <article class="step-card"><span class="step-number">03</span><div class="step-icon">▣</div><h3>See them on screen</h3><p>Your approved photos join the slideshow and appear on the shared display.</p></article>
  </div>
</section>
<section class="cta-band"><div><span class="eyebrow">YOUR MOMENTS MATTER</span><h2>Ready to add a memory?</h2><p>Bring your visit to life, one photo at a time.</p></div><a class="btn btn-dark" href="visitor/register.php">Start sharing →</a></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>