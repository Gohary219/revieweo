# MLD Revieweo

**Notation** : clé primaire en **gras**, clé étrangère précédée de `#`.

- **user** (**id_user**, email, password, role, pseudo)
- **critique** (**id_critique**, titre, album, artiste, contenu, note, date_creation, epingle)
- **commentaire** (**id_commentaire**, contenu, date_creation)
- **categorie** (**id_categorie**, nom)
- **liker** (**#id_user**, **#id_critique**)
- **appartenir** (**#id_critique**, **#id_categorie**)