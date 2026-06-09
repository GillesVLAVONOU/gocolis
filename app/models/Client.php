<?php
declare(strict_types=1);

namespace App\Models;

class Client extends BaseModel
{
    public function all(?string $search = null): array
    {
        if ($search) {
            $stmt = $this->pdo->prepare('SELECT * FROM CLIENT WHERE NomClt LIKE :s OR TelClt LIKE :s ORDER BY CodClt DESC');
            $stmt->execute(['s' => '%' . $search . '%']);
            return $stmt->fetchAll();
        }
        return $this->pdo->query('SELECT * FROM CLIENT ORDER BY CodClt DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM CLIENT WHERE CodClt = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO CLIENT(NomClt, TelClt, AdresseClt) VALUES(:nom, :tel, :adresse)');
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function findByPhone(string $phone): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM CLIENT WHERE TelClt = :tel LIMIT 1');
        $stmt->execute(['tel' => $phone]);
        return $stmt->fetch() ?: null;
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare('UPDATE CLIENT SET NomClt=:nom, TelClt=:tel, AdresseClt=:adresse WHERE CodClt=:id');
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM CLIENT WHERE CodClt=:id');
        $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM CLIENT')->fetchColumn();
    }
}
