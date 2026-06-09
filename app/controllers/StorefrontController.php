<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Client;
use App\Models\Colis;
use App\Models\Commande;
use App\Models\Facture;
use App\Models\Paiement;
use App\Models\Tarif;

class StorefrontController extends BaseController
{
    public function index(): void
    {
        $zones = (new Tarif())->zones();
        $this->renderPublic('storefront/index', compact('zones'));
    }

    public function submitOrder(): void
    {
        $nom = $this->postString('nom');
        $tel = $this->postString('tel');
        $adresse = $this->postString('adresse');
        $depart = $this->postString('depart');
        $arrivee = $this->postString('arrivee');
        $zone = $this->postString('zone');

        if ($nom === '' || $tel === '' || $adresse === '' || $depart === '' || $arrivee === '' || $zone === '') {
            $_SESSION['public_error'] = 'Veuillez renseigner vos informations et les adresses de livraison.';
            $this->redirect('/vitrine');
        }

        $poids = is_array($_POST['poids'] ?? null) ? $_POST['poids'] : [];
        $volume = is_array($_POST['volume'] ?? null) ? $_POST['volume'] : [];
        $description = is_array($_POST['description'] ?? null) ? $_POST['description'] : [];
        $colisList = [];

        for ($i = 0; $i < count($poids); $i++) {
            if (!is_scalar($poids[$i])) {
                continue;
            }

            $poidsColis = (float) str_replace(',', '.', trim((string) $poids[$i]));
            if ($poidsColis <= 0) {
                continue;
            }

            $colisList[] = [
                'poids' => $poidsColis,
                'volume' => isset($volume[$i]) && is_scalar($volume[$i]) ? (float) str_replace(',', '.', trim((string) $volume[$i])) : 0,
                'description' => isset($description[$i]) && is_scalar($description[$i]) ? trim((string) $description[$i]) : '',
            ];
        }

        if ($colisList === []) {
            $_SESSION['public_error'] = 'Ajoutez au moins un colis avec un poids valide.';
            $this->redirect('/vitrine');
        }

        $totalPoids = array_sum(array_column($colisList, 'poids'));
        $montant = (new Tarif())->findPrice((float) $totalPoids, $zone);
        if ($montant <= 0) {
            $_SESSION['public_error'] = 'Aucun tarif ne correspond a cette zone et au poids total de vos colis.';
            $this->redirect('/vitrine');
        }

        $clientModel = new Client();
        $client = $clientModel->findByPhone($tel);
        if ($client) {
            $clientId = (int) $client['CodClt'];
            $clientModel->update($clientId, [
                'nom' => $nom,
                'tel' => $tel,
                'adresse' => $adresse,
            ]);
        } else {
            $clientId = $clientModel->create([
                'nom' => $nom,
                'tel' => $tel,
                'adresse' => $adresse,
            ]);
        }

        $commandeId = (new Commande())->create([
            'date' => date('Y-m-d'),
            'statut' => 'En attente',
            'depart' => $depart,
            'arrivee' => $arrivee,
            'codclt' => $clientId,
        ]);

        (new Colis())->addMany($commandeId, $colisList);

        $factureId = (new Facture())->create([
            'date' => date('Y-m-d'),
            'montant' => $montant,
            'commande' => $commandeId,
        ]);

        $_SESSION['public_success'] = 'Votre commande a bien ete creee. Vous pouvez maintenant consulter la facture et payer en ligne.';
        $this->redirect('/vitrine/facture/' . $factureId);
    }

    public function invoice(int $id): void
    {
        $invoice = (new Facture())->findPrintable($id);
        if (!$invoice) {
            $_SESSION['public_error'] = 'Facture introuvable.';
            $this->redirect('/vitrine');
        }

        $parcels = (new Colis())->byCommande((int) $invoice['CodCmde']);
        $totalPoids = (new Colis())->totalPoidsByCommande((int) $invoice['CodCmde']);
        $success = $_SESSION['public_success'] ?? '';
        $error = $_SESSION['public_error'] ?? '';
        unset($_SESSION['public_success'], $_SESSION['public_error']);

        $this->renderPublic('storefront/invoice', compact('invoice', 'parcels', 'totalPoids', 'success', 'error'));
    }

    public function downloadInvoice(int $id): void
    {
        $invoice = (new Facture())->findPrintable($id);
        if (!$invoice) {
            $_SESSION['public_error'] = 'Facture introuvable.';
            $this->redirect('/vitrine');
        }

        $reste = max(0, (float) ($invoice['ResteAPayer'] ?? $invoice['MontantFact']));
        if ($reste > 0) {
            $_SESSION['public_error'] = 'Le telechargement sera disponible apres le paiement de la facture.';
            $this->redirect('/vitrine/facture/' . $id);
        }

        $parcels = (new Colis())->byCommande((int) $invoice['CodCmde']);
        $totalPoids = (new Colis())->totalPoidsByCommande((int) $invoice['CodCmde']);
        $config = $this->config;
        $backUrl = $config['base_url'] . '/vitrine/facture/' . $id;
        $backLabel = 'Retour facture client';
        require __DIR__ . '/../views/invoices/show.php';
    }

    public function pay(int $id): void
    {
        $invoice = (new Facture())->findPrintable($id);
        if (!$invoice) {
            $_SESSION['public_error'] = 'Facture introuvable.';
            $this->redirect('/vitrine');
        }

        $reste = max(0, (float) ($invoice['ResteAPayer'] ?? $invoice['MontantFact']));
        if ($reste <= 0) {
            $_SESSION['public_success'] = 'Cette facture est deja payee.';
            $this->redirect('/vitrine/facture/' . $id);
        }

        $phone = $this->postString('phone');
        $operator = $this->postString('operator');
        if ($phone === '' || !in_array($operator, ['MTN Mobile Money', 'Moov Money', 'Orange Money'], true)) {
            $_SESSION['public_error'] = 'Veuillez choisir un operateur Mobile Money et renseigner le numero de paiement.';
            $this->redirect('/vitrine/facture/' . $id);
        }

        // Mode simulation: remplacer ce bloc par l'appel API du fournisseur Mobile Money choisi.
        (new Paiement())->create([
            'libelle' => 'Paiement en ligne facture #' . (int) $invoice['CodFact'],
            'moyen' => $operator . ' - ' . $phone,
            'montant' => $reste,
            'date' => date('Y-m-d'),
            'statut' => 'Paye',
            'facture' => (int) $invoice['CodFact'],
        ]);

        $_SESSION['public_success'] = 'Paiement Mobile Money confirme. Merci pour votre confiance.';
        $this->redirect('/vitrine/facture/' . $id);
    }
}
