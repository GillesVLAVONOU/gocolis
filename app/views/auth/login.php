<?php $config = require __DIR__ . '/../../../config/config.php'; ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - GoColis</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/app.css?v=login-20260519" rel="stylesheet">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-card" aria-label="Connexion GoColis">
            <div class="login-logo">
                <i class="fa-solid fa-truck-fast"></i>
            </div>

            <header class="login-heading">
                <h1>GoColis</h1>
                <p>Systeme de Gestion des Livraisons</p>
            </header>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="login-alert"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form class="login-form" method="post" action="<?= $config['base_url'] ?>/login">
                <div class="login-field">
                    <label for="username">Identifiant</label>
                    <div class="login-input">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="username" name="username" value="admin" autocomplete="username" required>
                    </div>
                </div>

                <div class="login-field">
                    <label for="password">Mot de passe</label>
                    <div class="login-input">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" value="admin123" autocomplete="current-password" required>
                        <button class="login-password-toggle" type="button" aria-label="Afficher le mot de passe" aria-pressed="false">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="login-submit" type="submit">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Se connecter
                </button>
            </form>

            <div class="login-demo">
                <i class="fa-solid fa-circle-info"></i>
                <span>Identifiants par defaut : <strong>admin</strong> / <strong>admin123</strong></span>
            </div>
        </section>
    </main>

    <footer class="login-footer">&copy; <?= date('Y') ?> GoColis &mdash; Tous droits reserves</footer>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.querySelector('.login-password-toggle');
        toggleButton.addEventListener('click', function () {
            const shouldShow = passwordInput.type === 'password';
            passwordInput.type = shouldShow ? 'text' : 'password';
            toggleButton.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
        });
    </script>
</body>
</html>
