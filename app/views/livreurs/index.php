<?php
$statusClasses = [
    'Disponible' => 'status-paid',
    'En conge' => 'status-partial',
    'En livraison' => 'status-open',
    'Indisponible' => 'status-danger',
];
$statusIcons = [
    'Disponible' => 'fa-circle-check',
    'En conge' => 'fa-clock',
    'En livraison' => 'fa-truck',
    'Indisponible' => 'fa-circle-xmark',
];
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Gestion</p>
        <h1>Livreurs</h1>
    </div>
</div>

<div class="courier-grid">
    <?php foreach ($livreurs as $livreur): ?>
        <?php
        $status = (string) $livreur['StatutLiv'];
        $statusClass = $statusClasses[$status] ?? 'status-open';
        $statusIcon = $statusIcons[$status] ?? 'fa-circle-info';
        ?>
        <article class="courier-card">
            <div class="courier-card-head">
                <div class="courier-avatar">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div>
                    <h2><?= htmlspecialchars($livreur['NomLiv']) ?></h2>
                    <small class="text-muted">@<?= htmlspecialchars($livreur['Username'] ?? '') ?></small>
                    <span class="status-badge <?= $statusClass ?>">
                        <i class="fa-solid <?= $statusIcon ?>"></i> <?= htmlspecialchars($status) ?>
                    </span>
                </div>
            </div>

            <div class="courier-info">
                <span><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($livreur['TelLiv']) ?></span>
                <span><i class="fa-solid fa-truck"></i> <?= (int) ($livreur['LivraisonsEffectuees'] ?? 0) ?> livraison(s) effectuee(s)</span>
                <span><i class="fa-solid fa-list-check"></i> <?= (int) ($livreur['TotalLivraisons'] ?? 0) ?> livraison(s) assignee(s)</span>
            </div>

            <div class="courier-actions">
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editLivreur<?= (int) $livreur['CodLiv'] ?>">
                    <i class="fa-solid fa-pen-to-square"></i> Modifier
                </button>
            </div>
        </article>
    <?php endforeach; ?>

    <?php if (count($livreurs) === 0): ?>
        <section class="data-panel text-center text-muted py-5">
            Aucun utilisateur livreur enregistre. Creez un compte avec le role Livreur dans Utilisateurs.
        </section>
    <?php endif; ?>
</div>

<?php foreach ($livreurs as $livreur): ?>
    <div class="modal fade" id="editLivreur<?= (int) $livreur['CodLiv'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/livreurs/update/<?= (int) $livreur['CodLiv'] ?>">
                <div class="modal-header">
                    <h5>Modifier livreur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="nom<?= (int) $livreur['CodLiv'] ?>">Nom</label>
                    <input class="form-control mb-3" id="nom<?= (int) $livreur['CodLiv'] ?>" name="nom" value="<?= htmlspecialchars($livreur['NomLiv']) ?>" required>

                    <label class="form-label" for="tel<?= (int) $livreur['CodLiv'] ?>">Telephone</label>
                    <input class="form-control mb-3" id="tel<?= (int) $livreur['CodLiv'] ?>" name="tel" value="<?= htmlspecialchars($livreur['TelLiv']) ?>" required>

                    <label class="form-label" for="statut<?= (int) $livreur['CodLiv'] ?>">Statut</label>
                    <select class="form-select" id="statut<?= (int) $livreur['CodLiv'] ?>" name="statut" required>
                        <?php foreach (['Disponible', 'En conge', 'En livraison', 'Indisponible'] as $statusOption): ?>
                            <option value="<?= $statusOption ?>" <?= $livreur['StatutLiv'] === $statusOption ? 'selected' : '' ?>>
                                <?= $statusOption ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-warning">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
