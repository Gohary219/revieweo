# Présentation Ethan ROUSSEAU-FILIPPINI

## Page créée :

1. Inscription;
2. Connexion;
3. Déconnexion;
4. Accueil;
5. Critique.

### Introduction (court) :

Bonjour, nous allons vous présenter notre projet de fin d'UE, le site REVIEWEO, site pour noter ses albums préférés, et réagir aux critiques des autres. La partie que j'ai traité concerne les premiers pas de l'utilisateur : de l'inscription jusqu'à la page de détail d'une critique, en passant bien entendu par la connexion, la page d'accueil, ainsi que la déconnexion.

### Inscription (long) :

Commençons donc là où tout le monde commence : l'inscription. Le nouvel utilisateur choisi donc son pseudo, son adresse mail, puis renseigne son mot de passe, et fini par le rentrer une seconde fois, afin d'éviter les fautes. 
Bien évidemment, toute la validation est fait du côté du serveur, en PHP. On vérifie donc la longueur du pseudo (entre 2 et 50 caractères), la validité de l'email, la taille du mot de passe et evidemment la correspondance des deux saisies. On contrôle aussi que le pseudo est l'email soit bien unique, et pas déjà enregistrés dans la base.
Le mot de passe n'est jamais enregistré tel quel. On le transforme en hash grâce à `password_hash`, afin que les mots de passe ne soient jamais visible en clair. Enfin, une fois l'inscription réussie, l'utilisateur est redirigé sur la page de connexion, avec un message de confirmation.

### Connexion (intermédiaire) :

Sur la page de connexion, l'utilisateur doit remplir son email et son mot de passe, afin de le retrouver dans la base de donnée grâce à `password_verify`.
Si la connexion échoue : message d'erreur "identifiant ou mot de passe incorrect". On ne dit rien sur lequel des deux, afin de ne pas aider quelqu'un qui cherche à deviner des comptes. Une fois la connexion réussie, on régénère ensuite la session, puis on l'enregistre, et on redirige vers l'accueil. Si une personne déjà connectée revient sur cette page, elle est automatiquement renvoyée à l'accueil.

### Déconnexion (court) :

La déconnexion est très courte : on vide la session, on régénère la session, puis on renvoie sur la page de connexion, avec un message de succes.

### Accueil (intermédiaire) :

C'est la vitrine du site : il affiche la liste de toutes les critiques. Les critiques épinglées apparaissent en premier, puis les plus récentes. Pour chacune, on voit le titre, l'artiste et l'album, un extrait du texte, l'auteur, la date, le nombre de « j'aime » et de commentaires, ainsi que les catégories.
La note est affichée sous forme d'étoiles sur cinq, accompagnée du chiffre, par exemple 4 sur 5. En haut de la page, des boutons permettent de filtrer par catégorie.
Côté technique, tout est récupéré avec une seule requête SQL, qui calcule directement le nombre de « j'aime » et de commentaires. C'est plus efficace que de lancer une requête par critique.

### Critique (intermédiaire) :

En cliquant sur un titre, on arrive sur la page de la critique. On y lit le texte en entier, avec sa note, son auteur et ses catégories, puis les commentaires classés du plus ancien au plus récent.
Un membre connecté peut ici faire deux choses : aimer la critique, ou la retirer de ses « j'aime », et publier un commentaire.
Ces deux actions sont protégées. Et après chaque action, la page redirige vers elle-même avec un message. Ainsi, quand on actualise le navigateur, le « j'aime » ou le commentaire n'est pas renvoyé une seconde fois.

### Conclusion (court) :

Pour conclure ma partie, le site permet déjà de se connecter, de visionner des critiques, et d'intéragire avec celles-ci. Les requêtes SQL sont préparées, ce qui protège des injections SQL, et tout ce qui est affiché est échappé, car passé dans `htmlspecialchars`.