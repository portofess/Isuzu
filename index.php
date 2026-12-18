<?php
$page_title = 'Dealer Isuzu Depok | Zirang Isuzu — Sales Isuzu Indonesia';
$page_desc  = 'Partner terpercaya Dealer Resmi Isuzu Depok (www.salesisuzuindonesia.com). Promo 2026, daftar harga, simulasi kredit, brosur, dan pengadaan armada.';
require_once __DIR__ . '/includes/header.php';
?>

<main id="beranda" class="pb-10">
  <!-- ================= OPENING GSAP WORDLOADER (Logo Zirang Isuzu -> Sales Isuzu Indonesia) ================= -->
  <div id="site-opening" class="fixed inset-0 z-50 flex flex-col items-center justify-center px-6 text-center" aria-label="Opening Sales Isuzu Indonesia">
    <div class="relative flex h-28 w-full max-w-2xl items-center justify-center">
      <!-- Stage 1: Logo Zirang Isuzu transparan tanpa kotak putih -->
      <div id="opening-logo" class="absolute flex items-center justify-center opacity-0">
        <img src="assets/img/logo-zirang-isuzu.png" alt="<?= e(DEALER_NAME) ?>" class="h-20 sm:h-24 w-auto object-contain">
      </div>

      <!-- Stage 2: Tulisan per karakter "SALES ISUZU INDONESIA" (WordLoader) -->
      <div class="opening-word absolute flex flex-wrap items-center justify-center gap-x-[0.3em] font-display text-[clamp(1.35rem,4vw,2.6rem)] font-bold uppercase tracking-[0.14em]" aria-label="Sales Isuzu Indonesia">
        <?php foreach (explode(' ', 'SALES ISUZU INDONESIA') as $w): ?>
          <span class="inline-flex">
            <?php foreach (str_split($w) as $ch): ?>
              <span class="char opacity-0"><?= e($ch) ?></span>
            <?php endforeach; ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- ================= HERO-01: Maroon Gradasi / Putih Studio + Giant Wordmark ================= -->
  <section class="maroon-hero relative overflow-hidden pt-28 sm:pt-32">
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
      <div class="relative">
        <!-- Eyebrow di atas wordmark (normal flow, anti-tabrak) -->
        <div class="mb-3 flex flex-wrap items-center gap-2.5">
          <span class="theme-hero-badge inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-[12px] font-semibold tracking-wider text-white backdrop-blur-md">
            <span class="badge-dot h-2 w-2 rounded-full bg-white"></span>
            <?= e(BRANCH_NAME) ?> · <?= e(SITE_NAME) ?>
          </span>
          <span class="theme-hero-badge hidden rounded-full border border-white/20 px-3.5 py-1.5 text-[12px] font-medium text-white/85 sm:inline-flex">
            <?= e(SITE_DOMAIN) ?>
          </span>
        </div>

        <h1 class="select-none font-display text-[clamp(4.6rem,21vw,18rem)] font-bold leading-[.84] tracking-[-0.055em] watermark-light" aria-label="Partner Terpercaya Dealer Isuzu Depok">
          ISUZU
        </h1>

        <!-- Vercel: Foto showroom penuh dengan stroke putih -->
        <div class="hero-media-vercel relative mt-2 sm:-mt-[4vw] ml-auto w-full lg:-mt-[8vw] lg:w-[64%]">
          <div class="overflow-hidden rounded-[22px] sm:rounded-[28px] border-[3px] sm:border-4 border-white bg-white shadow-float">
            <img src="assets/img/hero-showroom.jpg" alt="Showroom Resmi Zirang Isuzu — Dealer Isuzu Depok" class="block w-full h-auto object-cover" fetchpriority="high">
          </div>
        </div>

        <!-- GitHub Pages: Gambar jajaran mobil Isuzu berwarna-warni & transparan (lebih besar) -->
        <div class="hero-media-github relative mt-2 sm:-mt-[6vw] ml-auto w-full lg:-mt-[10vw] lg:w-[78%]">
          <span class="floor-shadow"></span>
          <img src="assets/img/hero-lineup-color.png" alt="Jajaran Lengkap Kendaraan Isuzu — D-Max, MU-X, Traga, ELF, dan GIGA" class="car-shadow relative z-10 w-full h-auto object-contain" fetchpriority="high">
        </div>
      </div>

      <div class="relative z-20 grid gap-10 pb-14 pt-6 lg:pt-8 lg:grid-cols-[1fr_1.35fr] lg:items-end lg:pb-20">
        <div>
          <h2 class="theme-on-canvas font-display text-[clamp(1.7rem,3vw,2.6rem)] font-bold leading-[1.08] tracking-[-0.025em] text-white">
            Partner Terpercaya<br><span class="theme-on-canvas-muted text-white/80">Dealer Isuzu Depok.</span>
          </h2>
          <div class="theme-on-canvas-muted mt-4 flex flex-wrap gap-x-5 gap-y-2 text-[12px] text-white/85">
            <span class="inline-flex items-center gap-1.5"><i data-lucide="circle-check" class="h-3.5 w-3.5 text-current"></i>Tanpa Biaya Konsultasi</span>
            <span class="inline-flex items-center gap-1.5"><i data-lucide="circle-check" class="h-3.5 w-3.5 text-current"></i>Unit Euro 4 Ready Stock</span>
            <span class="inline-flex items-center gap-1.5"><i data-lucide="circle-check" class="h-3.5 w-3.5 text-current"></i>Jabodetabek &amp; Nasional</span>
          </div>
          <div class="mt-6 flex flex-wrap gap-3">
            <a class="btn btn-light theme-btn-primary" href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi pembelian unit Isuzu.')) ?>" target="_blank" rel="noopener">
              Konsultasi Gratis <i data-lucide="arrow-right" class="h-4 w-4 text-accent"></i>
            </a>
            <a class="btn btn-outline-white theme-btn-secondary" href="#lini-produk">Lihat 14 Model</a>
          </div>
        </div>

        <!-- SPEC-01: Spec Strip 4 Kolom -->
        <dl class="theme-hero-spec grid grid-cols-2 gap-y-6 rounded-[24px] border border-white/15 bg-black/20 p-5 backdrop-blur-md sm:grid-cols-4 sm:divide-x sm:divide-white/15">
          <div class="sm:px-5 first:sm:pl-2">
            <dt class="text-[11px] text-white/70">Varian Tersedia</dt>
            <dd class="tabular mt-1 font-display text-[clamp(1.4rem,2vw,2rem)] font-semibold text-white">14 Model</dd>
          </div>
          <div class="sm:px-5">
            <dt class="text-[11px] text-white/70">Harga Mulai</dt>
            <dd class="tabular mt-1 font-display text-[clamp(1.4rem,2vw,2rem)] font-semibold text-white">290 Jt</dd>
          </div>
          <div class="sm:px-5">
            <dt class="text-[11px] text-white/70">Garansi Mesin</dt>
            <dd class="tabular mt-1 font-display text-[clamp(1.4rem,2vw,2rem)] font-semibold text-white">3 Tahun</dd>
          </div>
          <div class="sm:px-5">
            <dt class="text-[11px] text-white/70">Respon Cepat</dt>
            <dd class="tabular mt-1 font-display text-[clamp(1.4rem,2vw,2rem)] font-semibold text-white">24 Jam</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  <!-- ================= LAPISAN PUTIH 1: Statement & Promo 2026 ================= -->
  <section class="layer-white mx-3 my-6 px-5 py-14 sm:mx-5 sm:px-8 lg:mx-8 lg:my-10 lg:px-12 lg:py-20" data-reveal>
    <div class="mx-auto grid max-w-container gap-6 lg:grid-cols-[1fr_1.45fr]">
      <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent"><?= e(DEALER_NAME) ?> · <?= e(SITE_NAME) ?></p>
        <div class="mt-4 hidden h-[2px] w-40 bg-surface-3 lg:block">
          <div class="h-full w-1/3 bg-accent"></div>
        </div>
      </div>
      <div>
        <p class="balance font-display text-[clamp(1.4rem,2.5vw,2.15rem)] font-medium leading-[1.24] tracking-[-0.02em] text-ink">
          Setiap armada niaga dan kendaraan operasional Isuzu dirancang untuk efisiensi solar maksimal,
          <span class="text-muted">suku cadang mudah, serta dukungan karoseri resmi satu pintu dari Depok untuk seluruh Indonesia.</span>
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
          <a class="btn btn-sm btn-accent" href="promo.php">Lihat Promo 2026</a>
          <a class="btn btn-sm btn-outline" href="daftar-harga.php">Cek Daftar Harga</a>
        </div>
      </div>
    </div>

    <!-- PROMO-01: Gambar Baru Tanpa Watermark/Teks -->
    <div class="mx-auto mt-12 grid max-w-container gap-4 lg:grid-cols-[1.35fr_1fr]">
      <a href="promo.php" class="group relative flex min-h-[340px] flex-col justify-between overflow-hidden rounded-[28px] bg-dark p-7 text-white sm:p-10">
        <img src="assets/img/promo-banner.png" alt="Promo Isuzu Terbaru 2026" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
        <div class="promo-banner-overlay absolute inset-0"></div>
        <div class="relative flex items-center justify-between">
          <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/80">PROMO ISUZU TERBARU 2026</span>
          <span class="glass-dark inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-medium">
            <i data-lucide="zap" class="h-3.5 w-3.5 text-white"></i> Waktu terbatas
          </span>
        </div>
        <div class="relative mt-8 max-w-md">
          <h2 class="font-display text-[clamp(2rem,4.5vw,3.3rem)] font-bold leading-[.98] tracking-[-0.035em]">
            DP Ringan<br>Angsuran Hemat<br><span class="text-white/65">Siap Jalan</span>
          </h2>
          <p class="mt-4 text-[14px] leading-relaxed text-white/85">
            Program pembiayaan khusus Traga, ELF NLR/NMR, Microbus, Medium Bus, hingga GIGA Series untuk usaha &amp; korporat.
          </p>
          <span class="mt-6 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-ink transition group-hover:translate-x-1">
            <i data-lucide="arrow-right" class="h-5 w-5"></i>
          </span>
        </div>
      </a>

      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
        <?php foreach (array_slice($ISUZU_PROMOS, 0, 2) as $promo): ?>
          <a href="promo.php?tipe=<?= e($promo['id']) ?>" class="group flex items-center justify-between gap-4 rounded-[24px] border border-line bg-surface-2 p-6 transition hover:-translate-y-0.5 hover:bg-white hover:shadow-card">
            <div>
              <span class="inline-flex rounded-full bg-accent-50 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-accent"><?= e($promo['badge']) ?></span>
              <h3 class="mt-2 font-display text-lg font-bold text-ink"><?= e($promo['title']) ?></h3>
              <p class="mt-1 text-[13px] text-muted"><?= e($promo['subtitle']) ?></p>
            </div>
            <span class="btn-icon shrink-0 border border-line group-hover:bg-accent group-hover:text-white">
              <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= SECTION MAROON: Lini 14 Model Isuzu ================= -->
  <section id="lini-produk" class="py-12 lg:py-16" data-reveal>
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
      <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
          <span class="theme-hero-badge inline-flex h-7 items-center rounded-full border border-white/25 bg-white/10 px-3 text-[11px] font-medium text-white backdrop-blur-sm">Katalog Lengkap</span>
          <h2 class="theme-on-canvas mt-3 font-display text-[clamp(1.8rem,3.4vw,2.75rem)] font-semibold tracking-[-0.03em] text-white">
            Seluruh Lini Isuzu di <?= e(BRANCH_NAME) ?>
          </h2>
        </div>

        <div class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4 lg:mx-0 lg:px-0" role="tablist" aria-label="Filter lini produk Isuzu" data-filter-group="models">
          <button role="tab" aria-selected="true" data-filter="all" class="h-10 shrink-0 rounded-full bg-dark px-4 text-[13px] font-medium text-white transition">✦ Semua (14)</button>
          <button role="tab" aria-selected="false" data-filter="pickup" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2 transition hover:border-ink">Pick-up</button>
          <button role="tab" aria-selected="false" data-filter="elf" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2 transition hover:border-ink">ELF &amp; Bus</button>
          <button role="tab" aria-selected="false" data-filter="giga" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2 transition hover:border-ink">GIGA Series</button>
          <button role="tab" aria-selected="false" data-filter="suv" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2 transition hover:border-ink">D-Max &amp; MU-X</button>
        </div>
      </div>

      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-filter-items="models">
        <?php foreach ($ISUZU_MODELS as $model): ?>
          <article data-cat="<?= e($model['category']) ?>" class="group flex flex-col justify-between rounded-[22px] bg-white p-5 text-ink shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-float">
            <div>
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted"><?= e($model['category_label']) ?></p>
                  <h3 class="mt-0.5 font-display text-lg font-bold text-ink"><?= e($model['name']) ?></h3>
                </div>
                <?php if ($model['badge'] !== ''): ?>
                  <span class="shrink-0 rounded-full bg-accent-50 px-2.5 py-1 text-[10px] font-semibold text-accent"><?= e($model['badge']) ?></span>
                <?php endif; ?>
              </div>
              <p class="mt-1 text-[12px] text-muted">Mulai <span class="tabular font-semibold text-ink"><?= e(format_rupiah($model['price_start'])) ?></span></p>

              <div class="my-4 aspect-[16/10] overflow-hidden rounded-2xl bg-surface-2">
                <img src="<?= e($model['image']) ?>" alt="<?= e($model['name']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
            </div>

            <div>
              <dl class="grid grid-cols-3 gap-2 border-t border-line pt-3.5 text-center">
                <?php foreach ($model['mini_specs'] as $ms): ?>
                  <div class="flex flex-col-reverse">
                    <dt class="text-[10px] text-muted"><?= e($ms['label']) ?></dt>
                    <dd class="tabular text-[12px] font-bold text-ink"><?= e($ms['value']) ?></dd>
                  </div>
                <?php endforeach; ?>
              </dl>
              <a href="produk.php?slug=<?= e($model['slug']) ?>" class="btn btn-outline mt-4 w-full">Detail &amp; Harga</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= LAPISAN PUTIH 2: Bento Layanan & Tools + Hotspot ================= -->
  <section class="layer-white mx-3 my-6 px-5 py-14 sm:mx-5 sm:px-8 lg:mx-8 lg:my-10 lg:px-12 lg:py-20" data-reveal>
    <div class="mx-auto max-w-container">
      <div class="mx-auto max-w-3xl text-center">
        <span class="inline-flex h-7 items-center rounded-full bg-surface-2 px-3 text-[11px] font-semibold text-accent">Layanan &amp; Tools</span>
        <h2 class="balance mt-4 font-display text-[clamp(1.7rem,3.2vw,2.6rem)] font-semibold leading-[1.15] tracking-[-0.025em] text-ink">
          Semua yang Anda Butuhkan Sebelum Membeli
        </h2>
      </div>

      <div class="mt-10 grid gap-4 md:grid-cols-3">
        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] bg-surface-2 p-7 text-center">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[12px] font-bold text-ink shadow-xs">1</span>
          <div>
            <h3 class="font-display text-xl font-semibold text-ink">Daftar Harga Isuzu 2026</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-muted">Update harga OTR DKI Jakarta, Bodetabek, &amp; Off The Road lengkap 42 tipe.</p>
          </div>
          <a class="btn-gradient btn-sm" href="daftar-harga.php">Lihat Price List</a>
        </article>

        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] bg-surface-2 p-7 text-center">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[12px] font-bold text-ink shadow-xs">2</span>
          <div>
            <h3 class="font-display text-xl font-semibold text-ink">Brosur Isuzu Terbaru</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-muted">Unduh brosur resmi spesifikasi lengkap Traga, ELF, GIGA, D-Max &amp; MU-X.</p>
          </div>
          <a class="btn-gradient btn-sm" href="brosur.php">Buka Brosur</a>
        </article>

        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] studio-dark p-7 text-center text-white">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white/15 text-[12px] font-bold">3</span>
          <div>
            <h3 class="font-display text-xl font-semibold">Simulasi Kredit</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-white/80">Hitung estimasi uang muka (DP) &amp; angsuran bulanan sesuai tenor pilihan.</p>
          </div>
          <a class="btn btn-sm btn-light" href="simulasi-kredit.php">Hitung Cicilan</a>
        </article>

        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] studio-dark p-7 text-center text-white">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white/15 text-[12px] font-bold">4</span>
          <div>
            <h3 class="font-display text-xl font-semibold">Kalkulator BBM Solar</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-white/80">Proyeksikan biaya operasional solar harian dan bulanan armada bisnis Anda.</p>
          </div>
          <a class="btn btn-sm btn-light" href="kalkulator-bbm.php">Hitung BBM</a>
        </article>

        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] bg-surface-2 p-7 text-center">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[12px] font-bold text-ink shadow-xs">5</span>
          <div>
            <h3 class="font-display text-xl font-semibold text-ink">Isuzu Advisor</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-muted">Bingung pilih unit? Jawab 3 pertanyaan singkat untuk rekomendasi tipe paling pas.</p>
          </div>
          <a class="btn-gradient btn-sm" href="isuzu-advisor.php">Mulai Advisor</a>
        </article>

        <article class="flex min-h-[250px] flex-col items-center justify-between rounded-[22px] bg-surface-2 p-7 text-center">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[12px] font-bold text-ink shadow-xs">6</span>
          <div>
            <h3 class="font-display text-xl font-semibold text-ink">Form Tender Armada</h3>
            <p class="mx-auto mt-2 max-w-[28ch] text-[13px] text-muted">Pengadaan jumlah besar PT/CV, BUMN, atau instansi dengan harga khusus fleet.</p>
          </div>
          <a class="btn-gradient btn-sm" href="tender.php">Ajukan Tender</a>
        </article>
      </div>

      <!-- Hotspot Explorer -->
      <div class="mt-16 border-t border-line pt-14 text-center">
        <h2 class="font-display text-[clamp(1.75rem,3.2vw,2.5rem)] font-bold tracking-[-0.025em] text-ink">Keunggulan Rekayasa Isuzu</h2>
        <p class="mx-auto mt-2 max-w-xl text-[12px] uppercase leading-relaxed tracking-[0.14em] text-muted">
          Klik titik hotspot untuk melihat detail teknologi armada niaga Isuzu
        </p>

        <div role="tablist" class="mt-6 flex justify-center gap-8 text-[12px] font-semibold uppercase tracking-[0.18em]" data-hotspot-tabs>
          <button role="tab" aria-selected="true" data-angle="front" class="border-b-2 border-[var(--accent)] pb-2 text-ink">Kabin &amp; Depan</button>
          <button role="tab" aria-selected="false" data-angle="side" class="border-b-2 border-transparent pb-2 text-muted transition hover:text-ink">Sasis &amp; Rangka</button>
          <button role="tab" aria-selected="false" data-angle="rear" class="border-b-2 border-transparent pb-2 text-muted transition hover:text-ink">Mesin &amp; Karoseri</button>
        </div>

        <div class="relative mx-auto mt-8 max-w-4xl rounded-[24px] border border-line bg-surface-2 p-4 sm:p-6" data-hotspots>
          <div class="relative mx-auto flex aspect-[16/9] items-center justify-center overflow-hidden rounded-2xl bg-white">
            <img src="assets/img/models/elf-nmr.jpg" alt="Detail Truk Isuzu" class="h-full w-full object-cover opacity-95">
            <span id="hotspot-angle-label" class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-ink shadow-xs">KABIN &amp; DEPAN</span>

            <button type="button" class="hotspot" style="left:28%;top:48%" aria-expanded="false" aria-label="Kabin Hexapod"
              data-tip-title="Kabin Ergonomis" data-tip="Visibilitas luas dengan sudut pandang optimal dan posisi duduk nyaman untuk pengemudi jarak jauh."></button>
            <button type="button" class="hotspot" style="left:54%;top:62%" aria-expanded="false" aria-label="Mesin Common Rail Euro 4"
              data-tip-title="Mesin Common Rail Euro 4" data-tip="Pembakaran presisi, torsi melimpah di RPM rendah, dan konsumsi solar lebih hemat."></button>
            <button type="button" class="hotspot" style="left:75%;top:50%" aria-expanded="false" aria-label="Sasis Lurus Tebal"
              data-tip-title="Sasis Kokoh &amp; Fleksibel" data-tip="Desain sasis lurus memudahkan pemasangan karoseri box, losbak, freezer, hingga dump truck."></button>

            <div id="hotspot-tooltip" class="pointer-events-none absolute bottom-4 left-4 right-4 z-20 hidden rounded-2xl bg-dark p-4 text-left text-white shadow-float sm:left-auto sm:right-5 sm:max-w-xs">
              <p id="hotspot-tip-title" class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/75"></p>
              <p id="hotspot-tip-body" class="mt-1 text-[13px] leading-relaxed text-white"></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION MAROON / PUTIH: Stats Row ================= -->
  <section class="py-12 lg:py-16" data-reveal>
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
      <h2 class="theme-on-canvas text-center font-display text-2xl font-semibold tracking-[-0.02em] text-white">Keunggulan Bermitra dengan <?= e(DEALER_NAME) ?></h2>
      <dl class="theme-stats-list mt-10 grid grid-cols-2 gap-y-10 text-center lg:grid-cols-4 lg:divide-x lg:divide-white/20">
        <div class="flex flex-col-reverse">
          <dt class="theme-on-canvas-muted mt-2 text-[12px] text-white/75">tahun pengalaman niaga</dt>
          <dd class="theme-on-canvas tabular font-display text-[clamp(2.4rem,4.5vw,3.8rem)] font-light tracking-[-0.03em] text-white" data-count="15" data-suffix="+">15+</dd>
        </div>
        <div class="flex flex-col-reverse">
          <dt class="theme-on-canvas-muted mt-2 text-[12px] text-white/75">varian produk resmi</dt>
          <dd class="theme-on-canvas tabular font-display text-[clamp(2.4rem,4.5vw,3.8rem)] font-light tracking-[-0.03em] text-white" data-count="42" data-suffix="">42</dd>
        </div>
        <div class="flex flex-col-reverse">
          <dt class="theme-on-canvas-muted mt-2 text-[12px] text-white/75">karoseri rekanan resmi</dt>
          <dd class="theme-on-canvas tabular font-display text-[clamp(2.4rem,4.5vw,3.8rem)] font-light tracking-[-0.03em] text-white" data-count="20" data-suffix="+">20+</dd>
        </div>
        <div class="flex flex-col-reverse">
          <dt class="theme-on-canvas-muted mt-2 text-[12px] text-white/75">layanan purna jual</dt>
          <dd class="theme-on-canvas tabular font-display text-[clamp(2.4rem,4.5vw,3.8rem)] font-light tracking-[-0.03em] text-white" data-count="100" data-suffix="%">100%</dd>
        </div>
      </dl>
    </div>
  </section>

  <!-- TODO: Section Our Clients dikosongkan sementara sesuai arahan client -->

  <!-- ================= LAPISAN PUTIH 3: Wawasan Niaga (Foto Baru Profesional) & FAQ ================= -->
  <section class="layer-white mx-3 my-6 px-5 py-14 sm:mx-5 sm:px-8 lg:mx-8 lg:my-10 lg:px-12 lg:py-20" data-reveal>
    <div class="mx-auto max-w-container">
      <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
          <span class="inline-flex h-7 items-center rounded-full bg-surface-2 px-3 text-[11px] font-semibold text-accent">Wawasan Niaga</span>
          <h2 class="mt-3 font-display text-[clamp(1.75rem,3.2vw,2.5rem)] font-semibold tracking-[-0.03em] text-ink">Siap Tingkatkan Bisnis Anda?</h2>
        </div>
        <a href="wawasan.php" class="inline-flex items-center gap-1 text-[13px] font-semibold text-accent hover:underline">
          Semua artikel <i data-lucide="chevron-right" class="h-4 w-4"></i>
        </a>
      </div>

      <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($ARTICLES as $art): ?>
          <article class="group flex flex-col overflow-hidden rounded-[22px] border border-line bg-surface-2 transition hover:-translate-y-1 hover:bg-white hover:shadow-card">
            <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="aspect-[4/3] overflow-hidden bg-surface-3">
              <img src="<?= e($art['image']) ?>" alt="<?= e($art['title']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            </a>
            <div class="flex flex-1 flex-col justify-between p-6">
              <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-accent"><?= e($art['category']) ?></span>
                <h3 class="mt-2 font-display text-lg font-bold leading-snug text-ink">
                  <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="hover:text-accent"><?= e($art['title']) ?></a>
                </h3>
                <p class="mt-2 text-[13px] leading-relaxed text-muted"><?= e($art['excerpt']) ?></p>
              </div>
              <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="mt-4 inline-flex items-center gap-1 text-[13px] font-semibold text-ink hover:text-accent">
                Baca selengkapnya <i data-lucide="arrow-right" class="h-4 w-4"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- FAQ-01 -->
      <div class="mt-16 grid gap-10 border-t border-line pt-14 lg:grid-cols-[1fr_1.45fr]">
        <div class="flex flex-col justify-between gap-6">
          <div>
            <span class="inline-flex h-7 items-center rounded-full bg-surface-2 px-3 text-[11px] font-semibold text-accent">FAQ</span>
            <h2 class="mt-4 font-display text-[clamp(1.75rem,3.2vw,2.5rem)] font-semibold leading-[1.1] tracking-[-0.03em] text-ink">
              Tanya Jawab Seputar<br><?= e(BRANCH_NAME) ?>
            </h2>
          </div>
          <div class="rounded-[22px] bg-surface-2 p-6">
            <p class="font-display text-base font-semibold text-ink">Butuh hitungan kredit atau surat penawaran?</p>
            <p class="mt-1 text-[13px] text-muted">Hubungi tim <?= e(SITE_NAME) ?> langsung melalui WhatsApp tanpa biaya konsultasi.</p>
            <div class="mt-4 flex flex-wrap gap-2">
              <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-accent">
                WA <?= e(PHONE_DISPLAY) ?>
              </a>
              <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi pembelian unit Isuzu.', true)) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline">
                WA <?= e(PHONE_DISPLAY_2) ?>
              </a>
            </div>
          </div>
        </div>

        <div class="divide-y divide-[var(--line)] rounded-[24px] bg-surface-2 px-6 py-2" data-accordion>
          <?php foreach ($FAQS as $idx => $faq): ?>
            <details class="group py-4" <?= $idx === 0 ? 'open' : '' ?>>
              <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[15px] font-semibold text-ink">
                <span><span class="tabular mr-3 text-muted"><?= sprintf('%02d', $idx + 1) ?></span><?= e($faq['q']) ?></span>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white text-ink transition group-open:rotate-45"><i data-lucide="plus" class="h-4 w-4"></i></span>
              </summary>
              <p class="pt-3 text-[14px] leading-relaxed text-muted"><?= e($faq['a']) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION MAROON: Kunjungi Kami (Dealer Isuzu Depok) ================= -->
  <section class="py-8" data-reveal>
    <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
      <div class="theme-visit-card grid overflow-hidden rounded-[32px] border border-white/20 bg-black/30 text-white backdrop-blur-md lg:grid-cols-[1fr_1.15fr]">
        <div class="p-8 sm:p-10 lg:p-12">
          <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em]">Kunjungi Kami</span>
          <h2 class="mt-4 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-bold tracking-[-0.03em]"><?= e(BRANCH_NAME) ?></h2>
          <p class="mt-1 text-[14px] text-white/80"><?= e(DEALER_NAME) ?> — <?= e(SITE_DOMAIN) ?></p>

          <dl class="mt-8 space-y-5 text-[14px]">
            <div class="flex items-start gap-3.5">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="map-pin" class="h-5 w-5"></i></span>
              <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/70">Alamat</dt>
                <dd class="mt-0.5 font-medium"><?= e(SITE_ADDRESS) ?></dd>
              </div>
            </div>
            <div class="flex items-start gap-3.5">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="phone" class="h-5 w-5"></i></span>
              <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/70">Telepon &amp; WhatsApp</dt>
                <dd class="mt-0.5 flex flex-wrap gap-x-2 font-semibold">
                  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="hover:underline"><?= e(PHONE_DISPLAY) ?></a>
                  <span>/</span>
                  <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi pembelian unit Isuzu.', true)) ?>" target="_blank" rel="noopener" class="hover:underline"><?= e(PHONE_DISPLAY_2) ?></a>
                </dd>
              </div>
            </div>
            <div class="flex items-start gap-3.5">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="mail" class="h-5 w-5"></i></span>
              <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/70">Email</dt>
                <dd class="mt-0.5 flex flex-col gap-0.5 font-medium">
                  <a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:underline"><?= e(SITE_EMAIL) ?></a>
                  <a href="mailto:<?= e(SITE_EMAIL_2) ?>" class="hover:underline"><?= e(SITE_EMAIL_2) ?></a>
                </dd>
              </div>
            </div>
          </dl>

          <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= e(MAPS_LINK_URL) ?>" target="_blank" rel="noopener" class="btn btn-light">Buka Google Maps <i data-lucide="external-link" class="h-4 w-4"></i></a>
            <a href="kontak.php" class="btn btn-outline-white">Detail Kontak</a>
          </div>
        </div>

        <div class="min-h-[320px] bg-surface-3">
          <iframe title="Lokasi <?= e(BRANCH_NAME) ?>" src="<?= e(MAPS_EMBED_URL) ?>" class="h-full w-full min-h-[320px] border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
