<div class="d-flex justify-content-between mb-3">
    <h5>Livraisons</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deliveryModal">Nouvelle livraison</button>
</div>
<table class="table table-striped datatable">
    <thead><tr><th>ID</th><th>Date</th><th>Statut</th><th>Commande</th><th>Livreur</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($deliveries as $d): ?>
        <tr>
            <td><?= (int)$d['CodLivraison'] ?></td><td><?= htmlspecialchars($d['DateLivraison']) ?></td><td><?= htmlspecialchars($d['StatutLivraison']) ?></td><td>#<?= (int)$d['CodCmde'] ?></td><td><?= htmlspecialchars($d['NomLiv']) ?></td>
            <td>
                <form method="post" action="<?= $config['base_url'] ?>/deliveries/status/<?= (int)$d['CodLivraison'] ?>">
                    <select class="form-select form-select-sm" name="statut" onchange="this.form.submit()">
                        <?php foreach (['En preparation', 'En cours', 'Livree'] as $s): ?><option value="<?= $s ?>" <?= $d['StatutLivraison'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                    </select>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="modal fade" id="deliveryModal"><div class="modal-dialog"><form class="modal-content" method="post" action="<?= $config['base_url'] ?>/deliveries/store">
    <div class="modal-header"><h5>Affecter livraison</h5></div>
    <div class="modal-body">
        <input class="form-control mb-2" type="date" name="date" value="<?= date('Y-m-d') ?>">
        <input class="form-control mb-2" name="statut" value="En preparation">
        <select class="form-select mb-2" name="commande" required><option value="">Commande</option><?php foreach ($orders as $o): ?><option value="<?= (int)$o['CodCmde'] ?>">#<?= (int)$o['CodCmde'] ?></option><?php endforeach; ?></select>
        <select class="form-select" name="livreur" required>
            <option value="">Livreur disponible</option>
            <?php foreach ($couriers as $l): ?>
                <option value="<?= (int)$l['CodLiv'] ?>"><?= htmlspecialchars($l['NomLiv']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (count($couriers) === 0): ?>
            <small class="text-muted d-block mt-2">Aucun livreur disponible pour le moment.</small>
        <?php endif; ?>
    </div>
    <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
</form></div></div>
