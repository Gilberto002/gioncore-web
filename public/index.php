<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$root = dirname(__DIR__);
$isHostinger = basename(__DIR__) === 'public_html';
$runtime = $isHostinger ? $root.'/hbuilds/last-source' : $root;

if (is_file($maintenance = $runtime.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

$hasKey = is_file($runtime.'/.env')
    || is_file($runtime.'/bootstrap/cache/config.php')
    || !empty($_SERVER['APP_KEY'] ?? $_ENV['APP_KEY'] ?? getenv('APP_KEY'));

if (!$isHostinger || ($hasKey && is_file($runtime.'/vendor/autoload.php'))) {
    require $runtime.'/vendor/autoload.php';

    /** @var Application $app */
    $app = require_once $runtime.'/bootstrap/app.php';
    $app->usePublicPath(__DIR__);
    $app->handleRequest(Request::capture());

    return;
}

// Hostinger can publish compiled assets before the Laravel runtime is ready.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($path !== '/' || !in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code($path === '/contact' ? 503 : ($path === '/' ? 405 : 404));
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['message' => $path === '/contact' ? 'Escríbenos a javier@gioncore.com.' : 'Recurso no disponible.']);

    return;
}

$manifestFile = __DIR__.'/build/manifest.json';
$manifest = is_file($manifestFile) ? json_decode(file_get_contents($manifestFile), true) : [];
$entry = $manifest['resources/js/app.js'] ?? null;
if (!isset($entry['file'])) {
    http_response_code(503);
    return;
}

$assetUrl = static fn (string $file): string => '/build/'.htmlspecialchars($file, ENT_QUOTES, 'UTF-8');
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-cache');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="gioncore-contact-mode" content="email">
    <title>GionCore — Intelligence Engineered</title>
    <meta name="description" content="Conoce los productos digitales de GionCore para gestión de personas, asistencia y automatización operativa.">
    <meta property="og:title" content="GionCore — Intelligence Engineered">
    <meta property="og:description" content="Desarrollo de software e IA para empresas que quieren liderar.">
    <meta property="og:url" content="https://gioncore.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.cdnfonts.com/css/aileron" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <?php foreach ($entry['css'] ?? [] as $style): ?>
        <link rel="stylesheet" href="<?= $assetUrl($style) ?>">
    <?php endforeach; ?>
    <script type="module" src="<?= $assetUrl($entry['file']) ?>"></script>
</head>
<body>
    <div id="app"></div>
    <noscript>
        <h1>Productos de GionCore</h1>
        <ul>
            <li><a href="https://nom35.gioncore.com/">GionCore People · NOM-035</a></li>
            <li><a href="https://asistencia.gioncore.com/">ASISTENCIA PRO</a></li>
        </ul>
    </noscript>
</body>
</html>
