<?php

require_once __DIR__ . '/Controleur/CommentaireControleur.php';
require_once __DIR__ . '/Vue/CommentaireVue.php';
require_once __DIR__ . '/Modele/CommentaireRepository.php';
require_once __DIR__ . '/../Commun/Autorisations.php';

class CommentaireRouteur
{

    private CommentaireControleur $controleur;

    public function __construct()
    {
        $this->controleur = new CommentaireControleur(new CommentaireRepository(), new CommentaireVue());
    }

    public function router(): void
    {
        $action = $_GET["action"] ?? null;

        match ($action) {
            //'formulaireCommentaire' => $this->controleur->formulaireCommentaire(),
            'publier' => $this->controleur->publier(),
            default => Autorisations::redirigerAccueilSi(true)
        };
    }
}

