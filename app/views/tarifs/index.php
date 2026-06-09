<?php
$zones = [];
foreach ($tarifs as $tarif) {
    $zones[(string) $tarif['Zone']] = true;
}
$zoneNames = array_keys($zones);
sort($zoneNames);
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Parametrage</p>
        <h1>Tarifs et zones</h1>
    </div>
    <div class="page-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tarifModal">
            <i class="fa-solid fa-plus"></i> Nouveau tarif
        </button>
    </div>
</div>

<section class="data-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Zone</th>
                    <th>Poids min</th>
                    <th>Poids max</th>
                    <th>Prix</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tarifs as $t): ?>
                <tr>
                    <td><?= (int) $t['CodTarif'] ?></td>
                    <td><strong><?= htmlspecialchars($t['Zone']) ?></strong></td>
                    <td><?= number_format((float) $t['PoidsMin'], 2, ',', ' ') ?> kg</td>
                    <td><?= number_format((float) $t['PoidsMax'], 2, ',', ' ') ?> kg</td>
                    <td><?= number_format((float) $t['Prix'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#editTarif<?= (int) $t['CodTarif'] ?>">
                            Modifier
                        </button>
                        <a class="btn btn-sm btn-danger" href="<?= $config['base_url'] ?>/tarifs/delete/<?= (int) $t['CodTarif'] ?>" onclick="return confirm('Supprimer ce tarif ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php foreach ($tarifs as $t): ?>
    <div class="modal fade" id="editTarif<?= (int) $t['CodTarif'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/tarifs/update/<?= (int) $t['CodTarif'] ?>">
                <div class="modal-header">
                    <h5>Modifier zone / tarif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label" for="zone<?= (int) $t['CodTarif'] ?>">Zone</label>
                    <input class="form-control mb-3" id="zone<?= (int) $t['CodTarif'] ?>" name="zone" list="zonesList" value="<?= htmlspecialchars($t['Zone']) ?>" required>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label" for="poidsMin<?= (int) $t['CodTarif'] ?>">Poids min</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="poidsMin<?= (int) $t['CodTarif'] ?>" name="poidsMin" value="<?= htmlspecialchars($t['PoidsMin']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="poidsMax<?= (int) $t['CodTarif'] ?>">Poids max</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="poidsMax<?= (int) $t['CodTarif'] ?>" name="poidsMax" value="<?= htmlspecialchars($t['PoidsMax']) ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="prix<?= (int) $t['CodTarif'] ?>">Prix</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="prix<?= (int) $t['CodTarif'] ?>" name="prix" value="<?= htmlspecialchars($t['Prix']) ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="tarifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/tarifs/store">
            <div class="modal-header">
                <h5>Ajouter tarif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="newZone">Zone</label>
                <input class="form-control mb-3" id="newZone" name="zone" list="zonesList" placeholder="Zone A" required>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label" for="newPoidsMin">Poids min</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="newPoidsMin" name="poidsMin" placeholder="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="newPoidsMax">Poids max</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="newPoidsMax" name="poidsMax" placeholder="5" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label" for="newPrix">Prix</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="newPrix" name="prix" placeholder="2500" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<datalist id="zonesList">
    <?php foreach ($zoneNames as $zone): ?>
        <option value="<?= htmlspecialchars($zone) ?>"></option>
    <?php endforeach; ?>
</datalist>
