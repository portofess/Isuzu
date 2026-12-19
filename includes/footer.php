  <!-- ================= MEGA FOOTER (LAPISAN PUTIH DI ATAS MAROON) ================= -->
  <footer class="layer-white mx-3 mb-6 px-6 pb-8 pt-14 sm:mx-5 lg:mx-8 lg:mb-8 lg:px-12" data-reveal>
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
            <div class="flex flex-col gap-0.5 break-all">
              <a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:text-accent"><?= e(SITE_EMAIL) ?></a>
              <a href="mailto:<?= e(SITE_EMAIL_2) ?>" class="hover:text-accent"><?= e(SITE_EMAIL_2) ?></a>
            </div>
          </li>
          <li class="flex items-start gap-2.5">
            <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
            <span><?= e(SITE_ADDRESS) ?></span>
          </li>
        </ul>

        <!-- 4 Social Media Icons (IG + FB + TikTok + YouTube) Berwarna Asli -->
        <div class="mt-6 flex flex-wrap items-center gap-3">
          <a href="<?= e(SOCIAL_IG) ?>" target="_blank" rel="noopener" aria-label="Instagram Sales Isuzu Indonesia" title="Instagram" class="inline-flex h-10 w-10 items-center justify-center rounded-xl transition hover:scale-110 shadow-xs">
            <svg viewBox="0 0 48 48" class="h-10 w-10" aria-hidden="true">
              <defs>
                <radialGradient id="igGrad" cx="30%" cy="107%" r="150%">
                  <stop offset="0%" stop-color="#fdf497"/>
                  <stop offset="5%" stop-color="#fdf497"/>
                  <stop offset="45%" stop-color="#fd5949"/>
                  <stop offset="60%" stop-color="#d6249f"/>
                  <stop offset="90%" stop-color="#285AEB"/>
                </radialGradient>
              </defs>
              <rect width="48" height="48" rx="12" fill="url(#igGrad)"/>
              <rect x="11" y="11" width="26" height="26" rx="7.5" fill="none" stroke="#fff" stroke-width="3"/>
              <circle cx="24" cy="24" r="6" fill="none" stroke="#fff" stroke-width="3"/>
              <circle cx="31.5" cy="16.5" r="1.8" fill="#fff"/>
            </svg>
          </a>
          <a href="<?= e(SOCIAL_FB) ?>" target="_blank" rel="noopener" aria-label="Facebook Sales Isuzu Indonesia" title="Facebook" class="inline-flex h-10 w-10 items-center justify-center rounded-full transition hover:scale-110 shadow-xs">
            <svg viewBox="0 0 48 48" class="h-10 w-10" aria-hidden="true">
              <defs>
                <linearGradient id="fbGrad" x1="50%" y1="0%" x2="50%" y2="100%">
                  <stop offset="0%" stop-color="#18ACFE"/>
                  <stop offset="100%" stop-color="#0163E0"/>
                </linearGradient>
              </defs>
              <circle cx="24" cy="24" r="24" fill="url(#fbGrad)"/>
              <path d="M26.8 39V26.5h4.2l.7-4.9h-4.9v-3.1c0-1.4.4-2.4 2.4-2.4h2.6v-4.4c-.5-.1-2-.2-3.8-.2-3.8 0-6.4 2.3-6.4 6.6v3.5h-4.3v4.9h4.3V39h5.2z" fill="#fff"/>
            </svg>
          </a>
          <a href="<?= e(SOCIAL_TIKTOK) ?>" target="_blank" rel="noopener" aria-label="TikTok Sales Isuzu Indonesia" title="TikTok" class="inline-flex h-10 w-10 items-center justify-center rounded-full transition hover:scale-110 shadow-xs">
            <svg viewBox="0 0 48 48" class="h-10 w-10" aria-hidden="true">
              <circle cx="24" cy="24" r="24" fill="#000000"/>
              <path d="M31.6 18.8a6.8 6.8 0 0 1-4-1.3v8.4a7.1 7.1 0 1 1-6.1-7v3.6a3.5 3.5 0 1 0 2.5 3.4V11.2h3.6a6.8 6.8 0 0 0 4 5.4v2.2z" fill="#25F4EE" transform="translate(-1,-1)"/>
              <path d="M31.6 18.8a6.8 6.8 0 0 1-4-1.3v8.4a7.1 7.1 0 1 1-6.1-7v3.6a3.5 3.5 0 1 0 2.5 3.4V11.2h3.6a6.8 6.8 0 0 0 4 5.4v2.2z" fill="#FE2C55" transform="translate(1,1)"/>
              <path d="M31.6 18.8a6.8 6.8 0 0 1-4-1.3v8.4a7.1 7.1 0 1 1-6.1-7v3.6a3.5 3.5 0 1 0 2.5 3.4V11.2h3.6a6.8 6.8 0 0 0 4 5.4v2.2z" fill="#FFFFFF"/>
            </svg>
          </a>
          <a href="<?= e(SOCIAL_YOUTUBE) ?>" target="_blank" rel="noopener" aria-label="YouTube Sales Isuzu Indonesia" title="YouTube" class="inline-flex h-10 w-10 items-center justify-center rounded-full transition hover:scale-110 shadow-xs">
            <svg viewBox="0 0 48 48" class="h-10 w-10" aria-hidden="true">
              <circle cx="24" cy="24" r="24" fill="#FF0000"/>
              <path d="M35.6 18.7a3.2 3.2 0 0 0-2.2-2.3C31.4 15.8 24 15.8 24 15.8s-7.4 0-9.4.6a3.2 3.2 0 0 0-2.2 2.3C11.8 20.7 11.8 24 11.8 24s0 3.3.6 5.3a3.2 3.2 0 0 0 2.2 2.3c2 .6 9.4.6 9.4.6s7.4 0 9.4-.6a3.2 3.2 0 0 0 2.2-2.3c.6-2 .6-5.3.6-5.3s0-3.3-.6-5.3z" fill="#FFFFFF"/>
              <polygon points="21.5,20.4 28.1,24 21.5,27.6" fill="#FF0000"/>
            </svg>
          </a>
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

    <!-- Bottom Blue Block Bar -->
    <div class="mx-auto mt-10 max-w-container rounded-2xl bg-[#0D6EFD] px-6 py-4 text-white shadow-sm flex flex-col gap-2 text-[12px] sm:flex-row sm:items-center sm:justify-between">
      <span>&copy; <?= date('Y') ?> <?= e(DEALER_NAME) ?> &mdash; <?= e(SITE_NAME) ?> (<?= e(SITE_DOMAIN) ?>).</span>
      <span class="font-medium text-white/90"><?= e(BRANCH_NAME) ?> &bull; Harga OTR 2026</span>
    </div>
  </footer>

  <!-- ================= FLOATING WHATSAPP LOGO ONLY (MOBILE & DESKTOP, TANPA TULISAN) ================= -->
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp <?= e(PHONE_DISPLAY) ?>" title="Chat WhatsApp <?= e(PHONE_DISPLAY) ?>"
     class="fixed bottom-5 right-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-float transition duration-300 hover:scale-110 hover:bg-[#20BD5A] sm:bottom-6 sm:right-6" style="bottom:max(20px,env(safe-area-inset-bottom))">
    <svg viewBox="0 0 32 32" class="h-7 w-7 fill-current" aria-hidden="true">
      <path d="M16 3C8.82 3 3 8.82 3 16c0 2.3.6 4.55 1.74 6.53L3 29l6.65-1.74A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm7.58 18.42c-.32.9-1.88 1.72-2.6 1.83-.68.1-1.54.15-2.49-.16-.58-.19-1.32-.43-2.27-.84-4-1.73-6.6-5.76-6.8-6.03-.2-.27-1.62-2.16-1.62-4.12 0-1.96 1.03-2.92 1.4-3.32.36-.4.8-.5 1.06-.5.27 0 .53 0 .76.01.24.01.57-.09.89.68.32.78 1.1 2.69 1.2 2.89.1.2.17.43.03.7-.13.27-.2.43-.4.66-.2.23-.42.52-.6.7-.2.2-.4.41-.17.8.23.4 1.02 1.69 2.2 2.74 1.51 1.35 2.79 1.77 3.19 1.97.4.2.63.17.86-.1.24-.27 1.01-1.18 1.28-1.58.27-.4.53-.33.9-.2.37.13 2.34 1.1 2.74 1.3.4.2.66.3.76.47.1.17.1.98-.22 1.88z"/>
    </svg>
  </a>

  <script src="assets/js/showroom.js"></script>
  <script src="assets/js/admin-editor.js"></script>
</body>
</html>
