<?php

require_once __DIR__ . '/Controleur/GroupeControleur.php';
require_once __DIR__ . '/Vue/GroupeVue.php';
require_once __DIR__ . '/Modele/GroupeRepository.php';

class GroupeRouteur {
    private GroupeControleur $controleur;

    public function __construct() {
        $this->controleur = new GroupeControleur(new GroupeRepository(), new GroupeVue());
    }

    public function router(): void {
        $action = $_GET["action"] ?? "liste";

        match ($action) {
            default => $this->controleur->creer()
        };
    }
}

?>