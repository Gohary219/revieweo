document.addEventListener('DOMContentLoaded', () => {
    // =========================================================
    // 1. FILTRAGE DYNAMIQUE DES CRITIQUES (Point 6)
    // =========================================================
    const searchInput = document.getElementById('filtre-recherche');
    const genreSelect = document.getElementById('filtre-genre');
    const noteSelect  = document.getElementById('filtre-note');
    const cartes      = document.querySelectorAll('.critique-item');
    const msgVide     = document.getElementById('aucun-resultat');

    function filtrerCritiques() {
        const texte = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const genre = genreSelect ? genreSelect.value.toLowerCase() : '';
        const noteMin = noteSelect ? parseInt(noteSelect.value, 10) || 0 : 0;

        let visibles = 0;

        cartes.forEach(carte => {
            const titre   = (carte.dataset.titre || '').toLowerCase();
            const artiste = (carte.dataset.artiste || '').toLowerCase();
            const genres  = (carte.dataset.genres || '').toLowerCase();
            const note    = parseInt(carte.dataset.note, 10) || 0;

            const matchTexte = titre.includes(texte) || artiste.includes(texte);
            const matchGenre = genre === '' || genres.includes(genre);
            const matchNote  = note >= noteMin;

            if (matchTexte && matchGenre && matchNote) {
                carte.style.display = '';
                visibles++;
            } else {
                carte.style.display = 'none';
            }
        });

        if (msgVide) {
            msgVide.style.display = visibles === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) searchInput.addEventListener('input', filtrerCritiques);
    if (genreSelect) genreSelect.addEventListener('change', filtrerCritiques);
    if (noteSelect)  noteSelect.addEventListener('change', filtrerCritiques);

    // =========================================================
    // 2. LIKES EN AJAX (Bonus Point 7)
    // =========================================================
    document.querySelectorAll('.btn-like').forEach(bouton => {
        bouton.addEventListener('click', async () => {
            const idCritique = bouton.dataset.id;

            try {
                const response = await fetch('api/like_critique.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id_critique: idCritique })
                });

                const data = await response.json();

                if (data.success) {
                    const compteur = bouton.querySelector('.like-count');
                    if (compteur) compteur.textContent = data.likes;

                    bouton.classList.toggle('liked', data.liked);
                    bouton.classList.toggle('btn-outline-danger', !data.liked);
                } else {
                    alert(data.message || 'Action impossible.');
                }
            } catch (error) {
                console.error('Erreur AJAX :', error);
            }
        });
    });
});