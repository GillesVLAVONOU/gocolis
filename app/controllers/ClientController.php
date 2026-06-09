<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Client;

class ClientController extends BaseController
{
    public function index(): void
    {
        $search = $this->sanitize($_GET['q'] ?? '');
        $clients = (new Client())->all($search ?: null);
        $this->render('clients/index', compact('clients', 'search'));
    }

    public function store(): void
    {
        $nom = $this->postString('nom');
        $tel = $this->postString('tel');
        $adresse = $this->postString('adresse');
        if ($nom === '' || $tel === '' || $adresse === '') {
            $this->fail('Veuillez renseigner tous les champs du client.', '/clients');
        }

        (new Client())->create([
            'nom' => $nom,
            'tel' => $tel,
            'adresse' => $adresse,
        ]);
        $this->redirect('/clients');
    }

    public function update(int $id): void
    {
        $nom = $this->postString('nom');
        $tel = $this->postString('tel');
        $adresse = $this->postString('adresse');
        if ($nom === '' || $tel === '' || $adresse === '') {
            $this->fail('Veuillez renseigner tous les champs du client.', '/clients');
        }

        (new Client())->update($id, [
            'nom' => $nom,
            'tel' => $tel,
            'adresse' => $adresse,
        ]);
        $this->redirect('/clients');
    }

    public function destroy(int $id): void
    {
        (new Client())->delete($id);
        $this->redirect('/clients');
    }
}
