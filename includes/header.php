<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

$page_title = $page_title ?? (SITE_NAME . ' — ' . BRANCH_NAME);
$page_desc  = $page_desc ?? SITE_TAGLINE;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>">
  <link rel="icon" href="assets/img/logo-zirang-isuzu.png">
  <script>
    (function(){try{var isGh=location.hostname.indexOf('github.io')!==-1;if(isGh){if(localStorage.getItem('isuzu_theme')!=='maroon'){document.documentElement.dataset.theme='light';}}else{delete document.documentElement.dataset.theme;document.documentElement.classList.add('vercel-red-only');}if(localStorage.getItem('isuzu_scroll_blur')==='off'){document.documentElement.dataset.scrollBlur='off';}}catch(e){}})();
  </script>
  <style>
    .hero-media-vercel { display: none !important; }
    .hero-media-github { display: block !important; }
    html.vercel-red-only .hero-media-vercel { display: block !important; }
    html.vercel-red-only .hero-media-github { display: none !important; }
  </style>

  <!-- Fonts: Inter Tight (Display) + Inter (Body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            canvas: 'var(--canvas)',
            surface: 'var(--surface)',
            'surface-2': 'var(--surface-2)',
            'surface-3': 'var(--surface-3)',
            ink: 'var(--ink)',
            'ink-2': 'var(--ink-2)',
            muted: 'var(--muted)',
            faint: 'var(--faint)',
            dark: 'var(--dark)',
            accent: {
              DEFAULT: 'var(--accent)',
              600: 'var(--accent-600)',
              700: 'var(--accent-700)',
              50: 'var(--accent-50)'
            },
            success: {
              DEFAULT: 'var(--success)',
              50: 'var(--success-50)'
            },
            line: 'var(--line)'
          },
          fontFamily: {
            display: ['"Inter Tight"', 'Inter', 'system-ui', 'sans-serif'],
            sans: ['Inter', 'system-ui', 'sans-serif']
          },
          borderRadius: {
            xl2: 'var(--r-xl)',
            lg2: 'var(--r-lg)',
            md2: 'var(--r-md)'
          },
          boxShadow: {
            xs: 'var(--shadow-xs)',
            card: 'var(--shadow-card)',
            float: 'var(--shadow-float)',
            glow: 'var(--accent-glow)'
          },
          maxWidth: {
            container: 'var(--container)'
          }
        }
      }
    };
  </script>

  <!-- Lucide Icons & GSAP -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <link rel="stylesheet" href="assets/css/showroom.css">
</head>
<body class="bg-surface text-ink antialiased">

  <!-- ================= FULL-WIDTH GLASSMORPHISM HEADER ================= -->
  <header id="site-nav" class="header-glass fixed inset-x-0 top-0 z-40 w-full transition-all duration-300">
    <nav class="mx-auto flex h-16 sm:h-[72px] max-w-container items-center justify-between px-4 sm:px-6 lg:px-10 text-ink">
      <a href="index.php" class="flex items-center gap-3 shrink-0" aria-label="<?= e(DEALER_NAME) ?> — <?= e(SITE_NAME) ?>">
        <img src="assets/img/logo-zirang-isuzu.png" alt="<?= e(DEALER_NAME) ?>" class="h-11 sm:h-12 w-auto object-contain">
      </a>

      <ul class="hidden items-center gap-5 text-[13px] font-medium xl:flex">
        <li><a class="transition <?= is_current_page('index.php') ?>" href="index.php">Home</a></li>

        <li class="nav-dropdown">
          <a href="produk.php" class="inline-flex items-center gap-1 py-2 transition <?= is_current_page('produk.php') ?>">
            Produk <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-muted"></i>
          </a>
          <div class="nav-panel w-[540px] p-4">
            <a href="produk.php" class="mb-3 flex items-center justify-between rounded-xl bg-accent-50 px-3 py-2 text-[13px] font-bold text-accent transition hover:bg-accent hover:text-white">
              <span>Semua Isuzu (14 Model Lengkap)</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="px-2 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">Pick-up &amp; ELF</p>
                <a href="produk.php?kategori=elf" class="block rounded-xl px-2.5 py-1.5 text-[13px] font-semibold text-accent hover:bg-accent-50">Semua Isuzu ELF</a>
                <a href="produk.php?slug=isuzu-traga" class="block rounded-xl px-2.5 py-1.5 text-[13px] font-medium hover:bg-surface-2">Isuzu Traga</a>
                <a href="produk.php?slug=isuzu-nlr" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu ELF 4 Ban (NLR)</a>
                <a href="produk.php?slug=isuzu-nmr" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu ELF 6 Ban (NMR)</a>
                <a href="produk.php?slug=isuzu-nlr-microbus" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu ELF Microbus</a>
                <a href="produk.php?slug=isuzu-nqr-bus" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu ELF NQR Bus</a>
                <a href="produk.php?slug=isuzu-nps-4x4" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu ELF NPS (4x4)</a>
              </div>
              <div>
                <p class="px-2 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">GIGA &amp; Passenger</p>
                <a href="produk.php?kategori=giga" class="block rounded-xl px-2.5 py-1.5 text-[13px] font-semibold text-accent hover:bg-accent-50">Semua Isuzu GIGA</a>
                <a href="produk.php?slug=isuzu-giga-frr" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu FRR 6 Ban</a>
                <a href="produk.php?slug=isuzu-giga-ftr" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu FTR 6 Ban</a>
                <a href="produk.php?slug=isuzu-giga-fvr" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu FVR 6 Ban</a>
                <a href="produk.php?slug=isuzu-giga-fvm" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu FVM 10 Ban</a>
                <a href="produk.php?slug=isuzu-giga-fvz" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu FVZ 10 Ban</a>
                <a href="produk.php?slug=isuzu-giga-tractor-head" class="block rounded-xl px-2.5 py-1.5 text-[13px] hover:bg-surface-2">Isuzu Tractor Head</a>
                <div class="mt-1.5 border-t border-line pt-1.5 flex gap-2">
                  <a href="produk.php?slug=isuzu-dmax" class="flex-1 rounded-xl px-2.5 py-1.5 text-[13px] font-medium hover:bg-surface-2">D-Max</a>
                  <a href="produk.php?slug=isuzu-mux" class="flex-1 rounded-xl px-2.5 py-1.5 text-[13px] font-medium hover:bg-surface-2">MU-X</a>
                </div>
              </div>
            </div>
          </div>
        </li>

        <li class="nav-dropdown">
          <a href="promo.php" class="inline-flex items-center gap-1 py-2 transition <?= is_current_page('promo.php') ?>">
            Promo <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-muted"></i>
          </a>
          <div class="nav-panel">
            <a href="promo.php" class="block rounded-xl px-3 py-2 text-[13px] font-semibold text-accent hover:bg-accent-50">Semua Promo 2026</a>
            <a href="promo.php?tipe=traga" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo Isuzu Traga</a>
            <a href="promo.php?tipe=nlr" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo Isuzu NLR</a>
            <a href="promo.php?tipe=nmr" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo Isuzu NMR</a>
            <a href="promo.php?tipe=microbus" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo ELF Microbus</a>
            <a href="promo.php?tipe=nqr" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo Medium Bus</a>
            <a href="promo.php?tipe=giga" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Promo Isuzu GIGA</a>
          </div>
        </li>

        <li><a class="transition <?= is_current_page('dana-tunai.php') ?>" href="dana-tunai.php">Dana Tunai</a></li>

        <li class="nav-dropdown">
          <a href="business-hub.php" class="inline-flex items-center gap-1 py-2 transition <?= is_current_page('business-hub.php') ?>">
            Business Hub <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-muted"></i>
          </a>
          <div class="nav-panel">
            <a href="business-hub.php" class="block rounded-xl px-3 py-2 text-[13px] font-semibold text-accent hover:bg-accent-50">Semua Sektor Bisnis</a>
            <a href="business-hub.php?sektor=fmcg" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Distribusi FMCG</a>
            <a href="business-hub.php?sektor=logistik" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Logistik Indonesia</a>
            <a href="business-hub.php?sektor=retail" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Retail Business Hub</a>
            <a href="business-hub.php?sektor=ecommerce" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">E-Commerce Fulfillment</a>
          </div>
        </li>

        <li><a class="transition <?= is_current_page('daftar-harga.php') ?>" href="daftar-harga.php">Price List</a></li>
        <li><a class="transition <?= is_current_page('brosur.php') ?>" href="brosur.php">Brosur</a></li>

        <li class="nav-dropdown">
          <a href="simulasi-kredit.php" class="inline-flex items-center gap-1 py-2 transition">
            Tools <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-muted"></i>
          </a>
          <div class="nav-panel">
            <a href="kalkulator-bbm.php" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Kalkulator BBM Solar</a>
            <a href="simulasi-kredit.php" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Simulasi Kredit</a>
            <a href="isuzu-advisor.php" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Isuzu Advisor</a>
            <a href="tender.php" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Form Tender Armada</a>
            <a href="wawasan.php" class="block rounded-xl px-3 py-1.5 text-[13px] hover:bg-surface-2">Wawasan Niaga</a>
          </div>
        </li>

        <li><a class="transition <?= is_current_page('kontak.php') ?>" href="kontak.php">Kontak</a></li>
      </ul>

      <div class="flex items-center gap-2">
        <button type="button" data-blur-toggle aria-pressed="true" title="Hidupkan atau matikan efek blur saat scroll"
          class="inline-flex h-10 items-center gap-1.5 rounded-full border border-line bg-white/90 px-3 text-[12px] font-semibold text-ink shadow-xs transition hover:border-ink">
          <span data-blur-dot class="h-2 w-2 rounded-full bg-accent transition-colors"></span>
          <i data-lucide="sparkles" data-blur-icon-on class="h-3.5 w-3.5 text-accent"></i>
          <i data-lucide="eye-off" data-blur-icon-off class="hidden h-3.5 w-3.5 text-muted"></i>
          <span data-blur-label class="whitespace-nowrap">Blur: ON</span>
        </button>
        <button type="button" data-theme-toggle aria-pressed="false" title="Ganti Tema Warna Website"
          class="inline-flex h-10 items-center gap-1.5 rounded-full border border-line bg-surface-2 px-3.5 text-[12px] font-semibold text-ink transition hover:border-ink">
          <i data-lucide="sun" data-icon-light class="h-4 w-4 text-accent"></i>
          <i data-lucide="palette" data-icon-maroon class="hidden h-4 w-4 text-accent"></i>
          <span data-theme-label class="hidden sm:inline">Tema Putih</span>
        </button>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn-gradient hidden sm:inline-flex">
          Konsultasi WA <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
        <button type="button" class="grid h-10 w-10 place-items-center rounded-full bg-white shadow-xs xl:hidden" aria-label="Buka menu navigasi" data-menu-open>
          <i data-lucide="menu" class="h-5 w-5"></i>
        </button>
      </div>
    </nav>
  </header>

  <!-- ================= MOBILE SLIDE-OVER DRAWER ================= -->
  <div id="mobile-drawer" class="fixed inset-0 z-50 hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" data-menu-close></div>
    <aside class="absolute inset-y-2 right-2 flex w-[min(88vw,380px)] flex-col justify-between overflow-y-auto rounded-[24px] bg-white p-6 shadow-float">
      <div>
        <div class="flex items-center justify-between">
          <img src="assets/img/logo-zirang-isuzu.png" alt="<?= e(DEALER_NAME) ?>" class="h-10 w-auto">
          <button type="button" class="btn-icon h-10 w-10 border border-line" data-menu-close aria-label="Tutup menu">
            <i data-lucide="x" class="h-5 w-5"></i>
          </button>
        </div>
        <nav class="mt-6 flex flex-col divide-y divide-[var(--line)] text-[16px] font-semibold">
          <a href="index.php" class="py-3">Home</a>
          <a href="produk.php" class="py-3">Produk Isuzu (14 Model)</a>
          <a href="promo.php" class="py-3">Promo 2026</a>
          <a href="dana-tunai.php" class="py-3">Dana Tunai Truk</a>
          <a href="business-hub.php" class="py-3">Business Hub</a>
          <a href="daftar-harga.php" class="py-3">Daftar Harga (Price List)</a>
          <a href="brosur.php" class="py-3">Brosur Terbaru</a>
          <a href="simulasi-kredit.php" class="py-3">Simulasi Kredit</a>
          <a href="kalkulator-bbm.php" class="py-3">Kalkulator BBM Solar</a>
          <a href="isuzu-advisor.php" class="py-3">Isuzu Advisor</a>
          <a href="tender.php" class="py-3">Form Tender Armada</a>
          <a href="wawasan.php" class="py-3">Wawasan Niaga</a>
          <a href="kontak.php" class="py-3">Kontak Dealer Depok</a>
        </nav>
      </div>
      <div class="space-y-2.5 pt-6">
        <button type="button" data-blur-toggle aria-pressed="true" class="btn btn-outline w-full">
          <span data-blur-dot class="h-2 w-2 rounded-full bg-accent transition-colors"></span>
          <i data-lucide="sparkles" data-blur-icon-on class="h-4 w-4 text-accent"></i>
          <i data-lucide="eye-off" data-blur-icon-off class="hidden h-4 w-4 text-muted"></i>
          <span data-blur-label>Blur Scroll: ON</span>
        </button>
        <button type="button" data-theme-toggle aria-pressed="false" class="btn btn-outline w-full">
          <i data-lucide="sun" data-icon-light class="h-4 w-4 text-accent"></i>
          <i data-lucide="palette" data-icon-maroon class="hidden h-4 w-4 text-accent"></i>
          <span data-theme-label>Tema Putih</span>
        </button>
        <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-accent w-full">
          Chat WhatsApp <?= e(PHONE_DISPLAY) ?> <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
        <a href="simulasi-kredit.php" class="btn btn-outline w-full">Hitung Simulasi Kredit</a>
      </div>
    </aside>
  </div>
