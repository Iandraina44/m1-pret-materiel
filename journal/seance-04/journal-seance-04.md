# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | 28/12/2026 |
| **Durée réelle** | Environ 2 h 20, sans les pauses |
| **Dépôt public** | https://github.com/Iandraina44/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `2190c88` |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.3.13 (extension `pdo_sqlite` activée) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | ☐ | x | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

Les trois :

1. SQL dans les actions, avec une requête écrite deux fois : le SQL passe dans les modèles, et la requête des équipements disponibles est écrite une seule fois dans `Equipement::disponibles()`.
2. `action_enregistrer()` fait trop de choses : la vérification passe dans `Pret::valider()` et l'enregistrement dans `Pret::enregistrer()`. Le contrôleur ne fait plus que coordonner.
3. Fonctions globales dans un seul fichier : elles deviennent des méthodes, réparties dans trois contrôleurs (accueil, équipements, prêts).

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 28/12, 17:11 - 17:24 | 1 | Complété `connexion()` dans `app/Core/Database.php` (connexion ouverte une seule fois, gardée dans `self::$pdo`) ; écrit le modèle `app/Models/Equipement.php` avec 5 méthodes statiques : `trouver()`, `tous()` avec la recherche, `disponibles()`, `estDisponible()` et `decompte()` | Aucune | Aucune correction nécessaire |
| 28/12, 18:11 - 18:21 | 2 | Complété les trous de `app/autoload.php` (préfixe `App\` et séparateur `/`) ; déplacé la configuration dans `config/config.php` ; réécrit `public/index.php` avec `Router` et `Request` ; testé le chargeur avec `essai.php`, qui affiche les 4 équipements | aucune |aucune|
| 28/12, 18:23 - 19:52 | 3 | Écrit `Request`, `Controller` et `Router` dans `app/Core/`, la table `config/routes.php`, le modèle `Pret` et les 3 contrôleurs ; déplacé les vues dans `app/Views/` ; `init.php` utilise `Database::connexion()` ; supprimé `src/` et `templates/` ; retesté les pages, un prêt, un retour et les codes 404, 405 et 409 | Réorganisation des dossiers : les vues ont changé de place, donc les chemins de `vue()` n'étaient plus bons ; `layout.php` avait besoin de `chemin_courant()`, qui n'avait pas été repris dans `app/helpers.php` ; `init.php` dépendait encore de `src/`, donc impossible de supprimer ce dossier tout de suite | Chemins changés vers `app/Views/` ; `chemin_courant()` ajouté dans `app/helpers.php` ; `init.php` passé sur `config/config.php`, le chargeur automatique et `Database::connexion()`, puis `src/` et `templates/` supprimés à la fin |
| 28/12, 19:58 - 20:10 | 4 | Écrit `tests/modeles.php` : fonction `verifier()` et 8 vérifications sur `Equipement` et `Pret`, avec une base de test créée dans `data/` puis supprimée | Configuration : `DB_FILE` était définie deux fois, par le test et par `config/config.php` ; Windows refuse de supprimer la base de test tant que la connexion est ouverte | `defined('DB_FILE') \|\| define(...)` : la configuration garde la base du test si elle existe déjà ;  ajouté `Database::fermer()` avant `unlink()` |
| 28/12, 20:13 - 20:53 | 5 | Expérience A : ajouté la règle des 14 jours dans `Pret::valider()` et 2 vérifications dans `tests/modeles.php` (14 jours accepté, 15 jours refusé). Expérience B : lancé les 3 commandes `grep` | Aucune | Aucune correction nécessaire : les 3 commandes n'affichent rien |
| 28/12, 20:57 - 21:20 | 6 | Défi C : ajouté `json()` dans `Controller`, `apiListe()` dans `EquipementController` et la route `/api/equipements` | Trouver le bon en-tête pour annoncer du JSON | `Content-Type: application/json; charset=utf-8` |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` veut dire que la méthode appartient à la classe . On l'appelle  sans faire `new` :ex: `Database::connexion()` 
>
> Une propriété statique existe une seule fois pour toute la classe et garde sa valeur entre les appels. Au premier appel, `$pdo` vaut `null`, donc `connexion()` ouvre la base et range la connexion dedans. Aux appels suivants, elle renvoie la même connexion : tous les modèles la partagent et on n'ouvre la base qu'une fois par requête HTTP
>
> `self::` désigne la classe elle-même et sert pour ce qui est statique, comme `self::$pdo`. `$this->` désigne un'objet créé avec `new` et sert pour ses propriétés et méthodes non statiques


**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP l'appelle au moment où on utilise une classe qui n'est pas encore chargée, par exemple à la première ligne qui contient `Equipement::trouver(3)`. Il lui donne le nom complet de la classe, `App\Models\Equipement`. Le chargeur enlève le préfixe `App\`, remplace les `\` par des `/`, et charge `app/Models/Equipement.php`. Pour les utilisations suivantes, la classe est déjà connue, donc il n'est plus appelé. La ligne `use` seule ne charge rien : c'est juste un raccourci pour le nom.
>
> Si le nom du fichier ne correspond pas, `is_file()` renvoie `false` et le chargeur ne charge rien. PHP s'arrête alors avec une erreur fatale : `Class "App\Models\..." not found`. Il faut aussi respecter les majuscules : sous Windows, `equipement.php` serait trouvé quand même, mais pas sur un serveur Linux.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est publique parce que le routeur l'appelle de l'exterieur. Quand aucune route ne correspond (404) ou que la méthode est mauvaise (405), `Router` crée un `Controller` et appelle `$controleur->erreur(...)`. 
>
> Avec la validation dans le modèle, les règles d'un prêt sont écrites à un seul endroit. Si une règle change, on modifie seulement `Pret::valider()`.La methoode peut etre reutilise par les autres cpntroller

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : le script teste seulement les modèles. On ne peut pas tester ainsi :
>
> - le routeur et les contrôleurs : ils ont besoin d'une vraie requête HTTP (adresse, méthode, formulaire), et `erreur()` et `rediriger()` se terminent par `exit`, ca arrêterait le script de test ;
> - les codes HTTP, les redirections et le message gardé en session : il faut un serveur et un navigateur ou postman (curl)
> - les vues : le script ne regarde pas le HTML

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier de l'application, `app/Models/Pret.php` (une condition ajoutée dans `valider()`)
> 
> En séance 2, il aurait aussi fallu un seul fichier, `formulaire.php`, car il n'y avait qu'un formulaire. Mais ce fichier mélange la lecture du formulaire, les règles, le SQL et le HTML : il faut chercher le bon endroit, et on ne peut tester la règle qu'à la main dans le navigateur. Avec d'autres pages qui enregistre des prêts, il aurait fallu recopier la règle, alors qu'ici elle resterait à un seul endroit.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 écrites (8 en partie 4, puis 2 pour la règle des 14 jours), 10 réussies, code de sortie 0 | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Rien ne s'affiche | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Rien ne s'affiche | Oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Rien ne s'affiche | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200 pour l'accueil, la liste, le détail et le formulaire ; 404 pour `/equipements/999` et une adresse inconnue ; 405 pour `POST /equipements` et `GET /prets/3/retour` ; 302 après un prêt ou un retour ; 409 pour un prêt déjà rendu | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : le retour prévu ne peut pas dépasser la date de sortie de plus de 14 jours. 2 fichiers modifiés : `app/Models/Pret.php` (la règle) et `tests/modeles.php` (2 vérifications). Pour une sortie le 28/12/2026, le 11/01/2027 est accepté et le 12/01/2027 est refusé.
- **Même modification dans la séance 2 : fichiers concernés** : 1 fichier, `formulaire.php`, où les règles sont mélangées avec le SQL et le HTML.
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est presque le même, car l'application est petite. Le gain est ailleurs : on sait où écrire la règle, on ne touche ni au SQL ni au HTML, et on la vérifie en une commande sans navigateur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2 (`app/Core/Router.php`)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Explique-moi comment le routeur est censé marcher dans ce projet, différemment de l'ancien. »
- **Réponse retenue (résumé)** : en séance 3, la route contenait le nom d'une fonction, appelée avec `$action(...)`. Maintenant, elle contient une classe et une méthode : le routeur crée le contrôleur avec `new $classe($requete)`, puis appelle `$controleur->$methode(...)`. 
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 11 requêtes testées avec des contrôleurs provisoires : la bonne méthode est appelée, 404 pour une adresse inconnue et 405 pour une mauvaise méthode.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2 (`app/Core/Controller.php`)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Quels chemins modifier dans `vue()` pour suivre la nouvelle arborescence ? »
- **Réponse retenue (résumé)** : seulement les 2 chemins, pour suivre la nouvelle arborescence : `/templates/` devient `/app/Views/`, pour la vue et pour `layout.php`.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : affichage de l'accueil, de la liste, du détail, du formulaire et de la page d'erreur, sans avertissement.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : Partie 4, niveau 2 (`tests/modeles.php`)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Donne les bonnes pratiques du test unitaire. »
- **Réponse retenue (résumé)** : des tests indépendants des vraies données, un seul comportement par test, un message clair, des cas valides et invalides, et un code de sortie non nul en cas d'échec. Dans `tests/modeles.php`, cela donne : une base de test séparée, créée avec `schema.sql` ; `verifier()` qui affiche `OK` ou `ÉCHEC` ; les tests qui modifient la base à la fin ; puis la suppression de la base. La structure du fichier et la plupart des vérifications avaient été écrites par l'IA, avant cette question.
- **Réponse rejetée ou modifiée, avec la raison** : aucune juste une explication 
- **Vérification effectuée (documentation, test, relecture du code)** : `php tests/modeles.php` : toutes les vérifications passent. En cassant volontairement `valider()` sur une copie, le bon test affiche `ÉCHEC`.
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Class "App\Models\Equipement" not found` (à la première utilisation du modèle) | Un trou de l'énoncé était resté dans `app/Models/Equipement.php`, ligne 2 : `namespace App\___;`. PHP l'accepte, mais la classe n'a pas le bon nom | `namespace App\Models;` | Vérifier que l'espace de noms correspond au dossier du fichier, et chercher les `___` restants |
| `SQLSTATE[HY000]: General error: 1 table prets has no column named date_retour` (`app/Models/Pret.php`, ligne 59) | Le champ du formulaire s'appelle `date_retour`, mais la colonne de la table s'appelle `date_retour_prevue` | `date_retour_prevue` dans le `INSERT` | Relire `schema.sql` avant d'écrire une requête(eviter de se fier a l'auto complete) |
| `Constant DB_FILE already defined` (`config/config.php`, ligne 3) | `DB_FILE` était définie par `tests/modeles.php`, puis une deuxième fois par la configuration | `defined('DB_FILE') \|\| define('DB_FILE', ...)` : la configuration ne la définit que si elle n'existe pas | Tester avec `defined()` les constantes qu'un autre script peut choisir |
| `unlink(...): Resource temporarily unavailable` (`tests/modeles.php`, à la fin) | Windows refuse de supprimer la base de test tant que la connexion est ouverte | Ajouté `Database::fermer()`, appelée avant `unlink()` | Fermer la connexion avant de supprimer le fichier de la base |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, réponse JSON
- **Démarche suivie** :
  1. `json()` est dans `Controller`, pour que tous les contrôleurs puissent s'en servir (par exemple une future adresse `/api/prets`). Elle est `protected`, car seuls les contrôleurs l'appellent, alors que `erreur()` est `public` parce que le routeur l'appelle.
  2. `apiListe()` réutilise `Equipement::tous()` : pas de deuxième requête SQL, et la recherche `?q=` marche aussi.
  3. `JSON_UNESCAPED_UNICODE` garde les accents lisibles, et `JSON_THROW_ON_ERROR` signale une erreur si la conversion échoue.
- **Résultat** (captures dans `journal/seance-04/captures/`) : `/api/equipements` renvoie les 4 équipements en JSON avec le code 200 et le bon en-tête ; `?q=cam` ne renvoie que la caméra ; `?q=zzz` renvoie `[]` ; en `POST`, code 405. Le modèle n'a pas changé.

  ![Réponse JSON de /api/equipements](captures/api-equipements.png)

- **Limites constatées** : l'adresse permet seulement de lire la liste, pas d'ajouter un prêt ; tout le monde peut y accéder ; pour une adresse inconnue comme `/api/rien`, l'erreur 404 est encore une page HTML et pas du JSON.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> - Modèle : lit et ecrit les donnees dans la base et contient les regles de gestion.
> - Vue : elle affiche en HTML les données qu'on lui donne.
> - Contrôleur : il reçoit la requete, appelle le modèle, puis choisit la vue a afficher.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> - Le modèle ne connaît ni la vue ni le controleur 
> - La vue et le controleur n'accedent pas directement à la base : le controleur passe par le modèle, et la vue recoit ses donnees du controleur.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge le fichier d'une classe la premiere fois qu'on l'utilise, donc pas besoin d'écrire un require par classe.
>
> Il enleve le préfixe `App\`, remplace les `\` par des `/` et ajoute `.php` : `App\Models\Pret` donne `app/Models/Pret.php`.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est plus rapide : une seule commande, `php tests/modeles.php`, relance toutes les vérifications après chaque changement, sans remplir de formulaire. Si un test echoue, on sait que le probleme vient du modele et pas de la route ou de la vue.On test les models (creation lecture,ect ... avant de les implemeter )

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> - Une methode `static` s'appelle sur la classe, sans creer d'objet : `Equipement::trouver(3)`.
> - Une methode d'instance s'appelle sur un objet créé avec `new` et utilise ses donnees avec `$this` : `$this->requete->post('email')` dans `PretController`, où `$this->requete` est un objet `Request`.

**6. Deux limites de ce MVC fait maison**

> - **Tout est écrit et maintenu à la main** : le routeur, par exemple, demande une expression régulière pour chaque adresse, et il faut corriger ses erreurs soi-même.
> - **Le SQL se répète dans les modèles** : `trouver()` est écrite dans `Equipement` et dans `Pret` avec presque la même requête, et il faudrait la réécrire pour chaque nouvelle table.

---

## 9. Bilan

- **Une notion maintenant claire** : la séparation entre modèle, vue et contrôleur. Pour le défi JSON, `Equipement::tous()` sert à la page HTML et à `/api/equipements`, sans changer le modèle.
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `app/autoload.php`, ligne 2 : `spl_autoload_register(function (string $classe): void {`, surtout comment PHP sait quand appeler cette fonction.
- **Part du travail assistée par l'IA** (estimation en %) : 30 %. 
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage : `Router` et les expressions régulières de `config/routes.php`.
  2. La lecture de la requête : `Request` (méthode, chemin, `$_GET`, `$_POST`).
  3. Le rendu des vues : `vue()` avec `extract` et `ob_start`, et l'appel à `e()` à écrire soi-même pour chaque valeur affichée.
- **Question à poser en début de séance 5** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | x |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | x |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
