<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Brosur Isuzu Terbaru 2026 | ' . SITE_NAME;
$page_desc  = 'Download brosur resmi 14 model Isuzu 2026 dari Sales Isuzu Indonesia (Zirang Isuzu â€” Dealer Isuzu Depok).';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Brosur Resmi 2026</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Brosur <?= e(SITE_NAME) ?></h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Dapatkan brosur spesifikasi teknis, dimensi karoseri, dan rasio gardan lengkap untuk seluruh tipe kendaraan Isuzu 2026.</p>
    </div>

    <!-- Kartu Brosur Gaya Screenshot 5 Client ("Sales Isuzu Indonesia / NAMA MODEL") -->
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($ISUZU_MODELS as $model): ?>
        <article class="flex flex-col justify-between overflow-hidden rounded-[24px] border border-line bg-white p-4 shadow-xs transition hover:-translate-y-1 hover:shadow-float">
          <div>
            <!-- Cover Merah Studio bertuliskan Sales Isuzu Indonesia -->
            <div class="relative flex aspect-[16/10] flex-col items-center justify-center overflow-hidden rounded-2xl p-6 text-center text-white" style="background:linear-gradient(135deg, #D90416 0%, #99000C 100%);">
              <?php if ($model['badge'] !== ''): ?>
                <span class="absolute left-3.5 top-3.5 rounded-md bg-black/25 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider"><?= e($model['badge']) ?></span>
              <?php endif; ?>
              <span class="rounded-lg bg-white px-3 py-1 font-display text-[13px] font-extrabold tracking-tight text-ink shadow-xs">
                <?= e(SITE_NAME) ?>
              </span>
              <p class="mt-2 font-display text-[clamp(1.6rem,3vw,2.2rem)] font-extrabold uppercase tracking-[0.06em]">
                <?= e($model['short']) ?>
              </p>
            </div>

            <div class="px-2 pt-4">
              <h2 class="font-display text-lg font-bold"><?= e($model['name']) ?> 2026</h2>
              <p class="mt-1 text-[13px] leading-relaxed text-muted"><?= e($model['tagline']) ?></p>

              <div class="mt-3 flex flex-wrap gap-1.5">
                <?php foreach ($model['mini_specs'] as $ms): ?>
                  <span class="rounded-md bg-accent-50 px-2.5 py-1 text-[11px] font-semibold text-accent"><?= e($ms['value']) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="mt-5 px-2 pb-2">
            <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, mohon kirimkan file PDF Brosur resmi ' . $model['name'] . ' 2026.')) ?>" target="_blank" rel="noopener" class="btn btn-accent w-full">
              <i data-lucide="download" class="h-4 w-4"></i> Download Brosur PDF
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

