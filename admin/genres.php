<?php
/**
 * admin/genres.php — CONTRÔLEUR : gestion des genres musicaux (ajouter, renommer, supprimer)
 * Auteur : David MOUPAYA LAFOUMOU
 * Vue : vues/admin/genres.php — Modèle : modeles/genre.php
 *
 * Actions (formulaires POST avec un champ « action ») : ajouter, renommer, supprimer.
 * Deux genres ne peuvent pas avoir le même nom : la base le refuse (colonne UNIQUE),
 * on attrape alors l'erreur pour afficher un message clair.
 *
 * [Intégration] La suppression passait par un lien (GET) ; elle passe maintenant par un
 * formulaire POST, comme toutes les actions qui modifient la base.
 */

require_once __DIR__ . '/../config/auth_admin.php';

if (estEnvoiFormulaire()) {
    $id  = (int) ($_POST['id_categorie'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $action = $_POST['action'] ?? '';

    if ($action === 'supprimer') {
        supprimerGenre($pdo, $id);
        ajouterFlash('msg ok', 'Le genre a été supprimé.');
    } elseif ($nom === '' || mb_strlen($nom) > GENRE_MAX) {
        ajouterFlash('msg err', 'Le nom du genre doit contenir entre 1 et ' . GENRE_MAX . ' caractères.');
    } else {
        try {
            if ($action === 'ajouter') {
                ajouterGenre($pdo, $nom);
                ajouterFlash('msg ok', "Le genre « $nom » a bien été ajouté.");
            } elseif ($action === 'renommer') {
                renommerGenre($pdo, $id, $nom);
                ajouterFlash('msg ok', 'Le genre a bien été modifié.');
            }
        } catch (PDOException $e) {
            ajouterFlash('msg err', "Un genre porte déjà le nom « $nom ».");
        }
    }

    rediriger('admin/genres.php');
}

afficherVue('admin/genres', [
    'titrePage' => 'Genres',
    'genres'    => listerGenresAvecNombre($pdo),
], 'admin');
