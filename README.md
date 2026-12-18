# REVIEWEO

Plateforme de critiques et de notes d'**albums de musique**.
Les visiteurs découvrent des albums grâce aux critiques, les critiques rédigent et gèrent leurs textes, et l'administrateur modère l'ensemble du site.

Projet de groupe réalisé dans le cadre de l'UE de développement web. Le détail des besoins se trouve dans le [cahier des charges](Cahier-des-charges.md).

---

## L'équipe

| Membre | Rôle dans le projet |
|---|---|
| **Enayatullah GOHARY** | Chef de projet et GitHub : gestion du dépôt et des fusions, connexion à la base, header et footer communs, protection des pages selon le rôle, README |
| **Matthias BRUEY** | Base de données : script SQL, données de test, requêtes utiles à l'équipe, tests et signalement des bugs, bonus commentaires |
| **Ethan ROUSSEAU-FILIPPINI** | Connexion et pages publiques : inscription, connexion, déconnexion, accueil, page de détail d'une critique |
| **Meloïca MPEMBA** | Espace critique : publier, modifier et supprimer ses critiques, tableau de bord du critique |
| **David MOUPAYA LAFOUMOU** | Administration, design et JavaScript : gestion des critiques, des utilisateurs et des genres, modération, Bootstrap, filtrage dynamique, bonus likes en AJAX et épinglage |

Le support de présentation et la préparation de la soutenance sont faits par toute l'équipe.

---

## Technologies

- **HTML / CSS** avec **Bootstrap 5**
- **JavaScript** : filtrage dynamique des critiques, likes en AJAX
- **PHP 8** avec **PDO** : back-end et CRUD complet
- **MySQL** : base de données
- **Git / GitHub** : travail en équipe, une branche par membre

---

## Design : « rétro vinyle 70s »

- Palette des années 70 (orange, moutarde, rouille, brun, sarcelle), grain de papier, bandes de couleur.
- **Mode clair / sombre** (bouton lune / soleil), mémorisé dans le navigateur.
- **Pochettes d'album générées** en CSS pour chaque album (couleurs et motif calculés à partir de son nom),
  avec un **vinyle qui sort de la pochette et tourne** au survol.
- **Photo de l'artiste** façon Polaroid sur la page de chaque critique (voir « Photos des artistes » plus bas).
- **Platine animée** sur l'accueil, compteurs qui défilent, cartes qui apparaissent au défilement.
- **Étoiles cliquables** pour noter, avec la mention du cahier des charges (Excellent, Très bon, Mitigé…).
- **Explosion de cœurs** quand on like, **notifications animées**, bouton **« Surprends-moi »** (critique au hasard).
- Raccourci clavier : **« / »** place le curseur dans la recherche.
- **Recherche tolérante** : insensible aux accents et aux majuscules, mots dans n'importe quel ordre, petites fautes de frappe acceptées (« edite piaf » trouve *Édith Piaf*).
- Responsive (téléphone, tablette, ordinateur) et respect du réglage « réduire les animations ».

---

## Installation (WampServer)

1. Cloner le dépôt dans le dossier `www` de WampServer :
   ```bash
   cd C:/wamp64/www
   git clone https://github.com/Gohary219/revieweo.git
   ```
2. Démarrer WampServer, ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Importer le fichier **`revieweo.sql`** (onglet *Importer*).
   Le script crée lui-même la base `revieweo`, ses tables et les données de test.
   Importer ensuite **`ajout_albums.sql`** (60 albums classiques français, américains et de la nouvelle génération, avec leurs critiques, genres et likes). Ce fichier peut être importé plusieurs fois sans créer de doublons.
4. Si besoin, adapter les identifiants MySQL dans **`includes/config.php`** (par défaut : `root`, sans mot de passe).
5. Ouvrir le site : `http://localhost/revieweo/accueil.php`
   (le chemin dépend du dossier choisi dans `www`, le site s'adapte automatiquement).

### Photos des artistes

Les photos sont déjà dans `asset/artistes/` (une par artiste, sources dans `asset/artistes/sources.txt` :
Deezer, et Wikimédia Commons quand Deezer n'avait qu'un logo). Après l'ajout de critiques sur de
nouveaux artistes, récupérer leurs photos avec :

```bash
php outils/recuperer_photos.php
```

Un artiste sans photo affiche simplement sa pochette générée.

### Comptes de test

Tous les comptes du fichier `revieweo.sql` ont le mot de passe **`password`**.
Exemple : `marc_admin@example.com` / `password`.

---

## Rôles

| Rôle | Valeur en base | Ce qu'il peut faire |
|---|---|---|
| Utilisateur | 1 | S'inscrire, se connecter, consulter et lire les critiques, liker |
| Critique | 2 | Tout ce que fait l'utilisateur + publier, modifier, supprimer ses critiques, tableau de bord |
| Administrateur | 3 | Tout ce que fait le critique + gérer toutes les critiques, les utilisateurs et les genres, modérer, épingler |

Chaque rôle a accès aux fonctionnalités des rôles inférieurs.

---

## Organisation des fichiers (architecture MVC)

Le code suit le modèle **MVC** (Modèle – Vue – Contrôleur) : chaque partie a un seul rôle.

| Partie | Où | Rôle |
|---|---|---|
| **Modèles** | `modeles/` | Toutes les requêtes SQL, rangées par table. Rien d'autre. |
| **Vues** | `vues/` | Uniquement le HTML affiché. Aucune requête, aucun traitement. |
| **Contrôleurs** | pages à la racine, `admin/`, `api/` | Vérifient les droits, lisent les formulaires, appellent les modèles, choisissent la vue. |

Les adresses du site n'ont pas changé : on ouvre toujours `accueil.php`, `critique.php?id=5`, etc.
Chaque contrôleur garde le nom de la page d'origine et le nom de son auteur en en-tête.

```
revieweo/
├── index.php                   Redirige vers accueil.php
├── accueil.php                 Liste des critiques, filtres JS, tri, likes AJAX
├── critique.php                Détail d'une critique, likes, commentaires
├── inscription.php             Création de compte
├── connexion.php               Connexion
├── deconnexion.php             Déconnexion
├── surprise.php                « Surprends-moi » : ouvre une critique au hasard
├── critique_form.php           Publier une critique              (rôle 2+)
├── critique_modifier.php       Modifier une critique             (rôle 2+, admin : toutes)
├── critique_supprimer.php      Supprimer une critique            (rôle 2+, admin : toutes)
├── dashboard.php               Tableau de bord du critique       (rôle 2+)
├── admin/                      Contrôleurs de l'espace admin     (rôle 3)
├── api/like_critique.php       Like / unlike en AJAX (réponse JSON)
├── config/auth_admin.php       Démarrage + protection des pages admin
│
├── modeles/                    MODÈLES : les requêtes SQL
│   ├── critique.php            Critiques (liste, détail, publier, modifier, supprimer, épingler)
│   ├── utilisateur.php         Comptes (inscription, connexion, rôles)
│   ├── genre.php               Genres musicaux
│   ├── commentaire.php         Commentaires
│   └── like.php                Likes
│
├── vues/                       VUES : le HTML
│   ├── gabarit/                En-têtes et pieds de page (site et admin)
│   ├── partiels/               Morceaux réutilisés (messages, erreurs, formulaire de critique)
│   ├── admin/                  Vues de l'espace admin
│   └── *.php                   Une vue par page (accueil, critique, connexion…)
│
├── includes/
│   ├── init.php                Démarrage commun : charge tout ce qui suit
│   ├── config.php              Constantes : base de données, rôles, BASE_URL
│   ├── db.php                  Connexion PDO unique ($pdo)
│   ├── auth.php                Session + protection des pages par rôle
│   ├── controleur.php          afficherVue(), rediriger(), afficherErreur()
│   ├── design.php              Pochettes générées, mentions des notes, menus
│   ├── fonctions.php           Échappement e(), messages flash
│   └── notes.php               Affichage des notes en étoiles
│
├── asset/
│   ├── style.css               Feuille de style unique (complète Bootstrap)
│   ├── app.js                  Filtres, recherche tolérante, tri, likes AJAX, thème
│   └── artistes/               Photos des artistes + sources.txt
├── revieweo.sql                Création de la base + données de test
├── ajout_albums.sql            60 albums supplémentaires (à importer après revieweo.sql)
├── outils/recuperer_photos.php Télécharge les photos des artistes (ligne de commande)
├── requetes.sql                Requêtes SQL utiles à l'équipe
├── mcdappmusique.loo           MCD (logiciel Looping)
└── Cahier-des-charges.md
```

---

## Base de données

Le script `revieweo.sql` crée 6 tables :

| Table | Contenu |
|---|---|
| `user` | id_user, pseudo, email, password (haché), role |
| `critique` | id_critique, titre, album, artiste, contenu, note (1 à 5), date_creation, epingle, id_user |
| `categorie` | id_categorie, nom (genres musicaux) |
| `appartenir` | id_critique, id_categorie — liaison critique ↔ genre (plusieurs genres par critique) |
| `liker` | id_user, id_critique — un like par utilisateur et par critique |
| `commentaire` | id_commentaire, contenu, date_creation, id_user, id_critique — bonus |

Correspondance avec les tables demandées par le sujet : `Like` → `liker`, `Critique_Categorie` → `appartenir`
(LIKE étant un mot réservé en SQL, la table a été nommée `liker`). Les clés primaires sont nommées
`id_<table>` pour que les jointures soient plus lisibles. La table `commentaire` est un bonus.

Les suppressions sont en cascade : supprimer un utilisateur supprime ses critiques, ses likes et ses commentaires.
Les tables utilisent le moteur **InnoDB** (indiqué dans le script) : c'est lui qui applique les clés étrangères,
les suppressions en cascade et les transactions. Le moteur par défaut de WampServer (MyISAM) les ignorerait.

---

## Pour les développeurs

### Écrire une page : le contrôleur

Un contrôleur commence toujours par la même ligne, puis appelle les modèles et termine par une vue :

```php
<?php
require_once __DIR__ . '/includes/init.php';   // base, modèles, session : tout est chargé
exigerRole(ROLE_CRITIQUE);                      // facultatif : protège la page

$critiques = listerCritiquesDeAuteur($pdo, userId());   // MODÈLE : la requête SQL

afficherVue('dashboard', [                      // VUE : vues/dashboard.php
    'titrePage' => 'Mon tableau de bord',
    'critiques' => $critiques,                  // devient $critiques dans la vue
]);
```

Pour l'espace admin : `require_once __DIR__ . '/../config/auth_admin.php';` et `afficherVue('admin/genres', [...], 'admin');`.

### Outils disponibles

- **Droits** (`includes/auth.php`) : `estConnecte()`, `userId()`, `pseudoActuel()`, `roleActuel()`, `estCritique()`, `estAdmin()`, `peutGererCritique($idAuteur)`, `exigerRole($role)`.
- **Contrôleurs** (`includes/controleur.php`) : `afficherVue()`, `rediriger('page.php')`, `afficherErreur(404, 'message')`, `estEnvoiFormulaire()`.
- **Messages** (`includes/fonctions.php`) : `ajouterFlash('msg ok', 'Enregistré !')` ; le message s'affiche tout seul sur la page suivante.
- **Affichage** : `e($texte)` pour tout texte affiché, `afficherEtoiles($note)`, `pochette($album, $artiste)`, `mentionNote($note)`.

### Règles suivies dans tout le projet

- Une action qui modifie la base passe par un **formulaire POST**, jamais par un lien.
- Après un formulaire réussi, on **redirige** (Post/Redirect/Get) : actualiser la page ne renvoie pas l'action.
- Le SQL n'est écrit **que dans `modeles/`**, le HTML **que dans `vues/`**.

### Sécurité

- Requêtes **préparées** (PDO) pour éviter les injections SQL.
- Mots de passe hachés avec `password_hash()` / `password_verify()`.
- Tout affichage passe par `htmlspecialchars()` pour éviter les failles XSS.
- Identifiant de session régénéré à la connexion et à la déconnexion.

### Git

- Une branche par membre ; les fusions dans `main` sont faites par le chef de projet.
- Toujours faire `git pull` avant de commencer à travailler.
