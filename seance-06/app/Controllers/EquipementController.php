<?php
namespace App\Controllers;
use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController 
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($q);
        afficher('liste', ['equipements' => $equipements, 'q' => $q], 'Liste des équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }
        $prets = Pret::deEquipement($id);
        afficher('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail de l\'équipement');
    }

    public function apiListe(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($q);
        Flight::json($equipements);
    }

    public function apiDetail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
             Flight::json(['erreur' => 'Équipement introuvable.'], 404);
            return;
        }
        Flight::json(['equipement' => $equipement]);
    }
}