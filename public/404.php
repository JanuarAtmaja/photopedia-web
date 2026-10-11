<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0F1B3D">
  <title>404 — Halaman tidak ditemukan | Photopedia</title>
  <meta name="robots" content="noindex">
  <link rel="stylesheet" href="/assets/css/style.css?v=55">
</head>
<body class="not-found-body">
  <div class="ticker-wrap" aria-hidden="true">
    <div class="ticker-track">
      <span class="ticker-item">Photopedia</span>
      <span class="ticker-item">Photobooth Digital</span>
      <span class="ticker-item">Frame Keren</span>
      <span class="ticker-item">Photopedia</span>
      <span class="ticker-item">Photobooth Digital</span>
      <span class="ticker-item">Frame Keren</span>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="logo" aria-label="Photopedia Beranda">
        <img src="/assets/images/Logo.png?v=a762fb34" alt="Photopedia" width="120" height="32">
      </a>
      <a href="/" class="btn btn-ghost">Ke Beranda</a>
    </div>
  </header>

  <main class="not-found-page">
    <div class="container not-found-content">
      <div class="not-found-art" aria-hidden="true">
        <span>4</span><span class="not-found-camera">📸</span><span>4</span>
      </div>
      <p class="hero-badge">MOMEN INI TIDAK TERTANGKAP</p>
      <h1>Halaman ini tersesat.</h1>
      <p class="not-found-copy">Sepertinya halaman yang kamu cari sudah pindah atau tidak pernah ada.</p>
      <a href="/" class="btn btn-primary btn-lg">Kembali ke Photopedia <span aria-hidden="true">→</span></a>
    </div>
  </main>

  <footer class="site-footer">
    <p>Dibuat oleh <strong>Photopedia</strong> &copy; <?= date('Y') ?> · Photobooth digital untuk Gen-Z Indonesia</p>
  </footer>
</body>
</html>
