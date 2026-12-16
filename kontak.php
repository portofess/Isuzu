<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Kontak ' . BRANCH_NAME . ' | ' . DEALER_NAME . ' — ' . SITE_NAME;
$page_desc  = 'Alamat resmi Dealer Isuzu Depok (Jl. Raya Bogor KM 37,5 Depok - 16415), WhatsApp 0877 9888 3000, email salesisuzuindonesia@gmail.com.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal>
    <div class="mx-auto max-w-container grid gap-8 lg:grid-cols-[1fr_1.15fr]">
      <!-- Visit Us Card (Sesuai Screenshot 4 Client) -->
      <div class="rounded-[28px] p-8 text-white sm:p-10" style="background:linear-gradient(135deg, #99000C 0%, #6E0009 60%, #161619 100%);">
        <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em]">Kunjungi Kami</span>
        <h1 class="mt-4 font-display text-[clamp(2rem,4vw,3rem)] font-bold tracking-[-0.03em]"><?= e(BRANCH_NAME) ?></h1>
        <p class="mt-1 text-[14px] text-white/75"><?= e(DEALER_NAME) ?> · <?= e(SITE_NAME) ?> (<?= e(SITE_DOMAIN) ?>)</p>

        <dl class="mt-8 space-y-6 text-[14px]">
          <div class="flex items-start gap-3.5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="map-pin" class="h-5 w-5"></i></span>
            <div>
              <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/65">Alamat</dt>
              <dd class="mt-0.5 font-medium"><?= e(SITE_ADDRESS) ?></dd>
            </div>
          </div>
          <div class="flex items-start gap-3.5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="phone" class="h-5 w-5"></i></span>
            <div>
              <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/65">Telepon &amp; WhatsApp</dt>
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
              <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/65">Email</dt>
              <dd class="mt-0.5 flex flex-col gap-0.5 font-medium">
                <a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:underline"><?= e(SITE_EMAIL) ?></a>
                <a href="mailto:<?= e(SITE_EMAIL_2) ?>" class="hover:underline"><?= e(SITE_EMAIL_2) ?></a>
              </dd>
            </div>
          </div>
          <div class="flex items-start gap-3.5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15"><i data-lucide="clock" class="h-5 w-5"></i></span>
            <div>
              <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/65">Jam Operasional</dt>
              <dd class="mt-0.5 font-medium"><?= e(SITE_HOURS) ?></dd>
            </div>
          </div>
        </dl>

        <div class="mt-8 flex flex-wrap gap-3">
          <a href="<?= e(MAPS_LINK_URL) ?>" target="_blank" rel="noopener" class="btn btn-light">Buka Google Maps <i data-lucide="external-link" class="h-4 w-4"></i></a>
          <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn border border-white/40 text-white hover:bg-white/10">Chat WhatsApp</a>
        </div>
      </div>

      <!-- Form Konsultasi + Peta -->
      <div class="space-y-6">
        <form id="contact-form" class="space-y-4 rounded-[28px] border border-line bg-white p-7 shadow-card sm:p-9">
          <h2 class="font-display text-2xl font-bold">Kirim Pesan Konsultasi</h2>
          <p class="text-[13px] text-muted">Tanpa biaya konsultasi. Pesan Anda akan langsung terhubung ke WhatsApp <?= e(PHONE_DISPLAY) ?>.</p>

          <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-[13px] font-medium">
              Nama Lengkap
              <input type="text" required id="ct-nama" placeholder="Nama Anda" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
            </label>
            <label class="block text-[13px] font-medium">
              Tipe yang Diminati
              <select id="ct-unit" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none">
                <?php foreach ($ISUZU_MODELS as $m): ?>
                  <option value="<?= e($m['name']) ?>"><?= e($m['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>

          <label class="block text-[13px] font-medium">
            Pesan / Kebutuhan
            <textarea id="ct-msg" rows="3" required placeholder="Mohon info harga OTR, simulasi kredit, atau jadwal kunjungan showroom..." class="mt-1.5 w-full rounded-2xl border border-line bg-surface-2 p-4 text-[14px] outline-none focus:border-ink"></textarea>
          </label>

          <button type="submit" class="btn btn-accent w-full">
            Kirim ke WhatsApp <?= e(PHONE_DISPLAY) ?> <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </button>
        </form>

        <div class="overflow-hidden rounded-[28px] border border-line bg-surface-2 shadow-xs">
          <iframe title="Peta <?= e(BRANCH_NAME) ?>" src="<?= e(MAPS_EMBED_URL) ?>" class="h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
document.getElementById('contact-form')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const msg = `Halo Sales Isuzu Indonesia (${'<?= BRANCH_NAME ?>'}),\n• Nama: ${document.getElementById('ct-nama').value}\n• Minat Unit: ${document.getElementById('ct-unit').value}\n• Pesan: ${document.getElementById('ct-msg').value}`;
  window.open('https://wa.me/<?= WA_NUMBER ?>?text=' + encodeURIComponent(msg), '_blank');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
