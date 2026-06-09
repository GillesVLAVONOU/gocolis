<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Commande;
use App\Models\Colis;
use App\Models\Facture;
use App\Models\Tarif;

class InvoiceController extends BaseController
{
    public function index(): void
    {
        $factureModel = new Facture();
        $invoices = $factureModel->all();
        $summary = $factureModel->summary();
        $orders = (new Commande())->all();
        $zones = (new Tarif())->zones();
        $this->render('invoices/index', compact('invoices', 'summary', 'orders', 'zones'));
    }

    public function show(int $id): void
    {
        $invoice = (new Facture())->findPrintable($id);
        if (!$invoice) {
            $this->fail('Facture introuvable.', '/invoices');
        }

        $parcels = (new Colis())->byCommande((int) $invoice['CodCmde']);
        $totalPoids = (new Colis())->totalPoidsByCommande((int) $invoice['CodCmde']);
        $config = $this->config;
        require __DIR__ . '/../views/invoices/show.php';
    }

    public function generate(): void
    {
        $commandeId = $this->postInt('commande');
        $zone = $this->postString('zone');
        if ($commandeId <= 0 || !(new Commande())->find($commandeId)) {
            $this->fail('Veuillez choisir une commande valide.', '/invoices');
        }
        if ((new Facture())->findByCommande($commandeId)) {
            $this->fail('Cette commande possede deja une facture.', '/invoices');
        }
        if ($zone === '') {
            $this->fail('Veuillez renseigner une zone tarifaire.', '/invoices');
        }

        $poids = (new Colis())->totalPoidsByCommande($commandeId);
        if ($poids <= 0) {
            $this->fail('Impossible de generer une facture sans colis dans la commande.', '/invoices');
        }

        $montant = (new Tarif())->findPrice($poids, $zone);

        if ($montant <= 0) {
            $this->fail('Aucun tarif ne correspond au poids/zone selectionnes.', '/invoices');
        }

        (new Facture())->create([
            'date' => date('Y-m-d'),
            'montant' => $montant,
            'commande' => $commandeId,
        ]);
        $this->redirect('/invoices');
    }
}
