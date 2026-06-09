<div class="d-flex justify-content-between mb-3">
    <h5>Paiements</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">Enregistrer paiement</button>
</div>
<table class="table table-striped datatable">
    <thead><tr><th>ID</th><th>Libelle</th><th>Moyen</th><th>Montant</th><th>Date</th><th>Statut</th><th>Facture</th></tr></thead>
    <tbody>
    <?php foreach ($payments as $p): ?>
        <tr>
            <td><?= (int)$p['CodPaie'] ?></td><td><?= htmlspecialchars($p['LibPaie']) ?></td><td><?= htmlspecialchars($p['MoyenPaie']) ?></td><td><?= number_format((float)$p['Montant'], 2, ',', ' ') ?></td><td><?= htmlspecialchars($p['DatePaie']) ?></td><td><?= htmlspecialchars($p['StatutPaie']) ?></td><td>#<?= (int)$p['CodFact'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="modal fade" id="paymentModal"><div class="modal-dialog"><form class="modal-content" method="post" action="<?= $config['base_url'] ?>/payments/store">
    <div class="modal-header"><h5>Nouveau paiement</h5></div>
    <div class="modal-body">
        <input class="form-control mb-2" name="libelle" placeholder="Libelle" required>
        <input class="form-control mb-2" name="moyen" placeholder="Moyen (Cash, Mobile Money...)" required>
        <input class="form-control mb-2" name="montant" placeholder="Montant" required>
        <input class="form-control mb-2" type="date" name="date" value="<?= date('Y-m-d') ?>">
        <select class="form-select mb-2" name="statut"><option>Paye</option><option>En attente</option></select>
        <select class="form-select" name="facture" required><option value="">Facture</option><?php foreach ($invoices as $i): ?><option value="<?= (int)$i['CodFact'] ?>">#<?= (int)$i['CodFact'] ?> - <?= number_format((float)$i['MontantFact'], 2, ',', ' ') ?></option><?php endforeach; ?></select>
    </div>
    <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
</form></div></div>
