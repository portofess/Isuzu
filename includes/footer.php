  <!-- ================= MEGA FOOTER (LAPISAN PUTIH DI ATAS MAROON) ================= -->
  <footer class="layer-white mx-3 mb-24 px-6 pb-8 pt-14 sm:mx-5 lg:mx-8 lg:mb-8 lg:px-12" data-reveal>
    <div class="mx-auto grid max-w-container gap-10 lg:grid-cols-[1.5fr_1fr_1.4fr]">
      <!-- Brand & Kontak Depok -->
      <div>
        <a href="index.php" class="inline-block">
          <img src="assets/img/logo-zirang-isuzu.png" alt="<?= e(DEALER_NAME) ?>" class="h-12 w-auto object-contain">
        </a>
        <p class="mt-3 text-[13px] font-semibold uppercase tracking-[0.14em] text-accent"><?= e(SITE_NAME) ?> · <?= e(BRANCH_NAME) ?></p>
        <p class="mt-1 text-[13px] font-medium text-ink-2"><?= e(SITE_DOMAIN) ?></p>

        <ul class="mt-5 space-y-3 text-[13px] text-ink-2">
          <li class="flex items-start gap-2.5">
            <i data-lucide="phone" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
            <div class="flex flex-wrap gap-x-2 gap-y-1 font-semibold">
              <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="hover:text-accent"><?= e(PHONE_DISPLAY) ?></a>
              <span class="text-muted">/</span>
              <a href="<?= e(wa_link('Halo Sales Isuzu Indonesia, saya ingin konsultasi pembelian unit Isuzu.', true)) ?>" target="_blank" rel="noopener" class="hover:text-accent"><?= e(PHONE_DISPLAY_2) ?></a>
            </div>
          </li>
          <li class="flex items-start gap-2.5">
            <i data-lucide="mail" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
            <a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:text-accent break-all"><?= e(SITE_EMAIL) ?></a>
          </li>
          <li class="flex items-start gap-2.5">
            <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
            <span><?= e(SITE_ADDRESS) ?></span>
          </li>
        </ul>

        <!-- 5 Social Media Icons -->
        <div class="mt-6 flex flex-wrap gap-2">
          <a href="#facebook" aria-label="Facebook" class="btn-icon h-9 w-9 border border-line text-ink-2 hover:text-accent"><i data-lucide="facebook" class="h-4 w-4"></i></a>
          <a href="#instagram" aria-label="Instagram" class="btn-icon h-9 w-9 border border-line text-ink-2 hover:text-accent"><i data-lucide="instagram" class="h-4 w-4"></i></a>
          <a href="#youtube" aria-label="YouTube" class="btn-icon h-9 w-9 border border-line text-ink-2 hover:text-accent"><i data-lucide="youtube" class="h-4 w-4"></i></a>
          <a href="#tiktok" aria-label="TikTok" class="btn-icon h-9 w-9 border border-line text-ink-2 hover:text-accent"><i data-lucide="music-2" class="h-4 w-4"></i></a>
          <a href="#linkedin" aria-label="LinkedIn" class="btn-icon h-9 w-9 border border-line text-ink-2 hover:text-accent"><i data-lucide="linkedin" class="h-4 w-4"></i></a>
        </div>
      </div>

      <!-- Explore -->
      <div>
        <h4 class="text-[12px] font-semibold uppercase tracking-[0.14em] text-ink">Explore</h4>
        <ul class="mt-4 space-y-2.5 text-[13px] text-muted">
          <li><a class="hover:text-accent" href="kontak.php">Kontak Kami</a></li>
          <li><a class="hover:text-accent" href="wawasan.php">Wawasan Niaga</a></li>
          <li><a class="hover:text-accent" href="tender.php">Form Tender Armada</a></li>
          <li><a class="hover:text-accent" href="business-hub.php">Business Hub</a></li>
          <li><a class="hover:text-accent" href="daftar-harga.php">Daftar Harga 2026</a></li>
          <li><a class="hover:text-accent" href="brosur.php">Brosur Isuzu Terbaru</a></li>
          <li><a class="hover:text-accent" href="simulasi-kredit.php">Simulasi Kredit</a></li>
          <li><a class="hover:text-accent" href="kalkulator-bbm.php">Kalkulator BBM Solar</a></li>
          <li><a class="hover:text-accent" href="isuzu-advisor.php">Isuzu Advisor</a></li>
          <li><a class="hover:text-accent" href="dana-tunai.php">Dana Tunai Truk</a></li>
        </ul>
      </div>

      <!-- 14 Produk Isuzu Lengkap -->
      <div>
        <h4 class="text-[12px] font-semibold uppercase tracking-[0.14em] text-ink">Produk Isuzu</h4>
        <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 text-[13px] text-muted">
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-traga">Isuzu Traga</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-nlr">Isuzu NLR Truk</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-nlr-microbus">Isuzu Microbus</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-nmr">Isuzu NMR</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-nqr-bus">Isuzu NQR Bus</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-nps-4x4">Isuzu NPS (4x4)</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-frr">Isuzu FRR</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-ftr">Isuzu FTR</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-fvr">Isuzu FVR</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-fvm">Isuzu FVM</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-fvz">Isuzu FVZ</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-giga-tractor-head">Isuzu Tractor Head</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-dmax">Isuzu D-Max</a></li>
          <li><a class="hover:text-accent" href="produk.php?slug=isuzu-mux">Isuzu MU-X</a></li>
        </ul>
      </div>
    </div>

    <div class="mx-auto mt-12 flex max-w-container flex-col justify-between gap-3 border-t border-line pt-6 text-[12px] text-faint sm:flex-row">
      <p>© 2026 <?= e(DEALER_NAME) ?> — <?= e(SITE_NAME) ?> (<?= e(SITE_DOMAIN) ?>). Hak cipta dilindungi.</p>
      <div class="flex gap-5">
        <a class="hover:text-ink" href="kontak.php">Dealer Isuzu Depok</a>
        <a class="hover:text-ink" href="daftar-harga.php">Harga OTR 2026</a>
      </div>
    </div>
  </footer>

  <!-- ================= FLOATING WHATSAPP LOGO ONLY (KANAN BAWAH) ================= -->
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp <?= e(PHONE_DISPLAY) ?>" title="Chat WhatsApp <?= e(PHONE_DISPLAY) ?>"
     class="fixed bottom-6 right-6 z-40 hidden h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-float transition duration-300 hover:scale-110 hover:bg-[#20BD5A] lg:flex">
    <svg viewBox="0 0 32 32" class="h-7 w-7 fill-current" aria-hidden="true">
      <path d="M16 3C8.82 3 3 8.82 3 16c0 2.3.6 4.55 1.74 6.53L3 29l6.65-1.74A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm7.58 18.42c-.32.9-1.88 1.72-2.6 1.83-.68.1-1.54.15-2.49-.16-.58-.19-1.32-.43-2.27-.84-4-1.73-6.6-5.76-6.8-6.03-.2-.27-1.62-2.16-1.62-4.12 0-1.96 1.03-2.92 1.4-3.32.36-.4.8-.5 1.06-.5.27 0 .53 0 .76.01.24.01.57-.09.89.68.32.78 1.1 2.69 1.2 2.89.1.2.17.43.03.7-.13.27-.2.43-.4.66-.2.23-.42.52-.6.7-.2.2-.4.41-.17.8.23.4 1.02 1.69 2.2 2.74 1.51 1.35 2.79 1.77 3.19 1.97.4.2.63.17.86-.1.24-.27 1.01-1.18 1.28-1.58.27-.4.53-.33.9-.2.37.13 2.34 1.1 2.74 1.3.4.2.66.3.76.47.1.17.1.98-.22 1.88z"/>
    </svg>
  </a>

  <!-- ================= BAR-01: STICKY CTA BAR MOBILE ================= -->
  <div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 px-4 pt-3 text-ink backdrop-blur-md lg:hidden" style="padding-bottom:max(12px,env(safe-area-inset-bottom))">
    <div class="mx-auto flex max-w-md items-center justify-between gap-3">
      <div>
        <p class="text-[10px] font-medium uppercase tracking-wider text-muted"><?= e(BRANCH_NAME) ?></p>
        <p class="tabular font-display text-[16px] font-bold leading-tight text-ink"><?= e(PHONE_DISPLAY) ?></p>
      </div>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-accent flex-1">
        Chat WhatsApp <i data-lucide="arrow-right" class="h-4 w-4"></i>
      </a>
    </div>
  </div>

  <script src="assets/js/showroom.js"></script>
</body>
</html>
