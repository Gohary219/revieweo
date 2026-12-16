/**
 * asset/app.js — Interactions JavaScript du site
 * Auteur : David MOUPAYA LAFOUMOU (filtres et likes AJAX)
 * [Intégration] Compléments du chef de projet : tri, thème, notifications, étoiles
 * cliquables, explosion de cœurs, apparition au défilement, compteurs animés.
 *
 * Chargé sur toutes les pages. Chaque partie vérifie d'abord que les éléments existent :
 * sur une page qui n'en a pas besoin, elle ne fait rien.
 *
 *  1. Mode clair / sombre
 *  2. Notifications (toasts)
 *  3. Filtrage dynamique des critiques (recherche, genre, note minimale)
 *  4. Tri des critiques (date ou note)
 *  5. Likes en AJAX + explosion de cœurs
 *  6. Étoiles cliquables dans les formulaires de critique
 *  7. Apparition des cartes au défilement + compteurs animés
 *
 * Les valeurs utilisées pour filtrer et trier viennent des attributs data-* de chaque
 * carte (.critique-item), écrits par vues/accueil.php : data-titre, data-artiste, data-genres,
 * data-note, data-date, data-ordre.
 */
document.addEventListener('DOMContentLoaded', () => {

    // Adresse du site (ex. "/revieweo"), donnée par vues/gabarit/entete.php (attribut data-base)
    const BASE = document.body.dataset.base || '';

    // L'utilisateur a-t-il demandé moins d'animations dans son système ?
    const MOINS_ANIMATIONS = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // =========================================================
    // 1. MODE CLAIR / SOMBRE
    // =========================================================
    // Le thème est posé sur <html data-bs-theme="..."> (Bootstrap sait l'utiliser)
    // et retenu dans le navigateur (localStorage) pour les prochaines visites.
    const boutonTheme = document.getElementById('bascule-theme');
    if (boutonTheme) {
        boutonTheme.addEventListener('click', () => {
            const actuel = document.documentElement.getAttribute('data-bs-theme');
            const nouveau = actuel === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', nouveau);
            localStorage.setItem('revieweo-theme', nouveau);
            afficherToast(nouveau === 'dark' ? 'Mode nuit activé 🌙' : 'Mode jour activé ☀️', 'ok');
        });
    }

    // =========================================================
    // 2. NOTIFICATIONS (TOASTS)
    // =========================================================
    const zoneToasts = document.getElementById('zone-toasts');

    /**
     * Affiche une petite notification en bas à droite, qui disparaît seule.
     * type : 'ok' (vert) ou 'err' (rouge)
     */
    function afficherToast(message, type = 'ok') {
        if (!zoneToasts) return;

        const toast = document.createElement('div');
        toast.className = 'toast-retro ' + type;
        toast.setAttribute('role', type === 'err' ? 'alert' : 'status');

        const icone = document.createElement('span');
        icone.className = 'toast-icone';
        icone.innerHTML = type === 'err' ? '<i class="bi bi-exclamation-lg"></i>' : '<i class="bi bi-music-note-beamed"></i>';

        const texte = document.createElement('span');
        texte.textContent = message; // textContent : jamais de HTML injecté

        const fermer = document.createElement('button');
        fermer.className = 'toast-fermer';
        fermer.type = 'button';
        fermer.setAttribute('aria-label', 'Fermer');
        fermer.innerHTML = '&times;';

        toast.append(icone, texte, fermer);
        zoneToasts.appendChild(toast);

        const retirer = () => {
            toast.classList.add('sortie');
            setTimeout(() => toast.remove(), 350);
        };
        fermer.addEventListener('click', retirer);
        setTimeout(retirer, type === 'err' ? 6000 : 4000);
    }

    // Les messages déjà écrits dans la page (messages flash d'Ethan : <p class="msg ok">,
    // et tout élément marqué data-toast) sont transformés en notifications.
    document.querySelectorAll('.msg, [data-toast]').forEach(el => {
        const type = el.classList.contains('err') || el.dataset.toast === 'err' ? 'err' : 'ok';
        afficherToast(el.textContent.trim(), type);
        el.remove();
    });

    // =========================================================
    // 3. FILTRAGE DYNAMIQUE DES CRITIQUES (David)
    // =========================================================
    const searchInput = document.getElementById('filtre-recherche');
    const genreSelect = document.getElementById('filtre-genre');
    const noteSelect  = document.getElementById('filtre-note');
    const cartes      = document.querySelectorAll('.critique-item');
    const msgVide     = document.getElementById('aucun-resultat');
    const compteur    = document.getElementById('compteur-resultats');

    // ---------------------------------------------------------
    // [Intégration] Recherche « tolérante »
    // ---------------------------------------------------------
    /**
     * Met un texte sous une forme comparable : minuscules, sans accents,
     * apostrophes et ponctuation remplacées par des espaces.
     * Exemple : "Édith Piaf – L'Olympia" -> "edith piaf l olympia"
     */
    function normaliser(texte) {
        return (texte || '')
            .toLowerCase()
            .normalize('NFD').replace(/[̀-ͯ]/g, '') // é -> e, ç -> c...
            .replace(/[^a-z0-9]+/g, ' ')                      // ponctuation -> espace
            .trim();
    }

    /**
     * Distance de Levenshtein : nombre minimal de lettres à ajouter, supprimer ou
     * remplacer pour passer d'un mot à l'autre. "edite" -> "edith" = 1.
     */
    function distance(a, b) {
        const ligne = Array.from({ length: b.length + 1 }, (_, j) => j);
        for (let i = 1; i <= a.length; i++) {
            let precedent = ligne[0];
            ligne[0] = i;
            for (let j = 1; j <= b.length; j++) {
                const temp = ligne[j];
                ligne[j] = Math.min(
                    ligne[j] + 1,                                   // suppression
                    ligne[j - 1] + 1,                               // ajout
                    precedent + (a[i - 1] === b[j - 1] ? 0 : 1)     // remplacement
                );
                precedent = temp;
            }
        }
        return ligne[b.length];
    }

    /**
     * Un mot cherché "correspond" à la carte si :
     *  - il apparaît tel quel dans le texte (même en début de mot : "gainsbour") ;
     *  - ou s'il ressemble à un mot de la carte, à une faute de frappe près
     *    (1 faute pour un mot de 4 à 6 lettres, 2 fautes à partir de 7 lettres).
     */
    function motCorrespond(mot, texteCarte, motsCarte) {
        if (texteCarte.includes(mot)) return true;
        if (mot.length < 4) return false; // trop court pour deviner une faute
        const tolerance = mot.length >= 7 ? 2 : 1;
        return motsCarte.some(m => Math.abs(m.length - mot.length) <= tolerance
                                && distance(mot, m) <= tolerance);
    }

    function filtrerCritiques() {
        // [Intégration] la recherche est découpée en mots : chaque mot doit être trouvé,
        // dans n'importe quel ordre ("piaf edith" trouve "Édith Piaf").
        const motsCherches = searchInput ? normaliser(searchInput.value).split(' ').filter(Boolean) : [];
        const genre = genreSelect ? genreSelect.value.toLowerCase() : '';
        const noteMin = noteSelect ? parseInt(noteSelect.value, 10) || 0 : 0;

        let visibles = 0;

        cartes.forEach(carte => {
            // Texte de la carte : titre de la critique + album + artiste, déjà normalisé
            const texteCarte = normaliser((carte.dataset.titre || '') + ' ' + (carte.dataset.artiste || ''));
            const motsCarte  = texteCarte.split(' ');
            // [Intégration] les genres sont découpés ("Rap, Jazz" -> ["rap", "jazz"]) pour
            // une comparaison exacte : sinon choisir "Rock" affichait aussi "Pop-Rock".
            const genres  = (carte.dataset.genres || '').toLowerCase().split(',').map(g => g.trim());
            const note    = parseInt(carte.dataset.note, 10) || 0;

            const matchTexte = motsCherches.every(mot => motCorrespond(mot, texteCarte, motsCarte));
            const matchGenre = genre === '' || genres.includes(genre);
            const matchNote  = note >= noteMin;

            if (matchTexte && matchGenre && matchNote) {
                carte.style.display = '';
                visibles++;
            } else {
                carte.style.display = 'none';
            }
        });

        // Message "Aucune critique ne correspond" si tout est masqué
        if (msgVide) {
            msgVide.style.display = visibles === 0 && cartes.length > 0 ? 'block' : 'none';
        }
        // [Intégration] compteur de résultats
        if (compteur) {
            compteur.textContent = visibles + (visibles > 1 ? ' critiques' : ' critique');
        }
    }

    if (searchInput) searchInput.addEventListener('input', filtrerCritiques);
    if (genreSelect) genreSelect.addEventListener('change', filtrerCritiques);
    if (noteSelect)  noteSelect.addEventListener('change', filtrerCritiques);

    // [Intégration] Raccourci clavier : « / » place le curseur dans la recherche
    if (searchInput) {
        document.addEventListener('keydown', e => {
            const dansUnChamp = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName);
            if (e.key === '/' && !dansUnChamp) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // =========================================================
    // 4. TRI DES CRITIQUES (par date ou par note)   [Intégration]
    // =========================================================
    // On réordonne les cartes dans leur conteneur : appendChild() sur un élément déjà
    // présent le déplace à la fin, donc en les ajoutant dans l'ordre trié on obtient la liste triée.
    const triSelect = document.getElementById('tri');
    const liste     = document.getElementById('liste-critiques');

    if (triSelect && liste) {
        triSelect.addEventListener('change', () => {
            const choix = triSelect.value;
            const tableau = Array.from(cartes);

            tableau.sort((a, b) => {
                const noteA = parseInt(a.dataset.note, 10) || 0;
                const noteB = parseInt(b.dataset.note, 10) || 0;
                const dateA = a.dataset.date || '';
                const dateB = b.dataset.date || '';

                switch (choix) {
                    case 'date-desc': return dateB.localeCompare(dateA);
                    case 'date-asc':  return dateA.localeCompare(dateB);
                    case 'note-desc': return noteB - noteA || dateB.localeCompare(dateA);
                    case 'note-asc':  return noteA - noteB || dateB.localeCompare(dateA);
                    default:          // ordre d'origine : épinglées puis récentes (calculé en PHP)
                        return (parseInt(a.dataset.ordre, 10) || 0) - (parseInt(b.dataset.ordre, 10) || 0);
                }
            });

            tableau.forEach(carte => liste.appendChild(carte));
        });
    }

    // =========================================================
    // 5. LIKES EN AJAX + EXPLOSION DE CŒURS
    // =========================================================
    /**
     * Fait jaillir quelques cœurs et notes de musique autour du bouton.
     * Chaque particule part dans une direction au hasard (variables CSS --dx, --dy).
     */
    function explosionDeCoeurs(bouton) {
        if (MOINS_ANIMATIONS) return;
        const zone = bouton.getBoundingClientRect();
        const symboles = ['❤', '♥', '♪', '♫', '✦'];
        const couleurs = ['#e4572e', '#f0a202', '#e07a8b', '#a63d1f'];

        for (let i = 0; i < 12; i++) {
            const p = document.createElement('span');
            p.className = 'particule';
            p.textContent = symboles[i % symboles.length];
            p.style.color = couleurs[i % couleurs.length];
            p.style.left = (zone.left + zone.width / 2) + 'px';
            p.style.top  = (zone.top + zone.height / 2) + 'px';

            const angle = (Math.PI * 2 * i) / 12 + Math.random() * .5;
            const distance = 40 + Math.random() * 45;
            p.style.setProperty('--dx', Math.cos(angle) * distance + 'px');
            p.style.setProperty('--dy', Math.sin(angle) * distance - 20 + 'px');
            p.style.setProperty('--rot', (Math.random() * 120 - 60) + 'deg');

            document.body.appendChild(p);
            setTimeout(() => p.remove(), 850);
        }
    }

    // Tous les boutons qui ont un data-id : sur l'accueil (boutons seuls) et sur la page
    // de détail (bouton dans un formulaire : sans JavaScript, le formulaire marche quand même).
    document.querySelectorAll('.btn-like[data-id]').forEach(bouton => {
        bouton.addEventListener('click', async (evenement) => {
            evenement.preventDefault(); // empêche l'envoi du formulaire : on passe par AJAX
            const idCritique = bouton.dataset.id;

            try {
                const response = await fetch(BASE + '/api/like_critique.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id_critique: idCritique })
                });

                const data = await response.json();

                if (data.success) {
                    // Mise à jour du compteur et de la couleur du bouton
                    const compteurLikes = bouton.querySelector('.like-count');
                    if (compteurLikes) compteurLikes.textContent = data.likes;

                    const libelle = bouton.querySelector('.like-libelle');
                    if (libelle) libelle.textContent = data.liked ? "Je n'aime plus" : "J'aime";

                    bouton.classList.toggle('liked', data.liked);

                    // Petite animation « pop » (on la relance à chaque clic)
                    bouton.classList.remove('pop');
                    void bouton.offsetWidth; // astuce : force le navigateur à redémarrer l'animation
                    bouton.classList.add('pop');

                    if (data.liked) explosionDeCoeurs(bouton);
                } else {
                    afficherToast(data.message || 'Action impossible.', 'err');
                }
            } catch (error) {
                console.error('Erreur AJAX :', error);
                afficherToast('Le serveur ne répond pas, réessaie dans un instant.', 'err');
            }
        });
    });

    // =========================================================
    // 6. ÉTOILES CLIQUABLES (formulaires de critique)
    // =========================================================
    // Le HTML contient 5 boutons radio name="note" (cachés) et leurs <label> étoiles.
    // On allume les étoiles jusqu'à celle survolée ou choisie, et on affiche la mention.
    const MENTIONS = { 1: 'Mauvais', 2: 'Décevant', 3: 'Mitigé', 4: 'Très bon', 5: 'Excellent' };

    document.querySelectorAll('.choix-etoiles').forEach(groupe => {
        const radios  = groupe.querySelectorAll('input[type="radio"]');
        const labels  = groupe.querySelectorAll('label');
        const mention = groupe.parentElement.querySelector('.mention-choisie');

        function allumer(jusqua) {
            labels.forEach((label, i) => label.classList.toggle('allumee', i < jusqua));
            if (mention) {
                mention.textContent = jusqua ? MENTIONS[jusqua] : 'Choisis une note';
            }
        }

        function noteChoisie() {
            const coche = groupe.querySelector('input[type="radio"]:checked');
            return coche ? parseInt(coche.value, 10) : 0;
        }

        labels.forEach((label, i) => {
            label.addEventListener('mouseenter', () => allumer(i + 1));
        });
        groupe.addEventListener('mouseleave', () => allumer(noteChoisie()));
        radios.forEach(radio => radio.addEventListener('change', () => allumer(noteChoisie())));

        allumer(noteChoisie()); // état de départ (formulaire de modification déjà rempli)
    });

    // =========================================================
    // 7. APPARITION AU DÉFILEMENT + COMPTEURS ANIMÉS
    // =========================================================
    // Les éléments .apparition deviennent .visible quand ils entrent dans l'écran.
    const aAnimer = document.querySelectorAll('.apparition');
    if ('IntersectionObserver' in window && !MOINS_ANIMATIONS) {
        const observateur = new IntersectionObserver(entrees => {
            entrees.forEach(entree => {
                if (entree.isIntersecting) {
                    entree.target.classList.add('visible');
                    observateur.unobserve(entree.target); // une seule fois
                }
            });
        }, { threshold: .12 });
        aAnimer.forEach((el, i) => {
            el.style.transitionDelay = Math.min(i % 6, 5) * 60 + 'ms'; // petit effet de cascade
            observateur.observe(el);
        });
    } else {
        aAnimer.forEach(el => el.classList.add('visible'));
    }

    // Les nombres marqués data-compter="42" défilent de 0 jusqu'à leur valeur.
    document.querySelectorAll('[data-compter]').forEach(el => {
        const cible = parseFloat(el.dataset.compter);
        if (isNaN(cible) || MOINS_ANIMATIONS) return;

        const decimales = (el.dataset.compter.split('.')[1] || '').length;
        const suffixe = el.dataset.suffixe || '';
        const duree = 1100;
        const debut = performance.now();

        function etape(maintenant) {
            const progression = Math.min((maintenant - debut) / duree, 1);
            const adouci = 1 - Math.pow(1 - progression, 3); // ralentit à la fin
            el.textContent = (cible * adouci).toFixed(decimales) + suffixe;
            if (progression < 1) requestAnimationFrame(etape);
        }
        requestAnimationFrame(etape);
    });
});
