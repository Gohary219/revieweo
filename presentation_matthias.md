# Présentation Matthias

---

## Texte à dire


> Pour la base de données, nous avons commencé par concevoir le **MCD**, le modèle conceptuel. Il contient **quatre entités** : l'utilisateur, la critique, la catégorie et le commentaire. Elles sont reliées par cinq associations : un utilisateur **écrit** des critiques, il en **like**, il **commente**, et chaque critique **appartient** à un ou plusieurs genres musicaux.
>
> Nous avons ensuite traduit ce MCD en **MLD**, le modèle logique, qui donne **six tables**. Les relations un-à-plusieurs deviennent de simples **clés étrangères** : par exemple, une critique porte l'identifiant de son auteur. Les deux relations **plusieurs-à-plusieurs**, les likes et les genres, deviennent des **tables associatives**, `liker` et `appartenir`, avec une clé primaire composée qui empêche les doublons.
>
> Nous avons ajouté des **contraintes** pour garantir la cohérence des données : l'email et le pseudo sont uniques, la note est limitée de 1 à 5 grâce à un `CHECK`, et avec `ON DELETE CASCADE`, la suppression d'un compte supprime aussi ses critiques, commentaires et likes.
>


---

## Plan du discours

| Étape | Ce que l'on dit |
|---|---|
| 1 | SGBD utilisé : MySQL + PDO |
| 2 | MCD : 4 entités, 5 associations |
| 3 | MLD : 6 tables, clés étrangères, tables de liaison |
| 4 | Contraintes d'intégrité |

---

## Rappel du MCD

| Entité | Attributs |
|---|---|
| **USER** | id_user, pseudo, email, password, role |
| **CRITIQUE** | id_critique, titre, album, artiste, contenu, note, date_creation, epingle |
| **CATEGORIE** | id_categorie, nom |
| **COMMENTAIRE** | id_commentaire, contenu, date_creation |

| Association | Entités reliées | Cardinalités |
|---|---|---|
| écrire | USER – CRITIQUE | 0,N – 1,1 |
| liker | USER – CRITIQUE | 0,N – 0,N |
| appartenir | CRITIQUE – CATEGORIE | 0,N – 0,N |
| commenter | USER – COMMENTAIRE | 0,N – 1,1 |
| concerner | CRITIQUE – COMMENTAIRE | 0,N – 1,1 |

---

## Rappel du MLD

La clé primaire est en **gras**, la clé étrangère est précédée de `#`.

- **user** (**id_user**, pseudo, email, password, role)
- **critique** (**id_critique**, titre, album, artiste, contenu, note, date_creation, epingle, #id_user)
- **categorie** (**id_categorie**, nom)
- **commentaire** (**id_commentaire**, contenu, date_creation, #id_user, #id_critique)
- **appartenir** (**#id_critique**, **#id_categorie**)
- **liker** (**#id_user**, **#id_critique**)

---

## Contraintes à connaître

- `UNIQUE` sur `user.email`, `user.pseudo` et `categorie.nom`
- `CHECK (note > 0 AND note < 6)` : note de 1 à 5
- `ON DELETE CASCADE` sur toutes les clés étrangères
- `DEFAULT CURRENT_TIMESTAMP` pour les dates de création
- Rôle par défaut : `3` (utilisateur sans permission particulière)

---
