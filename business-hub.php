<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$sektor = $_GET['sektor'] ?? '';
$page_title = 'Business Hub â€” Solusi Armada Industri | ' . SITE_NAME;
$page_desc  = 'Rekomendasi armada Isuzu untuk sektor FMCG, Logistik Indonesia, Retail, dan E-Commerce Fulfillment Hub.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Business Hub</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Solusi Armada per Sektor Bisnis</h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Setiap industri memiliki kebutuhan tonase, dimensi karoseri, dan ritme distribusi berbeda. Pilih sektor usaha Anda untuk melihat rekomendasi unit Isuzu paling efisien.</p>

      <div class="mt-6 flex flex-wrap gap-2">
        <a href="business-hub.php" class="btn btn-sm <?= $sektor === '' ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>">Semua Sektor</a>
        <?php foreach ($BUSINESS_SECTORS as $bs): ?>
          <a href="business-hub.php?sektor=<?= e($bs['id']) ?>" class="btn btn-sm <?= $sektor === $bs['id'] ? 'btn-dark' : 'bg-white border border-line text-ink-2' ?>"><?= e($bs['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2" data-filter-grid="sektor">
      <?php foreach ($BUSINESS_SECTORS as $bs):
        if ($sektor !== '' && $bs['id'] !== $sektor) continue;
      ?>
        <article data-filter-value="<?= e($bs['id']) ?>" class="flex flex-col justify-between overflow-hidden rounded-[26px] border border-line bg-white shadow-xs">
          <div>
            <div class="aspect-[16/9] overflow-hidden bg-surface-2">
              <img src="<?= e($bs['image']) ?>" alt="<?= e($bs['title']) ?>" loading="lazy" class="h-full w-full object-cover">
            </div>
            <div class="p-7">
              <h2 class="font-display text-2xl font-bold"><?= e($bs['title']) ?></h2>
              <p class="mt-2 text-[14px] leading-relaxed text-muted"><?= e($bs['tagline']) ?></p>

              <div class="mt-5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Rekomendasi Armada</p>
                <div class="mt-2.5 flex flex-wrap gap-2">
                  <?php foreach ($bs['models'] as $m): ?>
                    <span class="rounded-full bg-surface-2 px-3 py-1 text-[12px] font-semibold text-ink"><?= e($m) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <ul class="mt-5 space-y-2 border-t border-line pt-4 text-[13px] text-ink-2">
                <?php foreach ($bs['benefits'] as $b): ?>
                  <li class="flex items-start gap-2"><i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i><span><?= e($b) ?></span></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <div class="flex gap-3 border-t border-line bg-surface-2 px-7 py-4">
            <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi armada untuk sektor ' . $bs['title'])) ?>" target="_blank" rel="noopener" class="btn btn-accent btn-sm">Konsultasi Fleet</a>
            <a href="tender.php" class="btn btn-outline btn-sm">Form Tender B2B</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

