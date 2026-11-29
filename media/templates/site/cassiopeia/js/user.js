/**
 * TechNews ID - Accessibility Suite for Persons with Disabilities (WCAG 2.1/2.2 AA)
 * Features:
 * - Font Size (+/- / Reset)
 * - Contrast Modes (High Contrast, Dark Mode, Grayscale, Invert)
 * - Dyslexia-Friendly Typography
 * - Line & Word Spacing
 * - Highlight Links
 * - Big Cursor
 * - Pause Animations
 * - Web Speech Text-to-Speech Reader (Bahasa Indonesia)
 * - LocalStorage Persistence
 */

(function () {
  'use strict';

  const STORAGE_KEY = 'technews_a11y_prefs';

  const defaultPrefs = {
    fontSize: 0, // -1, 0, 1, 2
    contrast: 'normal', // normal, high-contrast, dark, grayscale, invert
    dyslexicFont: false,
    textSpacing: false,
    highlightLinks: false,
    bigCursor: false,
    pauseAnimations: false
  };

  let prefs = Object.assign({}, defaultPrefs);

  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved) {
      prefs = Object.assign({}, defaultPrefs, JSON.parse(saved));
    }
  } catch (e) {
    console.warn('Accessibility preferences could not be read from localStorage.');
  }

  function savePrefs() {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
    } catch (e) {}
  }

  function applyPrefs() {
    const body = document.body;
    if (!body) return;

    // Font Size
    body.classList.remove('a11y-font-small', 'a11y-font-large', 'a11y-font-xlarge');
    if (prefs.fontSize === -1) body.classList.add('a11y-font-small');
    if (prefs.fontSize === 1) body.classList.add('a11y-font-large');
    if (prefs.fontSize === 2) body.classList.add('a11y-font-xlarge');

    // Contrast
    body.classList.remove('a11y-high-contrast', 'a11y-dark-mode', 'a11y-grayscale', 'a11y-invert');
    if (prefs.contrast === 'high-contrast') body.classList.add('a11y-high-contrast');
    if (prefs.contrast === 'dark') body.classList.add('a11y-dark-mode');
    if (prefs.contrast === 'grayscale') body.classList.add('a11y-grayscale');
    if (prefs.contrast === 'invert') body.classList.add('a11y-invert');

    // Toggles
    body.classList.toggle('a11y-dyslexic-font', prefs.dyslexicFont);
    body.classList.toggle('a11y-text-spacing', prefs.textSpacing);
    body.classList.toggle('a11y-highlight-links', prefs.highlightLinks);
    body.classList.toggle('a11y-big-cursor', prefs.bigCursor);
    body.classList.toggle('a11y-pause-animations', prefs.pauseAnimations);

    updateUIState();
  }

  function updateUIState() {
    const btnDyslexic = document.getElementById('a11y-btn-dyslexic');
    if (btnDyslexic) btnDyslexic.classList.toggle('active', prefs.dyslexicFont);

    const btnSpacing = document.getElementById('a11y-btn-spacing');
    if (btnSpacing) btnSpacing.classList.toggle('active', prefs.textSpacing);

    const btnLinks = document.getElementById('a11y-btn-links');
    if (btnLinks) btnLinks.classList.toggle('active', prefs.highlightLinks);

    const btnCursor = document.getElementById('a11y-btn-cursor');
    if (btnCursor) btnCursor.classList.toggle('active', prefs.bigCursor);

    const btnAnim = document.getElementById('a11y-btn-anim');
    if (btnAnim) btnAnim.classList.toggle('active', prefs.pauseAnimations);

    // Active contrast button
    document.querySelectorAll('.a11y-contrast-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.contrast === prefs.contrast);
    });
  }

  // Text-To-Speech (Web Speech API) in Indonesian
  let currentSpeechUtterance = null;
  function updateSpeechButtonState(speaking) {
    const btn = document.getElementById('a11y-btn-speech');
    if (!btn) return;
    if (speaking) {
      btn.classList.add('active');
      btn.innerHTML = '<span class="me-1">⏸️</span> Hentikan Pembacaan Suara';
    } else {
      btn.classList.remove('active');
      btn.innerHTML = '<span class="me-1">📢</span> Bacakan Halaman / Teks (Suara ID)';
    }
  }

  function speakText(text) {
    if (!('speechSynthesis' in window)) {
      alert('Maaf, peramban Anda tidak mendukung fitur Text-to-Speech.');
      return;
    }
    if (window.speechSynthesis.speaking) {
      window.speechSynthesis.cancel();
      updateSpeechButtonState(false);
      return;
    }

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'id-ID';
    utterance.rate = 1.0;
    utterance.pitch = 1.0;
    
    utterance.onstart = function() {
      updateSpeechButtonState(true);
    };
    utterance.onend = function() {
      updateSpeechButtonState(false);
    };
    utterance.onerror = function() {
      updateSpeechButtonState(false);
    };
    
    currentSpeechUtterance = utterance;
    window.speechSynthesis.speak(utterance);
  }

  function createWidgetMarkup() {
    if (document.getElementById('technews-a11y-root')) return;

    const root = document.createElement('div');
    root.id = 'technews-a11y-root';
    root.innerHTML = `
      <!-- Floating Trigger Button -->
      <button id="technews-a11y-trigger" class="technews-a11y-trigger" aria-label="Buka Menu Aksesibilitas Disabilitas" title="Fitur Aksesibilitas">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
          <circle cx="12" cy="4" r="2"/>
          <path d="M19 13v-2c-1.54.02-3.09-.75-4.07-1.83l-1.29-1.43c-.17-.19-.38-.34-.61-.45-.44-.22-.96-.29-1.48-.19-.78.15-1.4.77-1.55 1.55l-.57 2.87c-.12.59.27 1.17.86 1.28.59.12 1.17-.27 1.28-.86l.41-2.07 1.28 1.42c1.37 1.52 3.32 2.45 5.74 2.48zM9 16c0-2.21 1.79-4 4-4 .74 0 1.43.2 2.03.56l1.49-1.49C15.47 10.41 14.28 10 13 10c-3.31 0-6 2.69-6 6 0 1.28.41 2.47 1.07 3.52l1.49-1.49c-.36-.6-.56-1.29-.56-2.03zm9 0c0 1.66-.67 3.16-1.76 4.24l1.41 1.41C19.29 20.01 20 18.1 20 16c0-1.28-.41-2.47-1.07-3.52l-1.49 1.49c.36.6.56 1.29.56 2.03zm-7 4c-1.66 0-3.16-.67-4.24-1.76l-1.41 1.41C7.01 21.29 8.9 22 11 22c2.1 0 3.99-.71 5.65-1.95l-1.41-1.41C14.16 19.33 12.66 20 11 20z"/>
        </svg>
      </button>

      <!-- Accessibility Modal Panel -->
      <div id="technews-a11y-modal" class="technews-a11y-modal" role="dialog" aria-modal="true" aria-labelledby="a11y-panel-title" hidden>
        <div class="a11y-modal-header">
          <div class="d-flex align-items-center">
            <span class="a11y-header-icon me-2">♿</span>
            <h2 id="a11y-panel-title" class="a11y-modal-title">Aksesibilitas &amp; Kemudahan Baca</h2>
          </div>
          <button id="technews-a11y-close" class="a11y-close-btn" aria-label="Tutup Menu Aksesibilitas">&times;</button>
        </div>

        <div class="a11y-modal-body">
          <!-- Text Size Section -->
          <div class="a11y-section">
            <label class="a11y-section-title">🔤 Ukuran Teks</label>
            <div class="a11y-btn-group">
              <button class="a11y-btn" id="a11y-font-dec" title="Perkecil Teks">A -</button>
              <button class="a11y-btn" id="a11y-font-reset" title="Ukuran Normal">A (Normal)</button>
              <button class="a11y-btn" id="a11y-font-inc" title="Perbesar Teks">A +</button>
            </div>
          </div>

          <!-- Color & Contrast Section -->
          <div class="a11y-section">
            <label class="a11y-section-title">🌓 Kontras &amp; Warna</label>
            <div class="a11y-grid-2">
              <button class="a11y-btn a11y-contrast-btn" data-contrast="normal">Normal</button>
              <button class="a11y-btn a11y-contrast-btn" data-contrast="high-contrast">Kontras Tinggi</button>
              <button class="a11y-btn a11y-contrast-btn" data-contrast="dark">Mode Gelap</button>
              <button class="a11y-btn a11y-contrast-btn" data-contrast="grayscale">Monokrom (Abu-abu)</button>
            </div>
          </div>

          <!-- Typography & Spacing -->
          <div class="a11y-section">
            <label class="a11y-section-title">📖 Kemudahan Membaca</label>
            <div class="a11y-grid-2">
              <button class="a11y-btn" id="a11y-btn-dyslexic">Font Disleksia</button>
              <button class="a11y-btn" id="a11y-btn-spacing">Spasi Lebar</button>
              <button class="a11y-btn" id="a11y-btn-links">Sorot Tautan</button>
              <button class="a11y-btn" id="a11y-btn-cursor">Kursor Besar</button>
            </div>
          </div>

          <!-- Motion & Speech Reader -->
          <div class="a11y-section">
            <label class="a11y-section-title">🔊 Pembaca Suara &amp; Gerakan</label>
            <div class="d-grid gap-2">
              <button class="a11y-btn btn-speech" id="a11y-btn-speech">
                <span class="me-1">📢</span> Bacakan Halaman / Teks (Suara ID)
              </button>
              <button class="a11y-btn" id="a11y-btn-anim">Hentikan Animasi &amp; Gerak</button>
            </div>
          </div>
        </div>

        <div class="a11y-modal-footer">
          <button id="technews-a11y-reset-all" class="a11y-reset-btn">🔄 Reset Pengaturan Semula</button>
        </div>
      </div>
    `;

    document.body.appendChild(root);

    // Event Listeners
    const triggerBtn = document.getElementById('technews-a11y-trigger');
    const modal = document.getElementById('technews-a11y-modal');
    const closeBtn = document.getElementById('technews-a11y-close');

    function openModal() {
      modal.removeAttribute('hidden');
      modal.classList.add('open');
      closeBtn.focus();
    }

    function closeModal() {
      modal.classList.remove('open');
      modal.setAttribute('hidden', '');
      triggerBtn.focus();
    }

    triggerBtn.addEventListener('click', function () {
      if (modal.classList.contains('open')) {
        closeModal();
      } else {
        openModal();
      }
    });

    closeBtn.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('open')) {
        closeModal();
      }
    });

    // Font size controls
    document.getElementById('a11y-font-inc').addEventListener('click', function () {
      if (prefs.fontSize < 2) prefs.fontSize++;
      savePrefs();
      applyPrefs();
    });
    document.getElementById('a11y-font-dec').addEventListener('click', function () {
      if (prefs.fontSize > -1) prefs.fontSize--;
      savePrefs();
      applyPrefs();
    });
    document.getElementById('a11y-font-reset').addEventListener('click', function () {
      prefs.fontSize = 0;
      savePrefs();
      applyPrefs();
    });

    // Contrast buttons
    document.querySelectorAll('.a11y-contrast-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        prefs.contrast = this.dataset.contrast;
        savePrefs();
        applyPrefs();
      });
    });

    // Toggles
    document.getElementById('a11y-btn-dyslexic').addEventListener('click', function () {
      prefs.dyslexicFont = !prefs.dyslexicFont;
      savePrefs();
      applyPrefs();
    });

    document.getElementById('a11y-btn-spacing').addEventListener('click', function () {
      prefs.textSpacing = !prefs.textSpacing;
      savePrefs();
      applyPrefs();
    });

    document.getElementById('a11y-btn-links').addEventListener('click', function () {
      prefs.highlightLinks = !prefs.highlightLinks;
      savePrefs();
      applyPrefs();
    });

    document.getElementById('a11y-btn-cursor').addEventListener('click', function () {
      prefs.bigCursor = !prefs.bigCursor;
      savePrefs();
      applyPrefs();
    });

    document.getElementById('a11y-btn-anim').addEventListener('click', function () {
      prefs.pauseAnimations = !prefs.pauseAnimations;
      savePrefs();
      applyPrefs();
    });

    // Speech synthesis reader
    document.getElementById('a11y-btn-speech').addEventListener('click', function () {
      let selectedText = window.getSelection().toString().trim();
      if (!selectedText) {
        // Read the main heading and intro text
        const h1 = document.querySelector('h1, h2');
        const main = document.querySelector('main, article, .item-page, .blog');
        selectedText = (h1 ? h1.innerText + '. ' : '') + (main ? main.innerText.substring(0, 500) : '');
      }
      if (selectedText) {
        speakText(selectedText);
      } else {
        speakText('Selamat datang di portal TechNews ID. Berita teknologi terkini seputar kecerdasan buatan, gadget, dan keamanan siber.');
      }
    });

    // Reset All
    document.getElementById('technews-a11y-reset-all').addEventListener('click', function () {
      prefs = Object.assign({}, defaultPrefs);
      if (window.speechSynthesis) window.speechSynthesis.cancel();
      updateSpeechButtonState(false);
      savePrefs();
      applyPrefs();
    });

    applyPrefs();
  }

  // Lazy WebCron: Background Automated News Aggregation
  (function () {
    const CRON_INTERVAL_MS = 60 * 60 * 1000; // 1 hour interval
    const LAST_CRON_KEY = 'technews_last_cron_trigger';
    const lastRun = localStorage.getItem(LAST_CRON_KEY);
    const now = Date.now();

    if (!lastRun || now - parseInt(lastRun, 10) > CRON_INTERVAL_MS) {
      localStorage.setItem(LAST_CRON_KEY, now.toString());
      window.addEventListener('load', function () {
        setTimeout(function () {
          fetch('/cli/news_aggregator.php?token=technews_secure_cron_2026', {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store'
          }).catch(function () {});
        }, 3000);
      });
    }
  })();

  // Polish ReadMore text and Page Title
  function polishEditorialDOM() {
    // 1. Remove leading '>' or '-' from ReadMore links
    document.querySelectorAll('.readmore a').forEach(function(el) {
      for (let i = 0; i < el.childNodes.length; i++) {
        let node = el.childNodes[i];
        if (node.nodeType === Node.TEXT_NODE && node.nodeValue) {
          node.nodeValue = node.nodeValue.replace(/^[>\s\-\:]+/, '');
        }
      }
    });

    // 2. Set comprehensive editorial title if just "Beranda"
    if (document.title === 'Beranda' || document.title === 'Home') {
      document.title = 'Beranda — TechNews ID | Portal Berita Teknologi Terkini';
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      createWidgetMarkup();
      polishEditorialDOM();
    });
  } else {
    createWidgetMarkup();
    polishEditorialDOM();
  }
})();
