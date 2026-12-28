<?php
namespace App\___;

use App\Core\Database;

class Equipement
{
    public ___ function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->___();
    }
}
