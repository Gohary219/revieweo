<?php
/**
 * outils/recuperer_photos.php — Télécharge la photo de chaque artiste critiqué
 * Responsable : Enayatullah GOHARY (chef de projet)
 *
 * À lancer en ligne de commande, depuis le dossier du projet :
 *   php outils/recuperer_photos.php
 *
 * Pourquoi ? La page de détail d'une critique affiche la photo de l'artiste. Plutôt que de
 * charger les images depuis internet à chaque visite, on les télécharge une fois pour toutes
 * dans asset/artistes/ : le site marche même hors ligne (par exemple le jour de la soutenance).
 *
 * Comment ?
 *  1. On lit la liste des artistes dans la base (listerArtistes()).
 *  2. Pour chaque artiste qui n'a pas encore de photo :
 *     - par défaut, on interroge l'API publique de Deezer (gratuite, sans compte) et on garde
 *       le résultat dont le nom est exactement le même (« Prince » ne doit pas donner
 *       « Prince Royce »), en prenant le plus populaire ;
 *     - pour les artistes de PHOTOS_WIKIPEDIA, Deezer n'a qu'un logo ou une pochette :
 *       on prend alors la photo de leur page Wikipédia (images libres de droits).
 *  3. L'image est enregistrée sous asset/artistes/<nom-sans-accent>.jpg (voir slugArtiste()),
 *     et sa source est notée dans asset/artistes/sources.txt (obligatoire pour les photos
 *     de Wikipédia, qui demandent de citer leur origine).
 *
 * Relancer le script après l'ajout de nouveaux artistes : les photos déjà présentes sont gardées.
 * Pour changer la photo d'un artiste : supprimer son fichier .jpg puis relancer le script.
 */

// Script réservé à la ligne de commande : il ne doit pas pouvoir être lancé depuis le navigateur.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Script à lancer en ligne de commande.');
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/design.php';
require_once __DIR__ . '/../modeles/critique.php';

/**
 * Artistes enregistrés sur Deezer sous un autre nom que dans nos critiques.
 * Sans cette liste, la recherche exacte trouverait un homonyme (ou rien du tout).
 */
const NOMS_SUR_DEEZER = [
    'Bob Marley' => 'Bob Marley & The Wailers',
];

/**
 * Artistes dont l'image Deezer n'est pas une photo (logo, pochette, image noire) :
 * on prend la photo de leur page Wikipédia en français (nom de la page dans l'adresse).
 */
const PHOTOS_WIKIPEDIA = [
    'Billie Eilish'         => 'Billie_Eilish',
    'Bon Iver'              => 'Bon_Iver',
    'Daniel Balavoine'      => 'Daniel_Balavoine',
    'Indochine'             => 'Indochine_(groupe)',
    'Kanye West'            => 'Kanye_West',
    'Lauryn Hill'           => 'Lauryn_Hill',
    'Linkin Park'           => 'Linkin_Park',
    'Pink Floyd'            => 'Pink_Floyd',
    'Radiohead'             => 'Radiohead',
    'Red Hot Chili Peppers' => 'Red_Hot_Chili_Peppers',
    'The Rolling Stones'    => 'The_Rolling_Stones',
];

/**
 * Télécharge une adresse et renvoie son contenu, ou null en cas d'échec.
 *
 * On passe par cURL avec CURLSSLOPT_NATIVE_CA : le PHP de WampServer n'a pas sa propre liste
 * de certificats de confiance, cette option lui fait utiliser celle de Windows. La connexion
 * sécurisée (HTTPS) est donc bien vérifiée, sans désactiver aucune protection.
 */
function telecharger(string $url): ?string
{
    $requete = curl_init($url);
    curl_setopt_array($requete, [
        CURLOPT_RETURNTRANSFER => true,          // renvoyer le contenu au lieu de l'afficher
        CURLOPT_FOLLOWLOCATION => true,          // suivre les redirections
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_USERAGENT      => 'Revieweo (projet scolaire)',
        CURLOPT_SSL_OPTIONS    => CURLSSLOPT_NATIVE_CA,
    ]);
    $contenu = curl_exec($requete);
    $code = curl_getinfo($requete, CURLINFO_HTTP_CODE);

    return ($contenu === false || $code !== 200) ? null : $contenu;
}

/**
 * Photo d'un artiste sur Deezer : ['image' => contenu, 'source' => adresse], ou null.
 *
 * Deezer limite le nombre de demandes (environ 50 toutes les 5 secondes) : on fait une courte
 * pause après chaque demande, et si Deezer répond « quota dépassé » (erreur 4), on attend
 * 5 secondes avant de réessayer.
 */
function photoDeezer(string $artiste): ?array
{
    $nom = NOMS_SUR_DEEZER[$artiste] ?? $artiste;

    for ($essai = 1; $essai <= 3; $essai++) {
        $reponse = json_decode((string) telecharger('https://api.deezer.com/search/artist?limit=10&q=' . urlencode($nom)), true);
        usleep(200000);
        if (($reponse['error']['code'] ?? 0) !== 4) {
            break;
        }
        sleep(5);
    }

    // Même nom une fois les accents et la ponctuation retirés, puis le plus de fans en premier
    $memeNom = array_filter($reponse['data'] ?? [], fn($r) => slugArtiste($r['name']) === slugArtiste($nom));
    usort($memeNom, fn($a, $b) => $b['nb_fan'] <=> $a['nb_fan']);

    if (!$memeNom) {
        return null;
    }
    $image = telecharger($memeNom[0]['picture_big']);
    return $image === null ? null : ['image' => $image, 'source' => 'Deezer – ' . $memeNom[0]['link']];
}

/**
 * Photo principale d'une page Wikipédia : ['image' => contenu, 'source' => adresse], ou null.
 * L'API « summary » de Wikipédia donne une miniature de 330 pixels de large : on demande
 * la version de 500 pixels (même adresse, seule la taille change), sinon on garde la miniature.
 */
function photoWikipedia(string $page): ?array
{
    $resume = json_decode((string) telecharger('https://fr.wikipedia.org/api/rest_v1/page/summary/' . rawurlencode($page)), true);
    $miniature = strtok($resume['thumbnail']['source'] ?? '', '?'); // strtok : on retire les paramètres après « ? »

    if ($miniature === '' || $miniature === false) {
        return null;
    }
    $image = telecharger(str_replace('/330px-', '/500px-', $miniature)) ?? telecharger($miniature);

    // Page Wikimédia Commons du fichier : on y trouve le photographe et la licence
    $nomFichier = rawurldecode(basename(dirname($miniature)));
    return $image === null ? null : [
        'image'  => $image,
        'source' => 'Wikimédia Commons – https://commons.wikimedia.org/wiki/File:' . str_replace(' ', '_', $nomFichier),
    ];
}

// ---------------------------------------------------------------------------
// Programme principal
// ---------------------------------------------------------------------------
$dossier = RACINE . '/asset/artistes';
if (!is_dir($dossier)) {
    mkdir($dossier, 0775, true);
}

// Sources déjà notées (une ligne « Artiste : source » par photo)
$fichierSources = $dossier . '/sources.txt';
$sources = [];
if (is_file($fichierSources)) {
    foreach (file($fichierSources, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ligne) {
        [$nom, $source] = array_pad(explode(' : ', $ligne, 2), 2, '');
        if ($source !== '') {
            $sources[$nom] = $source;
        }
    }
}

$telechargees = 0;
$introuvables = [];

foreach (listerArtistes($pdo) as $artiste) {
    $fichier = $dossier . '/' . slugArtiste($artiste) . '.jpg';
    if (is_file($fichier)) {
        continue; // photo déjà là
    }

    $photo = isset(PHOTOS_WIKIPEDIA[$artiste]) ? photoWikipedia(PHOTOS_WIKIPEDIA[$artiste]) : photoDeezer($artiste);

    if ($photo === null) {
        $introuvables[] = $artiste;
        continue;
    }

    file_put_contents($fichier, $photo['image']);
    $sources[$artiste] = $photo['source'];
    $telechargees++;
    echo "OK  $artiste\n";
}

// Le fichier des sources est réécrit en entier, trié par nom d'artiste
ksort($sources, SORT_NATURAL | SORT_FLAG_CASE);
$lignes = ["Sources des photos d'artistes (fichier rempli par outils/recuperer_photos.php)", ''];
foreach ($sources as $nom => $source) {
    $lignes[] = "$nom : $source";
}
file_put_contents($fichierSources, implode("\n", $lignes) . "\n");

echo "\n$telechargees photo(s) téléchargée(s).\n";
if ($introuvables) {
    echo 'Sans photo (la pochette seule s\'affichera) : ' . implode(', ', $introuvables) . "\n";
}
