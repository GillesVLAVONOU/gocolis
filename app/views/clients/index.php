<?php $isAdmin = ($_SESSION['role'] ?? '') === 'Admin'; ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Gestion</p>
        <h1>Clients</h1>
    </div>
    <div class="page-actions">
        <form class="d-flex" method="get">
            <input class="form-control me-2" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Rechercher client">
            <button class="btn btn-outline-primary">Rechercher</button>
        </form>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#clientModal">
            <i class="fa-solid fa-plus"></i> Nouveau client
        </button>
    </div>
</div>

<section class="data-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead>
                <tr><th>ID</th><th>Nom</th><th>Telephone</th><th>Adresse</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td><?= (int) $c['CodClt'] ?></td>
                    <td><strong><?= htmlspecialchars($c['NomClt']) ?></strong></td>
                    <td><?= htmlspecialchars($c['TelClt']) ?></td>
                    <td><?= htmlspecialchars($c['AdresseClt']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#editClient<?= (int) $c['CodClt'] ?>">Modifier</button>
                        <?php if ($isAdmin): ?>
                            <a class="btn btn-sm btn-danger" href="<?= $config['base_url'] ?>/clients/delete/<?= (int) $c['CodClt'] ?>" onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php foreach ($clients as $c): ?>
    <div class="modal fade" id="editClient<?= (int) $c['CodClt'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/clients/update/<?= (int) $c['CodClt'] ?>">
                <div class="modal-header">
                    <h5>Modifier client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="nom<?= (int) $c['CodClt'] ?>">Nom</label>
                    <input class="form-control mb-3" id="nom<?= (int) $c['CodClt'] ?>" name="nom" value="<?= htmlspecialchars($c['NomClt']) ?>" required>

                    <label class="form-label" for="tel<?= (int) $c['CodClt'] ?>">Telephone</label>
                    <input class="form-control mb-3" id="tel<?= (int) $c['CodClt'] ?>" name="tel" value="<?= htmlspecialchars($c['TelClt']) ?>" required>

                    <label class="form-label" for="adresse<?= (int) $c['CodClt'] ?>">Adresse</label>
                    <textarea class="form-control" id="adresse<?= (int) $c['CodClt'] ?>" name="adresse" required><?= htmlspecialchars($c['AdresseClt']) ?></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-warning">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="clientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/clients/store">
            <div class="modal-header">
                <h5>Ajouter client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="newNom">Nom</label>
                <input class="form-control mb-3" id="newNom" name="nom" placeholder="Nom" required>
                <label class="form-label" for="newTel">Telephone</label>
                <input class="form-control mb-3" id="newTel" name="tel" placeholder="Telephone" required>
                <label class="form-label" for="newAdresse">Adresse</label>
                <textarea class="form-control" id="newAdresse" name="adresse" placeholder="Adresse" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
