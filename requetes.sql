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

/* Sélectionner toutes les critiques qu'un utilisateur a liké */

SELECT c.*, u.pseudo AS auteur, l.id_user 
FROM user u 
INNER JOIN liker l ON l.id_user = u.id_user
INNER JOIN critique c ON c.id_critique = l.id_critique
WHERE l.id_user = ?;

/* Sélectionner tous les commentaires d'un utilisateur */

SELECT com.*, u.pseudo
FROM commentaire com
INNER JOIN user u ON u.id_user = com.id_user
WHERE com.id_user = ?;

/* Sélectionner tous les commentaires d'une critique */

SELECT com.*, u.pseudo
FROM commentaire com
INNER JOIN user u ON u.id_user = com.id_user
WHERE com.id_critique = ?;

/* Sélectionner toutes les critiques d'un album */

SELECT c.*, u.pseudo 
FROM critique c 
INNER JOIN user u ON u.id_user = c.id_user
WHERE c.album = ?;      
/* Renseigner une chaine de charactères, il n'y pas d'id pour les artistes ni les albums */



/* Sélectionner toutes les critiques liées à un artiste */

SELECT c.*, u.pseudo 
FROM critique c
INNER JOIN user u ON u.id_user = c.id_user 
WHERE c.artiste = ?;   
/* Renseigner une chaine de charactères, il n'y a pas d'id pour les artistes non plus */  


/* Sélectionner les données d'un utilisateur */

SELECT u.*
FROM user u 
WHERE u.id_user = ?;


