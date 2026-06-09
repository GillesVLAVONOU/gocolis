<?php
declare(strict_types=1);

namespace App\Models;

class Colis extends BaseModel
{
    public function byCommande(int $commandeId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM COLIS WHERE CodCmde=:id');
        $stmt->execute(['id' => $commandeId]);
        return $stmt->fetchAll();
    }

    public function addMany(int $commandeId, array $colisList): void
    {
        $sql = 'INSERT INTO COLIS(PoidsColis, VolumeColis, DescriptionColis, CodCmde)
                VALUES(:poids, :volume, :description, :commande)';
        $stmt = $this->pdo->prepare($sql);
        foreach ($colisList as $colis) {
            $stmt->execute([
                'poids' => $colis['poids'],
                'volume' => $colis['volume'],
                'description' => $colis['description'],
                'commande' => $commandeId,
            ]);
        }
    }

    public function replaceForCommande(int $commandeId, array $colisList): void
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('DELETE FROM COLIS WHERE CodCmde = :commande');
            $stmt->execute(['commande' => $commandeId]);

            if ($colisList) {
                $this->addMany($commandeId, $colisList);
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function totalPoidsByCommande(int $commandeId): float
    {
        $stmt = $this->pdo->prepare('SELECT COALESCE(SUM(PoidsColis),0) FROM COLIS WHERE CodCmde=:id');
        $stmt->execute(['id' => $commandeId]);
        return (float)$stmt->fetchColumn();
    }
}
