<?php

require_once __DIR__ . '/../../Commun/Autorisations.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Modele/GroupeRepository.php';
require_once __DIR__ . '/../Vue/GroupeVue.php';

class GroupeControleur {
    private GroupeRepository $repo;
    private GroupeVue $ajoutVue;

    public function __construct() {
        $this->repo = new GroupeRepository();
        $this->ajoutVue = new GroupeVue();
    }

    public function creer(): void {
        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());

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

            $nomVignette = null;

            if (isset($_FILES['vignette']) && $_FILES['vignette']['error'] === 0) {
                $nomVignette = basename($_FILES['vignette']['name']);
                $nomMinuscule = strtolower($nomVignette);

                if (
                    !str_ends_with($nomMinuscule, '.jpg')
                    && !str_ends_with($nomMinuscule, '.jpeg')
                    && !str_ends_with($nomMinuscule, '.png')
                    && !str_ends_with($nomMinuscule, '.webp')
                ) {
                    $erreurs[] = 'Seuls les fichiers JPG, PNG et WEBP sont autorisés.';
                    $nomVignette = null;
                } else {
                    $dossierVignettes = __DIR__ . '/../../../data/vignettes/groupes/';
                    $destination = $dossierVignettes . $nomVignette;

                    if (!move_uploaded_file($_FILES['vignette']['tmp_name'], $destination)) {
                        $erreurs[] = 'Impossible d\'enregistrer la vignette.';
                        $nomVignette = null;
                    }
                }
            }

            if (empty($erreurs)) {
                $idMembre = (int) $_SESSION['id_utilisateur'];
                $this->repo->creerGroupe($nom, $idMembre, $nomVignette);
                header('Location: index.php?module=piste&action=liste');
                exit();
            }
        }

        $this->ajoutVue->afficherFormulaireCreation($erreurs);
    }
}