<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (___($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('___', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(___, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(___, 'Page introuvable.');
}
