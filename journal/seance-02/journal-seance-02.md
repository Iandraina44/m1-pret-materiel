# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002453 |
| **Nom et prénom** | RABARISOA RANAIVO Iandraina ARivonjy |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Iandraina44/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.3.13 (extension `pdo_sqlite` activée) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Complété les trous de `schema.sql`, `inc/db.php` et `init.php` , puis création de la base avec `php init.php` : 4 équipements | Dans `init.php`, utilisé `fetch()` pour lire le résultat du `COUNT(*)` : cette méthode renvoie un tableau, pas un nombre | Remplacé par `fetchColumn()`, qui renvoie une seule valeur |
| | 2 | Dans `liste.php`, remplacé le tableau écrit à la main par une boucle `foreach` sur les équipements de la base , ajouté la pastille de couleur selon l'état et le message quand la liste est vide | Page lancée avant d'avoir rempli les trous : erreur fatale à la ligne 5. Pas compris au début à quoi servait `match` pour la pastille | Rempli `query()` et `fetchAll()` ; explication de `match` par l'IA : il traduit l'état en couleur Bootstrap (`Disponible` donne `success`) |
| | 3 | `formulaire.php` : équipements disponibles lus dans la base et présélection par l'URL, validation côté serveur avec toutes les erreurs affichées et la saisie conservée, puis enregistrement du prêt et passage à « Prêté » dans une transaction, et redirection vers la liste | Valeur de l'URL collée directement dans une requête SQL (injection possible) ; `die()` à la première erreur, qui effaçait la saisie ; mauvais nom de colonne dans l'`INSERT` | Requête supprimée et `(int)` sur la valeur de l'URL ; tableau `$erreurs` affiché dans une alerte ; colonne corrigée en `date_retour_prevue`. |
| | 4 | `detail.php` : équipement et historique des prêts lus dans la base avec des requêtes préparées, bouton « Emprunter » seulement si l'équipement est disponible (formulaire présélectionné), redirection de `formulaire.php` vers la page de l'équipement après un prêt | `detail.php?id=99` faisait planter la page (`match` sur un équipement qui n'existe pas) ; ensuite le message s'affichait mais avec le code 200 ; un prêt non rendu affichait une date vide | Test `if (!$equipement)` dans la page et `http_response_code(404)` en haut du fichier ; affichage « rendu le » ou « en cours, retour prévu le » selon `date_retour_effective`.|
| | 5 | Créé `inc/header.php` et `inc/footer.php`, utilisés par les 4 pages ; titre et lien actif réglés par les variables `$titre` et `$page` ; ajouté une page d'accueil dans `index.php` | Comment le header peut savoir quelle page est active  | Les variables sont créées avant le `require`, donc le header les voit ; `require` affiche déjà le HTML du fichier. `liste.php` modifiée par moi ; `header.php`, `footer.php`, `index.php`  |
| | 6 | Ajouté une recherche par désignation dans `liste.php` (GET) ; testé l'injection SQL et la faille XSS sur une copie locale, puis comparé avec la version corrigée | Avec une concaténation, une simple apostrophe (`l'écran`) suffit à faire planter la page (erreur 500) | Requête préparée avec `LIKE ?` pour la recherche, `e()` gardé sur le nom de l'emprunteur. |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : les deux lancements affichent la même chose (`Base créée : 4 équipements`). La première fois, le fichier `pret.sqlite` est créé. La seconde fois, les `DROP TABLE IF EXISTS` suppriment les tables et le script les recrée : on revient aux données de départ, et un prêt ajouté entre les deux serait perdu. Sans les `DROP TABLE`, le second lancement échouerait car les tables existent déjà.
>
> `PDO::ERRMODE_EXCEPTION` : si une requête SQL échoue, PDO lance une exception.
>
> Le fichier `.sqlite` n'est pas versionné car il est généré : on peut le recréer avec `php init.php` à partir de `schema.sql`. C'est aussi un fichier binaire qui change à chaque prêt, et il contient des données (noms, e-mails) qui n'ont rien à faire dans un dépôt public.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : aucune différence de résultat, `<?= ... ?>` est le raccourci de `<?php echo ... ?>`. Il est plus court et plus lisible quand on affiche une valeur au milieu du HTML.
>
> `(int)` force la valeur à être un nombre entier. On est sûr que le lien contient seulement un nombre (`detail.php?id=4`) : un texte qui n'est pas un nombre deviendrait 0. C'est pour ça qu'on n'a pas besoin de `e()` ici.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après la redirection, le navigateur est sur `liste.php` (requête GET). F5 recharge donc seulement la liste et rien n'est renvoyé.
>
> Sans redirection, la dernière requête serait le POST : le navigateur proposerait de renvoyer le formulaire. Dans notre cas le second envoi serait refusé car l'équipement est déjà « Prêté », mais sans cette vérification le prêt serait enregistré deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : avec require la page ne se charge pas si on ne trouve pas la ressource, alors qu'avec `include` il y a juste un avertissement et la page continue.
>
> 42 lignes étaient identiques dans `liste.php`, `formulaire.php` et `detail.php` (27 en haut de page, 15 en bas), sans compter les lignes vides.
>
> C'est fragile car `header.php` utilise `$titre` et `$page` sans que rien ne le dise : si une page oublie de les créer, ou les crée après le `require`, le titre ou le lien actif est faux. Une variable du même nom dans le fichier inclus peut aussi écraser celle de la page. Il faut aussi charger `db.php` avant, car le header utilise `e()`.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, elle protège seulement la base : la valeur reste une donnée et ne peut pas modifier la requête SQL. Elle n'empêche pas d'enregistrer `<script>...` comme nom, et ce texte devient dangereux quand on l'affiche dans la page.
>
> Elles ne sont pas interchangeables : la requête préparée sert quand on envoie une valeur à la base, `e()` sert quand on affiche un texte dans le HTML. Il faut les deux.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | 5 erreurs affichées ensemble : nom, e-mail, date de sortie, date de retour, équipement | Oui |
| E-mail invalide | Avec `abc` : « L'adresse e-mail n'est pas valide. », les valeurs saisies restent dans le formulaire | Oui |
| Retour antérieur à la sortie | Sortie le 20/12 et retour le 10/12 : « Le retour prévu ne peut pas être avant la sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt ajouté dans `prets`, VP-001 passe à « Prêté », redirection vers `liste.php` | Oui |
| Actualisation (F5) après enregistrement | Avec redirection : on est sur `liste.php`, F5 renvoie seulement `GET /liste.php`, un seul prêt enregistré. Sans redirection  : F5 renvoie `POST /formulaire.php`, refusé avec « Cet équipement n'est pas disponible. » | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Avec la valeur `2` (PC-014, déjà prêté) : « Cet équipement n'est pas disponible. », rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Caméra` affiche une seule ligne, CA-007.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent, alors qu'aucun ne contient ce texte.
  - Explication : l'apostrophe saisie ferme le texte SQL, donc la suite est lue comme du code. Ici c'est `LIKE '%'` qui accepte toutes les lignes ; `'1'='1%'` est faux à cause du `%` ajouté à la fin. Avec `xyz' OR 1=1 --`, c'est bien le `OR` ajouté qui affiche tout : `--` met la fin de la requête en commentaire.
- **Correction appliquée** (copiez la ligne de code) :

  ```php
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
  $requete->execute(['%' . $q . '%']);
  ```

- **Résultat après correction** : la même recherche affiche « Aucun équipement trouvé. » car le texte est cherché tel quel. `Caméra` affiche toujours CA-007 et `l'écran` ne fait plus planter la page.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une fenêtre « XSS » s'ouvre au chargement de `detail.php?id=3`.
- **Explication** : le nom est envoyé tel quel dans le HTML, donc le navigateur le prend pour une vraie balise et exécute le script. Le script est dans la base, donc il s'exécute chez tous ceux qui ouvrent la page.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. Plus de fenêtre, le nom s'affiche comme du texte : `<` est envoyé sous la forme `&lt;`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Call to undefined method PDO::___() in seance-02\liste.php:5` | Le trou `___` n'était pas rempli, PHP l'a pris pour un nom de méthode | Remplacé par `query()` et `fetchAll()` | Remplir tous les trous avant de lancer la page, et lire le fichier et la ligne donnés à la fin du message |
| Pas de message : injection SQL possible, `"SELECT * FROM equipements WHERE id = $equipement_selectionne_id"` (formulaire.php, ligne 7) | La valeur de `$_GET` était collée dans la requête sans contrôle | Requête supprimée, valeur convertie avec `(int)` | Ne jamais mettre une valeur de l'utilisateur dans une chaîne SQL, utiliser une requête préparée |
| Colonne inexistante `date_retour` dans l'`INSERT` (formulaire.php, ligne 48), vue à la relecture avant exécution | Confusion entre le `name` du champ (`date_retour`) et la colonne de la table (`date_retour_prevue`) | Remplacé par `date_retour_prevue` | Vérifier les noms de colonnes dans `schema.sql` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. 
  2. 
  3. 
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
