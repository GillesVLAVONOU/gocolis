<?php
declare(strict_types=1);

use App\Core\Router;

$config = require __DIR__ . '/../config/config.php';

$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = $remoteAddr === '127.0.0.1'
    || $remoteAddr === '::1'
    || strncmp($remoteAddr, '127.', 4) === 0
    || strncmp($remoteAddr, '::ffff:127.', 11) === 0;
if (!empty($config['debug']) || $isLocal) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

session_set_cookie_params([
    'httponly' => true,
    'secure' => false,
    'samesite' => 'Lax',
]);
session_name($config['session']['name']);
session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    $parts[0] = strtolower($parts[0]);
    $file = $baseDir . implode('/', $parts) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

$router = new Router();
$registerRoutes = require __DIR__ . '/../routes/web.php';
$registerRoutes($router);
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
