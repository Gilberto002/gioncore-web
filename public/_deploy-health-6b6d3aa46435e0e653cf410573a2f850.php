<?php
header('Content-Type: application/json');
header('Cache-Control: no-store');
$root = dirname(__DIR__);
$checks = ['vendor' => is_file($root . '/vendor/autoload.php'),
  'bootstrap' => is_file($root . '/bootstrap/app.php'),
  'env' => is_file($root . '/.env'),
  'storage_writable' => is_writable($root . '/storage'),
  'storage_logs' => is_dir($root . '/storage/logs'),
  'cache_writable' => is_writable($root . '/bootstrap/cache'),
  'cache_config' => is_file($root . '/bootstrap/cache/config.php'),
  'runtime_location' => str_contains($root, 'hbuilds') ? 'hbuilds' : (str_contains($root, 'public_html') ? 'public_html' : 'other'),
  'env_shared' => is_file(dirname($root, 2) . '/shared/.env'),
  'composer_present' => is_file($root . '/composer.lock')];
if ($checks['vendor'] && $checks['bootstrap']) {
    try {
        require $root . '/vendor/autoload.php';
        $app = require $root . '/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Http\Kernel::class)->bootstrap();
        $checks['boot'] = 'ok';
        $checks['app_key_configured'] = is_string(config('app.key')) && config('app.key') !== '';
    } catch (Throwable $e) {
        $checks['boot'] = get_class($e);
    }
}
echo json_encode($checks);
