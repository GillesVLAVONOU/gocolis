<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler, bool $auth = true, array $roles = []): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
            'auth' => $auth,
            'roles' => $roles,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $cleanUri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $cleanUri = str_replace('\\', '/', (string) $cleanUri);

        // Strip directory of front controller (ex: /gocolis/public/index.php -> /gocolis/public)
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $basePath = rtrim(dirname($scriptName), '/');
        if ($basePath !== '' && $basePath !== '/' && strncmp($cleanUri, $basePath, strlen($basePath)) === 0) {
            $cleanUri = substr($cleanUri, strlen($basePath)) ?: '/';
        }

        // Fallback: certains serveurs (nginx, vhost) mettent SCRIPT_NAME=/index.php alors que
        // REQUEST_URI contient encore le prefixe applicatif — on retire base_url de config.
        $cfg = require __DIR__ . '/../../config/config.php';
        $appBase = isset($cfg['base_url']) ? (string) $cfg['base_url'] : '';
        if ($appBase !== '' && $appBase !== '/' && strncmp($cleanUri, $appBase, strlen($appBase)) === 0) {
            $cleanUri = substr($cleanUri, strlen($appBase)) ?: '/';
        }

        $cleanUri = rtrim($cleanUri, '/');
        if ($cleanUri === '') {
            $cleanUri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $regex = preg_replace('#\{[a-zA-Z_]+\}#', '([0-9]+)', $route['path']);
            $regex = '#^' . $regex . '$#';

            if (!preg_match($regex, $cleanUri, $matches)) {
                continue;
            }

            array_shift($matches);
            $matches = array_map('intval', $matches);

            if ($route['auth'] && empty($_SESSION['user_id'])) {
                $cfg = require __DIR__ . '/../../config/config.php';
                header('Location: ' . $cfg['base_url'] . '/login');
                exit;
            }

            if ($route['auth'] && $route['roles'] !== []) {
                $role = (string) ($_SESSION['role'] ?? '');
                if (!in_array($role, $route['roles'], true)) {
                    $cfg = require __DIR__ . '/../../config/config.php';
                    $fallback = $role === 'Livreur' ? '/courier/deliveries' : '/dashboard';
                    $_SESSION['error'] = 'Acces non autorise pour votre profil.';
                    header('Location: ' . $cfg['base_url'] . $fallback);
                    exit;
                }
            }

            [$controllerClass, $action] = $route['handler'];
            $controller = new $controllerClass();
            $controller->$action(...$matches);
            return;
        }

        http_response_code(404);
        echo 'Page non trouvee';
    }
}
