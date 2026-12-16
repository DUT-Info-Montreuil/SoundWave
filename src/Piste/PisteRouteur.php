<?php

require_once __DIR__ . '/Controleur/PisteControleur.php';

class PisteRouteur{

    private PisteControleur $controleur;

    public function __construct(){
        $this->controleur = new PisteControleur();
    }

    public function router(): void{

        $action = $_GET["action"] ?? "liste";

        match ($action) {
            'detail' => $this->controleur->afficherDetail(),
            'liker' => $this->controleur->liker(),
            'publier' => $this->controleur->publier(),
            'mesPistes' => $this->controleur->afficherMesPistes(),
            'supprimer' => $this->controleur->supprimer(),
            'ecouter' => $this->controleur->ecouter(),
            'signaler' => $this->controleur->signaler(),

            default => $this->controleur->afficherListe()
        };
    }
}

?>