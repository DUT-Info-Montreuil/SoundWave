<?php

session_start();

require_once __DIR__ . '/../src/Commun/Routeur.php';
$routeur = new Routeur();
$routeur->diriger($_GET);
