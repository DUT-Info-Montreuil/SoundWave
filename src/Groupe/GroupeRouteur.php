<?php

require_once __DIR__ . '/Controleur/GroupeControleur.php';

class GroupeRouteur {
    private GroupeControleur $controleur;

    public function __construct() {
        $this->controleur = new GroupeControleur();
    }

    public function router(): void {
        $action = $_GET["action"] ?? "liste";

        match ($action) {
            default => $this->controleur->creer()
        };
    }
}

?>