<?php $isAdmin = ($_SESSION['role'] ?? '') === 'Admin'; ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Gestion</p>
        <h1>Commandes</h1>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal">
            <i class="fa-solid fa-plus"></i> Nouvelle commande
        </button>
    </div>
</div>

<section class="data-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead>
                <tr><th>ID</th><th>Date</th><th>Statut</th><th>Client</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= (int) $o['CodCmde'] ?></td>
                    <td><?= htmlspecialchars($o['DateCmde']) ?></td>
                    <td><span class="status-badge status-open"><?= htmlspecialchars($o['StatutCmde']) ?></span></td>
                    <td><?= htmlspecialchars($o['NomClt']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-info" href="<?= $config['base_url'] ?>/orders/details/<?= (int) $o['CodCmde'] ?>">Details</a>
                        <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#editOrder<?= (int) $o['CodCmde'] ?>">Modifier</button>
                        <?php if ($isAdmin): ?>
                            <a class="btn btn-sm btn-danger" href="<?= $config['base_url'] ?>/orders/delete/<?= (int) $o['CodCmde'] ?>" onclick="return confirm('Supprimer cette commande ?')">Supprimer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php foreach ($orders as $o): ?>
    <?php $parcels = $orderParcels[(int) $o['CodCmde']] ?? []; ?>
    <div class="modal fade" id="editOrder<?= (int) $o['CodCmde'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg order-edit-dialog">
            <form class="modal-content order-edit-modal" method="post" action="<?= $config['base_url'] ?>/orders/update/<?= (int) $o['CodCmde'] ?>">
                <div class="modal-header">
                    <h5>Modifier commande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="date<?= (int) $o['CodCmde'] ?>">Date</label>
                    <input type="date" class="form-control mb-3" id="date<?= (int) $o['CodCmde'] ?>" name="date" value="<?= htmlspecialchars($o['DateCmde']) ?>">

                    <label class="form-label" for="statut<?= (int) $o['CodCmde'] ?>">Statut</label>
                    <select class="form-select mb-3" id="statut<?= (int) $o['CodCmde'] ?>" name="statut">
                        <?php foreach (['En attente', 'En preparation', 'En cours', 'Livree', 'Annulee'] as $status): ?>
                            <option value="<?= $status ?>" <?= $o['StatutCmde'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label class="form-label" for="depart<?= (int) $o['CodCmde'] ?>">Adresse depart</label>
                    <textarea class="form-control mb-3" id="depart<?= (int) $o['CodCmde'] ?>" name="depart"><?= htmlspecialchars($o['AdresseDepart']) ?></textarea>

                    <label class="form-label" for="arrivee<?= (int) $o['CodCmde'] ?>">Adresse arrivee</label>
                    <textarea class="form-control mb-3" id="arrivee<?= (int) $o['CodCmde'] ?>" name="arrivee"><?= htmlspecialchars($o['AdresseArrive']) ?></textarea>

                    <label class="form-label" for="client<?= (int) $o['CodCmde'] ?>">Client</label>
                    <select class="form-select" id="client<?= (int) $o['CodCmde'] ?>" name="codclt" required>
                        <?php foreach ($clients as $c): ?>
                            <option value="<?= (int) $c['CodClt'] ?>" <?= (int) $c['CodClt'] === (int) $o['CodClt'] ? 'selected' : '' ?>><?= htmlspecialchars($c['NomClt']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <hr>
                    <div class="admin-parcels">
                        <div class="admin-section-title">
                            <h6>Colis de la commande</h6>
                            <button class="btn btn-sm btn-outline-primary add-admin-parcel" type="button">
                                <i class="fa-solid fa-plus"></i> Ajouter
                            </button>
                        </div>
                        <div class="admin-parcel-rows">
                            <?php foreach ($parcels ?: [['PoidsColis' => '', 'VolumeColis' => '', 'DescriptionColis' => '']] as $parcel): ?>
                                <div class="row g-2 admin-parcel-row">
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" min="0.01" class="form-control" name="poids[]" placeholder="Poids kg" value="<?= htmlspecialchars((string) ($parcel['PoidsColis'] ?? '')) ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" min="0" class="form-control" name="volume[]" placeholder="Volume" value="<?= htmlspecialchars((string) ($parcel['VolumeColis'] ?? '')) ?>">
                                    </div>
                                    <div class="col-md-5">
                                        <input class="form-control" name="description[]" placeholder="Description" value="<?= htmlspecialchars((string) ($parcel['DescriptionColis'] ?? '')) ?>">
                                    </div>
                                    <div class="col-md-1 d-grid">
                                        <button class="btn btn-outline-secondary remove-admin-parcel" type="button" aria-label="Retirer ce colis">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-warning">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/orders/store">
            <div class="modal-header">
                <h5>Nouvelle commande</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-6"><input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-md-6"><input class="form-control" name="statut" value="En attente"></div>
                    <div class="col-md-6"><textarea class="form-control" name="depart" placeholder="Adresse depart"></textarea></div>
                    <div class="col-md-6"><textarea class="form-control" name="arrivee" placeholder="Adresse arrivee"></textarea></div>
                    <div class="col-md-12">
                        <select class="form-select" name="codclt" required>
                            <option value="">Choisir client</option>
                            <?php foreach ($clients as $c): ?><option value="<?= (int) $c['CodClt'] ?>"><?= htmlspecialchars($c['NomClt']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <hr>
                <div class="admin-parcels">
                    <div class="admin-section-title">
                        <h6>Colis</h6>
                        <button class="btn btn-sm btn-outline-primary add-admin-parcel" type="button">
                            <i class="fa-solid fa-plus"></i> Ajouter
                        </button>
                    </div>
                    <div class="admin-parcel-rows">
                        <div class="row g-2 admin-parcel-row">
                            <div class="col-md-3"><input type="number" step="0.01" min="0.01" class="form-control" name="poids[]" placeholder="Poids kg" required></div>
                            <div class="col-md-3"><input type="number" step="0.01" min="0" class="form-control" name="volume[]" placeholder="Volume"></div>
                            <div class="col-md-6"><input class="form-control" name="description[]" placeholder="Description"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
