<?php
declare(strict_types=1);

namespace App\Models;

class Facture extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT f.CodFact, f.DateFact, f.MontantFact, f.CodCmde, cl.NomClt,
                    COALESCE(SUM(p.Montant), 0) AS MontantPaye,
                    f.MontantFact - COALESCE(SUM(p.Montant), 0) AS ResteAPayer
                FROM FACTURE f
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                JOIN CLIENT cl ON cl.CodClt = c.CodClt
                LEFT JOIN PAIEMENT p ON p.CodFact = f.CodFact
                GROUP BY f.CodFact, f.DateFact, f.MontantFact, f.CodCmde, cl.NomClt
                ORDER BY f.CodFact DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO FACTURE(DateFact, MontantFact, CodCmde) VALUES(:date, :montant, :commande)';
        $this->pdo->prepare($sql)->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM FACTURE WHERE CodFact = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findPrintable(int $id): ?array
    {
        $sql = 'SELECT f.CodFact, f.DateFact, f.MontantFact, f.CodCmde,
                    c.DateCmde, c.StatutCmde, c.AdresseDepart, c.AdresseArrive,
                    cl.CodClt, cl.NomClt, cl.TelClt, cl.AdresseClt,
                    COALESCE(SUM(p.Montant), 0) AS MontantPaye,
                    f.MontantFact - COALESCE(SUM(p.Montant), 0) AS ResteAPayer
                FROM FACTURE f
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                JOIN CLIENT cl ON cl.CodClt = c.CodClt
                LEFT JOIN PAIEMENT p ON p.CodFact = f.CodFact
                WHERE f.CodFact = :id
                GROUP BY f.CodFact, f.DateFact, f.MontantFact, f.CodCmde,
                    c.DateCmde, c.StatutCmde, c.AdresseDepart, c.AdresseArrive,
                    cl.CodClt, cl.NomClt, cl.TelClt, cl.AdresseClt';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByCommande(int $commandeId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM FACTURE WHERE CodCmde = :id LIMIT 1');
        $stmt->execute(['id' => $commandeId]);
        return $stmt->fetch() ?: null;
    }

    public function summary(): array
    {
        $sql = 'SELECT
                    COUNT(*) AS total,
                    COALESCE(SUM(f.MontantFact), 0) AS montantTotal,
                    COALESCE(SUM(p.totalPaye), 0) AS montantPaye
                FROM FACTURE f
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                LEFT JOIN (
                    SELECT CodFact, SUM(Montant) AS totalPaye
                    FROM PAIEMENT
                    GROUP BY CodFact
                ) p ON p.CodFact = f.CodFact';
        $summary = $this->pdo->query($sql)->fetch() ?: [
            'total' => 0,
            'montantTotal' => 0,
            'montantPaye' => 0,
        ];
        $summary['resteTotal'] = (float) $summary['montantTotal'] - (float) $summary['montantPaye'];

        return $summary;
    }

    public function totalAmount(): float
    {
        return (float) $this->pdo->query(
            'SELECT COALESCE(SUM(f.MontantFact), 0)
            FROM FACTURE f
            JOIN COMMANDE c ON c.CodCmde = f.CodCmde'
        )->fetchColumn();
    }

    public function amountByMonth(int $months = 6): array
    {
        $sql = 'SELECT DATE_FORMAT(f.DateFact, "%Y-%m") AS label, COALESCE(SUM(f.MontantFact), 0) AS total
                FROM FACTURE f
                JOIN COMMANDE c ON c.CodCmde = f.CodCmde
                WHERE f.DateFact >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(f.DateFact, "%Y-%m")
                ORDER BY label ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['months' => $months]);
        return $stmt->fetchAll();
    }
}
