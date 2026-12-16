<?php 
require_once __DIR__ . '/Controleur/UtilisateurControleur.php';

class UtilisateurRouteur {

	private UtilisateurControleur $controleur;

	public function __construct() {
		$this->controleur = new UtilisateurControleur();
	}

	public function router(): void {

        $action = $_GET["action"] ?? "formulaireConnexion";

        match ($action) {
            'formulaireInscription' => $this->controleur->formulaireInscription(),
            'inscrire' => $this->controleur->inscrire(),
            'connecter' => $this->controleur->connecter(),
            'validationDeconnexion' => $this->controleur->validationDeconnexion(),
            'deconnecter' => $this->controleur->deconnecter(),
            'gestionAdministrateurs' => $this->controleur->afficherGestionAdministrateurs(),
            'changerRole' => $this->controleur->changerRole(),
            'supprimer' => $this->controleur->supprimer(),
            default => $this->controleur->formulaireConnexion()
        };
	}
}

?>