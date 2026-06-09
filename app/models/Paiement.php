<?php
declare(strict_types=1);

namespace App\Models;

class Paiement extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT p.*, f.CodFact
                FROM PAIEMENT p
                JOIN FACTURE f ON f.CodFact = p.CodFact
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                ORDER BY p.CodPaie DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO PAIEMENT(LibPaie, MoyenPaie, Montant, DatePaie, StatutPaie, CodFact)
                VALUES(:libelle,:moyen,:montant,:date,:statut,:facture)';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function totalAmount(): float
    {
        return (float) $this->pdo->query(
            'SELECT COALESCE(SUM(p.Montant), 0)
            FROM PAIEMENT p
            JOIN FACTURE f ON f.CodFact = p.CodFact
            JOIN COMMANDE c ON c.CodCmde = f.CodCmde'
        )->fetchColumn();
    }

    public function amountByMonth(int $months = 6): array
    {
        $sql = 'SELECT DATE_FORMAT(p.DatePaie, "%Y-%m") AS label, COALESCE(SUM(p.Montant), 0) AS total
                FROM PAIEMENT p
                JOIN FACTURE f ON f.CodFact = p.CodFact
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                WHERE p.DatePaie >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(p.DatePaie, "%Y-%m")
                ORDER BY label ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['months' => $months]);
        return $stmt->fetchAll();
    }
}
