<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$slug = $_GET['slug'] ?? '';
$kategori = $_GET['kategori'] ?? '';

$selectedModel = null;
if ($slug !== '') {
    foreach ($ISUZU_MODELS as $m) {
        if ($m['slug'] === $slug) {
            $selectedModel = $m;
            break;
        }
    }
}

if ($selectedModel) {
    $page_title = $selectedModel['name'] . ' â€” Spesifikasi & Harga 2026 | ' . SITE_NAME;
    $page_desc  = $selectedModel['tagline'];
} else {
    $page_title = 'Katalog Produk Isuzu 2026 | ' . SITE_NAME . ' â€” ' . BRANCH_NAME;
    $page_desc  = 'Daftar lengkap 14 model kendaraan niaga dan SUV Isuzu: Traga, ELF, GIGA, D-Max, dan MU-X.';
}
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <?php if ($selectedModel): ?>
    <!-- ================= DETAIL MODEL (Gaya R1 Kanan + R3 Studio) ================= -->
    <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal>
      <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
        <a href="produk.php" class="inline-flex items-center gap-1.5 text-[13px] font-medium text-muted hover:text-ink">
          <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Katalog Produk
        </a>

        <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1fr_1.1fr]">
          <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-accent"><?= e($selectedModel['category_label']) ?></p>
            <h1 class="mt-2 font-display text-[clamp(2.4rem,5vw,4.25rem)] font-bold leading-[.96] tracking-[-0.04em]">
              <?= e($selectedModel['name']) ?>
            </h1>
            <p class="mt-4 text-[15px] leading-relaxed text-ink-2"><?= e($selectedModel['description']) ?></p>

            <div class="mt-6 flex flex-wrap items-center gap-6 rounded-[20px] border border-line bg-white p-5 shadow-xs">
              <div>
                <p class="text-[11px] uppercase tracking-wider text-muted"><?= e($selectedModel['price_note']) ?></p>
                <p class="tabular mt-0.5 font-display text-2xl font-bold text-ink">Mulai <?= e(format_rupiah($selectedModel['price_start'])) ?></p>
              </div>
              <div class="flex flex-wrap gap-2 sm:ml-auto">
                <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya tertarik dengan unit ' . $selectedModel['name'] . '. Mohon info harga & promo.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">
                  Pesan / Konsultasi <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="simulasi-kredit.php" class="btn btn-outline">Simulasi Kredit</a>
              </div>
            </div>
          </div>

          <div class="relative overflow-hidden rounded-[28px] bg-white p-6 shadow-card">
            <span aria-hidden="true" class="watermark-dark pointer-events-none absolute inset-x-0 top-2 text-center font-display text-[clamp(3rem,8vw,6.5rem)] font-bold leading-none tracking-[-0.04em]"><?= e($selectedModel['short']) ?></span>
            <img src="<?= e($selectedModel['image']) ?>" alt="<?= e($selectedModel['name']) ?>" class="relative z-10 mx-auto aspect-[16/10] w-full rounded-2xl object-cover">
          </div>
        </div>
      </div>
    </section>

    <!-- SPEC-02: Spec Tile Grid 6 Kotak -->
    <section class="layer-white mx-3 my-6 px-5 py-12 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12" data-reveal>
      <div class="mx-auto max-w-container px-4 sm:px-6 lg:px-10">
        <div class="flex items-center justify-between">
          <h2 class="font-display text-2xl font-bold tracking-[-0.02em]">Spesifikasi Utama</h2>
          <a href="brosur.php" class="text-[13px] font-semibold text-accent hover:underline">Lihat Brosur 2026 â€º</a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
          <?php foreach ($selectedModel['specs'] as $sp): ?>
            <div class="rounded-2xl border border-line bg-surface-2 p-4">
              <i data-lucide="<?= e($sp['icon']) ?>" class="h-5 w-5 text-accent"></i>
              <p class="mt-3 text-[11px] text-muted"><?= e($sp['label']) ?></p>
              <p class="mt-0.5 text-[15px] font-semibold text-ink"><?= e($sp['value']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Tabel Varian Harga + Rekomendasi Karoseri -->
    <section class="layer-soft mx-3 my-6 px-5 py-12 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12" data-reveal>
      <div class="mx-auto grid max-w-container gap-8 px-4 sm:px-6 lg:grid-cols-[1.5fr_1fr] lg:px-10">
        <div class="rounded-[24px] border border-line bg-white p-6 shadow-xs sm:p-8">
          <h2 class="font-display text-xl font-bold">Daftar Harga Varian <?= e($selectedModel['name']) ?> (2026)</h2>
          <p class="mt-1 text-[13px] text-muted">Harga <?= e($selectedModel['price_note']) ?> â€” hubungi <?= e(PHONE_DISPLAY) ?> untuk diskon &amp; paket karoseri.</p>

          <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-[14px]">
              <thead class="border-b border-line text-[11px] uppercase tracking-wider text-muted">
                <tr>
                  <th class="py-3 pr-4">Tipe / Varian</th>
                  <th class="py-3 pr-4">DKI Jakarta</th>
                  <th class="py-3 pr-4">Bodetabek</th>
                  <th class="py-3 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[var(--line)]">
                <?php foreach ($selectedModel['variants'] as $v): ?>
                  <tr>
                    <td class="py-3.5 pr-4 font-semibold text-ink"><?= e($v['name']) ?></td>
                    <td class="tabular whitespace-nowrap py-3.5 pr-4"><?= e(format_rupiah($v['dki'])) ?></td>
                    <td class="tabular whitespace-nowrap py-3.5 pr-4"><?= e(format_rupiah($v['bodetabek'])) ?></td>
                    <td class="py-3.5 text-right">
                      <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya minta penawaran ' . $v['name'])) ?>" target="_blank" rel="noopener" class="text-[12px] font-semibold text-accent hover:underline">Minta Penawaran â€º</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="rounded-[24px] border border-line bg-white p-6 shadow-xs sm:p-8">
          <h2 class="font-display text-xl font-bold">Aplikasi Karoseri</h2>
          <p class="mt-1 text-[13px] text-muted">Tersedia pengurusan karoseri resmi satu pintu lengkap dengan SRUT.</p>
          <ul class="mt-5 space-y-3">
            <?php foreach ($selectedModel['karoseri'] as $k): ?>
              <li class="flex items-center gap-3 rounded-2xl bg-surface-2 px-4 py-3 text-[14px] font-medium">
                <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-accent"></i>
                <span><?= e($k) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi karoseri untuk ' . $selectedModel['name'])) ?>" target="_blank" rel="noopener" class="btn btn-dark mt-6 w-full">
            Konsultasi Karoseri <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
        </div>
      </div>
    </section>

  <?php else: ?>
    <!-- ================= KATALOG PRODUK TERFILTER ================= -->
    <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
      <div class="rounded-[28px] studio-bg p-8 sm:p-12">
        <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-medium text-muted shadow-xs">14 Model Resmi</span>
        <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Katalog Produk Isuzu 2026</h1>
        <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Pilih kategori atau klik salah satu model untuk melihat spesifikasi lengkap, varian harga DKI &amp; Bodetabek, serta opsi karoseri.</p>

        <div class="mt-6 flex flex-wrap gap-2">
          <a href="produk.php" class="btn btn-sm <?= $kategori === '' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">Semua (14)</a>
          <a href="produk.php?kategori=pickup" class="btn btn-sm <?= $kategori === 'pickup' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">Isuzu Traga</a>
          <a href="produk.php?kategori=elf" class="btn btn-sm <?= $kategori === 'elf' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">Isuzu ELF &amp; Bus</a>
          <a href="produk.php?kategori=giga" class="btn btn-sm <?= $kategori === 'giga' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">Isuzu GIGA</a>
          <a href="produk.php?kategori=suv" class="btn btn-sm <?= $kategori === 'suv' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">D-Max &amp; MU-X</a>
        </div>
      </div>

      <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-filter-grid="kategori">
        <?php foreach ($ISUZU_MODELS as $model):
          if ($kategori !== '' && $model['category'] !== $kategori) continue;
        ?>
          <article data-filter-value="<?= e($model['category']) ?>" class="group flex flex-col justify-between rounded-[22px] border border-line bg-white p-5 transition hover:-translate-y-1 hover:shadow-float">
            <div>
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-muted"><?= e($model['category_label']) ?></p>
                  <h2 class="mt-0.5 font-display text-lg font-bold"><?= e($model['name']) ?></h2>
                </div>
                <?php if ($model['badge'] !== ''): ?>
                  <span class="rounded-full bg-accent-50 px-2.5 py-1 text-[10px] font-semibold text-accent"><?= e($model['badge']) ?></span>
                <?php endif; ?>
              </div>
              <p class="mt-1 text-[12px] text-muted">Mulai <span class="tabular font-semibold text-ink"><?= e(format_rupiah($model['price_start'])) ?></span></p>
              <div class="my-4 aspect-[16/10] overflow-hidden rounded-2xl bg-surface-2">
                <img src="<?= e($model['image']) ?>" alt="<?= e($model['name']) ?>" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
              <p class="text-[13px] leading-relaxed text-muted"><?= e($model['tagline']) ?></p>
            </div>
            <a href="produk.php?slug=<?= e($model['slug']) ?>" class="btn btn-outline mt-5 w-full">Spesifikasi &amp; Harga</a>
          </article>
        <?php endforeach; ?>
      </div>
    </div></section>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

