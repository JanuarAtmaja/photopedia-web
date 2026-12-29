<?php
// public/submit-frame.php — Halaman Submit Frame (User-Facing)
require_once dirname(__DIR__) . '/config/helpers.php';
require_once dirname(__DIR__) . '/config/y2k-ui.php';
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Kirim Frame | Photopedia</title>
  <meta name="description" content="Kirim desain frame photobooth kamu sendiri ke Photopedia. Frame yang lolos review langsung bisa dipakai semua pengguna.">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#DCE4F2">

  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=de02adf9">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=01ecc162">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=76028c4b">
  <link rel="shortcut icon" href="/favicon.ico?v=eca0c5b8">

  <link rel="stylesheet" href="/assets/css/style.css?v=61">
</head>
<body>
<a href="#submit-main" class="skip-link">Lewati ke form pengiriman</a>
<div class="y2k-mesh-bg" aria-hidden="true"></div>
<div class="y2k-mesh-grid" aria-hidden="true"></div>
<?= y2k_svg_defs() ?>

<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="logo" aria-label="Photopedia Beranda">
      <img src="/assets/images/Logo.png?v=a762fb34" alt="Photopedia" width="138" height="32">
    </a>
    <div class="header-actions">
      <button type="button" id="fx-motion-toggle" class="btn-fx-toggle" aria-pressed="false" aria-label="Jeda atau jalankan animasi latar">
        <span class="fx-state-label">FX: ON</span>
      </button>
      <a href="/" class="btn btn-chrome btn-sm">&larr; Kembali</a>
    </div>
  </div>
</header>

<main id="submit-main" class="submit-page-wrap">

  <div class="submit-hero">
    <?= y2k_bead_strand('corner-mini') ?>
    <h1>Submit Desain Frame Kamu</h1>
    <p>
      Kirim file PNG transparan bikinanmu sendiri. Frame yang lolos review akan langsung aktif di halaman pilih bingkai Photopedia.
    </p>
  </div>

  <div class="dim-notice" id="dim-notice">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:2px;" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <div style="flex:1;">
      <h2>Ukuran Frame Wajib</h2>
      <p>Frame di luar ukuran berikut akan <strong>otomatis ditolak</strong>. Pastikan dimensi sesuai sebelum upload (toleransi &plusmn;2%).</p>
      <div class="dim-table">
        <div class="dim-row">
          <div class="type">Single Strip</div>
          <div class="val"><strong>5cm &times; 15cm</strong><br><span style="font-size:12px;color:var(--text-muted)">&approx; 591 &times; 1772 px (300 DPI)</span></div>
        </div>
        <div class="dim-row">
          <div class="type">Double Strip</div>
          <div class="val"><strong>10cm &times; 15cm</strong><br><span style="font-size:12px;color:var(--text-muted)">&approx; 1181 &times; 1772 px (300 DPI)</span></div>
        </div>
      </div>
    </div>
  </div>

  <form id="submit-form" novalidate>
    <div class="form-grid">
      <div>
        <div class="submit-card">
          <h2 class="card-title">Info Pengiriman</h2>

          <div class="field">
            <label for="submitter_email">Email <span class="req">*</span></label>
            <input type="email" id="submitter_email" name="submitter_email" class="input"
                   placeholder="kamu@email.com" required autocomplete="email">
          </div>

          <div class="field">
            <label for="submitter_name">Nama / Username <span class="opt">(opsional)</span></label>
            <input type="text" id="submitter_name" name="submitter_name" class="input"
                   placeholder="Nama kamu (opsional)" maxlength="100">
          </div>

          <div class="field">
            <label for="frame_title">Judul Frame <span class="req">*</span></label>
            <input type="text" id="frame_title" name="frame_title" class="input"
                   placeholder="cth: Y2K Chrome Star" required maxlength="80">
          </div>

          <div class="field">
            <label>Tipe Strip <span class="req">*</span></label>
            <div class="strip-group">
              <label class="strip-option" for="strip-single">
                <input type="radio" name="strip_type" value="single" id="strip-single" required>
                <span class="strip-label">
                  <span class="strip-icon single" aria-hidden="true"><span></span></span>
                  <span class="s-name">Single Strip</span>
                  <span class="s-dim">5 &times; 15 cm</span>
                </span>
              </label>
              <label class="strip-option" for="strip-double">
                <input type="radio" name="strip_type" value="double" id="strip-double">
                <span class="strip-label">
                  <span class="strip-icon double" aria-hidden="true"><span></span><span></span></span>
                  <span class="s-name">Double Strip</span>
                  <span class="s-dim">10 &times; 15 cm</span>
                </span>
              </label>
            </div>
          </div>
        </div>

        <div class="guidelines">
          <h3>Panduan Desain</h3>
          <ul>
            <li>Format file: PNG dengan transparansi pada setiap area foto</li>
            <li>Ukuran file maksimal 1.5 MB</li>
            <li>Resolusi ideal 300 DPI sesuai tipe strip</li>
            <li>Area foto (slot) harus transparan agar terdeteksi sistem</li>
            <li>Desain bebas tanpa konten dewasa atau SARA</li>
            <li>Kamu akan mendapat email notifikasi hasil review</li>
          </ul>
        </div>
      </div>

      <div>
        <div class="submit-card">
          <h2 class="card-title">Upload Frame</h2>

          <div class="upload-area" id="upload-area">
            <label for="frame_image" class="visually-hidden">Pilih file PNG frame</label>
            <input type="file" id="frame_image" name="frame_image" accept="image/png" required>
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <div class="upload-title">Klik atau drag &amp; drop gambar</div>
            <div class="upload-sub">PNG transparan</div>
            <div class="upload-limit">Maks. 1.5 MB • Area slot foto wajib transparan</div>
          </div>

          <div id="ratio-warning" role="status">
            <strong>Peringatan:</strong> Aspect ratio gambar tidak sesuai dengan tipe strip yang dipilih. Pastikan dimensi sesuai (toleransi &plusmn;2%).
          </div>

          <div class="compress-status" id="compress-status" role="status"></div>

          <div id="preview-section">
            <div class="preview-wrap">
              <img id="preview-img" src="" alt="Preview frame">
              <div class="preview-guide" id="preview-guide"></div>
            </div>
            <p class="preview-label" id="preview-label">Crop guide menunjukkan proporsi strip yang dipilih</p>
          </div>
        </div>
      </div>
    </div>

    <div class="submit-wrap">
      <button type="submit" class="btn btn-primary btn-lg" id="btn-submit">
        <span class="spinner" id="spinner" aria-hidden="true"></span>
        <span id="btn-text">Kirim Frame</span>
      </button>
    </div>
  </form>

  <div id="result-box" role="status"></div>

</main>

<footer class="site-footer">
  <p>Dibuat oleh <strong>Photopedia</strong> &copy; <?= date('Y') ?> &middot; Photobooth digital untuk Gen-Z Indonesia</p>
</footer>

<script>
(function () {
  'use strict';

  const MAX_SIZE      = 1.5 * 1024 * 1024;
  const TARGET_SINGLE = { w: 591,  h: 1772 };
  const TARGET_DOUBLE = { w: 1181, h: 1772 };

  const form          = document.getElementById('submit-form');
  const emailInput    = document.getElementById('submitter_email');
  const titleInput    = document.getElementById('frame_title');
  const fileInput     = document.getElementById('frame_image');
  const uploadArea    = document.getElementById('upload-area');
  const previewSec    = document.getElementById('preview-section');
  const previewImg    = document.getElementById('preview-img');
  const previewGuide  = document.getElementById('preview-guide');
  const previewLabel  = document.getElementById('preview-label');
  const compressStatus= document.getElementById('compress-status');
  const ratioWarning  = document.getElementById('ratio-warning');
  const btnSubmit     = document.getElementById('btn-submit');
  const btnText       = document.getElementById('btn-text');
  const spinner       = document.getElementById('spinner');
  const resultBox     = document.getElementById('result-box');
  const dimNotice     = document.getElementById('dim-notice');

  let processedBlob   = null;
  let processedName   = '';

  uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('drag-over'); });
  uploadArea.addEventListener('dragleave',  () => uploadArea.classList.remove('drag-over'));
  uploadArea.addEventListener('drop', e => {
    e.preventDefault();
    uploadArea.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) handleFile(file);
  });

  fileInput.addEventListener('change', () => {
    if (fileInput.files[0]) handleFile(fileInput.files[0]);
  });

  document.querySelectorAll('input[name="strip_type"]').forEach(r => {
    r.addEventListener('change', () => {
      if (processedBlob) checkRatio();
      updateDimHighlight();
    });
  });

  function getStripType() {
    const checked = document.querySelector('input[name="strip_type"]:checked');
    return checked ? checked.value : null;
  }

  function getTarget() {
    return getStripType() === 'double' ? TARGET_DOUBLE : TARGET_SINGLE;
  }

  function updateDimHighlight() {
    const type = getStripType();
    dimNotice.querySelectorAll('.dim-row').forEach((row, i) => {
      const isActive = (i === 0 && type === 'single') || (i === 1 && type === 'double');
      row.style.borderColor = isActive ? '#2E5BFF' : '#0B1026';
      row.style.background = isActive ? '#EEF3FF' : '#FFFFFF';
    });
  }

  function handleFile(file) {
    if (file.type !== 'image/png') {
      processedBlob = null;
      showCompressStatus('error', 'Upload PNG dengan area slot foto transparan. JPG tidak menyimpan transparansi.');
      return;
    }
    if (file.size > MAX_SIZE) {
      processedBlob = null;
      showCompressStatus('error', 'File melebihi 1.5 MB. Optimalkan PNG tanpa menghilangkan transparansi.');
      return;
    }

    processedBlob = null;
    ratioWarning.style.display = 'none';
    resultBox.style.display = 'none';

    const imgEl = new Image();
    const objUrl = URL.createObjectURL(file);

    imgEl.onload = () => {
      const origW = imgEl.naturalWidth;
      const origH = imgEl.naturalHeight;
      previewImg.src = objUrl;
      previewSec.style.display = 'block';
      updatePreviewGuide();
      checkRatio(origW, origH);

      processedBlob = file;
      processedName = file.name;
      showCompressStatus('success', `PNG siap (${formatSize(file.size)}). Slot transparan akan dideteksi saat review.`);
    };

    imgEl.src = objUrl;
  }

  function updatePreviewGuide() {
    previewGuide.style.display = 'block';
    const type = getStripType() || 'single';
    previewLabel.textContent = `Preview proporsi ${type === 'single' ? 'Single Strip (5x15cm)' : 'Double Strip (10x15cm)'}`;
  }

  function checkRatio(w, h) {
    if (!w || !h) {
      if (!previewImg.naturalWidth) return;
      w = previewImg.naturalWidth;
      h = previewImg.naturalHeight;
    }
    const target   = getTarget();
    const expected = target.w / target.h;
    const actual   = w / h;
    const diff     = Math.abs(actual - expected) / expected;
    ratioWarning.style.display = diff > 0.02 ? 'block' : 'none';
  }

  function showCompressStatus(type, msg) {
    compressStatus.className = 'compress-status ' + type;
    compressStatus.textContent = msg;
  }

  function formatSize(bytes) {
    if (bytes < 1024)       return bytes + ' B';
    if (bytes < 1024*1024)  return (bytes/1024).toFixed(1) + ' KB';
    return (bytes/1024/1024).toFixed(2) + ' MB';
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const email     = emailInput.value.trim();
    const title     = titleInput.value.trim();
    const stripType = getStripType();

    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      emailInput.classList.add('error');
      emailInput.focus();
      return;
    }
    emailInput.classList.remove('error');

    if (!title) {
      titleInput.classList.add('error');
      titleInput.focus();
      return;
    }
    titleInput.classList.remove('error');

    if (!stripType) {
      showCompressStatus('error', 'Pilih tipe strip terlebih dahulu.');
      return;
    }

    if (!processedBlob) {
      if (!fileInput.files[0]) {
        showCompressStatus('error', 'Upload gambar frame terlebih dahulu.');
        return;
      }
      processedBlob = fileInput.files[0];
      processedName = fileInput.files[0].name;
      if (processedBlob.type !== 'image/png') {
        showCompressStatus('error', 'Upload PNG dengan area slot foto transparan.');
        return;
      }
    }

    if (processedBlob.size > MAX_SIZE) {
      showCompressStatus('error', 'File masih di atas 1.5 MB. Coba kompres manual dulu.');
      return;
    }

    btnSubmit.disabled = true;
    spinner.style.display = 'inline-block';
    btnText.textContent = 'Mengirim…';
    resultBox.style.display = 'none';

    try {
      const fd = new FormData();
      fd.append('submitter_email', email);
      fd.append('submitter_name',  document.getElementById('submitter_name').value.trim());
      fd.append('frame_title',     title);
      fd.append('strip_type',      stripType);
      fd.append('frame_image',     processedBlob, processedName);

      const res  = await fetch('/api/submit-frame', { method: 'POST', body: fd });
      const data = await res.json();

      if (data.success) {
        showResult('success', 'Frame Terkirim!', data.message);
        form.reset();
        previewSec.style.display = 'none';
        compressStatus.className = 'compress-status';
        processedBlob = null;
      } else {
        const detail = typeof data.detail === 'string'
          ? data.detail
          : data.detail?.message || data.detail?.details;
        const message = [data.error || 'Terjadi kesalahan. Coba lagi.', detail]
          .filter(Boolean)
          .join(' ');
        showResult('error', 'Gagal Mengirim', message);
      }
    } catch (err) {
      showResult('error', 'Koneksi Gagal', 'Tidak bisa terhubung ke server. Periksa koneksi internet kamu.');
    } finally {
      btnSubmit.disabled = false;
      spinner.style.display = 'none';
      btnText.textContent = 'Kirim Frame';
    }
  });

  function showResult(type, title, msg) {
    resultBox.className = type;
    resultBox.style.display = 'block';
    const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[char]);
    resultBox.innerHTML = `
      <h3>${escapeHtml(title)}</h3>
      <p>${escapeHtml(msg)}</p>
      ${type === 'success' ? '<button type="button" class="btn btn-chrome btn-sm" style="margin-top:14px;" onclick="location.reload()">Kirim Frame Lagi</button>' : ''}
    `;
    resultBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
})();
</script>
<?= y2k_fx_script() ?>

</body>
</html>
