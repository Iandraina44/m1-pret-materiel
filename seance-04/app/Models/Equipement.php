<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public static function tous(string $recherche = ''): array
    {
        $recherche = trim($recherche);
        $sql = 'SELECT * FROM equipements';
        $params = [];

        if ($recherche !== '') {
            $sql .= ' WHERE designation LIKE :recherche';
            $params[':recherche'] = '%' . $recherche . '%';
        }

        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query("
            SELECT etat, COUNT(*) AS nombre
            FROM equipements
            GROUP BY etat
        ");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
