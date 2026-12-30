<?php
namespace App\Controllers;
use Flight; 
use App\Models\Equipement;

class AccueilController 
{
    public function index(): void
    {
        $couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

        afficher('accueil', ['nombres' => Equipement::decompte(), 'couleurs' => $couleurs], 'Accueil');
        }
}