<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Form Tender & Pengadaan Armada | ' . SITE_NAME;
$page_desc  = 'Pengadaan armada truk & kendaraan operasional Isuzu untuk PT, CV, BUMN, dan instansi melalui Dealer Isuzu Depok.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="grid gap-10 lg:grid-cols-[1fr_1.2fr]">
      <div class="rounded-[28px] studio-bg p-8 sm:p-10">
        <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Fleet &amp; B2B</span>
        <h1 class="mt-4 font-display text-[clamp(2rem,4vw,3rem)] font-bold leading-[1.04] tracking-[-0.03em]">
          Form Tender &amp; Pengadaan Armada
        </h1>
        <p class="mt-3 text-[14px] leading-relaxed text-ink-2">
          Tim fleet <?= e(DEALER_NAME) ?> â€” <?= e(SITE_NAME) ?> siap mendukung pengadaan unit dalam jumlah besar dengan harga khusus korporat, pengurusan karoseri resmi, dan dukungan purna jual prioritas.
        </p>

        <ul class="mt-6 space-y-3 text-[13px] text-ink-2">
          <li class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="h-4 w-4 text-accent"></i><span>Surat penawaran resmi &amp; faktur pajak lengkap</span></li>
          <li class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="h-4 w-4 text-accent"></i><span>Dukungan pengurusan karoseri + SRUT satu pintu</span></li>
          <li class="flex items-center gap-2.5"><i data-lucide="check-circle-2" class="h-4 w-4 text-accent"></i><span>Tersedia layanan Bengkel Isuzu Berjalan (BIB)</span></li>
        </ul>
      </div>

      <form id="tender-form" class="space-y-4 rounded-[28px] border border-line bg-white p-7 shadow-card sm:p-10">
        <h2 class="font-display text-xl font-bold">Data Pengadaan Perusahaan</h2>
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block text-[13px] font-medium">
            Nama Perusahaan / Instansi
            <input type="text" required id="td-pt" placeholder="PT Contoh Logistik" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-medium">
            Nama PIC &amp; Jabatan
            <input type="text" required id="td-pic" placeholder="Nama PIC" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-medium">
            No. Telepon / WhatsApp
            <input type="tel" required id="td-hp" placeholder="08xxxxxxxxxx" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-medium">
            Email Perusahaan
            <input type="email" id="td-email" placeholder="procurement@perusahaan.co.id" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-medium">
            Tipe Unit yang Dibutuhkan
            <select id="td-unit" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none">
              <?php foreach ($ISUZU_MODELS as $m): ?>
                <option value="<?= e($m['name']) ?>"><?= e($m['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="block text-[13px] font-medium">
            Jumlah Unit
            <input type="number" required id="td-qty" value="5" min="1" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
        </div>

        <label class="block text-[13px] font-medium">
          Catatan Karoseri / Lokasi Pengiriman
          <textarea id="td-note" rows="3" placeholder="Contoh: Karoseri Box Aluminium, pengiriman ke Depok / Cikarang..." class="mt-1.5 w-full rounded-2xl border border-line bg-surface-2 p-4 text-[14px] outline-none focus:border-ink"></textarea>
        </label>

        <button type="submit" class="btn btn-accent w-full">
          Kirim Permintaan Tender ke WhatsApp <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
      </form>
    </div>
  </div></section>
</main>

<script>
document.getElementById('tender-form')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const msg = `Halo Sales Isuzu Indonesia, berikut pengajuan Tender / Pengadaan Fleet:\nâ€¢ Perusahaan: ${document.getElementById('td-pt').value}\nâ€¢ PIC: ${document.getElementById('td-pic').value}\nâ€¢ No. HP: ${document.getElementById('td-hp').value}\nâ€¢ Email: ${document.getElementById('td-email').value}\nâ€¢ Unit: ${document.getElementById('td-unit').value} (${document.getElementById('td-qty').value} unit)\nâ€¢ Catatan: ${document.getElementById('td-note').value}`;
  window.open('https://wa.me/<?= WA_NUMBER ?>?text=' + encodeURIComponent(msg), '_blank');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

