<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Livreur;

class LivreurController extends BaseController
{
    public function index(): void
    {
        $livreurs = (new Livreur())->allWithDeliveryCounts();
        $this->render('livreurs/index', compact('livreurs'));
    }

    public function store(): void
    {
        $this->fail('Creez les livreurs depuis la page Utilisateurs avec le role Livreur.', '/users');
    }

    public function update(int $id): void
    {
        if (!(new Livreur())->find($id)) {
            $this->fail('Livreur introuvable.', '/livreurs');
        }

        (new Livreur())->update($id, $this->validatedData());
        $this->redirect('/livreurs');
    }

    public function destroy(int $id): void
    {
        $this->fail('Supprimez le compte livreur depuis la page Utilisateurs.', '/users');
    }

    private function validatedData(): array
    {
        $nom = $this->postString('nom');
        $tel = $this->postString('tel');
        $statut = $this->postString('statut', 'Disponible');

        if ($nom === '' || $tel === '') {
            $this->fail('Veuillez renseigner le nom et le telephone du livreur.', '/livreurs');
        }

        if (!in_array($statut, ['Disponible', 'En conge', 'En livraison', 'Indisponible'], true)) {
            $this->fail('Statut livreur invalide.', '/livreurs');
        }

        return [
            'nom' => $nom,
            'tel' => $tel,
            'statut' => $statut,
        ];
    }
}
