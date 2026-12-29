<?php
require_once dirname(__DIR__) . '/config/y2k-ui.php';
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#DCE4F2">
  <title>404 | Halaman tidak ditemukan - Photopedia</title>
  <meta name="robots" content="noindex">
  <link rel="stylesheet" href="/assets/css/style.css?v=61">
</head>
<body class="not-found-body">
  <div class="y2k-mesh-bg" aria-hidden="true"></div>
  <div class="y2k-mesh-grid" aria-hidden="true"></div>
  <?= y2k_svg_defs() ?>

  <div class="ticker-wrap" aria-hidden="true">
    <div class="ticker-track">
      <span class="ticker-item">Photopedia</span>
      <span class="ticker-item">Y2K Chrome Edition</span>
      <span class="ticker-item">404 Not Found</span>
      <span class="ticker-item">Photopedia</span>
      <span class="ticker-item">Y2K Chrome Edition</span>
      <span class="ticker-item">404 Not Found</span>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="logo" aria-label="Photopedia Beranda">
        <img src="/assets/images/Logo.png?v=a762fb34" alt="Photopedia" width="138" height="32">
      </a>
      <div class="header-actions">
        <button type="button" id="fx-motion-toggle" class="btn-fx-toggle" aria-pressed="false" aria-label="Jeda atau jalankan animasi latar">
          <span class="fx-state-label">FX: ON</span>
        </button>
        <a href="/" class="btn btn-chrome btn-sm">Ke Beranda</a>
      </div>
    </div>
  </header>

  <main class="not-found-page">
    <div class="container not-found-content">
      <div class="not-found-art" aria-hidden="true">
        <span>4</span>
        <span class="not-found-camera">
          <?= y2k_bead_strand('corner-mini') ?>
          <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        </span>
        <span>4</span>
      </div>
      <h1>Halaman ini tersesat.</h1>
      <p class="not-found-copy">Tautan yang kamu buka sudah pindah atau memang tidak tersedia.</p>
      <a href="/" class="btn btn-primary btn-lg">Kembali ke Photopedia</a>
    </div>
  </main>

  <footer class="site-footer">
    <p>Dibuat oleh <strong>Photopedia</strong> &copy; <?= date('Y') ?> &middot; Photobooth digital untuk Gen-Z Indonesia</p>
  </footer>
  <?= y2k_fx_script() ?>
</body>
</html>
