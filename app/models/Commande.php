<?php
declare(strict_types=1);

namespace App\Models;

class Commande extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT c.*, cl.NomClt
                FROM COMMANDE c
                JOIN CLIENT cl ON cl.CodClt = c.CodClt
                ORDER BY c.CodCmde DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM COMMANDE WHERE CodCmde=:id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO COMMANDE(DateCmde, StatutCmde, AdresseDepart, AdresseArrive, CodClt)
                VALUES(:date, :statut, :depart, :arrivee, :codclt)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE COMMANDE
                SET DateCmde=:date, StatutCmde=:statut, AdresseDepart=:depart, AdresseArrive=:arrivee, CodClt=:codclt
                WHERE CodCmde=:id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare(
                'DELETE p
                FROM PAIEMENT p
                JOIN FACTURE f ON f.CodFact = p.CodFact
                WHERE f.CodCmde = :id'
            );
            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare('DELETE FROM FACTURE WHERE CodCmde = :id');
            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare('DELETE FROM LIVRAISON WHERE CodCmde = :id');
            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare('DELETE FROM COLIS WHERE CodCmde = :id');
            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare('DELETE FROM COMMANDE WHERE CodCmde = :id');
            $stmt->execute(['id' => $id]);

            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function count(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM COMMANDE')->fetchColumn();
    }

    public function countByStatus(): array
    {
        $sql = 'SELECT StatutCmde AS label, COUNT(*) AS total
                FROM COMMANDE
                GROUP BY StatutCmde
                ORDER BY total DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function countByMonth(int $months = 6): array
    {
        $sql = 'SELECT DATE_FORMAT(DateCmde, "%Y-%m") AS label, COUNT(*) AS total
                FROM COMMANDE
                WHERE DateCmde >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(DateCmde, "%Y-%m")
                ORDER BY label ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['months' => $months]);
        return $stmt->fetchAll();
    }
}
