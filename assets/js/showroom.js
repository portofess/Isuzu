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
