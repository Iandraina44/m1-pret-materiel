<?php
return [
    ['GET',  '#^/$#',                      'action_accueil'],
    ['GET',  '#^/equipements$#',           'action_liste'],
    ['GET',  '#^/equipements/(___)$#',     'action_detail'],
    ['GET',  '#^/prets/nouveau$#',         'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',         'action_enregistrer'],
    ['POST', '#^/prets/(___)/retour$#',    'action_retour'],
];
