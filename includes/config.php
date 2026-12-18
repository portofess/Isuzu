<?php
define('SITE_NAME', 'Sales Isuzu Indonesia');
define('SITE_DOMAIN', 'www.salesisuzuindonesia.com');
define('SITE_URL', 'https://www.salesisuzuindonesia.com');
define('DEALER_NAME', 'Zirang Isuzu');
define('BRANCH_NAME', 'Dealer Isuzu Depok');
define('SITE_TAGLINE', 'Dealer Resmi Isuzu Depok & Jabodetabek — Unit Niaga, Truk, Pick-up & SUV');
define('PHONE_DISPLAY', '0877 9888 3000');
define('PHONE_DISPLAY_2', '0821 1099 2000');
define('PHONE_ALL', '0877 9888 3000 / 0821 1099 2000');
define('WA_NUMBER', '6287798883000');
define('WA_NUMBER_2', '6282110992000');
define('SITE_EMAIL', 'salesisuzuindonesia@gmail.com');
define('SITE_EMAIL_2', 'inirahmatkhan@gmail.com');
define('SOCIAL_IG', 'https://www.instagram.com/salesisuzuindonesia?lqvp=MXZ6NzRjOTU1eGpibQ==');
define('SOCIAL_FB', 'https://www.facebook.com/share/1cVLXYoFD9/');
define('SOCIAL_TIKTOK', 'https://www.tiktok.com/@salesisuzuindonesia');
define('SOCIAL_YOUTUBE', 'https://www.youtube.com/@SALESISUZUINDONESIA');
define('SITE_ADDRESS', 'Jl. Raya Bogor KM 37,5 Depok - 16415');
define('SITE_HOURS', 'Senin – Sabtu: 08.30 – 17.00 WIB · Minggu: Dengan Janji Temu');
define('MAPS_EMBED_URL', 'https://maps.google.com/maps?q=Jl.+Raya+Bogor+KM+37.5+Depok+16415&t=&z=15&ie=UTF8&iwloc=&output=embed');
define('MAPS_LINK_URL', 'https://www.google.com/maps/search/?api=1&query=Jl.+Raya+Bogor+KM+37.5+Depok+16415');

function wa_link(string $message = 'Halo Sales Isuzu Indonesia, saya ingin konsultasi pembelian unit Isuzu.', bool $useSecond = false): string
{
    $num = $useSecond ? WA_NUMBER_2 : WA_NUMBER;
    return 'https://wa.me/' . $num . '?text=' . rawurlencode($message);
}

function format_rupiah($amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function is_current_page(string $script): string
{
    $current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
    return $current === $script ? 'text-ink font-semibold' : 'text-ink-2 hover:text-ink';
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
