<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Kalkulator BBM Solar Truk Isuzu | ' . SITE_NAME;
$page_desc  = 'Hitung estimasi konsumsi dan biaya solar harian, bulanan, hingga tahunan untuk armada truk Isuzu Anda.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Tools Operasional</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Kalkulator BBM Solar Truk Isuzu</h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Proyeksikan biaya bahan bakar armada Isuzu berdasarkan jarak tempuh harian dan harga solar aktual.</p>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1.1fr_1fr]">
      <form id="bbm-form" class="space-y-5 rounded-[24px] border border-line bg-white p-6 shadow-xs sm:p-8">
        <label class="block text-[13px] font-semibold">
          Pilih Model Kendaraan
          <select id="bbm-model" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
            <option value="11">Isuzu Traga (â‰ˆ 11 km/liter)</option>
            <option value="8.5">Isuzu ELF NLR 4 Ban (â‰ˆ 8,5 km/liter)</option>
            <option value="6.5">Isuzu ELF NMR 6 Ban (â‰ˆ 6,5 km/liter)</option>
            <option value="7.0">Isuzu ELF Microbus / NQR (â‰ˆ 7,0 km/liter)</option>
            <option value="4.5">Isuzu GIGA FRR / FTR / FVR (â‰ˆ 4,5 km/liter)</option>
            <option value="3.5">Isuzu GIGA FVM / FVZ / Tractor Head (â‰ˆ 3,5 km/liter)</option>
            <option value="12">Isuzu D-Max / MU-X 1.9L (â‰ˆ 12 km/liter)</option>
          </select>
        </label>

        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block text-[13px] font-semibold">
            Jarak Tempuh / Hari (km)
            <input type="number" id="bbm-km" value="150" min="10" max="1500" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-semibold">
            Hari Operasi / Bulan
            <input type="number" id="bbm-hari" value="25" min="1" max="31" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block text-[13px] font-semibold">
            Harga Solar / Liter (Rp)
            <input type="number" id="bbm-harga" value="6800" min="5000" step="100" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
          <label class="block text-[13px] font-semibold">
            Jumlah Unit Armada
            <input type="number" id="bbm-unit" value="1" min="1" max="200" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
          </label>
        </div>
      </form>

      <div class="flex flex-col justify-between rounded-[24px] bg-dark p-7 text-white sm:p-9">
        <div>
          <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/60">Hasil Estimasi BBM</span>
          <h2 class="mt-2 font-display text-2xl font-bold">Proyeksi Biaya Solar</h2>

          <dl class="mt-7 space-y-5 divide-y divide-white/10">
            <div class="flex items-baseline justify-between pt-2">
              <dt class="text-[13px] text-white/70">Kebutuhan Solar / Hari</dt>
              <dd id="out-liter-hari" class="tabular font-display text-xl font-bold">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Biaya Solar / Hari</dt>
              <dd id="out-biaya-hari" class="tabular font-display text-xl font-bold">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Total Biaya / Bulan</dt>
              <dd id="out-biaya-bulan" class="tabular font-display text-3xl font-bold text-accent">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Estimasi / Tahun</dt>
              <dd id="out-biaya-tahun" class="tabular font-display text-xl font-bold">â€”</dd>
            </div>
          </dl>
        </div>

        <div class="mt-8">
          <p class="text-[11px] text-white/55">*Angka konsumsi merupakan estimasi rata-rata kondisi jalan &amp; muatan standar.</p>
          <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi efisiensi unit Isuzu untuk armada saya.')) ?>" target="_blank" rel="noopener" class="btn btn-accent mt-4 w-full">
            Konsultasi Efisiensi Armada <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
        </div>
      </div>
    </div>
  </div></section>
</main>

<script>
const fmtRp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
function calcBbm() {
  const kml = parseFloat(document.getElementById('bbm-model').value) || 8;
  const km = parseFloat(document.getElementById('bbm-km').value) || 0;
  const hari = parseFloat(document.getElementById('bbm-hari').value) || 0;
  const harga = parseFloat(document.getElementById('bbm-harga').value) || 0;
  const unit = parseFloat(document.getElementById('bbm-unit').value) || 1;

  const literHari = (km / kml) * unit;
  const biayaHari = literHari * harga;
  const biayaBulan = biayaHari * hari;
  const biayaTahun = biayaBulan * 12;

  document.getElementById('out-liter-hari').textContent = literHari.toFixed(1) + ' Liter';
  document.getElementById('out-biaya-hari').textContent = fmtRp(biayaHari);
  document.getElementById('out-biaya-bulan').textContent = fmtRp(biayaBulan);
  document.getElementById('out-biaya-tahun').textContent = fmtRp(biayaTahun);
}
document.querySelectorAll('#bbm-form input, #bbm-form select').forEach(el => el.addEventListener('input', calcBbm));
calcBbm();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

