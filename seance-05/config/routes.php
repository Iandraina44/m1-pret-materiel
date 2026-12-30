<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [App\Controllers\PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [App\Controllers\PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [App\Controllers\PretController::class, 'retour']);
Flight::route('GET /api/equipements', [EquipementController::class, 'apiListe']);
Flight::route('GET /api/equipements/@id:[0-9]+', [EquipementController::class, 'apiDetail']);