<?php

require_once __DIR__ . '/Controleur/GroupeControleur.php';
require_once __DIR__ . '/Vue/GroupeVue.php';
require_once __DIR__ . '/Modele/GroupeRepository.php';

class GroupeRouteur
{

    private GroupeControleur $controleur;

    public function __construct(){
        $this->controleur = new GroupeControleur(new GroupeRepository(), new GroupeVue());
    }

    public function router(): void
    {
        $action = $_GET["action"] ?? "liste";

        match ($action) {
            'detail' => $this->controleur->detail(),
            'liker' => $this->controleur->liker(),
            'publier' => $this->controleur->publier(),
            default => $this->controleur->liste()
        };
    }
}

?>