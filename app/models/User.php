<?php
declare(strict_types=1);

namespace App\Models;

class User extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT a.CodAdmin, a.Username, a.Role, a.CodLiv, l.NomLiv, l.TelLiv, l.StatutLiv
                FROM ADMIN a
                LEFT JOIN LIVREUR l ON l.CodLiv = a.CodLiv
                ORDER BY a.CodAdmin DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM ADMIN WHERE CodAdmin = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT a.*, l.NomLiv
                FROM ADMIN a
                LEFT JOIN LIVREUR l ON l.CodLiv = a.CodLiv
                WHERE a.Username = :username
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updatePasswordHash(int $userId, string $passwordHash): void
    {
        $sql = 'UPDATE ADMIN SET PasswordHash = :passwordHash WHERE CodAdmin = :userId';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'passwordHash' => $passwordHash,
            'userId' => $userId,
        ]);
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO ADMIN(Username, PasswordHash, Role, CodLiv)
                VALUES(:username, :passwordHash, :role, :codLiv)';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function updateAccount(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE ADMIN
                SET Username = :username, Role = :role, CodLiv = :codLiv
                WHERE CodAdmin = :id';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM ADMIN WHERE CodAdmin = :id');
        $stmt->execute(['id' => $id]);
    }
}
