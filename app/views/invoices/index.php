<?php
$montantTotal = (float) ($summary['montantTotal'] ?? 0);
$montantPaye = (float) ($summary['montantPaye'] ?? 0);
$resteTotal = max(0, (float) ($summary['resteTotal'] ?? 0));
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Facturation</p>
        <h1>Factures</h1>
    </div>
    <div class="page-actions">
        <button class="btn btn-outline-secondary" type="button" id="printSelectedInvoice" data-base-url="<?= $config['base_url'] ?>" disabled>
            <i class="fa-solid fa-print"></i> Imprimer facture
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceModal">
            <i class="fa-solid fa-file-circle-plus"></i> Generer facture
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="metric-card">
            <span>Total factures</span>
            <strong><?= (int) ($summary['total'] ?? 0) ?></strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <span>Montant facture</span>
            <strong><?= number_format($montantTotal, 0, ',', ' ') ?> FCFA</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <span>Montant paye</span>
            <strong><?= number_format($montantPaye, 0, ',', ' ') ?> FCFA</strong>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card metric-card-accent">
            <span>Reste a payer</span>
            <strong><?= number_format($resteTotal, 0, ',', ' ') ?> FCFA</strong>
        </div>
    </div>
</div>

<section class="data-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead>
                <tr>
                    <th class="text-center">Choix</th>
                    <th>Facture</th>
                    <th>Date</th>
                    <th>Commande</th>
                    <th>Client</th>
                    <th class="text-end">Montant</th>
                    <th class="text-end">Paye</th>
                    <th class="text-end">Reste</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($invoices as $i): ?>
                <?php
                $montant = (float) $i['MontantFact'];
                $paye = (float) ($i['MontantPaye'] ?? 0);
                $reste = max(0, (float) ($i['ResteAPayer'] ?? $montant));
                $statusClass = $reste <= 0 ? 'status-paid' : ($paye > 0 ? 'status-partial' : 'status-open');
                $statusText = $reste <= 0 ? 'Payee' : ($paye > 0 ? 'Partielle' : 'Ouverte');
                ?>
                <tr>
                    <td class="text-center">
                        <input
                            class="form-check-input invoice-select"
                            type="radio"
                            name="selected_invoice"
                            value="<?= (int) $i['CodFact'] ?>"
                            aria-label="Selectionner la facture #<?= (int) $i['CodFact'] ?>"
                        >
                    </td>
                    <td><strong>#<?= (int) $i['CodFact'] ?></strong></td>
                    <td><?= htmlspecialchars($i['DateFact']) ?></td>
                    <td>#<?= (int) $i['CodCmde'] ?></td>
                    <td><?= htmlspecialchars($i['NomClt']) ?></td>
                    <td class="text-end"><?= number_format($montant, 0, ',', ' ') ?></td>
                    <td class="text-end"><?= number_format($paye, 0, ',', ' ') ?></td>
                    <td class="text-end"><?= number_format($reste, 0, ',', ' ') ?></td>
                    <td><span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="<?= $config['base_url'] ?>/invoices/show/<?= (int) $i['CodFact'] ?>">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="invoiceModal">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="<?= $config['base_url'] ?>/invoices/generate">
            <div class="modal-header">
                <h5>Generer une facture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="commande">Commande</label>
                <select class="form-select mb-3" id="commande" name="commande" required>
                    <option value="">Choisir une commande</option>
                    <?php foreach ($orders as $o): ?>
                        <option value="<?= (int) $o['CodCmde'] ?>">#<?= (int) $o['CodCmde'] ?> - <?= htmlspecialchars($o['NomClt']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="form-label" for="zone">Zone tarifaire</label>
                <select class="form-select" id="zone" name="zone" required>
                    <option value="">Choisir une zone</option>
                    <?php foreach ($zones as $z): ?>
                        <option value="<?= htmlspecialchars($z['Zone']) ?>"><?= htmlspecialchars($z['Zone']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary">Generer</button>
            </div>
        </form>
    </div>
</div>
