<?php
$isAdmin = ($_SESSION['role'] ?? '') === 'Admin';
$commandStatus = $charts['commandesStatut'] ?? [];
$commandMonths = $charts['commandesMois'] ?? [];
$deliveryStatus = $charts['livraisonsStatut'] ?? [];
$invoiceMonths = $charts['facturesMois'] ?? [];
$paymentMonths = $charts['paiementsMois'] ?? [];
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Vue generale</p>
        <h1>Dashboard</h1>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="<?= $isAdmin ? 'col-md-3' : 'col-md-6' ?>">
        <div class="card stat-card"><div class="card-body"><h6>Clients</h6><h2><?= (int) $stats['clients'] ?></h2></div></div>
    </div>
    <div class="<?= $isAdmin ? 'col-md-3' : 'col-md-6' ?>">
        <div class="card stat-card"><div class="card-body"><h6>Commandes</h6><h2><?= (int) $stats['commandes'] ?></h2></div></div>
    </div>
    <?php if ($isAdmin): ?>
        <div class="col-md-3">
            <div class="card stat-card"><div class="card-body"><h6>Livraisons</h6><h2><?= (int) $stats['livraisons'] ?></h2></div></div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card"><div class="card-body"><h6>Factures</h6><h2><?= number_format((float) $stats['montantFactures'], 0, ',', ' ') ?> FCFA</h2></div></div>
        </div>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <section class="chart-card">
            <div class="panel-title">
                <h5>Commandes par mois</h5>
            </div>
            <canvas id="ordersMonthlyChart" height="130"></canvas>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="chart-card">
            <div class="panel-title">
                <h5>Commandes par statut</h5>
            </div>
            <canvas id="ordersStatusChart" height="180"></canvas>
        </section>
    </div>

    <?php if ($isAdmin): ?>
        <div class="col-lg-5">
            <section class="chart-card">
                <div class="panel-title">
                    <h5>Livraisons par statut</h5>
                </div>
                <canvas id="deliveriesStatusChart" height="180"></canvas>
            </section>
        </div>
        <div class="col-lg-7">
            <section class="chart-card">
                <div class="panel-title">
                    <h5>Facturation et paiements</h5>
                </div>
                <canvas id="financeChart" height="130"></canvas>
            </section>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const chartPalette = ['#ff6b35', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#64748b'];
const commandStatus = <?= json_encode($commandStatus, JSON_UNESCAPED_UNICODE) ?>;
const commandMonths = <?= json_encode($commandMonths, JSON_UNESCAPED_UNICODE) ?>;
const deliveryStatus = <?= json_encode($deliveryStatus, JSON_UNESCAPED_UNICODE) ?>;
const invoiceMonths = <?= json_encode($invoiceMonths, JSON_UNESCAPED_UNICODE) ?>;
const paymentMonths = <?= json_encode($paymentMonths, JSON_UNESCAPED_UNICODE) ?>;

function labels(rows) {
    return rows.map(row => row.label || 'Non renseigne');
}

function totals(rows) {
    return rows.map(row => Number(row.total || 0));
}

function emptyFallback(rows, label) {
    return rows.length ? rows : [{ label, total: 0 }];
}

new Chart(document.getElementById('ordersMonthlyChart'), {
    type: 'bar',
    data: {
        labels: labels(emptyFallback(commandMonths, 'Aucune')),
        datasets: [{
            label: 'Commandes',
            data: totals(emptyFallback(commandMonths, 'Aucune')),
            backgroundColor: '#ff6b35',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

new Chart(document.getElementById('ordersStatusChart'), {
    type: 'doughnut',
    data: {
        labels: labels(emptyFallback(commandStatus, 'Aucune')),
        datasets: [{
            data: totals(emptyFallback(commandStatus, 'Aucune')),
            backgroundColor: chartPalette
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        cutout: '62%'
    }
});

if (document.getElementById('deliveriesStatusChart')) {
    new Chart(document.getElementById('deliveriesStatusChart'), {
        type: 'doughnut',
        data: {
            labels: labels(emptyFallback(deliveryStatus, 'Aucune')),
            datasets: [{
                data: totals(emptyFallback(deliveryStatus, 'Aucune')),
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            cutout: '62%'
        }
    });
}

if (document.getElementById('financeChart')) {
    const financeLabels = Array.from(new Set([...labels(invoiceMonths), ...labels(paymentMonths)]));
    const totalByLabel = (rows, label) => {
        const found = rows.find(row => row.label === label);
        return found ? Number(found.total || 0) : 0;
    };

    new Chart(document.getElementById('financeChart'), {
        type: 'line',
        data: {
            labels: financeLabels.length ? financeLabels : ['Aucune'],
            datasets: [
                {
                    label: 'Factures',
                    data: (financeLabels.length ? financeLabels : ['Aucune']).map(label => totalByLabel(invoiceMonths, label)),
                    borderColor: '#ff6b35',
                    backgroundColor: 'rgba(255, 107, 53, .12)',
                    tension: .3,
                    fill: true
                },
                {
                    label: 'Paiements',
                    data: (financeLabels.length ? financeLabels : ['Aucune']).map(label => totalByLabel(paymentMonths, label)),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, .1)',
                    tension: .3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
}
</script>
