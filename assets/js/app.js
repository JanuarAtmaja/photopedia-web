// assets/js/app.js — SPA router, shared state, Supabase upload, QR, export
'use strict';

// ── Global State ──────────────────────────────────────────────
const App = (() => {
  const state = {
    currentPage:  'landing',
    selectedFrame: null,   // { id, label, url }
    currentPhoto:  null,   // kept for legacy fallback
    cameraData:    null,   // { photos: [{img, filter}], frame: {} }
    editedDataUrl: null,   // final edited photo
    uploadedUrl:   null,   // Supabase public URL after upload
    sessionId:     null,
  };

  // ── Keys & Credentials ───────────────────────────────────────
  const EMAILJS_SERVICE_ID = 'service_jrtwg0r';
  const EMAILJS_TEMPLATE_ID = 'template_phhf1fc';
  const EMAILJS_PUBLIC_KEY = 'bECI-fTXCod1jZak3';

  // ── Page navigation ────────────────────────────────────────
  function navigate(pageId) {
    document.querySelectorAll('.page-section').forEach(s => {
      s.classList.toggle('active', s.id === `page-${pageId}`);
      if (s.id === `page-${pageId}`) s.classList.add('page-enter');
    });
    updateProgressSteps(pageId);
    state.currentPage = pageId;

    // Show/hide floating next button (only on frames page)
    const floatContainer = document.getElementById('frame-next-container');
    if (floatContainer) {
      floatContainer.style.display = (pageId === 'frames') ? 'block' : 'none';
    }

    // Lifecycle hooks
    if (pageId === 'camera' && state.selectedFrame) {
      Camera.start();
      Camera.loadFrame(state.selectedFrame);
    }
    if (pageId === 'editor' && state.cameraData) {
      const editCanvas = document.getElementById('edit-canvas');
      if (editCanvas) Editor.init(editCanvas, state.cameraData);
    }
    if (pageId === 'export') {
      loadExportPreview();
    }
  }

  function updateProgressSteps(pageId) {
    const order = ['landing', 'frames', 'camera', 'editor', 'export', 'gallery'];
    const idx   = order.indexOf(pageId);
    document.querySelectorAll('.step').forEach((el, i) => {
      el.classList.remove('active', 'done');
      // Hide steps on gallery page
      if (pageId === 'gallery' || pageId === 'landing') {
        return;
      }
      if (i < idx)  el.classList.add('done');
      if (i === idx) el.classList.add('active');
    });
  }

  // ── Frame selection ────────────────────────────────────────
  function selectFrame(frame) {
    state.selectedFrame = frame;
    document.querySelectorAll('.frame-card').forEach(c => {
      const isSelected = c.dataset.frameId === frame.id;
      c.classList.toggle('selected', isSelected);
      c.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });
    const btn = document.getElementById('frame-next-btn');
    if (btn) btn.removeAttribute('disabled');
  }

  // ── Set current photo (from Camera) ───────────────────────
  function setCurrentPhoto(dataUrl) {
    state.currentPhoto = dataUrl;
  }

  // ── Upload to Supabase Storage (via PHP proxy) ──────────────
  async function uploadToSupabase(blob) {
    const formData = new FormData();
    formData.append('photo', blob, 'photo.jpg');

    const resp = await fetch('/api/upload.php', {
      method: 'POST',
      body: formData,
    });

    const data = await resp.json();
    if (!resp.ok || !data.success) {
      throw new Error(data.error ?? `Upload failed: ${resp.status}`);
    }

    state.uploadedUrl = data.url;
    state.sessionId   = data.session_id;
    return data.url;
  }

  // ── Load export preview ────────────────────────────────────
  async function loadExportPreview() {
    const previewImg = document.getElementById('export-preview-img');
    const dataUrl    = Editor.exportDataUrl();
    state.editedDataUrl = dataUrl;
    if (previewImg) previewImg.src = dataUrl;

    // Upload to Supabase Storage
    try {
      showToast('⬆️ Mengunggah foto…', 'info');
      const blob = await Editor.exportBlob();
      const url  = await uploadToSupabase(blob);
      showToast('✅ Foto berhasil diunggah!', 'success');
      generateQR(url);
      // Enable download button
      const dlBtn = document.getElementById('download-btn');
      if (dlBtn) { dlBtn.href = url; dlBtn.download = `photopedia-${state.sessionId}.jpg`; }
    } catch (err) {
      console.error('Upload error:', err);
      showToast('⚠️ Gagal upload, pakai download lokal saja.', 'error');
      // Fallback: use local dataUrl for download
      const dlBtn = document.getElementById('download-btn');
      if (dlBtn) {
        dlBtn.href     = dataUrl;
        dlBtn.download = `photopedia-${Date.now()}.jpg`;
      }
    }
  }

  // ── QR Code (qrcodejs CDN) ────────────────────────────────
  function generateQR(url) {
    const container = document.getElementById('qr-canvas');
    if (!container || !url || typeof QRCode === 'undefined') return;
    container.innerHTML = '';
    new QRCode(container, {
      text:          url,
      width:         180,
      height:        180,
      colorDark:     '#0B1026',
      colorLight:    '#FFFFFF',
      correctLevel:  QRCode.CorrectLevel.M,
    });
  }

  // ── Send email via PHP API ────────────────────────────────
  async function sendEmail(emailAddress) {
    if (!state.uploadedUrl) throw new Error('Foto belum diunggah');

    const resp = await fetch('/api/send-email.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({
        to:         emailAddress,
        photo_url:  state.uploadedUrl,
        session_id: state.sessionId,
        name:       emailAddress.split('@')[0],
      }),
    });
    const data = await resp.json();
    if (!resp.ok) {
      const message = data.error ?? 'Gagal kirim email';
      throw new Error(data.detail ? `${message}: ${data.detail}` : message);
    }
    return data;
  }

  // ── Toast notifications ────────────────────────────────────
  function showToast(message, type = 'info', durationMs = 3500) {
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }

    const icons = { success: '✅', error: '❌', info: '💜' };
    const toast  = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || '•'}</span><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
      toast.style.animation = 'toast-out 0.3s ease forwards';
      setTimeout(() => toast.remove(), 300);
    }, durationMs);
  }

  // ── Utilities ──────────────────────────────────────────────
  function generateId() {
    return 'xxxx-xxxx-xxxx'.replace(/x/g, () => Math.floor(Math.random() * 16).toString(16));
  }
  function dateFolder() {
    const d = new Date();
    return `${d.getFullYear()}/${String(d.getMonth()+1).padStart(2,'0')}/${String(d.getDate()).padStart(2,'0')}`;
  }

  // ── Editor tab switching ───────────────────────────────────
  function initEditorTabs() {
    document.querySelectorAll('.editor-tab').forEach(tab => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.tab;
        document.querySelectorAll('.editor-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.editor-panel-body').forEach(p => p.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById(`tab-${target}`)?.classList.add('active');
      });
    });
  }

  // ── Frame picker init ──────────────────────────────────────
  let allFrames = [];

  function renderFrames() {
    const grid = document.querySelector('.frames-grid');
    if (!grid) return;
    
    const searchVal = document.getElementById('frame-search')?.value.toLowerCase() || '';
    const sortVal   = document.getElementById('frame-sort')?.value || 'alpha';
    
    let filtered = allFrames.filter(f => f.label.toLowerCase().includes(searchVal));
    
    if (sortVal === 'newest') {
      filtered.sort((a, b) => {
        const dateDiff = Date.parse(b.created_at || '') - Date.parse(a.created_at || '');
        return (Number.isNaN(dateDiff) ? 0 : dateDiff) || a.label.localeCompare(b.label);
      });
    } else {
      // Default alpha
      filtered.sort((a, b) => a.label.localeCompare(b.label));
    }
    
    if (filtered.length === 0) {
      grid.innerHTML = '<p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:40px">Tidak ada bingkai yang cocok.</p>';
      return;
    }
    
    grid.innerHTML = '';
    filtered.forEach(frame => {
      const card = document.createElement('button');
      card.type = 'button';
      card.className = 'frame-card';
      if (state.selectedFrame && state.selectedFrame.id === frame.id) {
         card.classList.add('selected');
      }
      card.dataset.frameId = frame.id;
      card.setAttribute('aria-pressed', state.selectedFrame && state.selectedFrame.id === frame.id ? 'true' : 'false');
      card.innerHTML = `
        <div class="frame-thumb">
          <img src="${frame.url}" alt="${frame.label}" loading="lazy" decoding="async">
          <div class="frame-check" aria-hidden="true">✓</div>
        </div>
        <div class="frame-info">
          <div class="frame-name">${frame.label}</div>
          <div class="frame-slots">${frame.slots.length} Foto</div>
        </div>`;
      card.addEventListener('click', () => selectFrame(frame));
      grid.appendChild(card);
    });
  }

  async function initFramePicker() {
    const grid = document.querySelector('.frames-grid');
    if (!grid) return;

    try {
      const resp   = await fetch('/api/frames.php?v=' + Date.now());
      const data   = await resp.json();
      allFrames    = data.frames ?? [];

      if (allFrames.length === 0) {
        grid.innerHTML = '<p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:40px">Belum ada frame tersedia.</p>';
        return;
      }

      renderFrames();

      document.getElementById('frame-search')?.addEventListener('input', renderFrames);
      document.getElementById('frame-sort')?.addEventListener('change', renderFrames);

    } catch (err) {
      grid.innerHTML = '<p style="color:var(--error);grid-column:1/-1;text-align:center;padding:40px">Gagal memuat frame. Coba refresh.</p>';
      console.error('Frame load error:', err);
    }
  }

  // ── Gallery Fetching ───────────────────────────────────────
  async function initGallery() {
    const container = document.getElementById('gallery-container');
    if (!container) return;
    
    // Check if already loaded
    if (container.dataset.loaded === 'true') return;

    try {
      const resp = await fetch('/api/gallery.php?t=' + Date.now());
      const data = await resp.json();
      const images = data.images ?? [];

      if (images.length === 0) {
        container.innerHTML = '<p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:40px">Belum ada foto di galeri.</p>';
        return;
      }

      container.innerHTML = '';
      images.forEach(img => {
        const item = document.createElement('div');
        item.className = 'gallery-item';
        item.dataset.id = img.id;
        item.style.cssText = 'position:relative;overflow:hidden;';
        item.innerHTML = `
          <div class="gallery-thumb">
            <img src="${img.url}" alt="Photopedia Gallery Image" loading="lazy" decoding="async">
          </div>
          <button class="gallery-delete-btn" title="Sembunyikan foto ini" aria-label="Sembunyikan foto">
            🗑️
          </button>
          <button class="gallery-email-btn" title="Kirim ke email" aria-label="Kirim email">
            📧
          </button>
        `;

        // Klik gambar → lightbox
        item.querySelector('.gallery-thumb').addEventListener('click', () => openLightbox(img.url));

        // Klik email → send email
        item.querySelector('.gallery-email-btn').addEventListener('click', async (e) => {
          e.stopPropagation();
          const email = prompt('Kirim foto ini ke email mana?');
          if (!email || !email.trim()) return;

          try {
            showToast('📧 Mengirim email...', 'info', 2000);
            const resp = await fetch('/api/send-email.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                to: email.trim(),
                photo_url: img.url,
                session_id: img.session_id || 'gallery',
                name: email.trim().split('@')[0],
              }),
            });
            const resData = await resp.json();
            if (resData.success || resp.ok) {
              showToast('✅ Email berhasil dikirim', 'success');
            } else {
              const message = resData.error || 'Unknown error';
              showToast('❌ Gagal: ' + (resData.detail ? `${message}: ${resData.detail}` : message), 'error');
            }
          } catch (err) {
            showToast('❌ Terjadi kesalahan pengiriman', 'error');
          }
        });

        // Klik hapus → soft delete
        item.querySelector('.gallery-delete-btn').addEventListener('click', async (e) => {
          e.stopPropagation();
          if (!confirm('Sembunyikan foto ini dari gallery?')) return;

          try {
            const delResp = await fetch('/api/delete-photo.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ id: img.id }),
            });
            const delData = await delResp.json();

            if (delData.success) {
              item.style.transition = 'opacity 0.3s, transform 0.3s';
              item.style.opacity = '0';
              item.style.transform = 'scale(0.85)';
              setTimeout(() => item.remove(), 300);
              showToast('🗑️ Foto disembunyikan dari gallery', 'success');
            } else {
              showToast('❌ Gagal menyembunyikan foto', 'error');
            }
          } catch (err) {
            showToast('❌ Terjadi kesalahan', 'error');
          }
        });

        container.appendChild(item);
      });
      container.dataset.loaded = 'true';
    } catch (err) {
      container.innerHTML = '<p style="color:var(--error);grid-column:1/-1;text-align:center;padding:40px">Gagal memuat galeri. Coba refresh.</p>';
      console.error('Gallery load error:', err);
    }
  }

  // ── Lightbox Logic ─────────────────────────────────────────
  function openLightbox(imageUrl) {
    const modal = document.getElementById('lightbox-modal');
    const img = document.getElementById('lightbox-img');
    if (!modal || !img) return;

    img.src = imageUrl;
    modal.style.display = 'flex';
    setTimeout(() => modal.classList.add('active'), 10);
  }

  function closeLightbox() {
    const modal = document.getElementById('lightbox-modal');
    const img = document.getElementById('lightbox-img');
    if (!modal) return;
    
    modal.classList.remove('active');
    setTimeout(() => {
      modal.style.display = 'none';
      if (img) img.src = '';
    }, 300); // Wait for transition
  }

  // Setup Lightbox Listeners
  document.querySelector('.lightbox-close')?.addEventListener('click', closeLightbox);
  document.getElementById('lightbox-modal')?.addEventListener('click', (e) => {
    if (e.target.id === 'lightbox-modal') closeLightbox();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const modal = document.getElementById('lightbox-modal');
      if (modal?.classList.contains('active')) closeLightbox();
    }
  });

  // ── Email form ─────────────────────────────────────────────
  function initEmailForm() {
    const form      = document.getElementById('email-form');
    const emailInput = document.getElementById('email-input');
    const sendBtn   = document.getElementById('send-email-btn');

    form?.addEventListener('submit', async e => {
      e.preventDefault();
      const email = emailInput?.value.trim();
      if (!email) return;

      sendBtn.classList.add('loading');
      sendBtn.disabled = true;

      try {
        await sendEmail(email);
        showToast('✅ Email berhasil dikirim', 'success');
        form.reset();
      } catch (err) {
        showToast('❌ ' + err.message, 'error');
      } finally {
        sendBtn.classList.remove('loading');
        sendBtn.disabled = false;
      }
    });
  }

  // ── Print setup ────────────────────────────────────────────
  function initPrintSetup() {
    const printButton = document.getElementById('print-photo-btn');
    const previewImg = document.getElementById('export-preview-img');
    const paperSize = document.getElementById('print-paper-size');
    const orientation = document.getElementById('print-orientation');
    const margins = document.getElementById('print-margins');

    printButton?.addEventListener('click', () => {
      if (!previewImg?.complete || !previewImg.naturalWidth) {
        showToast('Foto belum siap dicetak. Tunggu hingga preview selesai dimuat.', 'error');
        return;
      }
      if (typeof window.print !== 'function') {
        showToast('Dialog cetak tidak tersedia di browser ini.', 'error');
        return;
      }

      const direction = orientation?.value === 'landscape' ? 'landscape' : 'portrait';
      const selectedPaper = paperSize?.value ?? 'a4';
      const paperSizes = { a4: 'A4', letter: 'Letter' };
      const paper = selectedPaper === '4x6'
        ? (direction === 'landscape' ? '6in 4in' : '4in 6in')
        : `${paperSizes[selectedPaper] ?? paperSizes.a4} ${direction}`;
      const pageMargins = margins?.value === '0mm' ? '0mm' : '10mm';
      let printStyles = document.getElementById('print-page-setup');
      if (!printStyles) {
        printStyles = document.createElement('style');
        printStyles.id = 'print-page-setup';
        document.head.appendChild(printStyles);
      }
      printStyles.textContent = `@page { size: ${paper}; margin: ${pageMargins}; }`;

      window.print();
    });
  }

  // ── Navigation button wiring ───────────────────────────────
  function initNavButtons() {
    document.getElementById('start-btn')?.addEventListener('click', () => navigate('frames'));
    document.getElementById('frame-next-btn')?.addEventListener('click', () => navigate('camera'));
    document.getElementById('camera-next-btn')?.addEventListener('click', () => {
      Camera.stop();
      state.cameraData = Camera.getPhotosData();
      navigate('editor');
    });
    document.getElementById('editor-next-btn')?.addEventListener('click', () => navigate('export'));
    document.getElementById('back-to-frames')?.addEventListener('click', () => navigate('frames'));
    document.getElementById('back-to-camera')?.addEventListener('click', () => navigate('camera'));
    document.getElementById('back-to-editor')?.addEventListener('click', () => navigate('editor'));
    document.getElementById('restart-btn')?.addEventListener('click', () => {
      state.currentPhoto  = null;
      state.editedDataUrl = null;
      state.uploadedUrl   = null;
      state.sessionId     = null;
      navigate('landing');
    });
    
    // Gallery Navigation — UI hidden, upload still works in background
    // document.getElementById('nav-gallery-btn')?.addEventListener('click', goGallery);
    // document.getElementById('landing-gallery-btn')?.addEventListener('click', goGallery);
    document.getElementById('back-to-landing-btn')?.addEventListener('click', () => navigate('landing'));
  }

  // ── Bootstrap ──────────────────────────────────────────────
  function boot() {
    initNavButtons();
    initEditorTabs();
    initFramePicker();
    initEmailForm();
    initPrintSetup();
    navigate('landing');
  }

  document.addEventListener('DOMContentLoaded', boot);

  return { navigate, selectFrame, setCurrentPhoto, showToast, openLightbox, closeLightbox };
})();
