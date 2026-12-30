# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | 29/12/2026 et 30/12/2026 |
| **Durée réelle** | Environ 1 h 45, sans les pauses |
| **Dépôt public** | https://github.com/Iandraina44/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | `6eda26d` |
| **Système et version de Composer et PHP** | Windows 11 Pro, Composer 2.11.4, PHP 8.3.13 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | x | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | x | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le routage : `Router` et les expressions régulières de `config/routes.php`.
2. La lecture de la requête : `Request` (méthode, chemin, `$_GET`, `$_POST`).
3. Le rendu des vues : `vue()` avec `extract` et `ob_start`, et l'appel à `e()` à écrire soi-même pour chaque valeur affichée.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 29/12, 20:46 - 21:01 | 1 | Copié `seance-04/` en `seance-05/`, installé Flight 3.19.6 avec Composer et ignoré `vendor/` ; ajouté la section `autoload` (PSR-4) dans `composer.json` et lancé `composer dump-autoload` ; remplacé `app/autoload.php` par `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php` ; les 10 tests passent | Chemin de `vendor/autoload.php` faux dans `init.php` : ce fichier est à la racine de `seance-05/`, pas dans un sous-dossier | `__DIR__ . '/vendor/autoload.php'`, sans `..` |
| 29/12, 21:07 - 22:03 (parties 2 et 3) | 2 | Réécrit `config/routes.php` avec `Flight::route()` (7 routes, contrainte `@id:[0-9]+`) ; adapté les 3 contrôleurs : ils n'héritent plus de `Controller` et lisent la requête avec `Flight::request()` ; `Flight::redirect()` et `Flight::json()` remplacent `rediriger()` et `json()` ; supprimé `Controller`, `Request` et `Router` de `app/Core/` | Les contrôleurs héritaient encore de `Controller`, qui attend un `Request`, alors que Flight donne son propre objet `Engine` : erreur 500 sur toutes les pages ; sans cette classe, savoir quelles fonctions il fallait réécrire | Enlevé `extends Controller` ; `vue()` et `erreur()` deviennent des fonctions dans `app/helpers.php`, car elles contiennent nos choix d'affichage ; `rediriger()` et `json()` ne sont pas réécrites, Flight les fournit déjà |
| (même créneau partie 2 et 3 entrecoupe) | 3 | Indiqué le dossier des vues à Flight avec `flight.views.path` ; ajouté `afficher()` dans `app/helpers.php` (rend la vue dans `contenu`, puis `layout.php`) et `erreur()` (code HTTP, page d'erreur, arrêt) ; remplacé la page 404 de Flight par la nôtre avec `Flight::map('notFound', ...)` ; vérifié les routes (section 3) | | |
| 30/12, 10:20 - 10:40 | 4 | Rempli le tableau de comparaison entre le code de la séance 4 et Flight (8 fonctions, environ 60 lignes supprimées) et la conclusion | | |
| 30/12,  puis 13:00 - 13:23 | 5 | Lu `Route.php`, `Router.php` et `Engine.php` de Flight pour trouver l'expression régulière des routes, le choix du code 405 et le code de redirection ; comparé avec `curl -i` les réponses des séances 4 et 5 | | |
| 30/12, 13:23 - 13:30 | 6 | Défi A : ajouté la route `GET /api/equipements/@id:[0-9]+` et la méthode `apiDetail()` dans `EquipementController`, avec une erreur 404 en JSON ; `GET /api/equipements` existait déjà depuis la séance 4 | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient la version exacte de chaque bibliothèque installée dans composer. `composer.json` donne seulement la version acceptée : `^3.19` veut dire 3.19 ou plus, mais pas 4. On versionne `composer.lock` pour que tout le monde installe exactement les mêmes versions, puisque `vendor/` n'est pas dans le dépôt.
>
> `composer install` installe les versions écrites dans `composer.lock`, sans le modifier. `composer update` cherche les versions les plus récentes permises par `composer.json`, les installe et modifie `composer.lock`. On utilise `install` après avoir récupéré le projet, et `update` seulement quand on veut mettre à jour les bibliothèques.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est Flight qui crée l'objet. Dans `config/routes.php`, on donne seulement le nom de la classe et celui de la méthode : `[EquipementController::class, 'detail']`. Quand la route correspond, Flight fait `new $class(...)` puis appelle la méthode (`vendor/flightphp/core/flight/core/Dispatcher.php`, lignes 341 et 344). Notre code ne contient aucun `new EquipementController`.
>
> Avec `detail(int $id)`, `GET /equipements/2` répond 500 avec ce message :
>
> `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 344`
>
> L'identifiant vient de l'adresse, donc c'est du texte : `"2"` et pas `2`. D'habitude, PHP convertit `"2"` en entier tout seul. Mais `Dispatcher.php` commence par `declare(strict_types=1)`, et c'est le fichier qui fait l'appel qui décide : la conversion est donc interdite. La contrainte `[0-9]+` n'y change rien, elle vérifie les caractères mais ne change pas le type. Solution : déclarer `string $id`, puis convertir avec `$id = (int) $id;` dans la méthode.

**Partie 4 : tableau de comparaison**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()`, avec `$_SERVER` | Flight les lit lui-même ; `Flight::request()->url` pour la page active | environ 10 |
| Correspondance des routes | `Router::repartir()` : boucle sur les routes et `preg_match`, avec des expressions régulières complètes (`#^/equipements/(\d+)$#`) | `Flight::route('GET /equipements/@id:[0-9]+', ...)` ; Flight cherche la route et crée le contrôleur | environ 15 |
| Paramètres d'URL | Récupérés par `preg_match`, puis convertis en entiers par le routeur avec `array_map('intval', ...)` | Nommés dans la route (`@id`) et transmis en texte ; le contrôleur convertit lui-même avec `(int) $id` | environ 2 |
| Lecture de GET et POST | `Request::get()` et `Request::post()`, avec `$_GET` et `$_POST` | `Flight::request()->query` et `Flight::request()->data` ; `trim()` et `?? ''` restent à écrire dans le contrôleur | environ 9 |
| Rendu des vues | `Controller::vue()` : `extract`, `ob_start`, `require` de la vue puis de `layout.php` | `Flight::render()`, appelé deux fois dans notre fonction `afficher()` | environ 2 |
| Réponses 404 et 405 | Fin de `Router::repartir()` avec `$chemin_connu`, puis `Controller::erreur()` | 404 : `Flight::map('notFound', ...)` et notre fonction `erreur()` ; 405 : géré par Flight, avec son propre texte | environ 7 |
| Redirection | `Controller::rediriger()` : `header('Location: ...')` puis `exit`, code 302 | `Flight::redirect()`, code 303 | environ 5 |
| Chargement des classes | `app/autoload.php`, avec `spl_autoload_register` | `vendor/autoload.php`, généré par Composer (PSR-4) et non par Flight | environ 12 |

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge ce qui est pareil dans tous les projets : lire la requête, trouver la route, créer le contrôleur, lire GET et POST, rediriger et répondre 405. Cela supprime environ 60 lignes, surtout `Router` et `Request`. Le chargement des classes vient de Composer, pas de Flight.
>
> Il nous reste ce qui est propre à l'application :
>
> - les modèles et le SQL : `Equipement`, `Pret` et `Database` n'ont pas changé ;
> - la validation et les règles de gestion, par exemple un prêt de 14 jours maximum dans `Pret::valider()` ;
> - les gabarits, avec `e()` pour protéger l'affichage ;
> - la mise en page et la page d'erreur, avec `afficher()` et `erreur()`.
>
> Flight remplace donc le code technique, mais pas le code métier. Comme les modèles étaient déjà séparés en séance 4, on a pu changer de routeur sans y toucher.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : quatre différences observées :
>
> - **405** : même code, mais la séance 4 affichait notre page d'erreur, alors que Flight envoie un texte brut en anglais. Flight ajoute l'en-tête `Allow: POST, OPTIONS`, que notre routeur n'envoyait pas ;
> - **redirection** : 303 avec Flight, 302 en séance 4 ;
> - **majuscules** : `/EQUIPEMENTS` donne 404 en séance 4, mais 200 avec Flight, qui ignore les majuscules par défaut (`flight.case_sensitive` vaut `false`, `Engine.php` ligne 200) ;
> - **identifiants** : notre routeur les convertissait en entiers, Flight les transmet en texte.
>
> La documentation explique comment utiliser la bibliothèque. Le code source montre ce qu'elle fait vraiment dans la version installée : les valeurs par défaut, les cas particuliers et la cause exacte d'une erreur. Par exemple, `declare(strict_types=1)` dans `Dispatcher.php` explique l'erreur de `int $id`. La documentation reste plus rapide pour commencer ; le code sert quand un comportement surprend.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, la page d'accueil avec le nombre d'équipements par état | Oui |
| `GET /equipements/2` | 200, la page de détail de l'ordinateur portable | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » : la contrainte `[0-9]+` refuse `abc`, aucune route ne correspond | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » : la route correspond, c'est le contrôleur qui répond 404 | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, le formulaire est réaffiché avec les messages d'erreur, rien n'est enregistré | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/3`, puis « Prêt enregistré. » | Oui, mais le code était 302 en séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, texte brut de Flight : `Method Not Allowed. Allowed Methods are: POST, OPTIONS` | Oui pour le code, mais ce n'est pas notre page d'erreur |
| `php tests/modeles.php` | 10 vérifications réussies sur 10, code de sortie 0 | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, ligne 156, dans `matchUrl()`. `@id:[0-9]+` devient `(?P<id>[0-9]+)` : le même groupe que notre `(\d+)`, mais avec un nom. Ligne 167, Flight ajoute `#^` au début et `$#i` à la fin, puis appelle `preg_match`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405, avec l'en-tête `Allow: POST, OPTIONS`. `net/Router.php`, lignes 283 à 291, garde la route dont l'adresse correspond mais pas la méthode. `Engine.php`, lignes 698 à 705, choisit alors entre `methodNotFound()` (405) et `notFound()` (404). La réponse est envoyée par `_methodNotFound()`, lignes 912 à 921.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 (`Engine.php`, ligne 928 : `_redirect(string $url, int $code = 303)`), contre 302 en séance 4, le code que PHP met par défaut avec `header('Location: ...')`. Le 303 demande clairement au navigateur de charger la page suivante en GET.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 2 et 3, niveaux 1 et 2 (`EquipementController`)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :  « Mon projet est en erreur 500 même après les changements. Est-ce que `detail()` devrait marcher ? »
- **Réponse retenue (résumé)** : non, pas encore. Les contrôleurs héritent toujours de `Controller`, qui attend un `Request`, alors que Flight donne son propre objet `Engine` : PHP s'arrête avant d'entrer dans `detail()`. Les parties 2 et 3 sont entrecoupées : la partie 2 demande des contrôleurs sans héritage, mais `afficher()` et `erreur()`, dont ils ont besoin, sont décrites dans la partie 3. Les pages des équipements marchent donc une fois ces fonctions écrites et les contrôleurs changés, et les pages de prêt à la fin de la partie 3.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : après les changements, `/`, `/equipements` et `/equipements/2` répondent 200 ; à la fin de la partie 3, un prêt et un retour marchent aussi (303).
- **Apprentissage (une phrase, avec vos mots)** :


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `require(.../../vendor/autoload.php): Failed to open stream: No such file or directory` (`init.php`, ligne 3) | Le chemin remontait d'un dossier avec `..`, alors que `init.php` est déjà à la racine de `seance-05/` | `require __DIR__ . '/vendor/autoload.php';` | Partir du dossier du fichier (`__DIR__`) avant d'écrire `..`, et lancer le script après chaque changement de chemin |
| `App\Core\Controller::__construct(): Argument #1 ($requete) must be of type App\Core\Request, flight\Engine given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 341` | Flight crée lui-même le contrôleur et lui donne son objet `Engine`, alors que notre classe `Controller` attendait un `Request` | Enlevé `extends Controller` : les contrôleurs n'ont plus de constructeur et appellent `afficher()` et `erreur()` | Vérifier ce que le framework donne au constructeur avant de garder une classe de base |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 344` | Flight transmet les paramètres d'URL en texte, et `declare(strict_types=1)` dans `Dispatcher.php` interdit la conversion automatique | `detail(string $id)`, puis `$id = (int) $id;` | Déclarer les paramètres d'URL en `string` et les convertir dans la méthode |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON
- **Démarche suivie** :
  1. `/api/equipements` vient du défi de la séance 4 : `Flight::json()` remplace notre méthode `json()`.
  2. Pour un seul équipement, `apiDetail()` réutilise `Equipement::trouver()` : pas de nouvelle requête SQL, et le modèle n'a pas changé.
  3. Pour un identifiant inconnu, on n'utilise pas `erreur()`, qui affiche une page HTML : `Flight::json([...], 404)` renvoie le code 404 et un message JSON. Il est suivi de `return`, car `Flight::json()` n'arrête pas la méthode.
  4. Les prêts ne sont pas dans la réponse : l'e-mail des emprunteurs serait visible par tout le monde.
- **Résultat** (captures dans `journal/seance-05/captures/`) : `/api/equipements` renvoie les 4 équipements (200) et `?q=cam` seulement la caméra ; `/api/equipements/2` renvoie l'ordinateur portable (200) ; `/api/equipements/999` renvoie `{"erreur":"\u00c9quipement introuvable."}` (404) ; en `POST`, code 405.

  ![Réponse JSON de /api/equipements/2](captures/api-detail.png)

  ![Erreur 404 en JSON de /api/equipements/999](captures/api-404.png)

- **Limites constatées** : `/api/equipements/abc` donne 404, mais en page HTML, car aucune route ne correspond ; le 405 est un texte brut et pas du JSON ; le détail est rangé dans une clé `equipement`, alors que la liste n'en a pas ; l'API permet seulement de lire, et tout le monde peut y accéder.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques et leurs dépendances avec une seule commande (composer require flightphp/core), et note les versions utilisées. Il génère aussi `vendor/autoload.php`, qui charge les classes de Flight et les nôtres (PSR-4) : il a remplacé notre `app/autoload.php`.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` est un petit fichier qui contient les versions exactes : avec lui, tout le monde installe la même chose. `vendor/` contient le code des bibliothèques : il est volumineux, on ne le modifie pas, et `composer install` le recrée à partir de `composer.lock`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Dans `config/routes.php`, on donne à `Flight::route()` la méthode HTTP, l'adresse, la classe et le nom de la méthode : `Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail'])`.
>
> Flight transforme l'adresse en expression régulière et la compare à la requête. Si elle correspond, il crée lui-même le contrôleur, puis appelle `detail()` avec la valeur de `@id`, en texte.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Après l'enregistrement d'un prêt, Flight redirige avec le code 303, alors que notre routeur utilisait 302. Autre différence : `/EQUIPEMENTS` donnait 404 en séance 4, mais 200 avec Flight, qui ignore les majuscules par défaut.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> - Les modèles, avec le SQL et les règles de gestion : par exemple, `Pret::valider()` limite un prêt à 14 jours.
> - Les gabarits HTML, avec `e()` pour protéger chaque valeur affichée.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> - **Pour l'utiliser** : le code technique est déjà écrit. Nous avons supprimé environ 60 lignes, surtout `Router` et `Request`.
> - **Pour s'en passer** : on dépend d'un code qu'on n'a pas écrit et dont il faut apprendre les règles. Par exemple, `detail(int $id)` donnait une erreur 500, et il a fallu lire le code de Flight pour comprendre pourquoi. Pour une très petite application, PHP seul peut suffire.

---

## 9. Bilan

- **Une notion maintenant claire** : ce que Flight fournit et ce qui reste à écrire. `Flight::redirect()` et `Flight::json()` existent déjà, alors que `afficher()` et `erreur()` restent dans `app/helpers.php`, car elles contiennent nos choix d'affichage.
- **Une notion encore floue** : la différence entre les codes de redirection 302 et 303.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : environ 20 %. 
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop est installé sous Windows 11 Pro (avec WSL 2) : `docker --version` affiche `Docker version 27.3.1, build ce12230`.
  2.  Une fois démarré, `docker run hello-world` télécharge l'image et affiche `Hello from Docker! This message shows that your installation appears to be working correctly.`
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | x | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | x | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | x | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
