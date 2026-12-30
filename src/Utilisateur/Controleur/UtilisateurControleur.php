<?php

require_once __DIR__ . "/../../Commun/Autorisations.php";
require_once __DIR__ . "/../../Commun/Utilitaires.php";
require_once __DIR__ . "/../Modele/UtilisateurRepository.php";
require_once __DIR__ . "/../Vue/UtilisateurVue.php";
require_once __DIR__ . "/../Modele/Utilisateur.php";

class UtilisateurControleur {

	private UtilisateurRepository $userRepo;
	private UtilisateurVue $userView;

	public function __construct() {
		$this->userRepo=new UtilisateurRepository();
		$this->userView=new UtilisateurVue();
	}

	public function formulaireInscription(): void {
        Utilitaires::redirigerAccueilSi(Autorisations::estConnecté());
        $this->userView->formulaireInscription();
	}

	public function inscrire(): void {
        Utilitaires::redirigerAccueilSi(Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Toast::errorToastStopRedirection("error", "Mauvaise méthode HTTP", "index.php?module=utilisateur&action=formulaireInscription");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            Toast::errorToastStopRedirection("error", "Jeton CSRF invalide", "index.php?module=utilisateur&action=formulaireInscription");
        }

        $nom = $_POST['nom'] ?? null;
        $email = $_POST['email'] ?? null;
        $mot_de_passe = $_POST['mot_de_passe'] ?? null;
        if (!is_string($nom) || $nom === ''
            || !is_string($email) || $email === ''
            || !is_string($mot_de_passe) || $mot_de_passe === '') {
            Toast::errorToastStopRedirection("error", "Paramètres manquants", "index.php?module=utilisateur&action=formulaireInscription");

        }

        $utilisateurNouv = new Utilisateur(0, $nom, $email, $mot_de_passe, 'membre');
        $this->userRepo->inscrire($utilisateurNouv);
        Toast::setToast("success", "Utilisateur Inscrit");
        header('Location: index.php?module=utilisateur&action=formulaireConnexion');
        exit();
	}

	public function formulaireConnexion(): void {
        Utilitaires::redirigerAccueilSi(Autorisations::estConnecté());
        $this->userView->formulaireConnexion();
	}

	public function connecter() {
        Utilitaires::redirigerAccueilSi(Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Toast::errorToastStopRedirection("error", "Mauvaise méthode HTTP", "index.php?module=utilisateur&action=formulaireConnexion");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            Toast::errorToastStopRedirection("error", "Jeton CSRF invalide", "index.php?module=utilisateur&action=formulaireConnexion");
        }

        $email = $_POST['email'] ?? null;
        $mot_de_passe = $_POST['mot_de_passe'] ?? null;
        if (!is_string($email) || $email === '' || !is_string($mot_de_passe) || $mot_de_passe === '') {
            Toast::errorToastStopRedirection("error", "Paramètres manquants", "index.php?module=utilisateur&action=formulaireConnexion");
        }

		$user = $this->userRepo->findByEmail($email);

		if ($user !== null && password_verify($mot_de_passe, $user->getMot_de_passe())) {
			session_regenerate_id(true);
			$_SESSION['id_utilisateur'] = $user->getId_membre();
            header('Location: index.php?module=piste&action=liste');
            exit();
		} else {
            Toast::errorToastStopRedirection("error", "Erreur lors de la connexion, email ou mot de passe incorrect", "index.php?module=utilisateur&action=formulaireConnexion");
		}
	}

    public function validationDeconnexion(): void {
        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());
        $this->userView->validationDeconnexion();
    }

    public function deconnecter() {
        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Toast::errorToastStopRedirection("error", "Mauvaise méthode HTTP");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            Toast::errorToastStopRedirection("error", "Jeton CSRF invalide");
        }

        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 60,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: index.php?module=piste&action=liste');
        exit();
    }
    public function afficherGestionAdministrateurs(): void {
        Utilitaires::redirigerAccueilSi(!Autorisations::estAdministrateur());

        $membres = $this->userRepo->tousLesMembres();
        $idConnecte = (int) $_SESSION['id_utilisateur'];
        $this->userView->afficherGestionAdministrateurs($membres, $idConnecte);
    }
    public function changerRole(): void {
        Utilitaires::redirigerAccueilSi(!Autorisations::estAdministrateur());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            Toast::errorToastStopRedirection("error", "Mauvaise méthode HTTP");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            Toast::errorToastStopRedirection("error", "Jeton CSRF invalide");
        }

        $idConnecte = (int) $_SESSION['id_utilisateur'];
        $idMembre = isset($_POST['id_membre']) ? (int) $_POST['id_membre'] : 0;
        $nouveauRole = isset($_POST['role']) ? trim((string) $_POST['role']) : '';

        if ($idMembre <= 0 || !in_array($nouveauRole, ['membre', 'administrateur'], true)) {
            http_response_code(400);
            Toast::errorToastStopRedirection("error", "Requête invalide");
        }

        if ($idMembre === $idConnecte) {
            http_response_code(403);
            Toast::errorToastStopRedirection("error", "Vous ne pouvez pas modifier votre propre rôle");
        }

        if ($this->userRepo->findById($idMembre) === null) {
            http_response_code(404);
            Toast::errorToastStopRedirection("error", "Membre introuvable");
        }

        $this->userRepo->changerRole($idMembre, $nouveauRole);

        Toast::setToast("success", "Rôle changé");
        header('Location: index.php?module=utilisateur&action=gestionAdministrateurs');
        exit();
    }

    public function supprimer(): void{
        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Toast::errorToastStopRedirection("error", "Mauvaise méthode HTTP");
        } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            Toast::errorToastStopRedirection("error", "Jeton CSRF invalide");
        } else {
            $idUtilisateur = $_POST['id_membre'] ?? -1;
            if ($idUtilisateur <= 0) {
                Toast::errorToastStopRedirection("error", "Utilisateur invalide");
            } elseif (!Autorisations::estConnectéEnAdmin()) {
                Toast::errorToastStopRedirection("error", "Action non autorisée sur cet utilisateur");
            } else {
                $this->userRepo->supprimerUtilisateur($idUtilisateur);
                Toast::setToast("success", "Utilisateur Supprimé");
                header('Location: index.php?module=utilisateur&action=gestionAdministrateurs');
                exit();
            }
        }
    }
}

?>