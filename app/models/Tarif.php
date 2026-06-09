<?php
declare(strict_types=1);

namespace App\Models;

class Tarif extends BaseModel
{
    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM TARIF ORDER BY CodTarif DESC')->fetchAll();
    }

    public function zones(): array
    {
        return $this->pdo->query('SELECT DISTINCT Zone FROM TARIF ORDER BY Zone ASC')->fetchAll();
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO TARIF(PoidsMin, PoidsMax, Prix, Zone) VALUES(:poidsMin,:poidsMax,:prix,:zone)';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE TARIF SET PoidsMin=:poidsMin, PoidsMax=:poidsMax, Prix=:prix, Zone=:zone WHERE CodTarif=:id';
        $this->pdo->prepare($sql)->execute($data);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM TARIF WHERE CodTarif=:id')->execute(['id' => $id]);
    }

    public function findPrice(float $poids, string $zone): float
    {
        $sql = 'SELECT Prix FROM TARIF WHERE Zone=:zone AND :poids BETWEEN PoidsMin AND PoidsMax LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['poids' => $poids, 'zone' => $zone]);
        $value = $stmt->fetchColumn();
        return $value !== false ? (float)$value : 0.0;
    }
}
