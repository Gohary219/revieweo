<?php
/**
 * includes/notes.php — Affichage d'une note sous forme d'étoiles
 * Auteur : Ethan ROUSSEAU-FILIPPINI
 *
 * Exemple : afficherEtoiles(4) affiche ★★★★☆ 4/5
 * Utilisé par accueil.php et critique.php. Styles : .note-etoiles dans asset/style.css.
 *
 * [Intégration] Code inchangé, seuls les commentaires ont été ajoutés.
 */

const NOTE_MAX = 5; // notation sur 5 étoiles

/**
 * Affiche une note : étoiles pleines (★) et vides (☆), suivies de la note brute (x/5).
 * Les étoiles sont limitées à 0–5, mais le nombre affiché est la valeur réelle en base,
 * ce qui permet de repérer une note hors limites.
 */
function afficherEtoiles(int $note): string
{
    $pleines = max(0, min(NOTE_MAX, $note));

    return '<span class="note-etoiles" role="img" aria-label="' . $note . ' sur ' . NOTE_MAX . '">'
         . '<span class="etoiles" aria-hidden="true">'
         . str_repeat('★', $pleines) . str_repeat('☆', NOTE_MAX - $pleines)
         . '</span>'
         . '<span class="note-valeur" aria-hidden="true">' . $note . '/' . NOTE_MAX . '</span>'
         . '</span>';
}