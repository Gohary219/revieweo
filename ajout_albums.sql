-- =====================================================================
-- ajout_albums.sql — 60 albums supplémentaires pour Revieweo
-- Auteur : Enayatullah GOHARY (chef de projet)
--
-- 20 classiques français, 20 classiques américains, 20 albums de la nouvelle
-- génération (France et États-Unis), chacun avec une critique, une note, ses genres
-- et quelques likes. Les critiques sont attribuées aux comptes « critique » (rôle 2)
-- du script principal.
--
-- À IMPORTER APRÈS revieweo.sql (phpMyAdmin > base revieweo > Importer).
-- Le script peut être relancé sans risque : un album déjà présent (même artiste
-- et même album) n'est pas ajouté une deuxième fois.
-- =====================================================================

USE revieweo;
SET NAMES utf8mb4;

-- 1. Table temporaire avec les données (elle disparaît à la fin de la connexion)
--    genres : noms des catégories séparés par des virgules
DROP TEMPORARY TABLE IF EXISTS nouveaux_albums;
CREATE TEMPORARY TABLE nouveaux_albums (
    artiste       VARCHAR(100) NOT NULL,
    album         VARCHAR(100) NOT NULL,
    titre         VARCHAR(50)  NOT NULL,
    contenu       TEXT         NOT NULL,
    note          INT          NOT NULL,
    date_creation DATETIME     NOT NULL,
    id_user       INT UNSIGNED NOT NULL,
    genres        VARCHAR(255) NOT NULL
);

INSERT INTO nouveaux_albums (artiste, album, titre, contenu, note, date_creation, id_user, genres) VALUES
('Édith Piaf', 'Récital 1961', 'Piaf à l''Olympia, la voix en feu', 'Enregistré sur la scène de l''Olympia, ce récital capte Piaf au sommet de son intensité. « Non, je ne regrette rien » y sonne comme un manifeste. Chaque chanson est jouée comme si c''était la dernière.', 5, '2026-01-08 19:20:00', 12, 'Chanson française'),
('Jacques Brel', 'Les Marquises', 'Le dernier voyage de Brel', 'Ce dernier album a la gravité d''un adieu. « Orly » et « Les Marquises » serrent le cœur sans jamais forcer le trait. Un testament d''une pudeur bouleversante.', 5, '2026-01-15 21:05:00', 12, 'Chanson française'),
('Georges Brassens', 'La Mauvaise Réputation', 'Une guitare, une moustache, une révolution', 'Tout Brassens est déjà là : la guitare sèche, la contrebasse et des textes d''une insolence folle. « Le Gorille » et « La Mauvaise Réputation » n''ont pas pris une ride. Indispensable.', 5, '2026-01-22 18:40:00', 6, 'Chanson française'),
('Charles Aznavour', 'La Bohème', 'Montmartre en noir et blanc', 'La chanson-titre à elle seule justifie l''écoute : nostalgie, mélodie et interprétation parfaite. Le reste de l''album est plus inégal, mais la voix d''Aznavour emporte tout.', 4, '2026-01-29 20:10:00', 2, 'Chanson française'),
('Barbara', 'Barbara chante Barbara', 'La dame en noir trouve sa voix', 'Premier disque entièrement composé de ses propres chansons, et quel disque. « Nantes » est d''une intensité rare. Piano, voix, silence : Barbara n''a besoin de rien d''autre.', 5, '2026-02-05 22:15:00', 12, 'Chanson française'),
('Françoise Hardy', 'Tous les garçons et les filles', 'La mélancolie yé-yé', 'Derrière l''étiquette yé-yé se cache une vraie mélancolie. La voix douce de Françoise Hardy donne aux chansons une fragilité touchante. Court, simple, et pourtant intemporel.', 4, '2026-02-12 17:30:00', 6, 'Chanson française,Pop'),
('Serge Gainsbourg', 'L''Homme à tête de chou', 'Gainsbourg, du reggae au cauchemar', 'Album concept sombre et dérangeant, porté par la diction unique de Gainsbourg. Les arrangements mêlent rock et reggae avec une audace incroyable pour l''époque. Moins accessible que Melody Nelson, mais fascinant.', 4, '2026-02-19 23:00:00', 3, 'Chanson française,Rock'),
('Jacques Dutronc', 'Jacques Dutronc', 'Et moi, et moi, et moi… et le rock', 'Ironique, nonchalant et terriblement efficace. « Et moi, et moi, et moi » et « Les Play-Boys » posent les bases d''un rock français qui ne se prend pas au sérieux.', 4, '2026-02-26 16:45:00', 15, 'Rock,Chanson française'),
('Michel Polnareff', 'Polnareff''s', 'Polnareff, pop en technicolor', 'Polnareff ose tout : orchestrations luxuriantes, mélodies imparables et une voix qui monte dans les aigus avec une aisance folle. Un disque de pop française ambitieux, presque psychédélique.', 4, '2026-03-05 19:55:00', 14, 'Pop'),
('Véronique Sanson', 'Amoureuse', 'Un piano et un cœur battant', 'Premier album et déjà une signature : un piano nerveux, une voix vibrante, des chansons d''amour sans mièvrerie. « Amoureuse » est un classique absolu.', 5, '2026-03-12 21:20:00', 6, 'Chanson française,Pop'),
('Alain Souchon', 'Jamais content', 'Souchon, l''éternel ado mélancolique', 'Textes malicieux, mélodies de Laurent Voulzy : le duo fonctionne à merveille. « Allô maman bobo » résume tout le charme de Souchon, entre humour et fragilité.', 4, '2026-03-19 18:05:00', 12, 'Chanson française'),
('Téléphone', 'Dure limite', 'Le rock français pied au plancher', 'Guitares tranchantes et énergie brute : Téléphone prouve que le rock peut chanter en français sans complexe. « Ça (c''est vraiment toi) » est un hymne de génération.', 4, '2026-03-26 22:40:00', 15, 'Rock'),
('Renaud', 'Morgane de toi', 'Renaud, tendre voyou', 'Entre gouaille et tendresse, Renaud signe l''un de ses disques les plus touchants. La chanson-titre, écrite pour sa fille, désarme même les plus durs.', 4, '2026-04-02 17:15:00', 2, 'Chanson française'),
('Indochine', '3', 'L''aventure new wave', 'Synthés, guitares et refrains imparables : « 3e sexe » et « Canary Bay » ont fait danser toute une génération. L''album qui a fait d''Indochine un groupe culte.', 4, '2026-04-09 20:30:00', 7, 'Rock,Pop'),
('Daniel Balavoine', 'Sauver l''amour', 'Le cri du cœur de Balavoine', 'Engagé et sincère, Balavoine met sa voix puissante au service de causes qui le dépassent. « L''Aziza » reste d''une modernité saisissante.', 4, '2026-04-16 19:10:00', 14, 'Pop,Chanson française'),
('Jean-Jacques Goldman', 'Entre gris clair et gris foncé', 'Goldman au sommet de son art', 'Double album généreux où Goldman explore ses doutes avec une simplicité désarmante. « Puisque tu pars » est l''une des plus belles chansons de la variété française.', 5, '2026-04-23 21:45:00', 14, 'Pop,Chanson française'),
('Mylène Farmer', 'Ainsi soit je...', 'Mylène Farmer, mystère et synthés', 'Atmosphères sombres, textes troublants et production soignée signée Laurent Boutonnat. « Pourvu qu''elles soient douces » et « Sans contrefaçon » sont devenues des classiques.', 4, '2026-04-30 23:20:00', 7, 'Pop,Électro'),
('MC Solaar', 'Prose Combat', 'Le jazz des mots', 'Flow souple, jeux de mots en cascade et instrus jazzy : MC Solaar invente un rap français élégant et littéraire. « Nouveau Western » est un bijou.', 5, '2026-05-07 18:25:00', 11, 'Rap français'),
('IAM', 'L''École du micro d''argent', 'Le chef-d''œuvre marseillais', 'Production cinématographique, textes d''une richesse rare : IAM livre un monument du rap français. « Demain, c''est loin » est une fresque de neuf minutes qui coupe le souffle.', 5, '2026-05-14 20:50:00', 11, 'Rap français'),
('Air', 'Moon Safari', 'La French Touch en apesanteur', 'Claviers vintage, vocoder et mélodies flottantes : Moon Safari est un voyage cotonneux. « La Femme d''argent » ouvre l''album comme on décolle.', 5, '2026-05-21 22:05:00', 7, 'Électro'),
('Elvis Presley', 'Elvis Presley', 'Le big bang du rock''n''roll', 'Énergie brute, voix qui swingue et rythmes empruntés au blues et à la country : ce premier album a changé la musique populaire. Encore électrisant aujourd''hui.', 5, '2026-01-11 17:40:00', 15, 'Rock'),
('Ray Charles', 'Modern Sounds in Country and Western Music', 'Quand la soul rencontre la country', 'Ray Charles fait tomber les barrières entre les genres avec une élégance folle. « I Can''t Stop Loving You » est d''une douceur bouleversante.', 5, '2026-01-25 21:30:00', 8, 'Soul'),
('James Brown', 'Live at the Apollo', 'Le show le plus intense de l''histoire', 'Un concert enregistré à Harlem où James Brown et son groupe ne lâchent jamais la pression. L''enchaînement des morceaux est d''une précision militaire. On transpire rien qu''à l''écoute.', 5, '2026-02-08 22:55:00', 13, 'Funk,Soul'),
('Bob Dylan', 'Highway 61 Revisited', 'Dylan branche la guitare', '« Like a Rolling Stone » ouvre l''album comme un coup de tonnerre. Dylan mêle folk, blues et rock avec des textes surréalistes. Un tournant majeur.', 5, '2026-02-22 18:15:00', 10, 'Folk,Rock'),
('The Beach Boys', 'Pet Sounds', 'Une symphonie de poche', 'Brian Wilson empile les harmonies vocales et les arrangements inattendus pour créer un disque d''une tendresse infinie. « God Only Knows » est peut-être la plus belle chanson pop jamais écrite.', 5, '2026-03-08 20:00:00', 14, 'Pop'),
('Aretha Franklin', 'I Never Loved a Man the Way I Love You', 'La reine de la soul est née', 'Voix immense, groove irrésistible : Aretha prend le pouvoir. « Respect » est devenu un hymne, mais tout l''album est brûlant.', 5, '2026-03-22 19:35:00', 16, 'Soul'),
('The Velvet Underground', 'The Velvet Underground & Nico', 'La banane qui a tout changé', 'Peu vendu à sa sortie, cet album a inspiré des générations de groupes. Entre douceur (« Sunday Morning ») et chaos (« Heroin »), le Velvet invente le rock indé.', 5, '2026-04-05 23:10:00', 3, 'Rock,Indie'),
('Johnny Cash', 'At Folsom Prison', 'L''homme en noir derrière les barreaux', 'Enregistré devant des détenus, ce live respire la tension et l''humour noir. Cash chante pour ceux que tout le monde a oubliés, et ça se sent.', 5, '2026-04-19 17:50:00', 10, 'Folk'),
('Simon & Garfunkel', 'Bridge over Troubled Water', 'L''harmonie parfaite', 'Les voix de Simon et Garfunkel se mêlent comme jamais. La chanson-titre est d''une ampleur bouleversante, « The Boxer » d''une justesse rare. Le dernier album du duo, et leur sommet.', 5, '2026-05-03 21:00:00', 10, 'Folk,Pop'),
('Bruce Springsteen', 'Born to Run', 'Le rêve américain à 200 à l''heure', 'Saxophone, mur de son et rage de vivre : Springsteen raconte la fuite en avant d''une jeunesse qui étouffe. « Thunder Road » est une ouverture parfaite.', 5, '2026-05-17 22:20:00', 5, 'Rock'),
('Stevie Wonder', 'Songs in the Key of Life', 'Le génie à l''état pur', 'Double album foisonnant où Stevie Wonder passe de la funk (« Sir Duke », « I Wish ») à la ballade la plus tendre. Une générosité rare.', 5, '2026-05-31 19:45:00', 16, 'Soul,Funk'),
('Eagles', 'Hotel California', 'Bienvenue à l''Hotel California', 'Le solo de guitare final de la chanson-titre est légendaire. Derrière les harmonies californiennes, l''album dresse un portrait désabusé de l''Amérique des années 70.', 4, '2026-06-14 18:30:00', 5, 'Rock'),
('Michael Jackson', 'Thriller', 'Le roi de la pop sacré', '« Billie Jean », « Beat It », « Thriller » : chaque titre est un tube. Quincy Jones signe une production d''une précision diabolique. L''album le plus vendu de l''histoire, et ça se comprend.', 5, '2026-06-28 20:40:00', 13, 'Pop,Funk'),
('Prince', 'Purple Rain', 'Prince en pleine tempête violette', 'Guitares incendiaires, synthés et funk : Prince fusionne tout avec un culot incroyable. La chanson-titre, longue ballade épique, clôt l''album en apothéose.', 5, '2026-07-12 23:30:00', 13, 'Pop,Funk,Rock'),
('Whitney Houston', 'Whitney Houston', 'Une voix pour l''éternité', 'Dès ce premier album, la puissance vocale de Whitney impressionne. « Saving All My Love for You » et « Greatest Love of All » montrent une maîtrise hors norme.', 4, '2026-07-26 17:05:00', 16, 'Pop,R&B'),
('Guns N'' Roses', 'Appetite for Destruction', 'Le rock sale de Los Angeles', 'Riffs tranchants, voix écorchée d''Axl Rose et solos de Slash : « Welcome to the Jungle » et « Sweet Child O'' Mine » n''ont rien perdu de leur rage.', 5, '2026-08-09 22:45:00', 9, 'Rock,Metal'),
('Public Enemy', 'It Takes a Nation of Millions to Hold Us Back', 'Le rap comme arme politique', 'Samples saturés, sirènes et colère : Public Enemy transforme le hip-hop en manifeste. Un disque dense, urgent et toujours d''actualité.', 5, '2026-08-23 19:15:00', 11, 'Hip-Hop'),
('Madonna', 'Like a Prayer', 'Madonna devient adulte', 'Plus personnelle et audacieuse, Madonna aborde la foi, la famille et l''amour. La chanson-titre, avec sa chorale gospel, fait encore frissonner.', 4, '2026-09-06 21:10:00', 14, 'Pop'),
('The Notorious B.I.G.', 'Ready to Die', 'Le storytelling de Brooklyn', 'Flow nonchalant et récits d''une précision cinématographique : Biggie raconte la rue sans filtre. « Juicy » est un hymne à la réussite.', 5, '2026-09-20 23:50:00', 11, 'Hip-Hop'),
('Lauryn Hill', 'The Miseducation of Lauryn Hill', 'Un album unique, et parfait', 'Rap, soul et reggae se mêlent dans ce disque d''une sincérité totale. « Doo Wop (That Thing) » et « Ex-Factor » montrent un talent immense. Son seul album studio, et quel album.', 5, '2026-10-04 18:55:00', 16, 'R&B,Hip-Hop,Soul'),
('Orelsan', 'La fête est finie', 'Orelsan, le bilan d''une génération', 'Introspectif, drôle et lucide : Orelsan parle de l''âge adulte comme personne. « Basique » et « Tout va bien » montrent un artiste au sommet.', 5, '2026-06-03 20:15:00', 11, 'Rap français'),
('Juliette Armanet', 'Petite Amie', 'La variété chic et sensible', 'Un piano, une voix claire et des chansons d''amour élégantes. Juliette Armanet renoue avec la grande variété française sans nostalgie forcée. « L''amour en solitaire » est irrésistible.', 4, '2026-06-17 19:00:00', 6, 'Chanson française,Pop'),
('Lomepal', 'Jeannine', 'Lomepal se met à nu', 'Un album intime et ambitieux, dédié à sa grand-mère, entre rap et pop mélancolique. Les refrains restent en tête, les textes touchent juste.', 4, '2026-07-01 22:30:00', 4, 'Rap français'),
('Aya Nakamura', 'Nakamura', 'Aya, reine des charts', '« Djadja » et « Pookie » ont conquis le monde entier. Aya Nakamura invente une langue et un style bien à elle, entre pop, R&B et sonorités afro.', 4, '2026-07-15 18:20:00', 4, 'Pop,R&B'),
('SCH', 'JVLIVS', 'Un film de mafia en musique', 'Ambiance de film noir, narration soignée et production sombre : SCH signe un album concept saisissant, porté par sa voix grave et unique.', 4, '2026-07-29 23:40:00', 3, 'Rap français'),
('Ninho', 'Destin', 'Ninho, la machine à tubes', 'Mélodies efficaces et flow fluide : Ninho enchaîne les titres taillés pour durer. Un album très populaire, parfois répétitif, mais redoutablement efficace.', 3, '2026-08-12 17:35:00', 4, 'Rap français'),
('Pomme', 'Les failles', 'La douceur qui fait du bien', 'Voix délicate, guitare et arrangements fins : Pomme parle de ses fragilités avec une grâce rare. Un album à écouter au calme, le soir.', 4, '2026-08-26 21:25:00', 10, 'Folk,Chanson française'),
('Clara Luciani', 'Cœur', 'Disco, cœur brisé et paillettes', 'Clara Luciani mêle disco et chanson française avec un plaisir communicatif. « Le reste » donne envie de danser même un jour de pluie.', 4, '2026-09-09 19:50:00', 6, 'Pop,Chanson française'),
('Gazo', 'KMT', 'La drill française s''impose', 'Basses lourdes et flow percutant : Gazo installe la drill au sommet des classements. Efficace, même si l''ensemble manque parfois de variété.', 3, '2026-09-23 22:10:00', 11, 'Rap français'),
('Zaho de Sagazan', 'La Symphonie des éclairs', 'La révélation électro-chanson', 'Une voix grave, des synthés hypnotiques et des textes d''une grande intensité. Zaho de Sagazan réconcilie chanson française et musique électronique. Bluffant.', 5, '2026-10-07 20:35:00', 7, 'Chanson française,Électro'),
('Lana Del Rey', 'Born to Die', 'Glamour et mélancolie', 'Lana Del Rey impose son univers : Amérique fantasmée, cordes cinématographiques et voix langoureuse. « Video Games » reste hypnotique.', 4, '2026-10-14 23:05:00', 14, 'Pop,Indie'),
('Travis Scott', 'Astroworld', 'Un parc d''attractions sonore', 'Production démesurée, invités prestigieux et ambiance psychédélique : « Sicko Mode » enchaîne plusieurs morceaux en un. Un manège parfois étourdissant.', 4, '2026-10-21 18:45:00', 11, 'Hip-Hop'),
('Billie Eilish', 'When We All Fall Asleep, Where Do We Go?', 'Chuchotements et basses abyssales', 'Avec son frère Finneas, Billie Eilish invente une pop sombre et minimaliste. « Bad Guy » est un ovni devenu tube planétaire.', 5, '2026-10-28 21:55:00', 7, 'Pop,Électro'),
('Tyler, the Creator', 'Igor', 'Tyler, le cœur en morceaux', 'Synthés saturés, voix trafiquées et mélodies soul : Tyler raconte une rupture avec une créativité folle. Un album qui se vit d''un bout à l''autre.', 5, '2026-11-04 19:30:00', 3, 'Hip-Hop,R&B'),
('Post Malone', 'Hollywood''s Bleeding', 'Entre rap, pop et rock', 'Post Malone brouille les frontières des genres avec des refrains imparables. « Circles » et « Sunflower » sont redoutables, même si l''album est un peu long.', 3, '2026-11-11 22:00:00', 14, 'Hip-Hop,Pop'),
('Phoebe Bridgers', 'Punisher', 'La mélancolie apaisante', 'Folk feutré, humour noir et émotions à fleur de peau. Le final de « I Know the End » est une montée bouleversante.', 5, '2026-11-18 20:20:00', 10, 'Indie,Folk'),
('Olivia Rodrigo', 'Sour', 'Le chagrin d''amour version 2021', 'De la ballade (« drivers license ») au pop-punk (« good 4 u »), Olivia Rodrigo capte la rage et la tristesse de l''adolescence avec justesse.', 4, '2026-11-25 17:45:00', 15, 'Pop,Rock'),
('Doja Cat', 'Planet Her', 'Doja Cat en orbite', 'Pop colorée, R&B et rap : Doja Cat passe d''un style à l''autre avec une aisance déconcertante. « Kiss Me More » est un pur bonbon pop.', 4, '2026-12-02 21:35:00', 16, 'Pop,R&B'),
('SZA', 'SOS', 'SZA, entre rage et vulnérabilité', 'Long et varié, SOS passe du R&B à la pop-punk avec une sincérité désarmante. « Kill Bill » et « Snooze » sont des sommets.', 5, '2026-12-09 23:15:00', 16, 'R&B'),
('Chappell Roan', 'The Rise and Fall of a Midwest Princess', 'La pop qui pétille', 'Refrains géants, paillettes et humour : Chappell Roan livre un album pop débordant d''énergie. « Pink Pony Club » est un hymne joyeux et libérateur.', 4, '2026-12-14 18:10:00', 2, 'Pop');

-- 2. Les critiques (seulement les albums qui ne sont pas déjà dans la base)
INSERT INTO critique (titre, album, artiste, contenu, note, date_creation, epingle, id_user)
SELECT n.titre, n.album, n.artiste, n.contenu, n.note, n.date_creation, FALSE, n.id_user
  FROM nouveaux_albums n
 WHERE NOT EXISTS (SELECT 1 FROM critique c WHERE c.artiste = n.artiste AND c.album = n.album);

-- 3. Les genres de chaque critique (table de liaison appartenir)
--    FIND_IN_SET cherche le nom de la catégorie dans la liste "Pop,R&B"
INSERT IGNORE INTO appartenir (id_critique, id_categorie)
SELECT c.id_critique, cat.id_categorie
  FROM nouveaux_albums n
  JOIN critique  c   ON c.artiste = n.artiste AND c.album = n.album
  JOIN categorie cat ON FIND_IN_SET(cat.nom, n.genres) > 0;

-- 4. Quelques likes d'utilisateurs (rôle 1), répartis de façon variée mais toujours identique
--    (environ un utilisateur sur quatre like chaque nouvel album ; plus pour les notes 5)
INSERT IGNORE INTO liker (id_user, id_critique)
SELECT u.id_user, c.id_critique
  FROM nouveaux_albums n
  JOIN critique c ON c.artiste = n.artiste AND c.album = n.album
  JOIN user u     ON u.role = 1
 WHERE (u.id_user * 7 + c.id_critique * 13) % (CASE WHEN n.note = 5 THEN 3 ELSE 5 END) = 0;

DROP TEMPORARY TABLE nouveaux_albums;
