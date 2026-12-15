<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Revieweo</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icônes Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="bi bi-vinyl-fill text-warning me-2"></i>Revieweo <span class="badge bg-warning text-dark">Admin</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link" href="critiques.php">Critiques & Modération</a></li>
                <li class="nav-item"><a class="nav-link" href="utilisateurs.php">Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="genres.php">Genres (Catégories)</a></li>
            </ul>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Retour au site</a>
        </div>
    </div>
</nav>
<div class="container">