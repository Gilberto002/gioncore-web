<?php
header('Content-Type: application/json');
header('Cache-Control: no-store');
$base = __DIR__;
$domain = basename($base) === 'public_html' ? dirname($base) : dirname($base, 2);
$paths = [];
$visited = 0;
$skip = ['vendor','node_modules','storage','.git','build','assets'];
$scan = function ($dir, $depth) use (&$scan, &$paths, &$visited, $domain, $skip) {
    if (++$visited > 600 || !is_dir($dir)) return;
    $relative = ltrim(substr($dir, strlen($domain)), '/');
    if (is_file($dir . '/artisan') || is_file($dir . '/bootstrap/app.php') || is_file($dir . '/vendor/autoload.php') || is_file($dir . '/.env')) {
        $paths[$relative ?: '.'] = [
            'artisan' => is_file($dir . '/artisan'),
            'bootstrap' => is_file($dir . '/bootstrap/app.php'),
            'vendor' => is_file($dir . '/vendor/autoload.php'),
            'env' => is_file($dir . '/.env'),
            'storage' => is_dir($dir . '/storage'),
        ];
    }
    if ($depth < 1) return;
    foreach (@scandir($dir) ?: [] as $name) {
        if (str_starts_with($name, '.') || in_array($name, $skip, true)) continue;
        $path = $dir . '/' . $name;
        if (is_dir($path) && !is_link($path)) $scan($path, $depth - 1);
        elseif (is_link($path) && in_array($name, ['current','last-source'], true)) $scan($path, 0);
    }
};
$scan($domain, 4);
echo json_encode(['location' => basename($base), 'parent' => basename(dirname($base)), 'domain_paths' => $paths, 'visited' => $visited]);
