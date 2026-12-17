<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$tipe = $_GET['tipe'] ?? '';
$page_title = 'Promo Isuzu Terbaru 2026 | ' . SITE_NAME;
$page_desc  = 'Promo DP ringan, cicilan hemat, cashback fleet, dan paket karoseri Isuzu 2026 dari Dealer Isuzu Depok.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <!-- Dark Promo Hero -->
    <div class="relative overflow-hidden rounded-[28px] bg-dark p-8 text-white sm:p-12" style="background:radial-gradient(90% 100% at 85% 40%, rgba(var(--accent-rgb),.38), #141417 58%, #0B0B0D 100%);">
      <span class="glass-dark inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-medium">
        <i data-lucide="zap" class="h-3.5 w-3.5 text-accent"></i> Program 2026 Â· <?= e(BRANCH_NAME) ?>
      </span>
      <h1 class="mt-4 font-display text-[clamp(2rem,4.5vw,3.5rem)] font-bold leading-[1] tracking-[-0.035em]">
        Promo Isuzu Terbaru 2026
      </h1>
      <p class="mt-3 max-w-2xl text-[15px] text-white/75">
        Penawaran DP ringan, subsidi bunga, gratis servis berkala, dan paket karoseri siap kerja untuk seluruh lini kendaraan niaga Isuzu.
      </p>
      <div class="mt-7 flex flex-wrap gap-2">
        <a href="promo.php" class="btn btn-sm <?= $tipe === '' ? 'btn-accent' : 'bg-white/10 text-white hover:bg-white/20' ?>">Semua Promo</a>
        <?php foreach ($ISUZU_PROMOS as $p): ?>
          <a href="promo.php?tipe=<?= e($p['id']) ?>" class="btn btn-sm <?= $tipe === $p['id'] ? 'btn-accent' : 'bg-white/10 text-white hover:bg-white/20' ?>"><?= e(str_replace('Promo Isuzu ', '', $p['title'])) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Promo Grid -->
    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-filter-grid="tipe">
      <?php foreach ($ISUZU_PROMOS as $p):
        if ($tipe !== '' && $p['id'] !== $tipe) continue;
      ?>
        <article data-filter-value="<?= e($p['id']) ?>" class="flex flex-col justify-between overflow-hidden rounded-[24px] border border-line bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-float">
          <div>
            <div class="relative aspect-[16/10] overflow-hidden bg-surface-2">
              <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy" class="h-full w-full object-cover">
              <span class="absolute left-4 top-4 rounded-full bg-dark/85 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm"><?= e($p['badge']) ?></span>
            </div>
            <div class="p-6">
              <h2 class="font-display text-xl font-bold"><?= e($p['title']) ?></h2>
              <p class="mt-1 text-[13px] font-medium text-accent"><?= e($p['subtitle']) ?></p>
              <ul class="mt-4 space-y-2 text-[13px] text-ink-2">
                <?php foreach ($p['highlights'] as $h): ?>
                  <li class="flex items-start gap-2">
                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-success"></i>
                    <span><?= e($h) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <div class="flex gap-2 border-t border-line p-5">
            <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya mau klaim ' . $p['title'])) ?>" target="_blank" rel="noopener" class="btn btn-accent flex-1">Klaim Promo</a>
            <a href="produk.php?slug=<?= e($p['model_slug']) ?>" class="btn btn-outline">Detail Unit</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

