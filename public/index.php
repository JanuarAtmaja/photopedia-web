<?php
// public/index.php — Entry point Photopedia (PHP Native SPA Shell)
require_once dirname(__DIR__) . '/config/helpers.php';
require_once dirname(__DIR__) . '/config/y2k-ui.php';

function render_not_found(): void
{
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// ── Routing untuk API calls ─────────────────────────────────
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/api/send-email.php' || $uri === '/api/send-email') {
    require_once dirname(__DIR__) . '/api/send-email.php';
    exit;
}
if ($uri === '/api/frames.php' || $uri === '/api/frames') {
    require_once dirname(__DIR__) . '/api/frames.php';
    exit;
}
if ($uri === '/api/submit-frame.php' || $uri === '/api/submit-frame') {
    require_once dirname(__DIR__) . '/api/submit-frame.php';
    exit;
}
if ($uri === '/api/admin/submissions.php' || $uri === '/api/admin/submissions') {
    require_once dirname(__DIR__) . '/api/admin/submissions.php';
    exit;
}
if ($uri === '/api/admin/approve.php' || $uri === '/api/admin/approve') {
    require_once dirname(__DIR__) . '/api/admin/approve.php';
    exit;
}
if ($uri === '/api/admin/reject.php' || $uri === '/api/admin/reject') {
    require_once dirname(__DIR__) . '/api/admin/reject.php';
    exit;
}
if ($uri === '/api/admin/frames.php' || $uri === '/api/admin/frames') {
    require_once dirname(__DIR__) . '/api/admin/frames.php';
    exit;
}

// ── Routing untuk halaman publik & admin ─────────────────────
if ($uri === '/submit-frame' || $uri === '/submit-frame.php') {
    require_once __DIR__ . '/submit-frame.php';
    exit;
}
if ($uri === '/admin/login') {
    require_once __DIR__ . '/admin/login.php';
    exit;
}
if ($uri === '/admin/logout') {
    require_once __DIR__ . '/admin/logout.php';
    exit;
}
if ($uri === '/admin/review') {
    require_once __DIR__ . '/admin/review.php';
    exit;
}
if ($uri === '/admin' || $uri === '/admin/') {
    require_once __DIR__ . '/admin/index.php';
    exit;
}
if ($uri === '/robots.txt') {
    header('Content-Type: text/plain');
    readfile(__DIR__ . '/robots.txt');
    exit;
}

// Handle static assets routing in Vercel environment
$isAsset = strpos($uri, '/assets/') === 0;
$isRootAsset = in_array($uri, [
    '/favicon.ico',
    '/favicon-16x16.png',
    '/favicon-32x32.png',
    '/apple-touch-icon.png',
    '/android-chrome-192x192.png',
    '/android-chrome-512x512.png',
    '/site.webmanifest'
]);

if ($isAsset || $isRootAsset) {
    $filePath = dirname(__DIR__) . $uri;
    if (file_exists($filePath) && is_file($filePath)) {
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'webmanifest' => 'application/manifest+json'
        ];

        $mimeType = $mimeTypes[$ext] ?? mime_content_type($filePath);

        header("Content-Type: $mimeType");
        header("Cache-Control: public, max-age=31536000");
        readfile($filePath);
        exit;
    } else {
        render_not_found();
    }
}

if ($uri !== '/' && $uri !== '/index.php') {
    render_not_found();
}

$jsConfig = json_encode([
    'appEnv' => env('APP_ENV', 'production'),
], JSON_HEX_TAG | JSON_HEX_QUOT);

?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- SEO -->
  <title>Photopedia | Photobooth Digital Y2K</title>
  <meta name="description" content="Photobooth digital gratis langsung dari browser. Pilih bingkai komunitas, pasang filter dan stiker, cetak 4R atau kirim via email.">
  <meta name="keywords" content="photobooth, digital, y2k, foto, filter, frame, bingkai, selfie">
  <meta name="theme-color" content="#DCE4F2">

  <!-- Open Graph -->
  <meta property="og:title" content="Photopedia | Photobooth Digital Y2K">
  <meta property="og:description" content="Photobooth digital gratis dengan bingkai komunitas, filter kamera, dan cetak 4R.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= htmlspecialchars(env('APP_URL', '')) ?>/assets/frames/frame-film-strip.png">

  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=de02adf9">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=01ecc162">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=76028c4b">
  <link rel="shortcut icon" href="/favicon.ico?v=eca0c5b8">
  <link rel="manifest" href="/site.webmanifest?v=20261004">

  <!-- App Styles -->
  <link rel="stylesheet" href="/assets/css/style.css?v=61">

  <script>
    window.PHOTOPEDIA_CONFIG = <?= $jsConfig ?>;
  </script>
</head>
<body>
<a href="#app-main" class="skip-link">Lewati ke konten utama</a>
<div class="y2k-mesh-bg" aria-hidden="true"></div>
<div class="y2k-mesh-grid" aria-hidden="true"></div>
<?= y2k_svg_defs() ?>

<!-- ═══════════════════════════════════════════════════════════
     TICKER
  ══════════════════════════════════════════════════════════ -->
<div class="ticker-wrap" aria-hidden="true">
  <div class="ticker-track">
    <?php
    $tickerItems = [
        'Photopedia Booth', 'Y2K Chrome Edition', 'Frame Komunitas',
        'Filter Kamera Live', 'Cetak 4R & Strip', 'Share QR Link',
        'Gratis di Browser',
        'Photopedia Booth', 'Y2K Chrome Edition', 'Frame Komunitas',
        'Filter Kamera Live', 'Cetak 4R & Strip', 'Share QR Link',
        'Gratis di Browser',
    ];
    foreach ($tickerItems as $item) {
        echo '<span class="ticker-item">' . htmlspecialchars($item) . '</span>';
    }
    ?>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     HEADER
  ══════════════════════════════════════════════════════════ -->
<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="logo" aria-label="Photopedia Beranda">
      <img src="/assets/images/Logo.png?v=a762fb34" alt="Photopedia" width="138" height="32">
    </a>

    <nav aria-label="Langkah proses">
      <ol class="progress-steps">
        <li class="step active" data-step="0">
          <span class="step-num" aria-hidden="true">1</span>
          <span class="step-label">Mulai</span>
        </li>
        <li class="step" data-step="1">
          <span class="step-num" aria-hidden="true">2</span>
          <span class="step-label">Frame</span>
        </li>
        <li class="step" data-step="2">
          <span class="step-num" aria-hidden="true">3</span>
          <span class="step-label">Foto</span>
        </li>
        <li class="step" data-step="3">
          <span class="step-num" aria-hidden="true">4</span>
          <span class="step-label">Edit</span>
        </li>
        <li class="step" data-step="4">
          <span class="step-num" aria-hidden="true">5</span>
          <span class="step-label">Ekspor</span>
        </li>
      </ol>
    </nav>

    <div class="header-actions">
      <button type="button" id="fx-motion-toggle" class="btn-fx-toggle" aria-pressed="false" aria-label="Jeda atau jalankan animasi latar">
        <span class="fx-state-label">FX: ON</span>
      </button>
      <a href="/submit-frame" class="btn btn-chrome btn-sm">
        Kirim Frame
      </a>
    </div>
  </div>
</header>

<main id="app-main">

  <!-- ═══════════════════════════════════════════════
       PAGE 1: LANDING
    ════════════════════════════════════════════════ -->
  <section id="page-landing" class="page-section active" aria-label="Halaman utama">
    <div class="container">
      <div class="landing-hero-stage">
        <h1 class="hero-title">
          Abadikan Momen<br>
          <span class="hero-chrome-word">Photobooth Y2K</span>
        </h1>

        <p class="hero-sub">
          Ambil foto beruntun dari browser dengan bingkai pilihan komunitas, atur filter dan stiker, lalu simpan sebagai JPG, QR link, atau cetak 4R.
        </p>

        <div class="hero-cta">
          <button type="button" id="start-btn" class="btn btn-primary btn-lg">
            Mulai Sesi Foto
          </button>
          <a href="#cara-pakai" class="btn btn-chrome btn-lg">Cara Pakai</a>
        </div>

        <div class="feature-pills" role="list" aria-label="Fitur utama">
          <div class="pill" role="listitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>
            Filter Kamera Live
          </div>
          <div class="pill" role="listitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="3" y1="12" x2="21" y2="12"/></svg>
            Bingkai Strip &amp; 4R
          </div>
          <div class="pill" role="listitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            Stiker &amp; Teks Kanvas
          </div>
          <div class="pill" role="listitem">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="4" y="4" width="6" height="6"/><rect x="14" y="4" width="6" height="6"/><rect x="4" y="14" width="6" height="6"/><path d="M14 14h6v6h-6z"/></svg>
            QR Share &amp; Email
          </div>
        </div>

        <!-- Hero Chrome Viewfinder + Animated Beaded Charm Straps -->
        <div class="hero-mockup">
          <?= y2k_bead_strand('hero-left') ?>
          <?= y2k_bead_strand('hero-right') ?>

          <div class="mockup-inner">
            <div class="mockup-chrome-hud" aria-hidden="true">
              <span class="hud-rec">● LIVE BOOTH</span>
              <span>CHROME-CAM 4:3</span>
              <span>GRATIS • TANPA INSTALL</span>
            </div>
            <div class="mockup-screen" aria-hidden="true">
              <svg style="position:absolute;inset:0;width:100%;height:100%;" viewBox="0 0 720 405" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                <defs>
                  <radialGradient id="hero-mesh-1" cx="22%" cy="22%" r="60%">
                    <stop offset="0%" stop-color="#CCFF00" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#CCFF00" stop-opacity="0"/>
                  </radialGradient>
                  <radialGradient id="hero-mesh-2" cx="80%" cy="28%" r="55%">
                    <stop offset="0%" stop-color="#FF2D78" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#FF2D78" stop-opacity="0"/>
                  </radialGradient>
                  <radialGradient id="hero-mesh-3" cx="55%" cy="85%" r="65%">
                    <stop offset="0%" stop-color="#2E5BFF" stop-opacity="0.88"/>
                    <stop offset="100%" stop-color="#2E5BFF" stop-opacity="0"/>
                  </radialGradient>
                </defs>
                <rect width="720" height="405" fill="#0B1026"/>
                <rect width="720" height="405" fill="url(#hero-mesh-1)"/>
                <rect width="720" height="405" fill="url(#hero-mesh-2)"/>
                <rect width="720" height="405" fill="url(#hero-mesh-3)"/>
                <!-- Embossed Liquid Chrome Frame Emblem -->
                <g filter="url(#y2k-liquid-chrome)">
                  <rect x="240" y="96" width="240" height="213" rx="28" fill="url(#bead-chrome-silver)" stroke="#FFFFFF" stroke-width="4"/>
                </g>
                <rect x="262" y="118" width="196" height="169" rx="18" fill="#0B1026" stroke="#FFFFFF" stroke-width="2.5"/>
                <g transform="translate(360,202)">
                  <rect x="-42" y="-26" width="84" height="54" rx="12" fill="none" stroke="#FFFFFF" stroke-width="3.5"/>
                  <circle cx="0" cy="2" r="15" fill="none" stroke="#CCFF00" stroke-width="3.5"/>
                  <circle cx="25" cy="-12" r="4" fill="#FF2D78"/>
                  <path d="M-14,-26 l6,-10 h16 l6,10" fill="none" stroke="#FFFFFF" stroke-width="3"/>
                </g>
                <!-- Corner Chrome Stars -->
                <path d="M126,64 Q133,85 154,92 Q133,99 126,120 Q119,99 98,92 Q119,85 126,64 Z" fill="url(#bead-chrome-silver)"/>
                <path d="M598,256 Q604,274 622,280 Q604,286 598,304 Q592,286 574,280 Q592,274 598,256 Z" fill="url(#bead-chrome-silver)"/>
              </svg>
              <div class="mockup-pulse"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Cara Pakai -->
      <div id="cara-pakai" class="cara-pakai-section">
        <div class="section-header-wrap">
          <div class="section-header">
            <h2 class="section-title">Cara Pakai</h2>
            <p class="section-sub">Empat tahap dari memilih bingkai hingga mencetak hasil foto.</p>
          </div>
          <div class="section-bead-corner">
            <?= y2k_bead_strand('corner-mini') ?>
          </div>
        </div>

        <?php
        $steps = [
            ['01', 'Pilih Bingkai', 'Pilih template strip single atau double dari galeri bingkai aktif.', 'frame'],
            ['02', 'Ambil atau Upload Foto', 'Pakai kamera WebRTC dengan timer dan filter live, atau unggah foto langsung.', 'camera'],
            ['03', 'Atur Kanvas & Stiker', 'Zoom, putar, koreksi warna, dan tempel stiker atau teks di kanvas.', 'edit'],
            ['04', 'Download, QR, Email, atau Cetak 4R', 'Hasil foto otomatis tersimpan dan siap dibagikan lewat tautan QR, email, atau dialog cetak kertas A4, Letter, dan 4x6 inci.', 'export'],
        ];
        ?>
        <div class="cara-pakai-grid">
          <?php foreach ($steps as [$num, $title, $desc, $kind]): ?>
          <div class="cara-step-card">
            <div class="cara-step-head">
              <span class="cara-step-num">STEP <?= $num ?></span>
              <?php if ($kind === 'frame'): ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="4" y1="12" x2="20" y2="12"/></svg>
              <?php elseif ($kind === 'camera'): ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              <?php elseif ($kind === 'edit'): ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
              <?php else: ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
              <?php endif; ?>
            </div>
            <div class="cara-step-body">
              <h3><?= $title ?></h3>
              <p><?= $desc ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PAGE 2: FRAME PICKER
    ════════════════════════════════════════════════ -->
  <section id="page-frames" class="page-section" aria-label="Pilih bingkai foto">
    <div class="container">
      <div class="section-header-wrap">
        <div class="section-header">
          <h2 class="section-title">Pilih Bingkai</h2>
          <p class="section-sub">Klik salah satu bingkai di bawah untuk memulai sesi foto.</p>
        </div>
        <div class="section-bead-corner">
          <?= y2k_bead_strand('corner-mini') ?>
        </div>
      </div>

      <div class="frames-controls">
        <div style="flex:1; min-width:200px;">
          <label for="frame-search" class="visually-hidden">Cari bingkai</label>
          <input type="text" id="frame-search" placeholder="Cari bingkai..." class="form-control">
        </div>
        <div style="min-width:160px;">
          <label for="frame-sort" class="visually-hidden">Urutkan bingkai</label>
          <select id="frame-sort" class="form-control">
            <option value="alpha">Abjad (A-Z)</option>
            <option value="newest">Terbaru</option>
          </select>
        </div>
      </div>

      <div class="frames-grid" role="list" aria-label="Daftar bingkai tersedia">
        <div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--text-muted);">
          <div style="margin-bottom:10px;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <p>Memuat bingkai…</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PAGE 3: CAMERA (Viewfinder 100% Unobstructed)
    ════════════════════════════════════════════════ -->
  <section id="page-camera" class="page-section" aria-label="Halaman kamera">
    <div class="container" style="max-width:1360px;">
      <div class="camera-layout">
        <!-- Center Viewfinder -->
        <div class="camera-center">
          <div class="video-container">
            <video id="video-stream" autoplay playsinline muted></video>
            <div id="countdown-overlay" aria-live="assertive" aria-atomic="true"></div>
            <div id="camera-flash" class="camera-flash" aria-hidden="true"></div>
            <div class="camera-permission-error" role="alert">
              <p>Kamera tidak dapat diakses. Gunakan unggah foto di sidebar kanan.</p>
            </div>

            <div class="camera-actions-overlay">
              <input type="file" id="camera-upload-input" accept="image/*" style="display:none;">
              <button type="button" id="capture-btn" class="floating-shutter" aria-label="Ambil foto">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              </button>
              <button type="button" id="switch-camera-btn" class="floating-shutter" style="display:none; width:48px; height:48px;" aria-label="Ganti Kamera" title="Ganti Kamera">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.3"/></svg>
              </button>
            </div>

            <div id="camera-dropzone" class="camera-dropzone">
              <div class="dropzone-content">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <p>Lepas foto di sini untuk mengisi slot</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Sidebar (Bead strand sits cleanly on outer sidebar edge) -->
        <div class="camera-sidebar right-sidebar">
          <?= y2k_bead_strand('sidebar-drop') ?>

          <button type="button" id="sidebar-upload-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <span style="font-size:13px;font-weight:700;">Upload / Drag &amp; Drop</span>
            <span style="font-size:11px;color:var(--text-muted);">Tarik fotomu ke kotak ini</span>
          </button>

          <div class="sidebar-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 class="sidebar-title" style="margin:0;">Antrean Foto</h3>
            <span id="photo-counter" style="font-family:var(--font-pixel);color:var(--cobalt-deep);font-size:13px;">0/3</span>
          </div>

          <div id="captured-strip" class="photo-grid-jepreto"></div>

          <div style="text-align:center;margin-top:12px;">
            <button type="button" id="retake-btn" class="text-link">Hapus Semua</button>
          </div>

          <hr style="border:0;border-top:2px solid var(--pearl-deep);margin:16px 0;">

          <div style="margin-bottom:16px;">
            <div style="font-size:12px;font-weight:700;margin-bottom:8px;">Filter Kamera</div>
            <div class="live-filters" id="live-filters-container">
              <button type="button" class="filter-item active" data-filter="none">
                <div class="filter-preview" style="background:linear-gradient(45deg, #ccc, #eee)"></div>
                <span>None</span>
              </button>
              <button type="button" class="filter-item" data-filter="sepia(0.6) contrast(1.1)">
                <div class="filter-preview" style="background:linear-gradient(45deg, #d4a373, #faedcd)"></div>
                <span>Vintage</span>
              </button>
              <button type="button" class="filter-item" data-filter="saturate(2) hue-rotate(45deg)">
                <div class="filter-preview" style="background:linear-gradient(45deg, #ff9ff3, #feca57)"></div>
                <span>Neon</span>
              </button>
              <button type="button" class="filter-item" data-filter="grayscale(1) contrast(1.2)">
                <div class="filter-preview" style="background:linear-gradient(45deg, #555, #999)"></div>
                <span>B&amp;W</span>
              </button>
            </div>
          </div>

          <div style="display:flex;flex-direction:column;gap:12px;background:var(--pearl-bg);padding:14px;border-radius:var(--radius-md);border:2px solid var(--ink);margin-bottom:18px;">
            <div class="control-group" style="display:flex;justify-content:space-between;align-items:center;">
              <span style="font-size:12px;font-weight:700;">Timer</span>
              <div class="toggle-group" id="delay-toggles" role="group" aria-label="Pengaturan timer">
                <button type="button" class="toggle-btn active" data-delay="0">Off</button>
                <button type="button" class="toggle-btn" data-delay="3">3s</button>
                <button type="button" class="toggle-btn" data-delay="5">5s</button>
              </div>
            </div>
            <div class="control-group" style="display:flex;justify-content:space-between;align-items:center;">
              <label for="mirror-toggle" style="font-size:12px;font-weight:700;">Mirror Kamera</label>
              <label class="switch" for="mirror-toggle">
                <input type="checkbox" id="mirror-toggle" checked aria-label="Aktifkan mirror kamera">
                <span class="slider"></span>
              </label>
            </div>
          </div>

          <button type="button" id="camera-next-btn" class="btn btn-primary btn-lg" style="width:100%;" disabled>
            Lanjut Edit &rarr;
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PAGE 4: EDITOR
    ════════════════════════════════════════════════ -->
  <section id="page-editor" class="page-section" aria-label="Halaman editor foto">
    <div class="container" style="max-width:1360px;">
      <div class="editor-layout">
        <!-- Preview Left -->
        <div class="editor-preview-pane">
          <div class="editor-canvas-wrap">
            <canvas id="edit-canvas" aria-label="Canvas editor foto"></canvas>
            <button type="button" id="delete-sticker-btn" style="position:absolute;top:16px;right:16px;display:none;background:var(--pink);color:#FFFFFF;border:2px solid var(--ink);border-radius:8px;padding:8px 14px;font-weight:700;font-size:13px;z-index:100;box-shadow:3px 3px 0 var(--ink);">
              Hapus Sticker
            </button>
          </div>
        </div>

        <!-- Options Right -->
        <div class="editor-options-pane">
          <?= y2k_bead_strand('sidebar-drop') ?>

          <button type="button" id="back-to-camera" class="btn btn-chrome" style="width:100%;justify-content:flex-start;">
            &larr; Kembali ke Kamera
          </button>

          <div class="options-card">
            <h3 class="card-title">Template Dipilih</h3>
            <div class="template-info-box">
              <img src="" id="selected-template-thumb" alt="Thumbnail template" loading="lazy" decoding="async" width="48" height="48">
              <div style="display:flex;flex-direction:column;justify-content:center;">
                <strong id="selected-template-name" style="font-size:14px;color:var(--ink);">Template Name</strong>
                <span id="selected-template-slots" style="font-size:12px;color:var(--text-muted);">3 posisi foto</span>
              </div>
            </div>
            <button type="button" id="change-template-btn" class="btn btn-ghost btn-sm" style="width:100%;margin-top:12px;">Ganti Template</button>
          </div>

          <div class="options-card">
            <h3 class="card-title">Filter Playground</h3>
            <p class="card-desc">Terapkan preset warna ke seluruh slot foto.</p>
            <div class="filter-playground-grid" id="post-filters-container"></div>
          </div>

          <div class="options-card" id="photo-transform-card">
            <h3 class="card-title">Atur Posisi Foto</h3>
            <p class="card-desc" style="color:var(--cobalt-deep);font-weight:600;">Klik foto di kanvas untuk memilih slot.</p>

            <div style="margin-bottom:12px;">
              <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                <label for="photo-scale" style="font-size:12px;font-weight:700;">Zoom / Skala</label>
                <span id="zoom-val" style="font-size:11px;color:var(--text-muted);">100%</span>
              </div>
              <input type="range" id="photo-scale" min="50" max="300" value="100">
            </div>

            <div>
              <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                <label for="photo-rotate" style="font-size:12px;font-weight:700;">Rotasi</label>
                <span id="rotate-val" style="font-size:11px;color:var(--text-muted);">0&deg;</span>
              </div>
              <input type="range" id="photo-rotate" min="-180" max="180" value="0">
            </div>
          </div>

          <div class="options-card" id="photo-adjust-card">
            <h3 class="card-title">Penyesuaian Warna</h3>

            <div style="margin-bottom:10px;">
              <label for="photo-brightness" style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Kecerahan</label>
              <input type="range" id="photo-brightness" min="0" max="200" value="100">
            </div>

            <div style="margin-bottom:10px;">
              <label for="photo-contrast" style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Kontras</label>
              <input type="range" id="photo-contrast" min="0" max="200" value="100">
            </div>

            <div style="margin-bottom:10px;">
              <label for="photo-saturate" style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Saturasi</label>
              <input type="range" id="photo-saturate" min="0" max="300" value="100">
            </div>

            <div style="margin-bottom:10px;">
              <label for="photo-hue" style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Rona (Hue)</label>
              <input type="range" id="photo-hue" min="-180" max="180" value="0">
            </div>

            <button type="button" id="reset-photo-btn" class="btn btn-ghost btn-sm" style="width:100%;margin-top:8px;">Reset Foto Terpilih</button>
          </div>

          <div class="options-card">
            <h3 class="card-title">Sticker &amp; Teks</h3>
            <p class="card-desc">Ketuk stiker untuk menempel langsung ke kanvas.</p>

            <div class="editor-tabs" style="margin-bottom:12px;">
              <button type="button" class="editor-tab active" data-tab="emoji" id="tab-btn-emoji">Stiker</button>
              <button type="button" class="editor-tab" data-tab="text" id="tab-btn-text">Teks</button>
            </div>

            <div id="tab-emoji" class="editor-panel-body active">
              <div class="emoji-grid" role="list"></div>
            </div>

            <div id="tab-text" class="editor-panel-body">
              <div class="text-tool">
                <label for="text-input" class="visually-hidden">Teks stiker</label>
                <input type="text" id="text-input" placeholder="Ketik teksmu di sini…" maxlength="60" style="margin-bottom:12px;">
                <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px;">
                  <label for="text-size" style="font-size:12px;font-weight:700;">Ukuran</label>
                  <input type="range" id="text-size" min="24" max="120" value="48" step="4" style="flex:1;">
                </div>
                <div style="margin-bottom:14px;">
                  <p style="font-size:12px;font-weight:700;margin-bottom:8px;">Warna Teks</p>
                  <div class="color-row" role="list"></div>
                </div>
                <button type="button" id="add-text-btn" class="btn btn-primary" style="width:100%;">
                  Tambah Teks
                </button>
              </div>
            </div>
          </div>

          <button type="button" id="editor-next-btn" class="btn btn-primary btn-lg" style="width:100%;">
            Selesai &amp; Ekspor &rarr;
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PAGE 5: EXPORT
    ════════════════════════════════════════════════ -->
  <section id="page-export" class="page-section" aria-label="Halaman ekspor foto">
    <div class="container">
      <div class="section-header-wrap">
        <div class="section-header">
          <h2 class="section-title">Foto Siap!</h2>
          <p class="section-sub">Download, cetak 4R, salin QR link, atau kirim via email.</p>
        </div>
        <div class="section-bead-corner">
          <?= y2k_bead_strand('corner-mini') ?>
        </div>
      </div>

      <div class="export-layout">
        <div>
          <div class="export-preview">
            <img id="export-preview-img" src="" alt="Hasil foto Photopedia" loading="lazy" decoding="async">
          </div>
          <div style="display:flex;gap:12px;margin-top:16px;justify-content:center;flex-wrap:wrap;">
            <button type="button" id="back-to-editor" class="btn btn-ghost">
              &larr; Edit Lagi
            </button>
            <button type="button" id="restart-btn" class="btn btn-chrome">
              Foto Baru
            </button>
          </div>
        </div>

        <div class="export-actions">
          <div class="action-card">
            <h3>Share Link</h3>
            <div class="qr-container">
              <div id="qr-canvas" aria-label="QR Code link foto"></div>
              <div style="width:100%;">
                <p style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">
                  Scan QR atau salin tautan di bawah
                </p>
                <label for="share-link-input" class="visually-hidden">Link berbagi foto</label>
                <input id="share-link-input" type="text" readonly class="form-control" style="text-align:center;" placeholder="Link akan muncul setelah upload…">
              </div>
            </div>
          </div>

          <div class="action-card">
            <h3>Kirim via Email</h3>
            <form id="email-form" class="email-form" novalidate>
              <label for="email-input" class="visually-hidden">Alamat email tujuan</label>
              <input type="email" id="email-input"
                     placeholder="nama@email.com"
                     required autocomplete="email"
                     multiple
                     aria-required="true">
              <button id="send-email-btn" type="submit" class="btn btn-primary">
                <div class="spinner" aria-hidden="true"></div>
                <span class="btn-text">Kirim Email</span>
              </button>
            </form>
          </div>

          <div class="action-card">
            <h3>Download Foto</h3>
            <a id="download-btn" href="#" download="photopedia.jpg" class="btn btn-primary" style="width:100%;">
              Download JPG
            </a>
          </div>

          <div class="action-card print-card">
            <h3>Print Foto</h3>
            <div class="print-settings">
              <label for="print-paper-size">Ukuran kertas</label>
              <select id="print-paper-size">
                <option value="a4">A4</option>
                <option value="letter">Letter</option>
                <option value="4x6">4 &times; 6 inci (10 &times; 15 cm)</option>
              </select>

              <label for="print-orientation">Orientasi</label>
              <select id="print-orientation">
                <option value="portrait">Portrait</option>
                <option value="landscape">Landscape</option>
              </select>

              <label for="print-margins">Margin</label>
              <select id="print-margins">
                <option value="10mm">Normal</option>
                <option value="0mm">Tanpa margin</option>
              </select>
            </div>
            <button id="print-photo-btn" type="button" class="btn btn-chrome print-button">
              Atur &amp; Cetak
            </button>
            <p class="print-help">Pengaturan printer lanjutan tersedia di dialog cetak sistem.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGE 6: GALLERY (tetap tersembunyi sesuai workflow) -->
  <section id="page-gallery" class="page-section" aria-label="Halaman galeri foto" style="display:none !important;"></section>

</main>

<!-- Floating Frame Next Button -->
<div id="frame-next-container" style="display:none;">
  <button type="button" id="frame-next-btn" class="btn btn-primary btn-lg" disabled aria-label="Lanjut ke halaman kamera">
    Lanjut ke Kamera &rarr;
  </button>
</div>

<!-- Lightbox Modal -->
<div id="lightbox-modal" class="lightbox-modal" role="dialog" aria-modal="true" aria-label="Preview foto" style="display:none;">
  <button type="button" class="lightbox-close" aria-label="Tutup preview">&times;</button>
  <div class="lightbox-content">
    <img id="lightbox-img" src="" alt="Preview" loading="lazy" decoding="async">
  </div>
</div>

<!-- Footer -->
<footer class="site-footer">
  <p>
    Dibuat oleh <strong>Photopedia</strong> &copy; <?= date('Y') ?>
    &middot;
    Photobooth digital untuk Gen-Z Indonesia
  </p>
</footer>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/camanjs/4.1.2/caman.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="/assets/js/camera.js?v=52"></script>
<script src="/assets/js/editor.js?v=53"></script>
<script src="/assets/js/app.js?v=58"></script>
<?= y2k_fx_script() ?>

</body>
</html>
