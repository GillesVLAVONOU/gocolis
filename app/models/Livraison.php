<?php
declare(strict_types=1);

namespace App\Models;

class Livraison extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT l.*, c.CodCmde, c.AdresseDepart, c.AdresseArrive, cl.NomClt, lv.NomLiv
                FROM LIVRAISON l
                JOIN COMMANDE c ON c.CodCmde = l.CodCmde
                JOIN CLIENT cl ON cl.CodClt = c.CodClt
                JOIN LIVREUR lv ON lv.CodLiv = l.CodLiv
                ORDER BY l.CodLivraison DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function byLivreur(int $livreurId): array
    {
        $sql = 'SELECT l.*, c.CodCmde, c.AdresseDepart, c.AdresseArrive, c.StatutCmde, cl.NomClt, cl.TelClt
                FROM LIVRAISON l
                JOIN COMMANDE c ON c.CodCmde = l.CodCmde
                JOIN CLIENT cl ON cl.CodClt = c.CodClt
                WHERE l.CodLiv = :livreur
                ORDER BY l.DateLivraison DESC, l.CodLivraison DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['livreur' => $livreurId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO LIVRAISON(DateLivraison, StatutLivraison, CodCmde, CodLiv)
                VALUES(:date, :statut, :commande, :livreur)';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->pdo->prepare('UPDATE LIVRAISON SET StatutLivraison=:status WHERE CodLivraison=:id')
            ->execute(['status' => $status, 'id' => $id]);
    }

    public function updateStatusForLivreur(int $id, int $livreurId, string $status): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE LIVRAISON SET StatutLivraison=:status WHERE CodLivraison=:id AND CodLiv=:livreur'
        );
        $stmt->execute([
            'status' => $status,
            'id' => $id,
            'livreur' => $livreurId,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM LIVRAISON')->fetchColumn();
    }

    public function countByStatus(): array
    {
        $sql = 'SELECT StatutLivraison AS label, COUNT(*) AS total
                FROM LIVRAISON
                GROUP BY StatutLivraison
                ORDER BY total DESC';
        return $this->pdo->query($sql)->fetchAll();
    }
}
