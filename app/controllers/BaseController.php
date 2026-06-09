<?php
declare(strict_types=1);

namespace App\Controllers;

class BaseController
{
    protected array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/config.php';
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        require __DIR__ . '/../views/partials/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/partials/footer.php';
    }

    protected function renderPublic(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $this->config['base_url'] . $path);
        exit;
    }

    protected function sanitize(string $value): string
    {
        return trim($value);
    }

    protected function postString(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;
        if (!is_scalar($value)) {
            return $default;
        }

        $value = $this->sanitize((string) $value);
        return $value !== '' ? $value : $default;
    }

    protected function postInt(string $key): int
    {
        return filter_input(INPUT_POST, $key, FILTER_VALIDATE_INT) ?: 0;
    }

    protected function postFloat(string $key, float $default = 0.0): float
    {
        $value = $_POST[$key] ?? null;
        if (!is_scalar($value)) {
            return $default;
        }

        $normalized = str_replace(',', '.', trim((string) $value));
        return is_numeric($normalized) ? (float) $normalized : $default;
    }

    protected function fail(string $message, string $redirectPath): void
    {
        $_SESSION['error'] = $message;
        $this->redirect($redirectPath);
    }
}
