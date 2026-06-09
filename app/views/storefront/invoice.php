<?php
declare(strict_types=1);

$invoiceNumber = 'FACT-' . date('Y', strtotime((string) $invoice['DateFact'])) . '-' . str_pad((string) $invoice['CodFact'], 4, '0', STR_PAD_LEFT);
$total = (float) $invoice['MontantFact'];
$paid = (float) ($invoice['MontantPaye'] ?? 0);
$remaining = max(0, (float) ($invoice['ResteAPayer'] ?? $total));
$isPaid = $remaining <= 0;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture <?= htmlspecialchars($invoiceNumber) ?> - GoColis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/app.css?v=storefront-payment-20260519" rel="stylesheet">
</head>
<body class="storefront-body">
    <header class="storefront-nav">
        <a class="storefront-brand" href="<?= $config['base_url'] ?>/vitrine">
            <span><i class="fa-solid fa-truck-fast"></i></span>
            <strong>GoColis</strong>
        </a>
        <nav>
            <a href="<?= $config['base_url'] ?>/vitrine">Accueil</a>
            <a href="#paiement">Paiement</a>
        </nav>
    </header>

    <main class="public-invoice-shell">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <section class="public-invoice-paper">
            <div class="public-invoice-header">
                <div>
                    <p class="eyebrow">Facture client</p>
                    <h1>GoColis</h1>
                    <p><?= htmlspecialchars($invoiceNumber) ?></p>
                </div>
                <span class="status-badge <?= $isPaid ? 'status-paid' : 'status-open' ?>">
                    <?= $isPaid ? 'Payee' : 'En attente de paiement' ?>
                </span>
            </div>

            <div class="public-invoice-grid">
                <div>
                    <span>Client</span>
                    <strong><?= htmlspecialchars($invoice['NomClt']) ?></strong>
                    <p><?= htmlspecialchars($invoice['TelClt']) ?><br><?= htmlspecialchars($invoice['AdresseClt']) ?></p>
                </div>
                <div>
                    <span>Date</span>
                    <strong><?= date('d/m/Y', strtotime((string) $invoice['DateFact'])) ?></strong>
                    <p>Commande #<?= (int) $invoice['CodCmde'] ?></p>
                </div>
            </div>

            <div class="public-invoice-route">
                <div><span>Depart</span><strong><?= htmlspecialchars($invoice['AdresseDepart']) ?></strong></div>
                <div><span>Arrivee</span><strong><?= htmlspecialchars($invoice['AdresseArrive']) ?></strong></div>
            </div>

            <table class="invoice-table public-invoice-table">
                <thead>
                    <tr>
                        <th>Prestation</th>
                        <th>Poids</th>
                        <th>Qte</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Livraison de colis</td>
                        <td><?= number_format((float) $totalPoids, 2, ',', ' ') ?> kg</td>
                        <td><?= max(1, count($parcels)) ?></td>
                        <td><?= number_format($total, 0, ',', ' ') ?> FCFA</td>
                    </tr>
                </tbody>
            </table>

            <div class="public-invoice-summary">
                <div><span>Total</span><strong><?= number_format($total, 0, ',', ' ') ?> FCFA</strong></div>
                <div><span>Deja paye</span><strong><?= number_format($paid, 0, ',', ' ') ?> FCFA</strong></div>
                <div class="public-invoice-balance"><span>Reste a payer</span><strong><?= number_format($remaining, 0, ',', ' ') ?> FCFA</strong></div>
            </div>
        </section>

        <aside class="public-payment-card" id="paiement">
            <div class="storefront-form-head">
                <div>
                    <p class="eyebrow">Mobile Money</p>
                    <h2>Payer en ligne</h2>
                </div>
                <i class="fa-solid fa-mobile-screen-button"></i>
            </div>

            <?php if ($isPaid): ?>
                <div class="payment-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <strong>Facture payee</strong>
                    <span>Votre paiement a ete enregistre.</span>
                </div>
                <a class="btn btn-primary w-100 mt-3" href="<?= $config['base_url'] ?>/vitrine/facture/<?= (int) $invoice['CodFact'] ?>/download?print=1" target="_blank" rel="noopener">
                    <i class="fa-solid fa-file-arrow-down"></i> Telecharger la facture
                </a>
            <?php else: ?>
                <p class="public-payment-note">
                    Entrez le numero Mobile Money qui doit recevoir la demande de paiement.
                </p>
                <form method="post" action="<?= $config['base_url'] ?>/vitrine/facture/<?= (int) $invoice['CodFact'] ?>/pay">
                    <label class="form-label" for="operator">Operateur</label>
                    <select class="form-select mb-3" id="operator" name="operator" required>
                        <option value="">Choisir</option>
                        <option value="MTN Mobile Money">MTN Mobile Money</option>
                        <option value="Moov Money">Moov Money</option>
                        <option value="Orange Money">Orange Money</option>
                    </select>

                    <label class="form-label" for="phone">Numero Mobile Money</label>
                    <input class="form-control mb-3" id="phone" name="phone" value="<?= htmlspecialchars($invoice['TelClt']) ?>" required>

                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fa-solid fa-lock"></i> Payer <?= number_format($remaining, 0, ',', ' ') ?> FCFA
                    </button>
                </form>
                <small class="public-payment-disclaimer">
                    Mode demonstration: le paiement est valide dans GoColis. Branchez ici l'API Mobile Money reelle du fournisseur.
                </small>
            <?php endif; ?>
        </aside>
    </main>
</body>
</html>
