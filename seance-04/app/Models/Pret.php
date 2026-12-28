<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $pdo = Database::connexion();
        $requete = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetch() ?: false;
    }

    public static function deEquipement(int $id): array
    {
        $pdo = Database::connexion();
        $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $requete->execute([$id]);
        return $requete->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs['emprunteur'] = 'Le nom de l\'emprunteur est obligatoire.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'L\'adresse e-mail n\'est pas valide.';
        }
        if (!date_valide($valeurs['date_sortie'])) {
            $erreurs['date_sortie'] = 'La date de sortie est obligatoire.';
        }
        if (!date_valide($valeurs['date_retour'])) {
            $erreurs['date_retour'] = 'La date de retour prévue est obligatoire.';
        }
        if (date_valide($valeurs['date_sortie']) && date_valide($valeurs['date_retour']) && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs['date_retour'] = 'Le retour prévu ne peut pas être avant la sortie.';
        }
        if (date_valide($valeurs['date_sortie']) && date_valide($valeurs['date_retour'])
            && $valeurs['date_retour'] > date('Y-m-d', strtotime($valeurs['date_sortie'] . ' +14 days'))) {
            $erreurs['date_retour'] = 'Un prêt ne peut pas dépasser 14 jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement_selectionne_id'])) {
            $erreurs['equipement'] = 'Cet équipement n\'est pas disponible.';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $valeurs['equipement_selectionne_id'],
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'],
        ]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Prêté', $valeurs['equipement_selectionne_id']]);

        $pdo->commit();
    }

    public static function rendre(int $id): void
    {
        $pret = self::trouver($id);
        if (!$pret) {
            throw new \Exception('Prêt introuvable.');
        }

        $pdo = Database::connexion();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $stmt->execute(['Disponible', $pret['equipement_id']]);

        $pdo->commit();
    }
}
