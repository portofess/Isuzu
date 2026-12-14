<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Paket & Simulasi Kredit Isuzu 2026 | ' . SITE_NAME;
$page_desc  = 'Hitung estimasi DP dan cicilan per bulan untuk seluruh 42 varian kendaraan Isuzu 2026.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Simulasi Pembiayaan</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Simulasi Kredit Isuzu 2026</h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Pilih tipe unit, atur persentase uang muka (DP), dan pilih tenor untuk melihat estimasi angsuran bulanan secara langsung.</p>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1.15fr_1fr]">
      <form id="kredit-form" class="space-y-5 rounded-[24px] border border-line bg-white p-6 shadow-xs sm:p-8">
        <label class="block text-[13px] font-semibold">
          Pilih Tipe Kendaraan (42 Varian Resmi)
          <select id="kr-variant" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
            <?php foreach ($ISUZU_MODELS as $model): ?>
              <optgroup label="<?= e($model['name']) ?>">
                <?php foreach ($model['variants'] as $v): ?>
                  <option value="<?= (int)$v['dki'] ?>" data-name="<?= e($v['name']) ?>"><?= e($v['name']) ?> â€” <?= e(format_rupiah($v['dki'])) ?></option>
                <?php endforeach; ?>
              </optgroup>
            <?php endforeach; ?>
          </select>
        </label>

        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block text-[13px] font-semibold">
            Uang Muka / DP (%)
            <select id="kr-dp" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
              <option value="15">15% (DP Ringan)</option>
              <option value="20" selected>20% (Standar Niaga)</option>
              <option value="25">25%</option>
              <option value="30">30%</option>
              <option value="40">40%</option>
            </select>
          </label>
          <label class="block text-[13px] font-semibold">
            Tenor Kredit (Bulan)
            <select id="kr-tenor" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
              <option value="12">12 Bulan (1 Tahun)</option>
              <option value="24">24 Bulan (2 Tahun)</option>
              <option value="36" selected>36 Bulan (3 Tahun)</option>
              <option value="48">48 Bulan (4 Tahun)</option>
              <option value="60">60 Bulan (5 Tahun)</option>
            </select>
          </label>
        </div>

        <label class="block text-[13px] font-semibold">
          Tambahan Estimasi Karoseri (Opsional, Rp)
          <input type="number" id="kr-karoseri" value="0" min="0" step="5000000" placeholder="0" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none focus:border-ink">
        </label>
      </form>

      <div class="flex flex-col justify-between rounded-[24px] bg-dark p-7 text-white sm:p-9">
        <div>
          <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/60">Ringkasan Simulasi</span>
          <h2 id="kr-title" class="mt-2 font-display text-xl font-bold">â€”</h2>

          <dl class="mt-6 space-y-4 divide-y divide-white/10">
            <div class="flex items-baseline justify-between pt-2">
              <dt class="text-[13px] text-white/70">Total Harga Unit + Karoseri</dt>
              <dd id="kr-total" class="tabular font-display text-lg font-bold">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Estimasi Uang Muka (DP)</dt>
              <dd id="kr-dp-rp" class="tabular font-display text-xl font-bold">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Pokok Hutang</dt>
              <dd id="kr-pokok" class="tabular font-display text-lg font-semibold">â€”</dd>
            </div>
            <div class="flex items-baseline justify-between pt-4">
              <dt class="text-[13px] text-white/70">Estimasi Angsuran / Bulan</dt>
              <dd id="kr-cicilan" class="tabular font-display text-3xl font-bold text-accent">â€”</dd>
            </div>
          </dl>
        </div>

        <div class="mt-8">
          <p class="text-[11px] text-white/55">*Simulasi bersifat indikatif. Ajukan hitungan resmi &amp; promo subsidi bunga via WhatsApp <?= e(PHONE_DISPLAY) ?>.</p>
          <a id="kr-wa-btn" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-accent mt-4 w-full">
            Ajukan Hitungan Resmi via WA <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
        </div>
      </div>
    </div>
  </div></section>
</main>

<script>
const fmtIdr = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
function calcKredit() {
  const sel = document.getElementById('kr-variant');
  const opt = sel.options[sel.selectedIndex];
  const price = parseFloat(sel.value) || 0;
  const karoseri = parseFloat(document.getElementById('kr-karoseri').value) || 0;
  const dpPct = parseFloat(document.getElementById('kr-dp').value) || 20;
  const tenor = parseInt(document.getElementById('kr-tenor').value, 10) || 36;

  const total = price + karoseri;
  const dpRp = total * (dpPct / 100);
  const pokok = total - dpRp;
  const flatRatePerYear = 0.055; // indikasi flat 5.5%/thn
  const totalBunga = pokok * flatRatePerYear * (tenor / 12);
  const cicilan = (pokok + totalBunga) / tenor;

  const unitName = opt.dataset.name || opt.textContent;
  document.getElementById('kr-title').textContent = unitName;
  document.getElementById('kr-total').textContent = fmtIdr(total);
  document.getElementById('kr-dp-rp').textContent = fmtIdr(dpRp) + ` (${dpPct}%)`;
  document.getElementById('kr-pokok').textContent = fmtIdr(pokok);
  document.getElementById('kr-cicilan').textContent = fmtIdr(cicilan) + ' /bln';

  const msg = `Halo Sales Isuzu Indonesia, mohon hitungan kredit resmi untuk:\nâ€¢ Tipe: ${unitName}\nâ€¢ Harga+Karoseri: ${fmtIdr(total)}\nâ€¢ DP: ${dpPct}% (${fmtIdr(dpRp)})\nâ€¢ Tenor: ${tenor} bulan`;
  document.getElementById('kr-wa-btn').href = 'https://wa.me/<?= WA_NUMBER ?>?text=' + encodeURIComponent(msg);
}
document.querySelectorAll('#kredit-form input, #kredit-form select').forEach(el => el.addEventListener('input', calcKredit));
calcKredit();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

