```
**#** Cahier des charges – REVIEWEO
```

**Projet :** REVIEWEO – Plateforme de critiques d'albums de musique
**Formation :** BTC 1ère année – IPSSI – Classe BTC1 29.1
**Groupe n° :** 5
**Membres :** [Matthias BRUEY] – [Enayatullah GOHARY] – [David MOUPAYA LAFOUMOU] – [Meloïca Francia MPEMBA IGOUWÉ] – [Ethan ROUSSEAU-FILIPPINI]

---

## 1. Contexte

Dans le cadre de l'UE de développement web, nous devons réaliser en mode piscine une application web complète (front, back, base de données) : **REVIEWEO**, une plateforme de critiques et de notations en ligne.

Notre groupe a choisi la thématique **musique** : la plateforme permet de consulter, publier et noter des critiques d'**albums de musique**.

## 2. Objectifs

- Permettre à tout visiteur de **découvrir des albums** grâce aux critiques publiées.
- Permettre à des **critiques** de rédiger et gérer leurs critiques.
- Permettre à un **administrateur** de gérer et modérer l'ensemble du contenu.
- Mettre en pratique : HTML, CSS, JavaScript, PHP, MySQL, Git/GitHub.

## 3. Public cible

- Amateurs de musique qui cherchent de nouveaux albums.
- Passionnés qui souhaitent partager leur avis (critiques).

---

## 4. Rôles des utilisateurs

| Rôle | Valeur en BDD | Description |
|------|---------------|-------------|
| Utilisateur | 1 | Consulte, lit et like les critiques |
| Critique | 2 | Rédige et gère ses propres critiques |
| Administrateur | 3 | Gère tout le site |

Chaque rôle a accès à toutes les fonctionnalités du rôle inférieur.

---

## 5. Fonctionnalités

### 5.1 Visiteur (non connecté)
- Voir la liste des critiques
- Lire une critique complète
- S'inscrire
- Se connecter

### 5.2 Utilisateur (connecté)
- Toutes les fonctionnalités du visiteur
- Filtrer les critiques par **genre musical** (filtrage dynamique en JavaScript)
- Trier les critiques par **note** ou par **date**
- Liker / retirer son like sur une critique *(bonus – AJAX)*
- Se déconnecter

### 5.3 Critique
- Toutes les fonctionnalités de l'utilisateur
- **Rédiger** une critique : titre, album, artiste, contenu, note de 1 à 5, un ou plusieurs genres
- **Modifier** ses propres critiques
- **Supprimer** ses propres critiques
- Accéder à son **tableau de bord** : liste de ses critiques, nombre de critiques, note moyenne, nombre de likes reçus

### 5.4 Administrateur
- Toutes les fonctionnalités du critique
- **Gérer toutes les critiques** : modifier, supprimer n'importe quelle critique
- **Gérer les utilisateurs** : liste, changement de rôle, suppression
- **Gérer les genres** (catégories) : ajouter, modifier, supprimer
- **Modérer** les contenus (supprimer une critique inappropriée)
- **Épingler** une critique en avant sur l'accueil *(bonus)*

---

## 6. Système de notation

| Note | Mention |
|------|---------|
| ★★★★★ (5) | Excellent |
| ★★★★ (4) | Très bon |
| ★★★ (3) | Mitigé |
| ★★ (2) | Décevant |
| ★ (1) | Mauvais |

---

## 7. Règles de gestion

- Un utilisateur doit être **connecté** pour liker.
- Seuls les rôles **critique** et **admin** peuvent publier une critique.
- Un critique ne peut modifier ou supprimer **que ses propres** critiques.
- Un utilisateur ne peut liker une critique **qu'une seule fois**.
- Une critique appartient à **un seul auteur** et peut avoir **plusieurs genres**.
- L'email et le pseudo doivent être **uniques**.
- La note est obligatoirement un entier entre **1 et 5**.
- À l'inscription, le rôle par défaut est **Utilisateur (1)** ; seul l'admin peut changer un rôle.

---

## 8. Pages du site

| Page | Accès | Description |
|------|-------|-------------|
| `index.php` | Tous | Accueil + liste des critiques, filtres, critiques épinglées |
| `critique.php?id=` | Tous | Détail d'une critique |
| `inscription.php` | Visiteur | Formulaire d'inscription |
| `connexion.php` | Visiteur | Formulaire de connexion |
| `deconnexion.php` | Connecté | Déconnexion |
| `dashboard.php` | Critique | Tableau de bord du critique |
| `critique_form.php` | Critique | Créer / modifier une critique |
| `admin/critiques.php` | Admin | Gestion de toutes les critiques |
| `admin/users.php` | Admin | Gestion des utilisateurs |
| `admin/categories.php` | Admin | Gestion des genres |

Toutes les pages partagent un **header** (menu selon le rôle) et un **footer**.

---

## 9. Base de données

### 9.1 Dictionnaire des données

**user**
| Champ | Type | Contrainte |
|-------|------|-----------|
| id | INT | PK, auto-incrément |
| pseudo | VARCHAR(50) | unique, non nul |
| email | VARCHAR(100) | unique, non nul |
| password | VARCHAR(255) | haché, non nul |
| role | INT | 1, 2 ou 3 – défaut 1 |

**critique**
| Champ | Type | Contrainte |
|-------|------|-----------|
| id | INT | PK, auto-incrément |
| titre | VARCHAR(150) | non nul |
| album | VARCHAR(150) | non nul *(ajout thématique)* |
| artiste | VARCHAR(100) | non nul *(ajout thématique)* |
| contenu | TEXT | non nul |
| note | INT | entre 1 et 5 |
| date_creation | DATE | non nul |
| epingle | BOOLEAN | défaut 0 *(bonus)* |
| id_user | INT | FK → user.id |

**categorie**
| Champ | Type | Contrainte |
|-------|------|-----------|
| id | INT | PK, auto-incrément |
| nom | VARCHAR(50) | unique (Rap, Rock, Pop, Jazz, Électro…) |

**like**
| Champ | Type | Contrainte |
|-------|------|-----------|
| id_user | INT | PK + FK → user.id |
| id_critique | INT | PK + FK → critique.id |

**critique_categorie**
| Champ | Type | Contrainte |
|-------|------|-----------|
| id_critique | INT | PK + FK → critique.id |
| id_categorie | INT | PK + FK → categorie.id |

### 9.2 Relations (MCD)
- Un **user** écrit 0 à n **critiques** ; une critique est écrite par 1 seul user. (1,n)
- Une **critique** appartient à 1 à n **catégories** ; une catégorie contient 0 à n critiques. (n,n → table `critique_categorie`)
- Un **user** like 0 à n **critiques** ; une critique est likée par 0 à n users. (n,n → table `like`)

### 9.3 MLD
- user (**id**, pseudo, email, password, role)
- critique (**id**, titre, album, artiste, contenu, note, date_creation, epingle, *#id_user*)
- categorie (**id**, nom)
- like (***#id_user***, ***#id_critique***)
- critique_categorie (***#id_critique***, ***#id_categorie***)

*Suppression en cascade : si une critique est supprimée, ses likes et ses liens de catégories le sont aussi.*

---

## 10. Technologies

| Outil | Utilisation |
|-------|------------|
| HTML / CSS | Structure et mise en page |
| Bootstrap *(bonus)* | Design responsive |
| JavaScript | Filtrage dynamique, AJAX pour les likes |
| PHP (PDO) | Back-end, sessions, CRUD complet |
| MySQL / phpMyAdmin | Base de données relationnelle |
| Git / GitHub | Versioning et travail en équipe |
| VS Code, XAMPP/WAMP | Développement en local |

---

## 11. Sécurité

- Mots de passe hachés avec `password_hash()` / vérifiés avec `password_verify()`.
- Requêtes SQL **préparées** (PDO) contre les injections SQL.
- Affichage protégé avec `htmlspecialchars()` contre les failles XSS.
- Vérification du **rôle en session** en haut de chaque page protégée.
- Vérification côté serveur que l'utilisateur est bien l'auteur avant modification/suppression.

---

## 12. Organisation du code

```
/reviewEO
├── index.php
├── critique.php
├── inscription.php / connexion.php / deconnexion.php
├── dashboard.php / critique_form.php
├── /admin          → pages administrateur
├── /includes       → db.php, header.php, footer.php, auth.php
├── /css            → style.css
├── /js             → filtre.js, like.js
├── /ajax           → like.php
├── /sql            → reviewEO.sql (structure + données de test)
└── README.md
```

---

## 13. Organisation Git

- Branche `main` : version stable uniquement.
- Une branche par fonctionnalité : `feature/connexion`, `feature/crud-critique`, `feature/admin`…
- Commits réguliers avec messages clairs.
- Fusion dans `main` après vérification par le chef de projet.

---

## 14. Répartition des rôles

| Membre | Rôle | Tâches principales |
|--------|------|-------------------|
| [Matthias BRUEY] | Chef de projet + GitHub | Dépôt, branches, fusions, suivi, README |
| [Nom] | Base de données | MCD, MLD, script SQL, données de test |
| [Nom] | Back-end | Inscription, connexion, sessions, CRUD critiques |
| [Nom] | Back-end admin | Pages admin, gestion users et catégories |
| [Nom] | Front-end + JS | HTML/CSS, Bootstrap, filtres JS, likes AJAX |

Tout le monde participe au support de présentation et à la soutenance.

---

## 15. Planning

| Étape | Contenu |
|-------|---------|
| Jour 1 | Groupes, thématique, cahier des charges, dépôt GitHub, MCD/MLD |
| Jour 2 | Création BDD + données de test, structure du projet, header/footer, connexion BDD |
| Jour 3 | Inscription, connexion, sessions, liste et détail des critiques |
| Jour 4 | CRUD critiques + tableau de bord critique |
| Jour 5 | Espace admin + protection des pages par rôle |
| Jour 6 | JavaScript (filtres), design, bonus (likes AJAX, épinglage) |
| Jour 7 | Tests, corrections, README, support de présentation |
| Soutenance | Présentation devant le référent pédagogique |

---

## 16. Livrables

1. **Application web** fonctionnelle sur GitHub (front + back) – /6
2. **README** : présentation, installation, comptes de test
3. **Script SQL** de la base de données
4. **Support de présentation** – /4
5. **Soutenance orale** – /10

---

## 17. Bonus (si le temps le permet)

- Likes en AJAX
- Épinglage de critiques par l'admin
- Bootstrap
- Section « Les mieux notées » et « Les plus likées » sur l'accueil
- Recherche par artiste ou album
- Réponses aux critiques (nécessite une table `commentaire` en plus)