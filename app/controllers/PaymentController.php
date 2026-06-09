<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Facture;
use App\Models\Paiement;

class PaymentController extends BaseController
{
    public function index(): void
    {
        $payments = (new Paiement())->all();
        $invoices = (new Facture())->all();
        $this->render('payments/index', compact('payments', 'invoices'));
    }

    public function store(): void
    {
        $factureId = $this->postInt('facture');
        if ($factureId <= 0 || !(new Facture())->find($factureId)) {
            $this->fail('Veuillez choisir une facture valide.', '/payments');
        }

        $montant = (float) $this->postString('montant', '0');
        if ($montant <= 0) {
            $this->fail('Veuillez saisir un montant de paiement valide.', '/payments');
        }
        $libelle = $this->postString('libelle');
        $moyen = $this->postString('moyen');
        if ($libelle === '' || $moyen === '') {
            $this->fail('Veuillez renseigner le libelle et le moyen de paiement.', '/payments');
        }

        (new Paiement())->create([
            'libelle' => $libelle,
            'moyen' => $moyen,
            'montant' => $montant,
            'date' => $this->postString('date', date('Y-m-d')),
            'statut' => $this->postString('statut', 'Paye'),
            'facture' => $factureId,
        ]);
        $this->redirect('/payments');
    }
}
