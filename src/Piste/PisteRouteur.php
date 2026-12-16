<?php

require_once __DIR__ . '/Controleur/PisteControleur.php';
require_once __DIR__ . '/Vue/PisteVue.php';
require_once __DIR__ . '/Modele/PisteRepository.php';

class PisteRouteur{

    private PisteControleur $controleur;

    public function __construct(){
        $this->controleur = new PisteControleur(new PisteRepository(), new PisteVue());
    }

    public function router(): void{

        $action = $_GET["action"] ?? "liste";

        match ($action) {
            'detail' => $this->controleur->afficherDetail(),
            'liker' => $this->controleur->liker(),
            'publier' => $this->controleur->publier(),
            'mesPistes' => $this->controleur->afficherMesPistes(),
            'supprimer' => $this->controleur->supprimer(),
            default => $this->controleur->afficherListe()
        };
    }
}

?>