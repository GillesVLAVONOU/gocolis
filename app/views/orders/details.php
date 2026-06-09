<h5>Details commande #<?= (int)$order['CodCmde'] ?></h5>
<p><strong>Statut:</strong> <?= htmlspecialchars($order['StatutCmde']) ?></p>
<p><strong>Poids total:</strong> <?= number_format((float)$totalPoids, 2, ',', ' ') ?> kg</p>
<table class="table table-bordered">
    <thead><tr><th>Poids</th><th>Volume</th><th>Description</th></tr></thead>
    <tbody>
    <?php foreach ($parcels as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['PoidsColis']) ?></td>
            <td><?= htmlspecialchars($p['VolumeColis']) ?></td>
            <td><?= htmlspecialchars($p['DescriptionColis'] ?? '') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
