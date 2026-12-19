(() => {
  const AUTH_KEY = 'isuzu_admin_auth';
  const CREDS_KEY = 'isuzu_admin_creds';
  const EDITS_KEY = 'isuzu_live_edits_v1';

  const getPageKey = () => {
    let p = location.pathname.replace(/\\/g, '/');
    if (p === '/' || p === '') p = '/index';
    p = p.replace(/\.(php|html)$/i, '');
    return p || '/index';
  };

  const loadAllEdits = () => {
    try {
      return JSON.parse(localStorage.getItem(EDITS_KEY) || '{}') || {};
    } catch (e) {
      return {};
    }
  };

  const saveAllEdits = (data) => {
    try {
      localStorage.setItem(EDITS_KEY, JSON.stringify(data));
      return true;
    } catch (e) {
      alert('Penyimpanan browser penuh! Coba gunakan gambar dengan ukuran lebih kecil atau URL gambar.');
      return false;
    }
  };

  // Build deterministic selector inside <main> or <footer>
  const getSelector = (el) => {
    if (!el || el === document.body) return 'body';
    if (el.id && !el.id.startsWith('isuzu-admin')) return '#' + CSS.escape(el.id);
    const parts = [];
    let cur = el;
    while (cur && cur.nodeType === 1 && cur !== document.body) {
      let tag = cur.tagName.toLowerCase();
      if (cur.id && !cur.id.startsWith('isuzu-admin')) {
        parts.unshift('#' + CSS.escape(cur.id));
        break;
      }
      const parent = cur.parentElement;
      if (!parent) break;
      const siblings = Array.from(parent.children).filter((c) => c.tagName === cur.tagName);
      if (siblings.length > 1) {
        const idx = siblings.indexOf(cur) + 1;
        tag += `:nth-of-type(${idx})`;
      }
      parts.unshift(tag);
      cur = parent;
    }
    return parts.join(' > ');
  };

  const toYouTubeEmbed = (url) => {
    const raw = (url || '').trim();
    if (!raw) return '';
    const ytMatch = raw.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
    if (ytMatch) return `https://www.youtube.com/embed/${ytMatch[1]}`;
    return raw;
  };

  const createMediaNode = (item) => {
    const wrap = document.createElement('div');
    wrap.className = 'isuzu-custom-media my-6 mx-auto max-w-4xl overflow-hidden rounded-[24px] border border-line bg-white shadow-card';
    wrap.dataset.customMediaId = item.id;
    if (item.type === 'video') {
      const embedUrl = toYouTubeEmbed(item.src);
      if (/youtube\.com\/embed\//.test(embedUrl)) {
        wrap.innerHTML = `<div class="aspect-video w-full"><iframe src="${embedUrl}" class="h-full w-full border-0" allowfullscreen loading="lazy"></iframe></div>`;
      } else {
        wrap.innerHTML = `<video src="${embedUrl}" controls class="w-full max-h-[480px] bg-black object-contain"></video>`;
      }
    } else {
      wrap.innerHTML = `<img src="${item.src}" alt="${(item.caption || 'Media Isuzu').replace(/"/g, '&quot;')}" class="block w-full h-auto object-cover">`;
    }
    if (item.caption) {
      const cap = document.createElement('p');
      cap.className = 'px-5 py-3 text-[13px] font-medium text-ink-2 bg-surface-2';
      cap.textContent = item.caption;
      wrap.appendChild(cap);
    }
    return wrap;
  };

  // Apply saved edits on page load (for both visitor & admin)
  const applyPageEdits = () => {
    const pageKey = getPageKey();
    const all = loadAllEdits();
    const pageEdits = all[pageKey];
    if (!pageEdits) return;

    // 1. Custom added media
    if (Array.isArray(pageEdits.addedMedia)) {
      pageEdits.addedMedia.forEach((item) => {
        if (document.querySelector(`[data-custom-media-id="${item.id}"]`)) return;
        const targetContainer = document.querySelector(item.targetSelector || 'main > section:first-of-type') || document.querySelector('main');
        if (targetContainer) {
          targetContainer.appendChild(createMediaNode(item));
        }
      });
    }

    // 2. Text / Link edits
    if (pageEdits.texts) {
      Object.entries(pageEdits.texts).forEach(([sel, val]) => {
        try {
          const el = document.querySelector(sel);
          if (!el) return;
          if (typeof val.text === 'string') {
            updateEditableText(el, val.text);
          }
          if (typeof val.href === 'string' && el.tagName === 'A') {
            el.setAttribute('href', val.href);
          }
          if (val.hidden) {
            el.classList.add('admin-hidden-item');
          }
        } catch (e) {}
      });
    }

    // 3. Image edits
    if (pageEdits.images) {
      Object.entries(pageEdits.images).forEach(([sel, val]) => {
        try {
          const el = document.querySelector(sel);
          if (!el || el.tagName !== 'IMG') return;
          if (val.src) el.src = val.src;
          if (val.hidden) el.classList.add('admin-hidden-item');
        } catch (e) {}
      });
    }

    // 4. Video / iframe edits
    if (pageEdits.videos) {
      Object.entries(pageEdits.videos).forEach(([sel, val]) => {
        try {
          const el = document.querySelector(sel);
          if (!el) return;
          if (val.src) el.src = toYouTubeEmbed(val.src);
          if (val.hidden) el.classList.add('admin-hidden-item');
        } catch (e) {}
      });
    }
  };

  // Preserve inner icon svg/i when updating button or link text
  const updateEditableText = (el, newText) => {
    const iconChild = el.querySelector('i[data-lucide], svg');
    if (iconChild && el.childNodes.length > 0) {
      let textUpdated = false;
      el.childNodes.forEach((n) => {
        if (n.nodeType === 3 && n.textContent.trim() !== '' && !textUpdated) {
          n.textContent = ' ' + newText + ' ';
          textUpdated = true;
        }
      });
      if (!textUpdated) {
        const span = el.querySelector('span:not(:has(svg)):not(.badge-dot)');
        if (span) {
          span.textContent = newText;
        } else {
          el.prepend(document.createTextNode(newText + ' '));
        }
      }
    } else {
      el.textContent = newText;
    }
  };

  const readEditableText = (el) => {
    return (el.innerText || el.textContent || '').replace(/\s+/g, ' ').trim();
  };

  document.addEventListener('DOMContentLoaded', () => {
    applyPageEdits();

    let isAdmin = false;
    try {
      isAdmin = localStorage.getItem(AUTH_KEY) === '1';
    } catch (e) {}
    if (!isAdmin) return;

    // Do not run live editor overlay on admin.php/admin.html itself
    if (/\/admin(\.php|\.html)?$/i.test(location.pathname)) return;

    document.body.classList.add('admin-mode-active');

    // 1. Inject Top Admin Bar
    const bar = document.createElement('div');
    bar.id = 'isuzu-admin-bar';
    bar.innerHTML = `
      <div class="flex items-center gap-2.5 min-w-0">
        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-400"></span>
        <span class="truncate text-[12px] sm:text-[13px] font-semibold text-white">
          Portal Admin <span class="hidden sm:inline text-white/75 font-normal">· Klik teks, gambar, atau video untuk edit</span>
        </span>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <button type="button" id="admin-btn-add-media" class="admin-btn-pill admin-btn-green">+ Tambah Media</button>
        <button type="button" id="admin-btn-account" class="admin-btn-pill admin-btn-dark">Akun</button>
        <button type="button" id="admin-btn-reset" class="admin-btn-pill admin-btn-dark">Reset</button>
        <button type="button" id="admin-btn-logout" class="admin-btn-pill admin-btn-white">Keluar</button>
      </div>
    `;
    document.body.prepend(bar);

    // 2. Inject Right Live Editor Sidebar
    const sidebar = document.createElement('aside');
    sidebar.id = 'isuzu-admin-sidebar';
    sidebar.setAttribute('aria-label', 'Live Editor Sidebar');
    sidebar.innerHTML = `
      <div class="flex items-center justify-between border-b border-line px-5 py-4">
        <div>
          <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-muted">LIVE EDITOR</p>
          <h2 id="admin-sb-title" class="font-display text-[17px] font-bold text-ink">Pilih Elemen</h2>
        </div>
        <button type="button" id="admin-sb-close" aria-label="Tutup sidebar"
                class="grid h-8 w-8 place-items-center rounded-full border border-line text-ink hover:bg-surface-2">
          ✕
        </button>
      </div>
      <div id="admin-sb-body" class="flex-1 overflow-y-auto p-5 space-y-4 text-[13px]"></div>
    `;
    document.body.appendChild(sidebar);

    const sbTitle = document.getElementById('admin-sb-title');
    const sbBody = document.getElementById('admin-sb-body');
    let activeEl = null;

    const clearActive = () => {
      if (activeEl) activeEl.classList.remove('admin-active-target');
      activeEl = null;
    };

    const openSidebar = (title, htmlContent) => {
      sbTitle.textContent = title;
      sbBody.innerHTML = htmlContent;
      document.body.classList.add('admin-sidebar-open');
    };

    const closeSidebar = () => {
      document.body.classList.remove('admin-sidebar-open');
      clearActive();
    };

    document.getElementById('admin-sb-close').addEventListener('click', closeSidebar);

    // Top bar actions
    document.getElementById('admin-btn-logout').addEventListener('click', () => {
      try {
        localStorage.removeItem(AUTH_KEY);
      } catch (e) {}
      window.location.href = location.pathname.endsWith('.html') ? 'admin.html' : 'admin.php';
    });

    document.getElementById('admin-btn-reset').addEventListener('click', () => {
      if (!confirm('Reset semua perubahan Live Editor pada halaman ini ke tampilan asli?')) return;
      const all = loadAllEdits();
      delete all[getPageKey()];
      saveAllEdits(all);
      location.reload();
    });

    document.getElementById('admin-btn-account').addEventListener('click', () => {
      clearActive();
      let curUser = 'admin';
      let curPass = 'admin123';
      try {
        const c = JSON.parse(localStorage.getItem(CREDS_KEY) || 'null');
        if (c && c.username) curUser = c.username;
        if (c && c.password) curPass = c.password;
      } catch (e) {}

      openSidebar('Pengaturan Akun Admin', `
        <form id="admin-acc-form" class="space-y-4">
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Username Admin</label>
            <input id="acc-user" type="text" value="${curUser.replace(/"/g, '&quot;')}" required
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Password Baru</label>
            <input id="acc-pass" type="text" value="${curPass.replace(/"/g, '&quot;')}" required
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <button type="submit" class="w-full h-11 rounded-full bg-dark text-white font-semibold hover:bg-black transition">
            Simpan Akun Admin
          </button>
        </form>
      `);

      document.getElementById('admin-acc-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const u = document.getElementById('acc-user').value.trim();
        const p = document.getElementById('acc-pass').value.trim();
        if (!u || !p) return;
        try {
          localStorage.setItem(CREDS_KEY, JSON.stringify({ username: u, password: p }));
          alert('Username & password admin berhasil diperbarui!');
          closeSidebar();
        } catch (err) {}
      });
    });

    document.getElementById('admin-btn-add-media').addEventListener('click', () => {
      clearActive();
      const sections = Array.from(document.querySelectorAll('main > section'));
      const sectionOpts = sections.map((s, idx) => {
        const heading = s.querySelector('h1, h2, h3');
        const label = heading ? heading.textContent.trim().slice(0, 36) : `Bagian ${idx + 1}`;
        return `<option value="${getSelector(s).replace(/"/g, '&quot;')}">Bagian ${idx + 1}: ${label}</option>`;
      }).join('');

      openSidebar('Tambah Gambar / Video', `
        <form id="admin-add-media-form" class="space-y-4">
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Jenis Media</label>
            <select id="am-type" class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3 text-[13px] outline-none">
              <option value="image">Gambar (Upload / URL)</option>
              <option value="video">Video (YouTube / MP4 URL)</option>
            </select>
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Target Bagian Halaman</label>
            <select id="am-target" class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3 text-[13px] outline-none">
              ${sectionOpts || '<option value="main">Halaman Utama</option>'}
            </select>
          </div>
          <div id="am-file-wrap">
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Upload Gambar (Dari HP / PC)</label>
            <input id="am-file" type="file" accept="image/*" class="block w-full text-[12px] file:mr-3 file:rounded-full file:border-0 file:bg-dark file:px-4 file:py-2 file:text-[12px] file:font-semibold file:text-white">
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Atau URL Gambar / Video</label>
            <input id="am-url" type="text" placeholder="https://... atau https://youtube.com/watch?v=..."
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Keterangan (Opsional)</label>
            <input id="am-caption" type="text" placeholder="Contoh: Promo Unit Ready Stock"
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <button type="submit" class="w-full h-11 rounded-full bg-dark text-white font-semibold hover:bg-black transition">
            Tambahkan ke Halaman
          </button>
        </form>
      `);

      const typeSel = document.getElementById('am-type');
      const fileWrap = document.getElementById('am-file-wrap');
      const fileInput = document.getElementById('am-file');
      const urlInput = document.getElementById('am-url');
      let uploadedDataUrl = '';

      typeSel.addEventListener('change', () => {
        fileWrap.classList.toggle('hidden', typeSel.value === 'video');
      });

      fileInput.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        compressImageFile(file, (dataUrl) => {
          uploadedDataUrl = dataUrl;
          urlInput.value = '(File gambar siap ditambahkan)';
        });
      });

      document.getElementById('admin-add-media-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const type = typeSel.value;
        const src = uploadedDataUrl || urlInput.value.trim();
        if (!src || src === '(File gambar siap ditambahkan)') {
          alert('Pilih file gambar atau masukkan URL terlebih dahulu.');
          return;
        }
        const item = {
          id: 'cm_' + Date.now(),
          type,
          src,
          targetSelector: document.getElementById('am-target').value,
          caption: document.getElementById('am-caption').value.trim(),
        };
        const all = loadAllEdits();
        const pk = getPageKey();
        all[pk] = all[pk] || {};
        all[pk].addedMedia = all[pk].addedMedia || [];
        all[pk].addedMedia.push(item);
        if (saveAllEdits(all)) {
          const container = document.querySelector(item.targetSelector) || document.querySelector('main');
          container?.appendChild(createMediaNode(item));
          closeSidebar();
        }
      });
    });

    // Compress uploaded image via canvas so localStorage stays fast & small
    const compressImageFile = (file, cb) => {
      const reader = new FileReader();
      reader.onload = () => {
        const img = new Image();
        img.onload = () => {
          const maxW = 1280;
          let w = img.width;
          let h = img.height;
          if (w > maxW) {
            h = Math.round(h * (maxW / w));
            w = maxW;
          }
          const canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, w, h);
          cb(canvas.toDataURL('image/jpeg', 0.85));
        };
        img.src = reader.result;
      };
      reader.readAsDataURL(file);
    };

    // Determine if element is an editable target inside main/footer
    const getEditableTarget = (rawTarget) => {
      if (!rawTarget) return null;
      if (rawTarget.closest('#isuzu-admin-bar, #isuzu-admin-sidebar, #site-nav, #mobile-drawer')) {
        return null;
      }
      const inEditableArea = rawTarget.closest('main, footer');
      if (!inEditableArea) return null;

      const media = rawTarget.closest('img, video, iframe');
      if (media) return media;

      const textEl = rawTarget.closest('h1, h2, h3, h4, p, dt, dd, span, a, button, li, summary');
      if (textEl && textEl.closest('main, footer')) {
        // Avoid selecting huge wrapper links/cards that contain headings/images
        if (textEl.tagName === 'A' && textEl.querySelector('img, h2, h3')) {
          return null;
        }
        return textEl;
      }
      return null;
    };

    // Hover outline
    let hoveredEl = null;
    document.addEventListener('mouseover', (e) => {
      const t = getEditableTarget(e.target);
      if (hoveredEl && hoveredEl !== t) {
        hoveredEl.classList.remove('admin-hover-target');
      }
      if (t) {
        t.classList.add('admin-hover-target');
        hoveredEl = t;
      } else {
        hoveredEl = null;
      }
    });

    document.addEventListener('mouseout', (e) => {
      if (hoveredEl && e.target === hoveredEl) {
        hoveredEl.classList.remove('admin-hover-target');
        hoveredEl = null;
      }
    });

    // Click to open Live Editor sidebar
    document.addEventListener('click', (e) => {
      const t = getEditableTarget(e.target);
      if (!t) return;

      e.preventDefault();
      e.stopPropagation();

      clearActive();
      activeEl = t;
      activeEl.classList.add('admin-active-target');

      const sel = getSelector(t);
      const pk = getPageKey();

      // Case 1: Image
      if (t.tagName === 'IMG') {
        const currentSrc = t.getAttribute('src') || t.src;
        const isHidden = t.classList.contains('admin-hidden-item');
        openSidebar('Edit / Ganti Gambar', `
          <div class="rounded-2xl border border-line bg-surface-2 p-2">
            <img id="ed-img-preview" src="${t.src}" alt="Preview" class="max-h-48 w-full rounded-xl object-contain bg-white">
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Upload Gambar Baru (Dari HP / PC)</label>
            <input id="ed-img-file" type="file" accept="image/*"
                   class="block w-full text-[12px] file:mr-3 file:rounded-full file:border-0 file:bg-dark file:px-4 file:py-2 file:text-[12px] file:font-semibold file:text-white cursor-pointer">
          </div>
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Atau URL Gambar</label>
            <input id="ed-img-url" type="text" value="${currentSrc.replace(/"/g, '&quot;')}"
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <div class="space-y-2.5 pt-2">
            <button type="button" id="ed-img-save" class="w-full h-11 rounded-full bg-dark text-white font-semibold hover:bg-black transition">
              Simpan Gambar
            </button>
            <button type="button" id="ed-img-hide" class="w-full h-11 rounded-full border border-red-200 bg-red-50/60 text-red-600 font-semibold hover:bg-red-50 transition">
              ${isHidden ? 'Tampilkan Gambar Ini' : 'Hapus Gambar Ini'}
            </button>
          </div>
        `);

        let newDataUrl = '';
        document.getElementById('ed-img-file').addEventListener('change', (ev) => {
          const f = ev.target.files?.[0];
          if (!f) return;
          compressImageFile(f, (dataUrl) => {
            newDataUrl = dataUrl;
            document.getElementById('ed-img-preview').src = dataUrl;
            document.getElementById('ed-img-url').value = '(Gambar baru dari perangkat)';
          });
        });

        document.getElementById('ed-img-save').addEventListener('click', () => {
          const nextSrc = newDataUrl || document.getElementById('ed-img-url').value.trim();
          if (!nextSrc || nextSrc === '(Gambar baru dari perangkat)') return;
          const all = loadAllEdits();
          all[pk] = all[pk] || {};
          all[pk].images = all[pk].images || {};
          all[pk].images[sel] = { ...(all[pk].images[sel] || {}), src: nextSrc };
          if (saveAllEdits(all)) {
            t.src = nextSrc;
            closeSidebar();
          }
        });

        document.getElementById('ed-img-hide').addEventListener('click', () => {
          const nextHidden = !t.classList.contains('admin-hidden-item');
          const all = loadAllEdits();
          all[pk] = all[pk] || {};
          all[pk].images = all[pk].images || {};
          all[pk].images[sel] = { ...(all[pk].images[sel] || {}), hidden: nextHidden };
          if (saveAllEdits(all)) {
            t.classList.toggle('admin-hidden-item', nextHidden);
            closeSidebar();
          }
        });
        return;
      }

      // Case 2: Video / Iframe
      if (t.tagName === 'VIDEO' || t.tagName === 'IFRAME') {
        const currentSrc = t.getAttribute('src') || '';
        const isHidden = t.classList.contains('admin-hidden-item');
        openSidebar('Edit / Ganti Video', `
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">URL Video / YouTube</label>
            <input id="ed-vid-url" type="text" value="${currentSrc.replace(/"/g, '&quot;')}"
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
          <div class="space-y-2.5 pt-2">
            <button type="button" id="ed-vid-save" class="w-full h-11 rounded-full bg-dark text-white font-semibold hover:bg-black transition">
              Simpan Video
            </button>
            <button type="button" id="ed-vid-hide" class="w-full h-11 rounded-full border border-red-200 bg-red-50/60 text-red-600 font-semibold hover:bg-red-50 transition">
              ${isHidden ? 'Tampilkan Video Ini' : 'Hapus Video Ini'}
            </button>
          </div>
        `);

        document.getElementById('ed-vid-save').addEventListener('click', () => {
          const nextSrc = toYouTubeEmbed(document.getElementById('ed-vid-url').value.trim());
          if (!nextSrc) return;
          const all = loadAllEdits();
          all[pk] = all[pk] || {};
          all[pk].videos = all[pk].videos || {};
          all[pk].videos[sel] = { ...(all[pk].videos[sel] || {}), src: nextSrc };
          if (saveAllEdits(all)) {
            t.src = nextSrc;
            closeSidebar();
          }
        });

        document.getElementById('ed-vid-hide').addEventListener('click', () => {
          const nextHidden = !t.classList.contains('admin-hidden-item');
          const all = loadAllEdits();
          all[pk] = all[pk] || {};
          all[pk].videos = all[pk].videos || {};
          all[pk].videos[sel] = { ...(all[pk].videos[sel] || {}), hidden: nextHidden };
          if (saveAllEdits(all)) {
            t.classList.toggle('admin-hidden-item', nextHidden);
            closeSidebar();
          }
        });
        return;
      }

      // Case 3: Text / Button / Link
      const curText = readEditableText(t);
      const isLink = t.tagName === 'A';
      const curHref = isLink ? (t.getAttribute('href') || '') : '';
      const isHidden = t.classList.contains('admin-hidden-item');

      openSidebar('Edit Teks Konten', `
        <div>
          <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Isi Tulisan</label>
          <textarea id="ed-txt-val" rows="5"
                    class="w-full rounded-2xl border border-line bg-surface-2 p-3.5 text-[13px] leading-relaxed outline-none focus:border-ink focus:bg-white">${curText.replace(/</g, '&lt;')}</textarea>
        </div>
        ${isLink ? `
          <div>
            <label class="block text-[12px] font-semibold text-ink-2 mb-1.5">Link / URL Tujuan</label>
            <input id="ed-txt-href" type="text" value="${curHref.replace(/"/g, '&quot;')}"
                   class="h-11 w-full rounded-xl border border-line bg-surface-2 px-3.5 text-[13px] outline-none focus:border-ink focus:bg-white">
          </div>
        ` : ''}
        <div class="space-y-2.5 pt-2">
          <button type="button" id="ed-txt-save" class="w-full h-11 rounded-full bg-dark text-white font-semibold hover:bg-black transition">
            Simpan Perubahan
          </button>
          <button type="button" id="ed-txt-hide" class="w-full h-11 rounded-full border border-red-200 bg-red-50/60 text-red-600 font-semibold hover:bg-red-50 transition">
            ${isHidden ? 'Tampilkan Teks Ini' : 'Sembunyikan Teks Ini'}
          </button>
        </div>
      `);

      document.getElementById('ed-txt-save').addEventListener('click', () => {
        const nextText = document.getElementById('ed-txt-val').value.trim();
        const nextHref = isLink ? document.getElementById('ed-txt-href').value.trim() : undefined;
        const all = loadAllEdits();
        all[pk] = all[pk] || {};
        all[pk].texts = all[pk].texts || {};
        all[pk].texts[sel] = {
          ...(all[pk].texts[sel] || {}),
          text: nextText,
          ...(isLink ? { href: nextHref } : {}),
        };
        if (saveAllEdits(all)) {
          updateEditableText(t, nextText);
          if (isLink && typeof nextHref === 'string') {
            t.setAttribute('href', nextHref);
          }
          closeSidebar();
        }
      });

      document.getElementById('ed-txt-hide').addEventListener('click', () => {
        const nextHidden = !t.classList.contains('admin-hidden-item');
        const all = loadAllEdits();
        all[pk] = all[pk] || {};
        all[pk].texts = all[pk].texts || {};
        all[pk].texts[sel] = { ...(all[pk].texts[sel] || {}), hidden: nextHidden };
        if (saveAllEdits(all)) {
          t.classList.toggle('admin-hidden-item', nextHidden);
          closeSidebar();
        }
      });
    }, true);
  });
})();
