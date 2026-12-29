<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');
Flight::set('flight.debug', true); // temporaire
require RACINE . '/config/routes.php';

Flight::map('notFound', fn() => erreur(404, 'Page introuvable.'));

Flight::start();
