<div class="page-head">
    <div>
        <p class="eyebrow">Espace livreur</p>
        <h1>Mes livraisons</h1>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card">
            <span>Livraisons assignees</span>
            <strong><?= count($deliveries) ?></strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card metric-card-accent">
            <span>En cours</span>
            <strong><?= count($activeDeliveries) ?></strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <span>Historique livre</span>
            <strong><?= count($history) ?></strong>
        </div>
    </div>
</div>

<section class="data-panel mb-4">
    <div class="panel-title">
        <h5>Livraisons a traiter</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Commande</th>
                    <th>Client</th>
                    <th>Depart</th>
                    <th>Arrivee</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($activeDeliveries as $delivery): ?>
                <tr>
                    <td><?= htmlspecialchars($delivery['DateLivraison']) ?></td>
                    <td>#<?= (int) $delivery['CodCmde'] ?></td>
                    <td><?= htmlspecialchars($delivery['NomClt']) ?><br><small><?= htmlspecialchars($delivery['TelClt']) ?></small></td>
                    <td><?= htmlspecialchars($delivery['AdresseDepart']) ?></td>
                    <td><?= htmlspecialchars($delivery['AdresseArrive']) ?></td>
                    <td><span class="status-badge status-open"><?= htmlspecialchars($delivery['StatutLivraison']) ?></span></td>
                    <td class="delivery-actions">
                        <form method="post" action="<?= $config['base_url'] ?>/courier/deliveries/status/<?= (int) $delivery['CodLivraison'] ?>">
                            <select class="form-select form-select-sm" name="statut" onchange="this.form.submit()">
                                <?php foreach (['En preparation', 'En cours', 'Livree'] as $status): ?>
                                    <option value="<?= $status ?>" <?= $delivery['StatutLivraison'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <form method="post" action="<?= $config['base_url'] ?>/courier/deliveries/confirm/<?= (int) $delivery['CodLivraison'] ?>">
                            <button class="btn btn-sm btn-primary" type="submit">Confirmer livraison</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($activeDeliveries) === 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune livraison active.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="data-panel">
    <div class="panel-title">
        <h5>Historique</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Commande</th>
                    <th>Client</th>
                    <th>Trajet</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($history as $delivery): ?>
                <tr>
                    <td><?= htmlspecialchars($delivery['DateLivraison']) ?></td>
                    <td>#<?= (int) $delivery['CodCmde'] ?></td>
                    <td><?= htmlspecialchars($delivery['NomClt']) ?></td>
                    <td><?= htmlspecialchars($delivery['AdresseDepart']) ?> -> <?= htmlspecialchars($delivery['AdresseArrive']) ?></td>
                    <td><span class="status-badge status-paid">Livree</span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($history) === 0): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune livraison confirmee pour le moment.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
