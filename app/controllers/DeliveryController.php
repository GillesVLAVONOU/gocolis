<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Commande;
use App\Models\Livreur;
use App\Models\Livraison;

class DeliveryController extends BaseController
{
    public function index(): void
    {
        $deliveries = (new Livraison())->all();
        $orders = (new Commande())->all();
        $couriers = (new Livreur())->available();
        $this->render('deliveries/index', compact('deliveries', 'orders', 'couriers'));
    }

    public function store(): void
    {
        $commandeId = $this->postInt('commande');
        $livreurId = $this->postInt('livreur');
        if ($commandeId <= 0 || !(new Commande())->find($commandeId)) {
            $this->fail('Veuillez choisir une commande valide.', '/deliveries');
        }
        if ($livreurId <= 0 || !(new Livreur())->findAvailable($livreurId)) {
            $this->fail('Veuillez choisir un livreur disponible.', '/deliveries');
        }

        (new Livraison())->create([
            'date' => $this->postString('date', date('Y-m-d')),
            'statut' => $this->postString('statut', 'En preparation'),
            'commande' => $commandeId,
            'livreur' => $livreurId,
        ]);
        $this->redirect('/deliveries');
    }

    public function updateStatus(int $id): void
    {
        (new Livraison())->updateStatus($id, $this->sanitize($_POST['statut'] ?? 'En cours'));
        $this->redirect('/deliveries');
    }
}
