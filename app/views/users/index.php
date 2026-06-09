<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Utilisateurs</h1>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="fa-solid fa-user-plus"></i> Nouveau compte
        </button>
    </div>
</div>

<section class="data-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Role</th>
                    <th>Profil livreur</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int) $user['CodAdmin'] ?></td>
                    <td><strong><?= htmlspecialchars($user['Username']) ?></strong></td>
                    <td><span class="status-badge status-open"><?= htmlspecialchars($user['Role']) ?></span></td>
                    <td>
                        <?php if ($user['Role'] === 'Livreur'): ?>
                            <strong><?= htmlspecialchars($user['NomLiv'] ?? $user['Username']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($user['TelLiv'] ?? '-') ?> · <?= htmlspecialchars($user['StatutLiv'] ?? 'Disponible') ?></small>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#editUser<?= (int) $user['CodAdmin'] ?>">
                            Modifier
                        </button>
                        <?php if ((int) $user['CodAdmin'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                            <a class="btn btn-sm btn-danger" href="<?= $config['base_url'] ?>/users/delete/<?= (int) $user['CodAdmin'] ?>" onclick="return confirm('Supprimer ce compte ?')">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php foreach ($users as $user): ?>
    <div class="modal fade" id="editUser<?= (int) $user['CodAdmin'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog user-account-dialog">
            <form class="modal-content user-account-modal" method="post" action="<?= $config['base_url'] ?>/users/update/<?= (int) $user['CodAdmin'] ?>">
                <div class="modal-header">
                    <h5>Modifier compte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="username<?= (int) $user['CodAdmin'] ?>">Utilisateur</label>
                    <input class="form-control mb-3" id="username<?= (int) $user['CodAdmin'] ?>" name="username" value="<?= htmlspecialchars($user['Username']) ?>" required>

                    <label class="form-label" for="role<?= (int) $user['CodAdmin'] ?>">Role</label>
                    <select class="form-select mb-3 user-role-select" id="role<?= (int) $user['CodAdmin'] ?>" name="role" required>
                        <?php foreach (['Admin', 'Agent', 'Livreur'] as $role): ?>
                            <option value="<?= $role ?>" <?= $user['Role'] === $role ? 'selected' : '' ?>><?= $role ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="courier-field mb-3">
                        <div class="admin-section-title">
                            <h6>Profil livreur</h6>
                        </div>

                        <label class="form-label" for="nomLiv<?= (int) $user['CodAdmin'] ?>">Nom du livreur</label>
                        <input class="form-control mb-3" id="nomLiv<?= (int) $user['CodAdmin'] ?>" name="nomLiv" value="<?= htmlspecialchars($user['NomLiv'] ?? $user['Username']) ?>">

                        <label class="form-label" for="telLiv<?= (int) $user['CodAdmin'] ?>">Telephone</label>
                        <input class="form-control mb-3" id="telLiv<?= (int) $user['CodAdmin'] ?>" name="telLiv" value="<?= htmlspecialchars($user['TelLiv'] ?? '') ?>">

                        <label class="form-label" for="statutLiv<?= (int) $user['CodAdmin'] ?>">Statut</label>
                        <select class="form-select" id="statutLiv<?= (int) $user['CodAdmin'] ?>" name="statutLiv">
                            <?php foreach (['Disponible', 'En conge', 'En livraison', 'Indisponible'] as $statusOption): ?>
                                <option value="<?= $statusOption ?>" <?= ($user['StatutLiv'] ?? 'Disponible') === $statusOption ? 'selected' : '' ?>>
                                    <?= $statusOption ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <label class="form-label" for="password<?= (int) $user['CodAdmin'] ?>">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="password<?= (int) $user['CodAdmin'] ?>" name="password" placeholder="Laisser vide pour conserver">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog user-account-dialog">
        <form class="modal-content user-account-modal" method="post" action="<?= $config['base_url'] ?>/users/store">
            <div class="modal-header">
                <h5>Nouveau compte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="newUsername">Utilisateur</label>
                <input class="form-control mb-3" id="newUsername" name="username" required>

                <label class="form-label" for="newPassword">Mot de passe</label>
                <input type="password" class="form-control mb-3" id="newPassword" name="password" minlength="6" required>

                <label class="form-label" for="newRole">Role</label>
                <select class="form-select mb-3 user-role-select" id="newRole" name="role" required>
                    <option value="Agent">Agent</option>
                    <option value="Livreur">Livreur</option>
                    <option value="Admin">Admin</option>
                </select>

                <div class="courier-field">
                    <div class="admin-section-title">
                        <h6>Profil livreur</h6>
                    </div>

                    <label class="form-label" for="newNomLiv">Nom du livreur</label>
                    <input class="form-control mb-3" id="newNomLiv" name="nomLiv" placeholder="Nom affiche dans les livraisons">

                    <label class="form-label" for="newTelLiv">Telephone</label>
                    <input class="form-control mb-3" id="newTelLiv" name="telLiv" placeholder="Telephone du livreur">

                    <label class="form-label" for="newStatutLiv">Statut</label>
                    <select class="form-select" id="newStatutLiv" name="statutLiv">
                        <option value="Disponible">Disponible</option>
                        <option value="En conge">En conge</option>
                        <option value="En livraison">En livraison</option>
                        <option value="Indisponible">Indisponible</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Creer le compte</button>
            </div>
        </form>
    </div>
</div>
