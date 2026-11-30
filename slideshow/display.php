<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Live Slideshow';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Visitor Moments · Live Display</title><link rel="stylesheet" href="../assets/css/slideshow.css"></head>
<body class="slideshow-body">
<div class="slideshow-top">
  <button class="back-button" id="backButton" type="button" aria-label="Go back" title="Back to website">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 18 9 12l6-6M9 12h11" /></svg>
    <span>Back</span>
  </button>
  <span class="display-brand">✳ VISITOR MOMENTS</span>
  <span class="live-label"><i></i> LIVE MEMORIES</span>
</div>
<div id="slideshow" class="slideshow-stage"><div class="empty-state"><div class="empty-symbol">✧</div><h1>Welcome to Our Memories</h1><p>Photos shared by our visitors will appear here.</p><small>Waiting for the first photo…</small></div></div>
<div class="slideshow-bottom"><span>Every visit deserves a memory.</span><span id="photoCounter">Ready for memories</span></div>
<script>
document.getElementById('backButton').addEventListener('click', () => {
  if (window.history.length > 1) window.history.back();
  else window.location.href = '../index.php';
});
window.SLIDESHOW_API = '../api/get_photos.php'; window.PHOTO_BASE = '../uploads/photos/';</script><script src="../assets/js/slideshow.js"></script>
</body></html>