<?php
// On récupère toutes les critiques depuis la base de données dans un tableau $critiques
// (Si $critiques est déjà récupéré plus haut sur ta page, tu peux garder ta requête existante)
if (!isset($critiques)) {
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
}
?>

<!-- Conteneur Bootstrap qui aligne les cartes en grille -->
<div class="row g-4" id="liste-critiques">

    <!-- Boucle PHP : à chaque tour, $c contient les infos d'UNE critique -->
    <?php foreach ($critiques as $c): ?>
        <div class="col-md-4 critique-item"
             data-titre="<?= htmlspecialchars($c['titre'] . ' ' . $c['album']) ?>"
             data-artiste="<?= htmlspecialchars($c['artiste']) ?>"
             data-genres="<?= htmlspecialchars($c['genres'] ?? '') ?>"
             data-note="<?= (int)$c['note'] ?>">

            <!-- Ajoute la classe "critique-epinglee" si la critique est épinglée -->
            <div class="card critique-card h-100 <?= !empty($c['epingle']) ? 'critique-epinglee' : '' ?>">
                <div class="card-body">
                    <?php if (!empty($c['epingle'])): ?>
                        <span class="badge bg-warning text-dark mb-2">📌 Critique épinglée</span>
                    <?php endif; ?>

                    <h5 class="card-title"><?= htmlspecialchars($c['titre']) ?></h5>
                    <h6 class="text-muted">
                        <?= htmlspecialchars($c['artiste']) ?> — <?= htmlspecialchars($c['album']) ?>
                    </h6>
                    <p class="card-text"><?= htmlspecialchars($c['contenu']) ?></p>
                </div>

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
    <!-- Fin de la boucle foreach -->

</div>