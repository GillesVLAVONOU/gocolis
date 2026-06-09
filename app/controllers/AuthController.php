<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use PDO;
use Throwable;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        $username = $this->sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $_SESSION['error'] = 'Veuillez renseigner tous les champs.';
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);
        if (!$user || !$this->isValidPassword($password, $user['PasswordHash'] ?? null)) {
            $_SESSION['error'] = 'Identifiants invalides.';
            $this->redirect('/login');
        }

        // Migrate legacy plaintext passwords to a secure hash after successful login.
        if (!$this->looksLikePasswordHash((string) $user['PasswordHash'])) {
            $userModel->updatePasswordHash((int) $user['CodAdmin'], password_hash($password, PASSWORD_DEFAULT));
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['CodAdmin'];
        $_SESSION['username'] = $user['Username'];
        $_SESSION['role'] = $user['Role'] ?? 'Admin';
        $_SESSION['livreur_id'] = $user['CodLiv'] ?? null;
        $_SESSION['display_name'] = $user['NomLiv'] ?? $user['Username'];

        if ($_SESSION['role'] === 'Livreur') {
            $this->redirect('/courier/deliveries');
        }

        $this->redirect('/dashboard');
    }

    public function passwordTool(): void
    {
        $config = require __DIR__ . '/../../config/config.php';
        $result = null;
        $error = null;
        $generatedHash = null;
        $username = 'admin';
        $plainPassword = '';
        $applyUpdate = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string) ($_POST['username'] ?? 'admin'));
            $plainPassword = (string) ($_POST['password'] ?? '');
            $applyUpdate = isset($_POST['apply_update']);

            if ($username === '' || $plainPassword === '') {
                $error = 'Veuillez renseigner utilisateur et mot de passe.';
            } else {
                $generatedHash = password_hash($plainPassword, PASSWORD_DEFAULT);

                if ($generatedHash === false) {
                    $error = 'Impossible de generer le hash.';
                } elseif ($applyUpdate) {
                    try {
                        $db = $config['db'];
                        $dsn = sprintf(
                            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                            $db['host'],
                            $db['port'],
                            $db['name'],
                            $db['charset']
                        );

                        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES => false,
                        ]);

                        $stmt = $pdo->prepare('UPDATE ADMIN SET PasswordHash = :hash WHERE Username = :username');
                        $stmt->execute([
                            'hash' => $generatedHash,
                            'username' => $username,
                        ]);

                        if ($stmt->rowCount() > 0) {
                            $result = "Mot de passe mis a jour avec succes pour l'utilisateur '{$username}'.";
                        } else {
                            $error = "Aucune mise a jour. Verifiez que l'utilisateur '{$username}' existe.";
                        }
                    } catch (Throwable $e) {
                        $error = 'Erreur SQL: ' . $e->getMessage();
                    }
                } else {
                    $result = 'Hash genere (mode sans mise a jour SQL).';
                }
            }
        }

        $generated_hash = $generatedHash;
        $plain_password = $plainPassword;
        $apply_update = $applyUpdate;

        require __DIR__ . '/../views/auth/password_tool.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect('/login');
    }

    private function isValidPassword(string $inputPassword, ?string $storedPassword): bool
    {
        if ($storedPassword === null || $storedPassword === '') {
            return false;
        }

        if ($this->looksLikePasswordHash($storedPassword)) {
            return password_verify($inputPassword, $storedPassword);
        }

        return hash_equals($storedPassword, $inputPassword);
    }

    private function looksLikePasswordHash(string $value): bool
    {
        return preg_match('/^\$2[aby]\$\d{2}\$.{53}$/', $value) === 1 || strncmp($value, '$argon2', 7) === 0;
    }
}
