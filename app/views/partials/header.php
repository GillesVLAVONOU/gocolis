<?php
declare(strict_types=1);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim((string) ($config['base_url'] ?? ''), '/');
if ($basePath !== '' && strncmp($requestPath, $basePath, strlen($basePath)) === 0) {
    $requestPath = substr($requestPath, strlen($basePath)) ?: '/';
}
$requestPath = '/' . trim($requestPath, '/');
$isActive = static function (string $path) use ($requestPath): string {
    if ($path === '/dashboard' && ($requestPath === '/' || $requestPath === '/dashboard')) {
        return ' active';
    }

    return strncmp($requestPath, $path, strlen($path)) === 0 ? ' active' : '';
};
$role = (string) ($_SESSION['role'] ?? '');
$canAdmin = $role === 'Admin';
$canAgent = in_array($role, ['Admin', 'Agent'], true);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['app_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/app.css?v=20260520c" rel="stylesheet">
</head>
<body>
<div class="container-fluid app-shell">
    <div class="row min-vh-100">
        <aside class="col-md-3 col-lg-2 sidebar">
            <div class="brand-mark">
                <span><i class="fa-solid fa-truck-fast"></i></span>
                <div>
                    <strong>GoColis</strong>
                    <small>Gestion livraison</small>
                </div>
            </div>
            <nav class="sidebar-nav">
                <?php if ($canAgent): ?>
                    <a class="nav-link<?= $isActive('/dashboard') ?>" href="<?= $config['base_url'] ?>/dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    <a class="nav-link<?= $isActive('/clients') ?>" href="<?= $config['base_url'] ?>/clients"><i class="fa-solid fa-users"></i> Clients</a>
                    <a class="nav-link<?= $isActive('/orders') ?>" href="<?= $config['base_url'] ?>/orders"><i class="fa-solid fa-cart-flatbed"></i> Commandes</a>
                    <a class="nav-link<?= $isActive('/deliveries') ?>" href="<?= $config['base_url'] ?>/deliveries"><i class="fa-solid fa-motorcycle"></i> Livraisons</a>
                    <a class="nav-link<?= $isActive('/invoices') ?>" href="<?= $config['base_url'] ?>/invoices"><i class="fa-solid fa-file-invoice"></i> Factures</a>
                    <a class="nav-link<?= $isActive('/payments') ?>" href="<?= $config['base_url'] ?>/payments"><i class="fa-solid fa-money-check-dollar"></i> Paiements</a>
                <?php endif; ?>
                <?php if ($canAdmin): ?>
                    <a class="nav-link<?= $isActive('/livreurs') ?>" href="<?= $config['base_url'] ?>/livreurs"><i class="fa-solid fa-id-card"></i> Livreurs</a>
                    <a class="nav-link<?= $isActive('/tarifs') ?>" href="<?= $config['base_url'] ?>/tarifs"><i class="fa-solid fa-tags"></i> Tarifs</a>
                    <a class="nav-link<?= $isActive('/users') ?>" href="<?= $config['base_url'] ?>/users"><i class="fa-solid fa-user-shield"></i> Utilisateurs</a>
                <?php endif; ?>
                <?php if ($role === 'Livreur'): ?>
                    <a class="nav-link<?= $isActive('/courier/deliveries') ?>" href="<?= $config['base_url'] ?>/courier/deliveries"><i class="fa-solid fa-route"></i> Mes livraisons</a>
                <?php endif; ?>
            </nav>
            <a class="nav-link logout-link" href="<?= $config['base_url'] ?>/logout"><i class="fa-solid fa-right-from-bracket"></i> Deconnexion</a>
        </aside>
        <main class="col-md-9 col-lg-10 main-content">
            <nav class="topbar">
                <span class="navbar-brand mb-0 h1">Administration GoColis</span>
                <span class="user-chip"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['display_name'] ?? $_SESSION['username'] ?? '') ?> · <?= htmlspecialchars($role) ?></span>
            </nav>
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
