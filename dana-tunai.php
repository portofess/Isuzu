<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Dana Tunai Truk Isuzu | ' . SITE_NAME . ' â€” ' . BRANCH_NAME;
$page_desc  = 'Fasilitas pembiayaan dana tunai jaminan BPKB truk Isuzu (Traga, ELF, GIGA) proses cepat untuk modal kerja & ekspansi armada.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="grid items-center gap-8 rounded-[28px] studio-bg p-8 sm:p-12 lg:grid-cols-[1.15fr_1fr]">
      <div>
        <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Modal Kerja &amp; Ekspansi</span>
        <h1 class="mt-4 font-display text-[clamp(2rem,4.5vw,3.5rem)] font-bold leading-[1.02] tracking-[-0.035em]">
          Dana Tunai Jaminan<br>BPKB Truk Isuzu
        </h1>
        <p class="mt-4 text-[15px] leading-relaxed text-ink-2">
          Butuh tambahan modal usaha, peremajaan karoseri, atau ekspansi logistik? Manfaatkan fasilitas pembiayaan resmi dengan jaminan BPKB Isuzu Traga, ELF, hingga GIGA â€” pencairan cepat dan bunga kompetitif.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi Dana Tunai jaminan BPKB Truk Isuzu.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">
            Ajukan Sekarang <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
          <a href="#form-dana-tunai" class="btn btn-dark">Isi Form Estimasi</a>
        </div>
      </div>

      <div class="rounded-[24px] border border-line bg-white p-6 shadow-card">
        <h2 class="font-display text-lg font-bold">Keunggulan Program</h2>
        <ul class="mt-4 space-y-3 text-[14px]">
          <li class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-accent"></i><span>Unit tetap dapat beroperasi penuh mencari pemasukan</span></li>
          <li class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-accent"></i><span>Plafon pencairan tinggi hingga 80% nilai taksasi unit</span></li>
          <li class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-accent"></i><span>Tenor fleksibel 12 â€“ 48 bulan melalui leasing resmi</span></li>
          <li class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-accent"></i><span>Menerima unit atas nama perorangan maupun PT / CV</span></li>
        </ul>
      </div>
    </div>

    <!-- Bento 3 Langkah -->
    <div class="mt-12 grid gap-4 md:grid-cols-3">
      <article class="rounded-[22px] bg-surface-2 p-7">
        <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[13px] font-bold shadow-xs">1</span>
        <h3 class="mt-5 font-display text-lg font-bold">Kirim Data Unit</h3>
        <p class="mt-2 text-[13px] text-muted">Informasikan tipe truk Isuzu, tahun pembuatan, serta estimasi dana yang dibutuhkan.</p>
      </article>
      <article class="rounded-[22px] bg-surface-2 p-7">
        <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-[13px] font-bold shadow-xs">2</span>
        <h3 class="mt-5 font-display text-lg font-bold">Survey &amp; Taksasi Cepat</h3>
        <p class="mt-2 text-[13px] text-muted">Tim leasing rekanan melakukan verifikasi dokumen dan taksasi nilai pencairan.</p>
      </article>
      <article class="rounded-[22px] bg-dark p-7 text-white">
        <span class="grid h-9 w-9 place-items-center rounded-full bg-white/15 text-[13px] font-bold">3</span>
        <h3 class="mt-5 font-display text-lg font-bold">Dana Cair ke Rekening</h3>
        <p class="mt-2 text-[13px] text-white/75">Pencairan langsung ke rekening pemohon dengan BPKB tersimpan aman.</p>
      </article>
    </div>

    <!-- Form Pengajuan Cepat ke WA -->
    <div id="form-dana-tunai" class="mx-auto mt-14 max-w-2xl rounded-[28px] border border-line bg-white p-7 shadow-card sm:p-10">
      <h2 class="font-display text-2xl font-bold">Form Pengajuan Dana Tunai</h2>
      <p class="mt-1 text-[13px] text-muted">Data akan langsung diteruskan ke WhatsApp <?= e(SITE_NAME) ?> (<?= e(PHONE_DISPLAY) ?>).</p>

      <form id="dana-form" class="mt-6 grid gap-4 sm:grid-cols-2">
        <label class="block text-[13px] font-medium">
          Nama Pemohon / Perusahaan
          <input type="text" required id="dt-nama" placeholder="Contoh: Budi / PT Maju" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
        </label>
        <label class="block text-[13px] font-medium">
          Tipe &amp; Tahun Truk Isuzu
          <input type="text" required id="dt-unit" placeholder="Contoh: ELF NMR 2023" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
        </label>
        <label class="block text-[13px] font-medium">
          Kebutuhan Dana
          <input type="text" required id="dt-dana" placeholder="Contoh: Rp 150.000.000" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
        </label>
        <label class="block text-[13px] font-medium">
          Domisili
          <input type="text" required id="dt-kota" placeholder="Contoh: Depok / Jakarta" class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
        </label>
        <button type="submit" class="btn btn-accent sm:col-span-2 mt-2">
          Kirim Pengajuan via WhatsApp <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </button>
      </form>
    </div>
  </div></section>
</main>

<script>
document.getElementById('dana-form')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const msg = `Halo Sales Isuzu Indonesia, saya ingin mengajukan Dana Tunai Truk Isuzu:\nâ€¢ Nama: ${document.getElementById('dt-nama').value}\nâ€¢ Unit/Tahun: ${document.getElementById('dt-unit').value}\nâ€¢ Kebutuhan Dana: ${document.getElementById('dt-dana').value}\nâ€¢ Domisili: ${document.getElementById('dt-kota').value}`;
  window.open('https://wa.me/<?= WA_NUMBER ?>?text=' + encodeURIComponent(msg), '_blank');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

