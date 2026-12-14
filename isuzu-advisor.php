<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$page_title = 'Isuzu Advisor â€” Rekomendasi Armada Tepat | ' . SITE_NAME;
$page_desc  = 'Temukan tipe kendaraan Isuzu yang paling sesuai dengan jenis usaha, kapasitas muatan, dan rute operasional Anda.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="pt-28 pb-10">
  <section class="layer-white mx-3 my-4 px-5 py-10 sm:mx-5 sm:px-8 lg:mx-8 lg:px-12 lg:py-14" data-reveal><div class="mx-auto max-w-container">
    <div class="rounded-[28px] studio-bg p-8 sm:p-12">
      <span class="inline-flex h-7 items-center rounded-full bg-white px-3 text-[11px] font-semibold text-accent shadow-xs">Smart Advisor</span>
      <h1 class="mt-3 font-display text-[clamp(2rem,4.5vw,3.4rem)] font-bold tracking-[-0.035em]">Isuzu Advisor</h1>
      <p class="mt-2 max-w-2xl text-[15px] text-ink-2">Pilih profil operasional bisnis Anda di bawah ini untuk mendapatkan rekomendasi unit Isuzu yang paling tepat guna dan efisien.</p>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_1.1fr]">
      <form id="advisor-form" class="space-y-5 rounded-[24px] border border-line bg-white p-6 shadow-xs sm:p-8">
        <label class="block text-[13px] font-semibold">
          1. Sektor Usaha Utama
          <select id="adv-sektor" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none">
            <option value="retail">Retail / UMKM / Katering / Dagang</option>
            <option value="logistik">Logistik / Ekspedisi / Kargo</option>
            <option value="pariwisata">Travel / Pariwisata / Shuttle</option>
            <option value="proyek">Tambang / Proyek / Perkebunan</option>
            <option value="eksekutif">Kendaraan Operasional / Keluarga 4x4</option>
          </select>
        </label>

        <label class="block text-[13px] font-semibold">
          2. Bobot Muatan Rata-Rata
          <select id="adv-muatan" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none">
            <option value="ringan">Di bawah 2 Ton (Dalam Kota)</option>
            <option value="sedang">2 â€“ 6 Ton (CDE / CDD)</option>
            <option value="berat">8 â€“ 18 Ton (Medium / Heavy Truck)</option>
            <option value="kontainer">20+ Ton / Kontainer / Dump Besar</option>
            <option value="penumpang">Angkutan Penumpang</option>
          </select>
        </label>

        <label class="block text-[13px] font-semibold">
          3. Medan Jalan yang Dilalui
          <select id="adv-medan" class="mt-2 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] outline-none">
            <option value="kota">Jalan Perkotaan / Gang / Pasar</option>
            <option value="antarkota">Tol &amp; Jalan Raya Antar Kota</option>
            <option value="offroad">Off-Road / Tanah / Tambang (4x4 / 6x4)</option>
          </select>
        </label>

        <button type="button" id="adv-btn" class="btn btn-accent w-full">
          Tampilkan Rekomendasi Unit <i data-lucide="sparkles" class="h-4 w-4"></i>
        </button>
      </form>

      <div id="adv-result" class="rounded-[24px] border border-line bg-surface-2 p-6 sm:p-8">
        <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-accent">Hasil Rekomendasi</span>
        <h2 id="adv-title" class="mt-2 font-display text-2xl font-bold">Isuzu Traga &amp; ELF NLR</h2>
        <p id="adv-desc" class="mt-2 text-[14px] leading-relaxed text-muted">Kombinasi lincah untuk distribusi dalam kota dengan biaya operasional rendah.</p>

        <div id="adv-cards" class="mt-6 grid gap-4 sm:grid-cols-2"></div>

        <a id="adv-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-dark mt-6 w-full">
          Konsultasi Rekomendasi via WhatsApp <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
      </div>
    </div>
  </div></section>
</main>

<script>
const ADV_MAP = {
  'isuzu-traga': { name: 'Isuzu Traga', cat: 'Pick-up 2.500cc', price: 'Mulai Rp 290 Jt', img: 'assets/img/models/traga.jpg' },
  'isuzu-nlr': { name: 'Isuzu ELF NLR', cat: 'Truk 4 Ban (CDE)', price: 'Mulai Rp 427 Jt', img: 'assets/img/models/elf-nlr.jpg' },
  'isuzu-nmr': { name: 'Isuzu ELF NMR', cat: 'Truk 6 Ban (CDD)', price: 'Mulai Rp 503 Jt', img: 'assets/img/models/elf-nmr.jpg' },
  'isuzu-nlr-microbus': { name: 'Isuzu Microbus', cat: '16â€“20 Seat AC', price: 'Mulai Rp 596 Jt', img: 'assets/img/models/elf-microbus.jpg' },
  'isuzu-nqr-bus': { name: 'Isuzu NQR Bus', cat: 'Medium Bus 33 Seat', price: 'Mulai Rp 518 Jt', img: 'assets/img/models/elf-nqr-bus.jpg' },
  'isuzu-nps-4x4': { name: 'Isuzu NPS 4x4', cat: 'Truk 4x4 Medan Berat', price: 'Mulai Rp 906 Jt', img: 'assets/img/models/elf-nps-4x4.jpg' },
  'isuzu-giga-ftr': { name: 'Isuzu GIGA FTR', cat: 'Medium Truck 210 PS', price: 'Mulai Rp 710 Jt', img: 'assets/img/models/giga-ftr.jpg' },
  'isuzu-giga-fvr': { name: 'Isuzu GIGA FVR', cat: 'Heavy Cargo 245 PS', price: 'Mulai Rp 791 Jt', img: 'assets/img/models/giga-fvr.jpg' },
  'isuzu-giga-fvz': { name: 'Isuzu GIGA FVZ', cat: 'Tronton 6x4 285 PS', price: 'Mulai Rp 1,17 M', img: 'assets/img/models/giga-fvz.webp' },
  'isuzu-giga-tractor-head': { name: 'Isuzu Tractor Head', cat: 'Trailer 285â€“350 PS', price: 'Mulai Rp 831 Jt', img: 'assets/img/models/giga-tractor.jpg' },
  'isuzu-dmax': { name: 'Isuzu D-Max', cat: 'Single/Double Cab 4x4', price: 'Mulai Rp 446,5 Jt', img: 'assets/img/models/dmax.png' },
  'isuzu-mux': { name: 'Isuzu MU-X', cat: 'SUV 7-Seat 4x4', price: 'Mulai Rp 662 Jt', img: 'assets/img/models/mux.webp' }
};

function runAdvisor() {
  const sektor = document.getElementById('adv-sektor').value;
  const muatan = document.getElementById('adv-muatan').value;
  const medan = document.getElementById('adv-medan').value;

  let picks = ['isuzu-traga', 'isuzu-nlr'];
  let title = 'Isuzu Traga & ELF NLR';
  let desc = 'Ideal untuk distribusi perkotaan dengan radius putar kecil dan efisiensi bahan bakar tinggi.';

  if (sektor === 'pariwisata' || muatan === 'penumpang') {
    picks = ['isuzu-nlr-microbus', 'isuzu-nqr-bus'];
    title = 'Isuzu Microbus & NQR Medium Bus';
    desc = 'Kabin penumpang nyaman dengan AC ducting merata untuk usaha travel, shuttle, maupun pariwisata.';
  } else if (medan === 'offroad' || sektor === 'proyek') {
    if (muatan === 'kontainer' || muatan === 'berat') {
      picks = ['isuzu-giga-fvz', 'isuzu-nps-4x4'];
      title = 'Isuzu GIGA FVZ (6x4) & ELF NPS (4x4)';
      desc = 'Penggerak ganda untuk medan proyek, tambang, dump truck, maupun concrete mixer.';
    } else {
      picks = ['isuzu-dmax', 'isuzu-nps-4x4'];
      title = 'Isuzu D-Max 4x4 & ELF NPS 4x4';
      desc = 'Tangguh menembus jalan berlumpur, tambang, dan area perkebunan.';
    }
  } else if (sektor === 'eksekutif') {
    picks = ['isuzu-mux', 'isuzu-dmax'];
    title = 'Isuzu MU-X & D-Max 4x4';
    desc = 'Kenyamanan kabin SUV 7-penumpang dan ketangguhan double cabin 4x4.';
  } else if (muatan === 'kontainer') {
    picks = ['isuzu-giga-tractor-head', 'isuzu-giga-fvz'];
    title = 'Isuzu GIGA Tractor Head & FVZ';
    desc = 'Daya tarik hingga 48 ton GCW dengan rem ABS untuk kontainer dan muatan ekstra berat.';
  } else if (muatan === 'berat') {
    picks = ['isuzu-giga-ftr', 'isuzu-giga-fvr'];
    title = 'Isuzu GIGA FTR & FVR';
    desc = 'Standar armada logistik wingbox dan kargo antar kota berkapasitas besar.';
  } else if (muatan === 'sedang') {
    picks = ['isuzu-nlr', 'isuzu-nmr'];
    title = 'Isuzu ELF NLR & ELF NMR';
    desc = 'Pilihan terbaik truk 4 ban (CDE) dan 6 ban (CDD) untuk distribusi FMCG dan logistik.';
  }

  document.getElementById('adv-title').textContent = title;
  document.getElementById('adv-desc').textContent = desc;
  const wrap = document.getElementById('adv-cards');
  wrap.innerHTML = picks.map(slug => {
    const m = ADV_MAP[slug];
    return `<a href="produk.php?slug=${slug}" class="block rounded-2xl border border-line bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-card">
      <img src="${m.img}" alt="${m.name}" class="aspect-[16/10] w-full rounded-xl object-cover">
      <p class="mt-3 text-[11px] font-semibold text-accent">${m.cat}</p>
      <h3 class="font-display text-base font-bold">${m.name}</h3>
      <p class="text-[12px] text-muted">${m.price}</p>
    </a>`;
  }).join('');

  document.getElementById('adv-wa').href = 'https://wa.me/<?= WA_NUMBER ?>?text=' + encodeURIComponent('Halo Sales Isuzu Indonesia, hasil Isuzu Advisor merekomendasikan ' + title + '. Mohon penawarannya.');
}

document.getElementById('adv-btn')?.addEventListener('click', runAdvisor);
runAdvisor();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

