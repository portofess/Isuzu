<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$slug = $_GET['slug'] ?? '';
$article = null;
if ($slug !== '') {
    foreach ($ARTICLES as $a) {
        if ($a['slug'] === $slug) {
            $article = $a;
            break;
        }
    }
}

$page_title = $article ? ($article['title'] . ' | ' . SITE_NAME) : ('Wawasan Niaga | ' . SITE_NAME);
$page_desc  = $article ? $article['excerpt'] : 'Artikel, tips karoseri, dan panduan spesifikasi armada Isuzu untuk bisnis Anda.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <?php if ($article): ?>
      <div class="mx-auto max-w-3xl">
        <a href="wawasan.php" class="inline-flex items-center gap-1.5 text-[13px] font-medium text-muted hover:text-ink">
          <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Wawasan Niaga
        </a>
        <span class="mt-6 inline-block rounded-full bg-accent-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-accent"><?= e($article['category']) ?></span>
        <h1 class="mt-3 font-display text-[clamp(1.8rem,4vw,2.8rem)] font-bold leading-[1.1] tracking-[-0.03em]"><?= e($article['title']) ?></h1>

        <div class="mt-6 overflow-hidden rounded-[24px] bg-surface-2">
          <img src="<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>" class="w-full object-cover">
        </div>

        <div class="mt-8 space-y-5 text-[16px] leading-relaxed text-ink-2">
          <?php foreach ($article['content'] as $para): ?>
            <p><?= e($para) ?></p>
          <?php endforeach; ?>
        </div>

        <div class="mt-10 rounded-[24px] bg-surface-2 p-7">
          <h2 class="font-display text-xl font-bold">Butuh Penawaran &amp; Konsultasi Karoseri?</h2>
          <p class="mt-1 text-[14px] text-muted">Tim <?= e(DEALER_NAME) ?> â€” <?= e(SITE_NAME) ?> siap membantu hitungan harga OTR &amp; karoseri sesuai kebutuhan Anda.</p>
          <div class="mt-5 flex flex-wrap gap-3">
            <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya baru membaca artikel "' . $article['title'] . '" dan ingin konsultasi unit.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">Chat WhatsApp <?= e(PHONE_DISPLAY) ?></a>
            <a href="daftar-harga.php" class="btn btn-outline">Cek Daftar Harga</a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="rounded-[28px] studio-bg p-8 sm:p-12">
        <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Wawasan Niaga</span>
        <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Artikel &amp; Panduan Niaga Isuzu</h1>
        <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Informasi lengkap seputar harga karoseri box, freezer, losbak, hingga perbandingan truk CDE vs CDD.</p>
      </div>

      <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($ARTICLES as $art): ?>
          <article class="group flex flex-col overflow-hidden rounded-[22px] border border-line bg-white transition hover:-translate-y-1 hover:shadow-float">
            <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="aspect-[16/10] overflow-hidden bg-surface-3">
              <img src="<?= e($art['image']) ?>" alt="<?= e($art['title']) ?>" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            </a>
            <div class="flex flex-1 flex-col justify-between p-6">
              <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-accent"><?= e($art['category']) ?></span>
                <h2 class="mt-2 font-display text-lg font-bold leading-snug">
                  <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="hover:text-accent"><?= e($art['title']) ?></a>
                </h2>
                <p class="mt-2 text-[13px] leading-relaxed text-muted"><?= e($art['excerpt']) ?></p>
              </div>
              <a href="wawasan.php?slug=<?= e($art['slug']) ?>" class="mt-4 inline-flex items-center gap-1 text-[13px] font-semibold text-ink hover:text-accent">
                Baca artikel <i data-lucide="arrow-right" class="h-4 w-4"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

