USE revieweo;


/* Sélectionner les critiques du genre demandé  */

SELECT c.*, u.pseudo, cat.nom AS genre 
FROM critique c 
INNER JOIN appartenir a ON a.id_critique = c.id_critique 
INNER JOIN user u ON u.id_user = c.id_user 
INNER JOIN categorie cat ON cat.id_categorie = a.id_categorie 
WHERE a.id_categorie = ? ;


/* Sélectionner les critiques d'un utilisateur en particiulier */

SELECT c.*, u.pseudo  
FROM critique c 
INNER JOIN user u ON u.id_user = c.id_user
WHERE u.id_user = ?;

/* Séléctionner toutes les critiques qu'un utilisateur a liké */

SELECT c.*, u.pseudo AS auteur, l.id_user 
FROM user u 
INNER JOIN liker l ON l.id_user = u.id_user
INNER JOIN critique c ON c.id_critique = l.id_critique
WHERE l.id_user = ?;
