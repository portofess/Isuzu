document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) {
    window.lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
  }

  // 1. Navbar scroll state
  const nav = document.getElementById('site-nav');
  if (nav) {
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Mobile drawer
  const drawer = document.getElementById('mobile-drawer');
  const toggleDrawer = (open) => {
    if (!drawer) return;
    drawer.classList.toggle('hidden', !open);
    drawer.setAttribute('aria-hidden', String(!open));
    document.body.style.overflow = open ? 'hidden' : '';
  };
  document.querySelectorAll('[data-menu-open]').forEach((el) =>
    el.addEventListener('click', () => toggleDrawer(true))
  );
  document.querySelectorAll('[data-menu-close]').forEach((el) =>
    el.addEventListener('click', () => toggleDrawer(false))
  );

  // 3. Scroll blur reveal (two-way: scroll down & scroll up)
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (prefersReduced) {
    revealEls.forEach((el) => el.classList.add('is-in'));
  } else if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          entry.target.classList.toggle('is-in', entry.isIntersecting);
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-in'));
  }

  // 4. Stat counters
  const counters = document.querySelectorAll('[data-count]');
  const runCounter = (el) => {
    const target = Number(el.dataset.count || 0);
    const suffix = el.dataset.suffix || '';
    if (prefersReduced) {
      el.textContent = target.toLocaleString('id-ID') + suffix;
      return;
    }
    const start = performance.now();
    const duration = 1100;
    const step = (now) => {
      const p = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased).toLocaleString('id-ID') + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  if (counters.length && 'IntersectionObserver' in window) {
    const cio = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            runCounter(e.target);
            cio.unobserve(e.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counters.forEach((c) => cio.observe(c));
  }

  // 5. Filter pills (catalog / promo / price list)
  document.querySelectorAll('[data-filter-group]').forEach((group) => {
    const key = group.dataset.filterGroup;
    const items = document.querySelectorAll(`[data-filter-items="${key}"] [data-cat]`);
    const tabs = group.querySelectorAll('[data-filter]');
    tabs.forEach((tab) =>
      tab.addEventListener('click', () => {
        const cat = tab.dataset.filter;
        tabs.forEach((t) => {
          const active = t === tab;
          t.setAttribute('aria-selected', String(active));
          t.classList.toggle('bg-dark', active);
          t.classList.toggle('text-white', active);
          t.classList.toggle('bg-white', !active);
          t.classList.toggle('text-ink-2', !active);
          t.classList.toggle('border', !active);
          t.classList.toggle('border-line', !active);
        });
        items.forEach((item) => {
          const cats = (item.dataset.cat || '').split(/\s+/);
          const match = cat === 'all' || cats.includes(cat);
          item.classList.toggle('hidden', !match);
        });
      })
    );
  });

  // 6. Hotspot explorer + Angle tabs
  const stage = document.querySelector('[data-hotspots]');
  if (stage) {
    const angleLabelEl = document.getElementById('hotspot-angle-label');
    const tipBox = document.getElementById('hotspot-tooltip');
    const tipTitle = document.getElementById('hotspot-tip-title');
    const tipBody = document.getElementById('hotspot-tip-body');
    const spots = stage.querySelectorAll('.hotspot');
    const angleLabels = {
      front: 'KABIN & DEPAN',
      side: 'SASIS & RANGKA',
      rear: 'KAROSERI & MESIN',
    };

    const closeHotspots = () => {
      spots.forEach((s) => s.setAttribute('aria-expanded', 'false'));
      if (tipBox) tipBox.classList.add('hidden');
    };

    spots.forEach((spot) =>
      spot.addEventListener('click', (e) => {
        e.stopPropagation();
        const wasOpen = spot.getAttribute('aria-expanded') === 'true';
        closeHotspots();
        if (!wasOpen && tipBox) {
          spot.setAttribute('aria-expanded', 'true');
          if (tipTitle) tipTitle.textContent = spot.dataset.tipTitle || '';
          if (tipBody) tipBody.textContent = spot.dataset.tip || '';
          tipBox.classList.remove('hidden');
        }
      })
    );

    document.addEventListener('click', closeHotspots);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        toggleDrawer(false);
        closeHotspots();
      }
    });

    document.querySelectorAll('[data-hotspot-tabs] [role="tab"]').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('[data-hotspot-tabs] [role="tab"]').forEach((t) => {
          const active = t === tab;
          t.setAttribute('aria-selected', String(active));
          t.classList.toggle('border-[var(--accent)]', active);
          t.classList.toggle('border-transparent', !active);
          t.classList.toggle('text-ink', active);
          t.classList.toggle('text-muted', !active);
        });
        if (angleLabelEl) {
          angleLabelEl.textContent = angleLabels[tab.dataset.angle] || '';
        }
        closeHotspots();
      });
    });
  } else {
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') toggleDrawer(false);
    });
  }

  // 7. Single-open accordion
  document.querySelectorAll('[data-accordion]').forEach((acc) => {
    const items = acc.querySelectorAll('details');
    items.forEach((d) =>
      d.addEventListener('toggle', () => {
        if (d.open) {
          items.forEach((other) => {
            if (other !== d) other.open = false;
          });
        }
      })
    );
  });
});

// 8. Theme Switcher (Maroon <-> Light Studio)
document.addEventListener('DOMContentLoaded', () => {
  const html = document.documentElement;
  const toggles = document.querySelectorAll('[data-theme-toggle]');

  const syncThemeUI = (theme) => {
    const isLight = theme === 'light';
    toggles.forEach((btn) => {
      const label = btn.querySelector('[data-theme-label]');
      const iconMoon = btn.querySelector('[data-icon-maroon]');
      const iconSun = btn.querySelector('[data-icon-light]');
      if (label) label.textContent = isLight ? 'Tema Merah' : 'Tema Putih';
      if (iconMoon) iconMoon.classList.toggle('hidden', !isLight);
      if (iconSun) iconSun.classList.toggle('hidden', isLight);
      btn.setAttribute('aria-pressed', String(isLight));
    });
  };

  syncThemeUI(html.dataset.theme === 'light' ? 'light' : 'maroon');

  // 8b. Scroll Blur Toggle (ON <-> OFF)
  const blurToggles = document.querySelectorAll('[data-blur-toggle]');
  const syncBlurUI = (isEnabled) => {
    blurToggles.forEach((btn) => {
      const label = btn.querySelector('[data-blur-label]');
      const dot = btn.querySelector('[data-blur-dot]');
      const iconOn = btn.querySelector('[data-blur-icon-on]');
      const iconOff = btn.querySelector('[data-blur-icon-off]');
      const isDrawerBtn = !!btn.closest('#mobile-drawer');
      if (label) {
        label.textContent = isDrawerBtn
          ? (isEnabled ? 'Blur Scroll: ON' : 'Blur Scroll: OFF')
          : (isEnabled ? 'Blur: ON' : 'Blur: OFF');
      }
      if (dot) {
        dot.classList.toggle('bg-accent', isEnabled);
        dot.classList.toggle('bg-faint', !isEnabled);
      }
      if (iconOn) iconOn.classList.toggle('hidden', !isEnabled);
      if (iconOff) iconOff.classList.toggle('hidden', isEnabled);
      btn.setAttribute('aria-pressed', String(isEnabled));
      btn.setAttribute('title', isEnabled ? 'Matikan efek blur saat scroll' : 'Hidupkan efek blur saat scroll');
    });
  };

  syncBlurUI(html.dataset.scrollBlur !== 'off');

  blurToggles.forEach((btn) =>
    btn.addEventListener('click', () => {
      const currentlyOff = html.dataset.scrollBlur === 'off';
      const nextEnabled = currentlyOff;
      if (nextEnabled) {
        delete html.dataset.scrollBlur;
      } else {
        html.dataset.scrollBlur = 'off';
      }
      try {
        localStorage.setItem('isuzu_scroll_blur', nextEnabled ? 'on' : 'off');
      } catch (e) {}
      syncBlurUI(nextEnabled);
    })
  );

  toggles.forEach((btn) =>
    btn.addEventListener('click', () => {
      const next = html.dataset.theme === 'light' ? 'maroon' : 'light';
      if (next === 'light') {
        html.dataset.theme = 'light';
      } else {
        delete html.dataset.theme;
      }
      try {
        localStorage.setItem('isuzu_theme', next);
      } catch (e) {}
      syncThemeUI(next);
    })
  );

  // 9. GSAP WordLoader Opening (Logo Zirang Isuzu -> "SALES ISUZU INDONESIA")
  const opening = document.getElementById('site-opening');
  if (!opening) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finishOpening = () => {
    opening.classList.add('hidden');
    opening.setAttribute('aria-hidden', 'true');
  };

  document.getElementById('opening-skip')?.addEventListener('click', finishOpening);

  if (prefersReduced || !window.gsap) {
    finishOpening();
    return;
  }

  const tl = window.gsap.timeline({ onComplete: finishOpening });

  // Stage 1: Logo Zirang Isuzu muncul lalu keluar
  tl.fromTo(
    '#opening-logo',
    { opacity: 0, y: 18, scale: 0.92, filter: 'blur(8px)' },
    { opacity: 1, y: 0, scale: 1, filter: 'blur(0px)', duration: 0.55, ease: 'power2.out' }
  ).to('#opening-logo', {
    opacity: 0,
    y: -10,
    filter: 'blur(6px)',
    duration: 0.4,
    delay: 0.45,
    ease: 'power2.in',
  });

  // Stage 2: Gantian muncul tulisan per karakter "SALES ISUZU INDONESIA"
  tl.fromTo(
    '.opening-word .char',
    { opacity: 0, y: 12, filter: 'blur(6px)' },
    { opacity: 1, y: 0, filter: 'blur(0px)', duration: 0.35, stagger: 0.032, ease: 'power2.out' },
    '-=0.1'
  ).to('.opening-word .char', {
    opacity: 0,
    y: -6,
    filter: 'blur(4px)',
    duration: 0.3,
    delay: 0.45,
    stagger: 0.02,
    ease: 'power2.in',
  });

  // Stage 3: Overlay blur fade-out menampilkan website
  tl.to(opening, {
    opacity: 0,
    filter: 'blur(12px)',
    duration: 0.45,
    ease: 'power2.out',
  });
});

// 10. Static HTML query-param filter (kategori, tipe, sektor)
document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  document.querySelectorAll('[data-filter-grid]').forEach((grid) => {
    const key = grid.getAttribute('data-filter-grid');
    const val = params.get(key) || '';
    if (!val) return;
    grid.querySelectorAll('[data-filter-value]').forEach((card) => {
      if (card.getAttribute('data-filter-value') !== val) {
        card.classList.add('hidden');
      }
    });
    // Highlight matching filter pill
    document.querySelectorAll(`a[href*="${key}="], a[href="produk.html"], a[href="promo.html"], a[href="business-hub.html"]`).forEach((btn) => {
      const href = btn.getAttribute('href') || '';
      const isMatch = href.includes(`${key}=${val}`);
      if (isMatch) {
        btn.classList.remove('bg-white', 'bg-white/10', 'border', 'border-line', 'text-ink-2');
        btn.classList.add(key === 'tipe' ? 'btn-accent' : 'btn-dark', 'text-white');
      } else if (!href.includes(`${key}=`)) {
        btn.classList.remove('btn-dark', 'btn-accent');
        btn.classList.add(key === 'tipe' ? 'bg-white/10' : 'bg-white', 'border', 'border-line', key === 'tipe' ? 'text-white' : 'text-ink-2');
      }
    });
  });
});
