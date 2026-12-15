<?php
// =========================================================================
// 1. INITIALISATION PHP & RÉCUPÉRATION DES DONNÉES
// =========================================================================

// Démarre ou reprend la session PHP (utile pour savoir qui est connecté)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Charge la connexion à la base de données ("revieweo") via la variable $pdo
require_once 'config/db.php';

// Récupère la liste des genres musicaux (table "categorie") pour le filtre
$genres = $pdo->query("SELECT * FROM categorie ORDER BY nom ASC")->fetchAll();

// Récupère toutes les critiques :
// - épinglées en premier (epingle DESC)
// - puis les plus récentes (date_creation DESC)
// - avec le pseudo de l'auteur, la liste des genres et le nombre total de likes
$critiques = $pdo->query("
    SELECT c.*, u.pseudo,
           GROUP_CONCAT(cat.nom SEPARATOR ', ') AS genres,
           (SELECT COUNT(*) FROM liker l WHERE l.id_critique = c.id_critique) AS nb_likes
    FROM critique c
    JOIN user u ON c.id_user = u.id_user
    LEFT JOIN appartenir a ON c.id_critique = a.id_critique
    LEFT JOIN categorie cat ON a.id_categorie = cat.id_categorie
    GROUP BY c.id_critique
    ORDER BY c.epingle DESC, c.date_creation DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Encodage UTF-8 pour afficher correctement les accents -->
    <meta charset="UTF-8">
    <!-- Adaptation automatique à la taille de l'écran (ordinateur, tablette, mobile) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revieweo - Critiques Musicales</title>

    <!-- Bootstrap 5 : fournit la grille (12 colonnes), les boutons, les cartes, etc. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icônes Bootstrap (vinyle, étoile, cœur, loupe...) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Notre feuille de style personnalisée (chargée après Bootstrap pour le compléter) -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- =====================================================================
         2. BARRE DE NAVIGATION (Menu principal en haut de la page)
         ===================================================================== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <!-- Nom du site et lien vers l'accueil -->
            <a class="navbar-brand fw-bold fs-4" href="index.php">
                <i class="bi bi-vinyl-fill text-warning me-2"></i>Revieweo
            </a>

            <!-- Bouton menu sur petit écran (téléphone) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Accueil</a>
                    </li>
                </ul>

                <!-- Liens à droite : accès Admin si rôle = 1, ou connexion / inscription -->
                <div class="d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user']) && (int)$_SESSION['user']['role'] === 1): ?>
                        <a href="admin/dashboard.php" class="btn btn-warning btn-sm fw-bold">
                            <i class="bi bi-speedometer2 me-1"></i> Espace Admin
                        </a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user'])): ?>
                        <span class="navbar-text text-light ms-1">
                            Bonjour, <strong><?= htmlspecialchars($_SESSION['user']['pseudo'] ?? 'Membre') ?></strong>
                        </span>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm">Connexion</a>
                        <a href="register.php" class="btn btn-warning btn-sm fw-bold">Inscription</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- =====================================================================
         3. BANNIÈRE D'ACCUEIL (Présentation rapide du site)
         ===================================================================== -->
    <header class="hero-banner text-center mb-5">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Partagez et découvrez les meilleures critiques musicales</h1>
            <p class="lead text-light opacity-75 mb-0">
                Albums, singles, pépites indépendantes : notez et débattez avec la communauté Revieweo.
            </p>
        </div>
    </header>

    <!-- =====================================================================
         4. CONTENU PRINCIPAL (Filtres + Liste des critiques)
         ===================================================================== -->
    <main class="container mb-5">

        <!-- A. BARRE DE FILTRES DYNAMIQUE (filtrage instantané via assets/js/app.js) -->
        <div class="row g-2 mb-4 bg-white p-3 rounded shadow-sm">
            <!-- Recherche par texte (5 colonnes sur 12 sur écran moyen/grand) -->
            <div class="col-md-5">
                <label for="filtre-recherche" class="form-label small text-muted fw-bold mb-1">Rechercher</label>
                <input type="text"
                       id="filtre-recherche"
                       class="form-control"
                       placeholder="Rechercher un titre, un album ou un artiste...">
            </div>

            <!-- Filtre par genre musical (4 colonnes sur 12) -->
            <div class="col-md-4">
                <label for="filtre-genre" class="form-label small text-muted fw-bold mb-1">Genre musical</label>
                <select id="filtre-genre" class="form-select">
                    <!-- Valeur vide = pas de filtre de genre -->
                    <option value="">Tous les genres</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= htmlspecialchars(strtolower($genre['nom'])) ?>">
                            <?= htmlspecialchars($genre['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Filtre par note minimale (3 colonnes sur 12) -->
            <div class="col-md-3">
                <label for="filtre-note" class="form-label small text-muted fw-bold mb-1">Note minimale</label>
                <select id="filtre-note" class="form-select">
                    <!-- "0" = accepter toutes les notes -->
                    <option value="0">Toutes les notes</option>
                    <option value="4">4★ et plus</option>
                    <option value="5">5★ uniquement</option>
                </select>
            </div>
        </div>

        <!-- B. GRILLE DES CRITIQUES MUSICALES -->
        <div class="row g-4" id="liste-critiques">
            <!-- On parcourt chaque critique ($c) du tableau $critiques -->
            <?php foreach ($critiques as $c): ?>

                <!-- "col-md-4" : 3 cartes par ligne sur écran moyen/grand (12 / 4 = 3)
                     Les attributs data-* transmettent les valeurs à JavaScript pour le filtrage -->
                <div class="col-md-4 critique-item"
                     data-titre="<?= htmlspecialchars($c['titre'] . ' ' . $c['album']) ?>"
                     data-artiste="<?= htmlspecialchars($c['artiste']) ?>"
                     data-genres="<?= htmlspecialchars($c['genres'] ?? '') ?>"
                     data-note="<?= (int)$c['note'] ?>">

                    <!-- Carte Bootstrap + style personnalisé (.critique-card)
                         Ajoute .critique-epinglee si la critique est épinglée -->
                    <div class="card critique-card h-100 <?= !empty($c['epingle']) ? 'critique-epinglee' : '' ?>">

                        <!-- Corps de la carte -->
                        <div class="card-body d-flex flex-column">
                            <?php if (!empty($c['epingle'])): ?>
                                <span class="badge bg-warning text-dark mb-2 align-self-start">📌 Critique épinglée</span>
                            <?php endif; ?>

                            <!-- Titre de la critique -->
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($c['titre']) ?></h5>

                            <!-- Artiste et album -->
                            <h6 class="text-muted mb-2">
                                <?= htmlspecialchars($c['artiste']) ?> — <?= htmlspecialchars($c['album']) ?>
                            </h6>

                            <!-- Genres associés (si présents) -->
                            <?php if (!empty($c['genres'])): ?>
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($c['genres']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Contenu de la critique -->
                            <p class="card-text flex-grow-1"><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>

                            <!-- Auteur et date de publication -->
                            <small class="text-muted mt-2">
                                Par <strong><?= htmlspecialchars($c['pseudo']) ?></strong>
                                le <?= htmlspecialchars(date('d/m/Y', strtotime($c['date_creation']))) ?>
                            </small>
                        </div>

                        <!-- Pied de la carte : note à gauche + bouton Like AJAX à droite -->
                        <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary"><?= (int)$c['note'] ?>/5</span>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-like"
                                    data-id="<?= (int)$c['id_critique'] ?>">
                                ❤️ <span class="like-count"><?= (int)($c['nb_likes'] ?? 0) ?></span>
                            </button>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>
        </div>

        <!-- Message affiché par JavaScript uniquement si aucun résultat ne correspond aux filtres -->
        <p id="aucun-resultat" class="text-center text-muted my-4" style="display: none;">
            Aucune critique ne correspond à ces critères.
        </p>

    </main>

    <!-- =====================================================================
         5. PIED DE PAGE (Footer)
         ===================================================================== -->
    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <div class="container">
            <small class="text-secondary">&copy; 2026 Revieweo — Projet Groupe IPSSI</small>
        </div>
    </footer>

    <!-- Scripts JS placés en fin de page pour ne pas ralentir l'affichage initial -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>