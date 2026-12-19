<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Login Portal Admin | ' . DEALER_NAME . ' — ' . SITE_NAME;
$page_desc  = 'Masuk ke Portal Admin Live Editor untuk mengelola konten website ' . DEALER_NAME . '.';
require_once __DIR__ . '/includes/header.php';
?>

<main class="min-h-[calc(100vh-140px)] pt-28 pb-16 px-4 flex items-center justify-center">
  <section class="layer-white w-full max-w-md p-7 sm:p-9 shadow-float">
    <div class="flex items-center justify-between gap-3">
      <img src="assets/img/logo-zirang-isuzu.png" alt="<?= e(DEALER_NAME) ?>" class="h-10 w-auto object-contain">
      <span class="inline-flex items-center gap-1.5 rounded-full bg-accent-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-accent">
        <span class="h-2 w-2 rounded-full bg-accent"></span> Portal Admin
      </span>
    </div>

    <h1 class="mt-6 font-display text-2xl font-bold tracking-tight text-ink">Masuk Portal Admin</h1>
    <p class="mt-1.5 text-[13px] text-muted">
      Login untuk mengaktifkan mode <strong>Live Editor</strong> (klik teks, gambar, atau video langsung di halaman company profile).
    </p>

    <div id="admin-login-error" class="mt-4 hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] font-medium text-red-700"></div>

    <form id="admin-login-form" class="mt-6 space-y-4" autocomplete="off">
      <div>
        <label for="admin-username" class="block text-[12px] font-semibold uppercase tracking-wider text-ink-2">Username</label>
        <input id="admin-username" name="username" type="text" required placeholder="Masukkan username"
               class="mt-1.5 h-12 w-full rounded-2xl border border-line bg-surface-2 px-4 text-[14px] text-ink outline-none transition focus:border-ink focus:bg-white">
      </div>

      <div>
        <label for="admin-password" class="block text-[12px] font-semibold uppercase tracking-wider text-ink-2">Password</label>
        <div class="relative mt-1.5">
          <input id="admin-password" name="password" type="password" required placeholder="Masukkan password"
                 class="h-12 w-full rounded-2xl border border-line bg-surface-2 pl-4 pr-12 text-[14px] text-ink outline-none transition focus:border-ink focus:bg-white">
          <button type="button" id="toggle-admin-pass" aria-label="Tampilkan password"
                  class="absolute right-3 top-1/2 -translate-y-1/2 grid h-8 w-8 place-items-center rounded-full text-muted hover:bg-surface-3 hover:text-ink">
            <i data-lucide="eye" class="h-4 w-4"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-accent w-full mt-2">
        Masuk ke Portal Admin <i data-lucide="arrow-right" class="h-4 w-4"></i>
      </button>
    </form>

    <div class="mt-6 border-t border-line pt-4 flex items-center justify-between text-[12px] text-muted">
      <span><?= e(DEALER_NAME) ?> · <?= e(BRANCH_NAME) ?></span>
      <a href="index.php" class="font-semibold text-ink hover:text-accent">← Kembali ke Web</a>
    </div>
  </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const homeUrl = location.pathname.endsWith('.html') ? 'index.html' : 'index.php';
  try {
    if (localStorage.getItem('isuzu_admin_auth') === '1') {
      window.location.replace(homeUrl);
      return;
    }
  } catch (e) {}

  const passInput = document.getElementById('admin-password');
  const toggleBtn = document.getElementById('toggle-admin-pass');
  toggleBtn?.addEventListener('click', () => {
    const isPass = passInput.type === 'password';
    passInput.type = isPass ? 'text' : 'password';
  });

  const form = document.getElementById('admin-login-form');
  const errBox = document.getElementById('admin-login-error');
  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    const u = (document.getElementById('admin-username').value || '').trim();
    const p = (passInput.value || '').trim();

    let expectedUser = 'admin';
    let expectedPass = 'admin123';
    let hasCustomCreds = false;
    try {
      const creds = JSON.parse(localStorage.getItem('isuzu_admin_creds') || 'null');
      if (creds && creds.username && creds.password) {
        expectedUser = creds.username;
        expectedPass = creds.password;
        hasCustomCreds = true;
      }
    } catch (err) {}

    const passOk = p === expectedPass || (!hasCustomCreds && p === 'adin123');
    if (u === expectedUser && passOk) {
      try {
        localStorage.setItem('isuzu_admin_auth', '1');
      } catch (err) {}
      window.location.href = homeUrl;
    } else {
      errBox.textContent = 'Username atau password salah. Silakan periksa kembali.';
      errBox.classList.remove('hidden');
    }
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
