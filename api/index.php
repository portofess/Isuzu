<?php

$allowedPages = [
    'index.php',
    'produk.php',
    'promo.php',
    'dana-tunai.php',
    'business-hub.php',
    'daftar-harga.php',
    'brosur.php',
    'kalkulator-bbm.php',
    'simulasi-kredit.php',
    'isuzu-advisor.php',
    'tender.php',
    'wawasan.php',
    'kontak.php',
];

$route = $_GET['__route'] ?? '';
if ($route === '') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $route = ltrim($path, '/');
}
if ($route === '' || $route === '/') {
    $route = 'index.php';
}

if (!in_array($route, $allowedPages, true)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

unset($_GET['__route']);
$_SERVER['PHP_SELF'] = '/' . $route;
header('Content-Type: text/html; charset=UTF-8');

$root = dirname(__DIR__);
chdir($root);
require $root . '/' . $route;
