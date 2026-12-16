<?php

require_once __DIR__ . '/../../src/Commun/BDD.php';
require_once __DIR__ . "/../../src/Commentaire/Modele/Commentaire.php";
require_once __DIR__ . '/../../src/Commentaire/Modele/CommentaireRepository.php';

/*$repo = new CommentaireRepository();
$comment = new Commentaire(0, "commentaire 1", 2, 3);
$id_comment_ajouter = $repo->publier($comment);
$comment_ajouter = $repo->findById($id_comment_ajouter);
echo "<br>";
var_dump($comment_ajouter);*/

//supprimer commentaire
/*$repo->supprimerCommentaire($comment_ajouter);
echo "supprimer";*/

//si commentaire n'existe pas, alors rien ne se passe car on essaie de trouver un commentaire avec une id.

//remettre un commentaire sur la même piste
/*$comment = new Commentaire(0, "commentaire 2", 2, 3);
$id_comment_ajouter = $repo->publier($comment);
$comment_ajouter = $repo->findById($id_comment_ajouter);
echo "<br>";
var_dump($comment_ajouter);*/

//sans membre
/*$comment = new Commentaire(0, "commentaire 3", 0, 3);
$id_comment_ajouter = $repo->publier($comment);
$comment_ajouter = $repo->findById($id_comment_ajouter);
echo "<br>";
var_dump($comment_ajouter);*/

//sans piste
/*$comment = new Commentaire(0, "commentaire 4", 2, 0);
$id_comment_ajouter = $repo->publier($comment);
$comment_ajouter = $repo->findById($id_comment_ajouter);
echo "<br>";
var_dump($comment_ajouter);*/

//sans contenu
/*$comment = new Commentaire(0, "", 2, 0);
$id_comment_ajouter = $repo->publier($comment);
$comment_ajouter = $repo->findById($id_comment_ajouter);
echo "<br>";
var_dump($comment_ajouter);*/