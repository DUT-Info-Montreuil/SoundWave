<?php

require_once __DIR__ . '/../../src/Commun/BDD.php';
require_once __DIR__ . '/../../src/Groupe/Modele/GroupeRepository.php';

$repo = new GroupeRepository();

//créer un premier groupe
/*$idGroupe1 = $repo->creerGroupe("Les Wampas Test", 1);
echo "<br>";
var_dump($idGroupe1);*/

//créer un second groupe avec exactement le même nom
/*$idGroupe2 = $repo->creerGroupe("Les Wampas Test", 1);
echo "<br>";
var_dump($idGroupe2);*/
// Doit afficher un nouvel entier 

//vérifier que le groupe est bien créé et que le créateur est 'administrateur'
$idGroupe = $repo->creerGroupe("Les Wampas Test", 1);
$groupeCree = $repo->findById($idGroupe);
echo "<br>";
var_dump($groupeCree);

?>
