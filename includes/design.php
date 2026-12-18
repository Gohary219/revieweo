<?php
/**
 * includes/design.php — Petites fonctions d'affichage du thème « rétro vinyle 70s »
 * Auteur : Enayatullah GOHARY (chef de projet)
 *
 * - pochette()     : dessine une pochette d'album colorée (en CSS, sans image) avec son vinyle
 * - mentionNote()  : renvoie la mention d'une note (cahier des charges, section 6)
 * - initiale()     : première lettre d'un pseudo, pour les pastilles "avatar"
 * - lienMenu(), actifAdmin() : liens des menus du site et de l'admin
 * - slugArtiste(), photoArtiste() : photo d'un artiste (page de détail d'une critique)
 *
 * Pourquoi des pochettes générées ? La base ne contient pas d'images d'albums.
 * On fabrique donc une pochette unique pour chaque album : sa couleur et son motif
 * sont calculés à partir du nom de l'album (crc32 = un nombre tiré du texte).
 * Le même album a donc toujours la même pochette.
 */

/**
 * Palettes 70s : chaque pochette utilise 3 couleurs d'une de ces palettes.
 */
const PALETTES_70S = [
    ['#e4572e', '#f0a202', '#5b3a29'], // orange, moutarde, brun
    ['#1f7a6d', '#f4e4c1', '#e4572e'], // sarcelle, crème, orange
    ['#a63d1f', '#f0a202', '#f4e4c1'], // rouille, moutarde, crème
    ['#e07a8b', '#5b3a29', '#f0a202'], // rose, brun, moutarde
    ['#8a8d2f', '#f4e4c1', '#a63d1f'], // olive, crème, rouille
    ['#2d4b73', '#f0a202', '#e4572e'], // bleu nuit, moutarde, orange
    ['#5b3a29', '#e4572e', '#f4e4c1'], // brun, orange, crème
    ['#f0a202', '#1f7a6d', '#5b3a29'], // moutarde, sarcelle, brun
];

/**
 * Motifs possibles (classes CSS définies dans asset/style.css).
 */
const MOTIFS_POCHETTE = ['soleil', 'rayures', 'cercles', 'arc'];

/**
 * Affiche la pochette d'un album, avec un vinyle caché derrière qui sort au survol.
 *
 * @param string $album   nom de l'album (sert à choisir couleurs et motif)
 * @param string $artiste nom de l'artiste (affiché sur la pochette)
 * @param string $taille  'md' (cartes de l'accueil) ou 'lg' (page de détail)
 */
function pochette(string $album, string $artiste, string $taille = 'md'): string
{
    $nombre  = crc32(mb_strtolower($album . '|' . $artiste));
    $palette = PALETTES_70S[$nombre % count(PALETTES_70S)];
    $motif   = MOTIFS_POCHETTE[intdiv($nombre, 7) % count(MOTIFS_POCHETTE)];

    // Les 3 couleurs sont passées au CSS sous forme de variables (--c1, --c2, --c3)
    $style = "--c1:{$palette[0]};--c2:{$palette[1]};--c3:{$palette[2]}";

    return '<div class="pochette-zone pochette-' . $taille . '" style="' . $style . '" aria-hidden="true">'
         .   '<div class="vinyle"><span class="vinyle-etiquette"></span></div>'
         .   '<div class="pochette motif-' . $motif . '">'
         .     '<span class="pochette-artiste">' . e(mb_strimwidth($artiste, 0, 28, '…')) . '</span>'
         .     '<span class="pochette-album">' . e(mb_strimwidth($album, 0, 40, '…')) . '</span>'
         .   '</div>'
         . '</div>';
}

/**
 * Mention associée à une note (cahier des charges, section 6 « Système de notation »).
 */
function mentionNote(int $note): string
{
    return [
        5 => 'Excellent',
        4 => 'Très bon',
        3 => 'Mitigé',
        2 => 'Décevant',
        1 => 'Mauvais',
    ][$note] ?? '';
}

/**
 * Première lettre (en majuscule) d'un pseudo, pour la pastille ronde "avatar".
 */
function initiale(string $pseudo): string
{
    return mb_strtoupper(mb_substr($pseudo, 0, 1)) ?: '?';
}

/**
 * Un lien du menu du site, marqué « active » si c'est la page affichée
 * (utilisé par vues/gabarit/entete.php).
 */
function lienMenu(string $fichier, string $libelle, string $icone, string $pageActuelle): string
{
    $actif = basename($fichier) === $pageActuelle ? ' active" aria-current="page' : '';
    return '<li class="nav-item"><a class="nav-link' . $actif . '" href="' . BASE_URL . '/' . $fichier . '">'
         . '<i class="bi ' . $icone . ' me-1"></i>' . $libelle . '</a></li>';
}

/**
 * Classe « active » pour le lien du menu admin de la page affichée
 * (David MOUPAYA LAFOUMOU, utilisé par vues/gabarit/entete_admin.php).
 */
function actifAdmin(string $fichier, string $pageAdmin): string
{
    return $fichier === $pageAdmin ? ' active' : '';
}
/**
 * Nom du fichier photo d'un artiste : son nom en minuscules, sans accents ni espaces.
 * Exemple : « Édith Piaf » -> « edith-piaf ». Sert à retrouver la photo sans rien ajouter
 * dans la base de données (asset/artistes/edith-piaf.jpg).
 */
function slugArtiste(string $artiste): string
{
    $texte = strtr(mb_strtolower(trim($artiste)), [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a', 'æ' => 'ae',
        'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i',
        'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o',
        'õ' => 'o', 'ø' => 'o', 'œ' => 'oe', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ý' => 'y', 'ÿ' => 'y', 'ß' => 'ss',
    ]);
    // Tout ce qui n'est pas une lettre ou un chiffre devient un tiret : « Guns N' Roses » -> « guns-n-roses »
    return trim(preg_replace('/[^a-z0-9]+/', '-', $texte), '-');
}

/**
 * Adresse de la photo d'un artiste, ou null s'il n'en a pas (nouvel artiste) :
 * la page affiche alors seulement la pochette générée.
 * Les photos sont téléchargées une fois pour toutes par outils/recuperer_photos.php.
 */
function photoArtiste(string $artiste): ?string
{
    $fichier = 'asset/artistes/' . slugArtiste($artiste) . '.jpg';
    return is_file(RACINE . '/' . $fichier) ? BASE_URL . '/' . $fichier : null;
}
