<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Livreur;
use App\Models\User;
use Throwable;

class UserController extends BaseController
{
    private const ROLES = ['Admin', 'Agent', 'Livreur'];

    public function index(): void
    {
        $users = (new User())->all();
        $this->render('users/index', compact('users'));
    }

    public function store(): void
    {
        $username = $this->postString('username');
        $password = $this->postString('password');
        $role = $this->postString('role', 'Agent');

        if ($username === '' || $password === '' || !in_array($role, self::ROLES, true)) {
            $this->fail('Veuillez renseigner un compte valide.', '/users');
        }

        if (strlen($password) < 6) {
            $this->fail('Le mot de passe doit contenir au moins 6 caracteres.', '/users');
        }

        if ((new User())->findByUsername($username)) {
            $this->fail('Ce nom utilisateur existe deja.', '/users');
        }

        try {
            $courierId = $role === 'Livreur' ? $this->createCourierFromUser($username) : 0;
            (new User())->create([
                'username' => $username,
                'passwordHash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role,
                'codLiv' => $courierId > 0 ? $courierId : null,
            ]);
        } catch (Throwable $e) {
            $this->fail('Impossible de creer ce compte. Le nom utilisateur existe peut-etre deja.', '/users');
        }

        $this->redirect('/users');
    }

    public function update(int $id): void
    {
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
        $username = $this->postString('username');
        $role = $this->postString('role', 'Agent');
        $password = $this->postString('password');

        if ($username === '' || !in_array($role, self::ROLES, true)) {
            $this->fail('Veuillez renseigner un compte valide.', '/users');
        }

        if ($id === $currentUserId && $role !== 'Admin') {
            $this->fail('Vous ne pouvez pas retirer votre propre role Admin.', '/users');
        }

        try {
            $userModel = new User();
            $existingUser = $userModel->find($id);
            $courierId = 0;
            if ($role === 'Livreur') {
                $courierId = $this->saveCourierFromUser($username, (int) ($existingUser['CodLiv'] ?? 0));
            }

            $userModel->updateAccount($id, [
                'username' => $username,
                'role' => $role,
                'codLiv' => $courierId > 0 ? $courierId : null,
            ]);

            if ($password !== '') {
                if (strlen($password) < 6) {
                    $this->fail('Le mot de passe doit contenir au moins 6 caracteres.', '/users');
                }
                $userModel->updatePasswordHash($id, password_hash($password, PASSWORD_DEFAULT));
            }
        } catch (Throwable $e) {
            $this->fail('Impossible de modifier ce compte.', '/users');
        }

        $this->redirect('/users');
    }

    public function destroy(int $id): void
    {
        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            $this->fail('Vous ne pouvez pas supprimer votre propre compte.', '/users');
        }

        (new User())->delete($id);
        $this->redirect('/users');
    }

    private function createCourierFromUser(string $fallbackName): int
    {
        return (new Livreur())->create($this->courierData($fallbackName));
    }

    private function saveCourierFromUser(string $fallbackName, int $courierId): int
    {
        $livreurModel = new Livreur();
        $data = $this->courierData($fallbackName);

        if ($courierId > 0 && $livreurModel->find($courierId)) {
            $livreurModel->update($courierId, $data);
            return $courierId;
        }

        return $livreurModel->create($data);
    }

    private function courierData(string $fallbackName): array
    {
        $nom = $this->postString('nomLiv', $fallbackName);
        $tel = $this->postString('telLiv');
        $statut = $this->postString('statutLiv', 'Disponible');

        if ($nom === '' || $tel === '') {
            $this->fail('Veuillez renseigner le nom et le telephone du livreur.', '/users');
        }

        if (!in_array($statut, ['Disponible', 'En conge', 'En livraison', 'Indisponible'], true)) {
            $this->fail('Statut livreur invalide.', '/users');
        }

        return [
            'nom' => $nom,
            'tel' => $tel,
            'statut' => $statut,
        ];
    }
}
