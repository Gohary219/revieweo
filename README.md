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

## Organisation des fichiers

```
revieweo/
├── index.php                 Redirige vers accueil.php
├── surprise.php              « Surprends-moi » : ouvre une critique au hasard
├── accueil.php               Liste des critiques, filtres JS, tri, likes AJAX
├── critique.php              Détail d'une critique, likes, commentaires
├── inscription.php           Création de compte
├── connexion.php             Connexion
├── deconnexion.php           Déconnexion
├── critique_form.php         Publier une critique              (rôle 2+)
├── critique_modifier.php     Modifier une de ses critiques     (rôle 2+)
├── critique_supprimer.php    Supprimer une de ses critiques    (rôle 2+)
├── dashboard.php             Tableau de bord du critique       (rôle 2+)
├── admin/                    Espace administrateur             (rôle 3)
├── api/like_critique.php     Like / unlike en AJAX (réponse JSON)
├── asset/
│   ├── style.css             Feuille de style unique (complète Bootstrap)
│   └── app.js                Filtrage dynamique, tri, likes AJAX
├── config/auth_admin.php     Protection des pages admin (rôle 3)
├── includes/
│   ├── config.php            Constantes : base de données, rôles, BASE_URL
│   ├── db.php                Connexion PDO unique ($pdo)
│   ├── auth.php              Session + protection des pages par rôle
│   ├── header.php            En-tête et menu communs
│   ├── footer.php            Pied de page commun (+ zone des notifications)
│   ├── design.php            Pochettes générées, mentions des notes, initiales
│   ├── fonctions.php         Fonctions utilitaires (échappement, messages flash)
│   └── notes.php             Affichage des notes en étoiles
├── revieweo.sql              Création de la base + données de test
├── ajout_albums.sql          60 albums supplémentaires (à importer après revieweo.sql)
├── requetes.sql              Requêtes SQL utiles à l'équipe
├── mcdappmusique.loo         MCD (logiciel Looping)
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

---

## Pour les développeurs

### Connexion à la base

```php
require_once __DIR__ . '/includes/db.php';   // donne la variable $pdo
```

### Protéger une page

```php
require_once __DIR__ . '/includes/auth.php';
exigerRole(ROLE_CRITIQUE);   // ROLE_UTILISATEUR, ROLE_CRITIQUE ou ROLE_ADMIN
```

Fonctions disponibles : `estConnecte()`, `userId()`, `pseudoActuel()`, `roleActuel()`, `estCritique()`, `estAdmin()`, `exigerRole()`, `exigerConnexion()`, `connecterUtilisateur($user)`, `deconnecterUtilisateur()`.

La session suit un format commun :

```php
$_SESSION['id_user'] = 5;
$_SESSION['user']    = ['id' => 5, 'id_user' => 5, 'pseudo' => 'Ethan', 'role' => 2];
```

### Utiliser le header et le footer communs

```php
$titrePage = 'Mon tableau de bord';
require_once __DIR__ . '/includes/header.php';
// ... contenu de la page ...
require_once __DIR__ . '/includes/footer.php';
```

### Sécurité

- Requêtes **préparées** (PDO) pour éviter les injections SQL.
- Mots de passe hachés avec `password_hash()` / `password_verify()`.
- Tout affichage passe par `htmlspecialchars()` pour éviter les failles XSS.
- Identifiant de session régénéré à la connexion et à la déconnexion.

### Git

- Une branche par membre ; les fusions dans `main` sont faites par le chef de projet.
- Toujours faire `git pull` avant de commencer à travailler.
