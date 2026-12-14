<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Daftar Harga Isuzu 2026 Lengkap | ' . SITE_NAME . ' â€” ' . BRANCH_NAME;
$page_desc  = 'Daftar harga OTR DKI Jakarta, Bodetabek, dan Off The Road seluruh tipe Isuzu 2026: Traga, ELF, GIGA, D-Max, dan MU-X.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Price List 2026</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Daftar Harga Isuzu 2026</h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Harga indikasi DKI Jakarta &amp; Bodetabek untuk 42 varian resmi. Hubungi <?= e(PHONE_DISPLAY) ?> untuk harga nett, diskon fleet, dan paket karoseri.</p>

      <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="no-scrollbar flex gap-2 overflow-x-auto" role="tablist" data-filter-group="pricelist">
          <button role="tab" aria-selected="true" data-filter="all" class="h-10 shrink-0 rounded-full bg-dark px-4 text-[13px] font-medium text-white">Semua</button>
          <button role="tab" aria-selected="false" data-filter="pickup" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2">Traga</button>
          <button role="tab" aria-selected="false" data-filter="elf" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2">ELF &amp; Bus</button>
          <button role="tab" aria-selected="false" data-filter="giga" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2">GIGA</button>
          <button role="tab" aria-selected="false" data-filter="suv" class="h-10 shrink-0 rounded-full border border-line bg-white px-4 text-[13px] font-medium text-ink-2">D-Max &amp; MU-X</button>
        </div>

        <label class="flex h-11 w-full items-center gap-2 rounded-full border border-line bg-white px-4 lg:w-72">
          <i data-lucide="search" class="h-4 w-4 text-muted"></i>
          <input type="search" id="price-search" placeholder="Cari tipe (mis. NMR, Traga, FVR)..." class="w-full bg-transparent text-[13px] outline-none">
        </label>
      </div>
    </div>

    <div class="mt-8 space-y-6" data-filter-items="pricelist">
      <?php foreach ($ISUZU_MODELS as $model): ?>
        <div data-cat="<?= e($model['category']) ?>" class="price-group overflow-hidden rounded-[24px] border border-line bg-white shadow-xs">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-surface-2 px-6 py-4">
            <div>
              <h2 class="font-display text-lg font-bold"><?= e($model['name']) ?></h2>
              <p class="text-[12px] text-muted"><?= e($model['category_label']) ?> Â· <?= e($model['price_note']) ?></p>
            </div>
            <a href="produk.php?slug=<?= e($model['slug']) ?>" class="text-[13px] font-semibold text-accent hover:underline">Lihat Spesifikasi â€º</a>
          </div>

          <div class="overflow-x-auto px-6 py-2">
            <table class="w-full text-left text-[14px]">
              <thead class="border-b border-line text-[11px] uppercase tracking-wider text-muted">
                <tr>
                  <th class="py-3 pr-4">Tipe Kendaraan</th>
                  <th class="py-3 pr-4">DKI Jakarta</th>
                  <th class="py-3 pr-4">Bodetabek</th>
                  <th class="py-3 text-right">Penawaran</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[var(--line)]">
                <?php foreach ($model['variants'] as $v): ?>
                  <tr class="price-row">
                    <td class="py-3.5 pr-4 font-semibold text-ink"><?= e($v['name']) ?></td>
                    <td class="tabular whitespace-nowrap py-3.5 pr-4"><?= e(format_rupiah($v['dki'])) ?></td>
                    <td class="tabular whitespace-nowrap py-3.5 pr-4"><?= e(format_rupiah($v['bodetabek'])) ?></td>
                    <td class="py-3.5 text-right whitespace-nowrap">
                      <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, mohon info penawaran & diskon untuk ' . $v['name'])) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-full bg-accent-50 px-3 py-1 text-[12px] font-semibold text-accent hover:bg-accent hover:text-white transition">
                        Minta Harga Nett
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div></section>
</main>

<script>
document.getElementById('price-search')?.addEventListener('input', function() {
  const q = this.value.trim().toLowerCase();
  document.querySelectorAll('.price-group').forEach(group => {
    let visibleRows = 0;
    group.querySelectorAll('.price-row').forEach(row => {
      const match = row.textContent.toLowerCase().includes(q);
      row.classList.toggle('hidden', !match);
      if (match) visibleRows++;
    });
    group.classList.toggle('hidden', q !== '' && visibleRows === 0);
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

