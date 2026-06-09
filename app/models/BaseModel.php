<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class BaseModel
{
    protected PDO $pdo;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->pdo = Database::connection($config);
    }
}
