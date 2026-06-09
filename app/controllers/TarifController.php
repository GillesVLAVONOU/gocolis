<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tarif;

class TarifController extends BaseController
{
    public function index(): void
    {
        $tarifs = (new Tarif())->all();
        $this->render('tarifs/index', compact('tarifs'));
    }

    public function store(): void
    {
        $poidsMin = $this->postFloat('poidsMin');
        $poidsMax = $this->postFloat('poidsMax');
        $prix = $this->postFloat('prix');
        $zone = $this->postString('zone');
        if ($zone === '' || $poidsMin < 0 || $poidsMax <= $poidsMin || $prix <= 0) {
            $this->fail('Veuillez saisir une tranche de tarif valide.', '/tarifs');
        }

        (new Tarif())->create([
            'poidsMin' => $poidsMin,
            'poidsMax' => $poidsMax,
            'prix' => $prix,
            'zone' => $zone,
        ]);
        $this->redirect('/tarifs');
    }

    public function update(int $id): void
    {
        $poidsMin = $this->postFloat('poidsMin');
        $poidsMax = $this->postFloat('poidsMax');
        $prix = $this->postFloat('prix');
        $zone = $this->postString('zone');
        if ($zone === '' || $poidsMin < 0 || $poidsMax <= $poidsMin || $prix <= 0) {
            $this->fail('Veuillez saisir une tranche de tarif valide.', '/tarifs');
        }

        (new Tarif())->update($id, [
            'poidsMin' => $poidsMin,
            'poidsMax' => $poidsMax,
            'prix' => $prix,
            'zone' => $zone,
        ]);
        $this->redirect('/tarifs');
    }

    public function destroy(int $id): void
    {
        (new Tarif())->delete($id);
        $this->redirect('/tarifs');
    }
}
