<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Livreur;
use App\Models\Livraison;

class CourierController extends BaseController
{
    public function deliveries(): void
    {
        $livreurId = (int) ($_SESSION['livreur_id'] ?? 0);
        if ($livreurId <= 0) {
            $this->fail('Votre compte livreur n est lie a aucun livreur.', '/logout');
        }

        $deliveries = (new Livraison())->byLivreur($livreurId);
        $activeDeliveries = array_filter(
            $deliveries,
            static fn (array $delivery): bool => $delivery['StatutLivraison'] !== 'Livree'
        );
        $history = array_filter(
            $deliveries,
            static fn (array $delivery): bool => $delivery['StatutLivraison'] === 'Livree'
        );

        $this->render('courier/deliveries', compact('deliveries', 'activeDeliveries', 'history'));
    }

    public function updateStatus(int $id): void
    {
        $status = $this->postString('statut', 'En cours');
        if (!in_array($status, ['En preparation', 'En cours', 'Livree'], true)) {
            $this->fail('Statut de livraison invalide.', '/courier/deliveries');
        }

        $this->updateOwnDelivery($id, $status);
    }

    public function confirm(int $id): void
    {
        $this->updateOwnDelivery($id, 'Livree');
    }

    private function updateOwnDelivery(int $id, string $status): void
    {
        $livreurId = (int) ($_SESSION['livreur_id'] ?? 0);
        if ($livreurId <= 0) {
            $this->fail('Votre compte livreur n est lie a aucun livreur.', '/logout');
        }

        $updated = (new Livraison())->updateStatusForLivreur($id, $livreurId, $status);
        if (!$updated) {
            $this->fail('Livraison introuvable pour votre compte.', '/courier/deliveries');
        }

        if ($status === 'Livree') {
            (new Livreur())->updateStatus($livreurId, 'Disponible');
        }

        $this->redirect('/courier/deliveries');
    }
}
