<?php 
require_once __DIR__ . '/Controleur/UtilisateurControleur.php';
require_once __DIR__ . '/Vue/UtilisateurVue.php';
require_once __DIR__ . '/Modele/UtilisateurRepository.php';

class UtilisateurRouteur {

	private UtilisateurControleur $controleur;

	public function __construct() {
		$this->controleur = new UtilisateurControleur(new UtilisateurRepository(), new UtilisateurVue());
	}

	public function router(): void {

        $action = $_GET["action"] ?? "formulaireConnexion";

        match ($action) {
            'formulaireInscription' => $this->controleur->formulaireInscription(),
            'inscrire' => $this->controleur->inscrire(),
            'connecter' => $this->controleur->connecter(),
            'validationDeconnexion' => $this->controleur->validationDeconnexion(),
            'deconnecter' => $this->controleur->deconnecter(),
            default => $this->controleur->formulaireConnexion()
        };
	}
}

?>