<?php

require_once __DIR__ . '/../Commun/Autorisations.php';
require_once __DIR__ . '/../Commun/Csrf.php';
require_once __DIR__ . '/../Modele/GroupeRepository.php';
require_once __DIR__ . '/../Vue/GroupeAjoutVue.php';

class GroupeControleur
{
    private GroupeRepository $repo;
    private GroupeAjoutVue $ajoutVue;

    public function __construct(GroupeRepository $repo, GroupeAjoutVue $ajoutVue)
    {
        $this->repo = $repo;
        $this->ajoutVue = $ajoutVue;
    }

    public function creer(): void
    {
        // Redirige vers l'accueil si l'utilisateur n'est pas connecté
        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
                http_response_code(403);
                die('Jeton CSRF invalide');
            }

            $nom = isset($_POST['nom']) ? trim((string) $_POST['nom']) : '';

            if ($nom === '') {
                $erreurs[] = 'Le nom du groupe est obligatoire.';
            } elseif (strlen($nom) < 3 || strlen($nom) > 50) {
                $erreurs[] = 'Le nom du groupe doit faire entre 3 et 50 caractères.';
            }

            if (empty($erreurs)) {
                $idMembre = (int) $_SESSION['id_utilisateur'];
                $this->repo->creerGroupe($nom, $idMembre);
                header('Location: index.php?module=piste&action=liste');
                exit();
            }
        }

        $this->ajoutVue->afficher($erreurs);
    }
}