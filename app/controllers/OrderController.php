<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Colis;

class OrderController extends BaseController
{
    public function index(): void
    {
        $orders = (new Commande())->all();
        $clients = (new Client())->all();
        $colisModel = new Colis();
        $orderParcels = [];
        foreach ($orders as $order) {
            $orderParcels[(int) $order['CodCmde']] = $colisModel->byCommande((int) $order['CodCmde']);
        }

        $this->render('orders/index', compact('orders', 'clients', 'orderParcels'));
    }

    public function store(): void
    {
        $clientId = $this->postInt('codclt');
        if ($clientId <= 0 || !(new Client())->find($clientId)) {
            $this->fail('Veuillez choisir un client valide.', '/orders');
        }

        $commandeId = (new Commande())->create([
            'date' => $this->postString('date', date('Y-m-d')),
            'statut' => $this->postString('statut', 'En attente'),
            'depart' => $this->postString('depart'),
            'arrivee' => $this->postString('arrivee'),
            'codclt' => $clientId,
        ]);

        $colisList = $this->postedParcels();
        if ($colisList) {
            (new Colis())->addMany($commandeId, $colisList);
        }
        $this->redirect('/orders');
    }

    public function details(int $id): void
    {
        $order = (new Commande())->find($id);
        if (!$order) {
            $this->fail('Commande introuvable.', '/orders');
        }

        $parcels = (new Colis())->byCommande($id);
        $totalPoids = (new Colis())->totalPoidsByCommande($id);
        $this->render('orders/details', compact('order', 'parcels', 'totalPoids'));
    }

    public function update(int $id): void
    {
        $clientId = $this->postInt('codclt');
        if ($clientId <= 0 || !(new Client())->find($clientId)) {
            $this->fail('Veuillez choisir un client valide.', '/orders');
        }

        (new Commande())->update($id, [
            'date' => $this->postString('date', date('Y-m-d')),
            'statut' => $this->postString('statut', 'En attente'),
            'depart' => $this->postString('depart'),
            'arrivee' => $this->postString('arrivee'),
            'codclt' => $clientId,
        ]);

        $colisList = $this->postedParcels();
        if (!$colisList) {
            $this->fail('Veuillez renseigner au moins un colis.', '/orders');
        }
        (new Colis())->replaceForCommande($id, $colisList);

        $this->redirect('/orders');
    }

    public function destroy(int $id): void
    {
        (new Commande())->delete($id);
        $this->redirect('/orders');
    }

    private function postedParcels(): array
    {
        $poids = is_array($_POST['poids'] ?? null) ? $_POST['poids'] : [];
        $volume = is_array($_POST['volume'] ?? null) ? $_POST['volume'] : [];
        $description = is_array($_POST['description'] ?? null) ? $_POST['description'] : [];
        $colisList = [];

        for ($i = 0; $i < count($poids); $i++) {
            if (!is_scalar($poids[$i]) || trim((string) $poids[$i]) === '') {
                continue;
            }

            $colisList[] = [
                'poids' => max(0.01, (float) $poids[$i]),
                'volume' => max(0, (float) ($volume[$i] ?? 0)),
                'description' => trim((string) ($description[$i] ?? '')),
            ];
        }

        return $colisList;
    }
}
