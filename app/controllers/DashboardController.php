<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Livraison;
use App\Models\Facture;
use App\Models\Paiement;

class DashboardController extends BaseController
{
    public function index(): void
    {
        if (($_SESSION['role'] ?? '') === 'Livreur') {
            $this->redirect('/courier/deliveries');
        }

        $commandeModel = new Commande();
        $livraisonModel = new Livraison();
        $factureModel = new Facture();
        $paiementModel = new Paiement();

        $stats = [
            'clients' => (new Client())->count(),
            'commandes' => $commandeModel->count(),
            'livraisons' => $livraisonModel->count(),
            'montantFactures' => $factureModel->totalAmount(),
            'montantPaiements' => $paiementModel->totalAmount(),
        ];

        $charts = [
            'commandesStatut' => $commandeModel->countByStatus(),
            'commandesMois' => $commandeModel->countByMonth(),
            'livraisonsStatut' => $livraisonModel->countByStatus(),
            'facturesMois' => $factureModel->amountByMonth(),
            'paiementsMois' => $paiementModel->amountByMonth(),
        ];

        $this->render('dashboard/index', compact('stats', 'charts'));
    }
}
