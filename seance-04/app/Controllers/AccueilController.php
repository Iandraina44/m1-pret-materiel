<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

        $this->vue('accueil', ['nombres' => Equipement::decompte(), 'couleurs' => $couleurs], 'Accueil');
    }
}