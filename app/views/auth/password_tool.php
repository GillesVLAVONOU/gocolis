<?php
declare(strict_types=1);
// Garde-fous si la vue est incluse sans toutes les variables (evite page blanche / erreurs strictes).
$username = isset($username) ? (string) $username : 'admin';
$plain_password = isset($plain_password) ? (string) $plain_password : '';
$apply_update = !empty($apply_update);
$error = $error ?? null;
$result = $result ?? null;
$generated_hash = $generated_hash ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outil mot de passe admin - GoColis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-3">Generation hash mot de passe</h3>
                    <p class="text-muted">
                        Outil de maintenance. Supprimez la route <code>/password-admin-tool</code> apres usage pour eviter tout acces non souhaite.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($result)): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($result) ?></div>
                    <?php endif; ?>

                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Utilisateur</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($plain_password) ?>" required>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="apply_update" name="apply_update" <?= !empty($apply_update) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="apply_update">
                                Mettre a jour directement la base de donnees
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Generer / Mettre a jour</button>
                    </form>

                    <?php if (!empty($generated_hash)): ?>
                        <hr>
                        <label class="form-label fw-semibold">Hash genere</label>
                        <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($generated_hash) ?></textarea>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
