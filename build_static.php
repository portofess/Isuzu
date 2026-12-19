<?php
/**
 * Static HTML Generator for Isuzu Showroom
 * Converts all PHP pages into lightweight, zero-memory static HTML for GitHub Pages & Vercel.
 */
$root = __DIR__;
require_once $root . '/includes/config.php';
require_once $root . '/includes/data.php';

function renderPhpFile(string $filePath, array $getParams = []): string
{
    $scriptName = basename($filePath);
    $runner = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'isuzu_render_runner.php';
    $code = "<?php\n"
        . '$_SERVER["PHP_SELF"] = ' . var_export('/' . $scriptName, true) . ";\n"
        . '$_GET = ' . var_export($getParams, true) . ";\n"
        . 'chdir(' . var_export(dirname($filePath), true) . ");\n"
        . 'require ' . var_export($filePath, true) . ";\n";
    file_put_contents($runner, $code);
    $out = (string) shell_exec('C:\xampp\php\php.exe "' . $runner . '"');
    return $out;
}

function rewriteToStatic(string $html, string $prefix = ''): string
{
    // Detail page links: produk.php?slug=XYZ -> produk/XYZ.html, wawasan.php?slug=XYZ -> wawasan/XYZ.html
    $html = preg_replace('/produk\.php\?slug=([a-zA-Z0-9_-]+)/', $prefix . 'produk/$1.html', $html);
    $html = preg_replace('/wawasan\.php\?slug=([a-zA-Z0-9_-]+)/', $prefix . 'wawasan/$1.html', $html);
    // JS template literal in isuzu-advisor
    $html = str_replace('produk.php?slug=${slug}', $prefix . 'produk/${slug}.html', $html);

    // Query filter links: produk.php?kategori= -> produk.html?kategori=, etc.
    $html = preg_replace('/([a-z0-9-]+)\.php\?/', $prefix . '$1.html?', $html);
    // Standard page links
    $html = preg_replace('/([a-z0-9-]+)\.php\b/', $prefix . '$1.html', $html);

    if ($prefix !== '') {
        $html = preg_replace('/((?:href|src)=["\'])(assets\/)/', '$1' . $prefix . '$2', $html);
        // Fix root-level html links that weren't already prefixed
        $html = preg_replace('/(href=["\'])(?!https?:|mailto:|tel:|#|' . preg_quote($prefix, '/') . ')([a-z0-9-]+\.html)/', '$1' . $prefix . '$2', $html);
    }

    return $html;
}

$pages = [
    'index.php',
    'produk.php',
    'promo.php',
    'daftar-harga.php',
    'simulasi-kredit.php',
    'kalkulator-bbm.php',
    'isuzu-advisor.php',
    'brosur.php',
    'business-hub.php',
    'dana-tunai.php',
    'tender.php',
    'wawasan.php',
    'kontak.php',
    'admin.php',
];

$count = 0;
foreach ($pages as $page) {
    $html = renderPhpFile($root . '/' . $page);
    $staticHtml = rewriteToStatic($html, '');
    $outName = str_replace('.php', '.html', $page);
    file_put_contents($root . '/' . $outName, $staticHtml);
    echo "Built {$outName} (" . strlen($staticHtml) . " bytes)\n";
    $count++;
}

if (!is_dir($root . '/produk')) mkdir($root . '/produk', 0775, true);
foreach ($ISUZU_MODELS as $m) {
    $slug = $m['slug'];
    $html = renderPhpFile($root . '/produk.php', ['slug' => $slug]);
    $staticHtml = rewriteToStatic($html, '../');
    file_put_contents($root . '/produk/' . $slug . '.html', $staticHtml);
    $count++;
}
echo "Built " . count($ISUZU_MODELS) . " model pages in produk/\n";

if (!is_dir($root . '/wawasan')) mkdir($root . '/wawasan', 0775, true);
foreach ($ARTICLES as $a) {
    $slug = $a['slug'];
    $html = renderPhpFile($root . '/wawasan.php', ['slug' => $slug]);
    $staticHtml = rewriteToStatic($html, '../');
    file_put_contents($root . '/wawasan/' . $slug . '.html', $staticHtml);
    $count++;
}
echo "Built " . count($ARTICLES) . " article pages in wawasan/\n";
echo "Total static HTML files generated: {$count}\n";
