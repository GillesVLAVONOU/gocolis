<?php
declare(strict_types=1);

namespace App\Models;

class Livreur extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT l.*
                FROM LIVREUR l
                JOIN ADMIN a ON a.CodLiv = l.CodLiv
                WHERE a.Role = "Livreur"
                ORDER BY l.CodLiv DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function available(): array
    {
        $sql = 'SELECT l.*
                FROM LIVREUR l
                JOIN ADMIN a ON a.CodLiv = l.CodLiv
                WHERE a.Role = "Livreur"
                  AND l.StatutLiv = :statut
                ORDER BY l.NomLiv ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['statut' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public function allWithDeliveryCounts(): array
    {
        $sql = 'SELECT l.*, a.CodAdmin, a.Username,
                    COUNT(li.CodLivraison) AS TotalLivraisons,
                    SUM(CASE WHEN li.StatutLivraison = "Livree" THEN 1 ELSE 0 END) AS LivraisonsEffectuees
                FROM LIVREUR l
                JOIN ADMIN a ON a.CodLiv = l.CodLiv AND a.Role = "Livreur"
                LEFT JOIN LIVRAISON li ON li.CodLiv = l.CodLiv
                GROUP BY l.CodLiv, l.NomLiv, l.TelLiv, l.StatutLiv, a.CodAdmin, a.Username
                ORDER BY l.CodLiv DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM LIVREUR WHERE CodLiv = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findAvailable(int $id): ?array
    {
        $sql = 'SELECT l.*
                FROM LIVREUR l
                JOIN ADMIN a ON a.CodLiv = l.CodLiv
                WHERE l.CodLiv = :id
                  AND a.Role = "Livreur"
                  AND l.StatutLiv = :statut';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'statut' => 'Disponible',
        ]);
        return $stmt->fetch() ?: null;
    }


    public function create(array $data): int
    {
        $sql = 'INSERT INTO LIVREUR(NomLiv, TelLiv, StatutLiv) VALUES(:nom, :tel, :statut)';
        $this->pdo->prepare($sql)->execute($data);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE LIVREUR SET NomLiv = :nom, TelLiv = :tel, StatutLiv = :statut WHERE CodLiv = :id';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare('UPDATE LIVREUR SET StatutLiv = :status WHERE CodLiv = :id');
        $stmt->execute([
            'status' => $status,
            'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM LIVREUR WHERE CodLiv = :id');
        $stmt->execute(['id' => $id]);
    }
}
