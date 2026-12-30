<?php

require_once __DIR__ . '/../Modele/CommentaireRepository.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Vue/CommentaireVue.php';
require_once __DIR__ . "/../../Commun/Autorisations.php";
require_once __DIR__ . '/../../Commun/Utilitaires.php';

class CommentaireControleur
{
    private CommentaireRepository $repo;
    private CommentaireVue $vue;

    public function __construct()
    {
        $this->repo = new CommentaireRepository();
        $this->vue = new CommentaireVue();
    }

    public function stringListeCommenaires(int $id_piste):string
    {
        return $this->vue->afficherCommentaires($this->repo->findListeByPiste($id_piste));
    }

    public function publier(){
        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Mauvaise méthode HTTP");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }

        $contenu = $_POST['contenu'] ?? null;
        $id_membre = $_POST['id_membre'] ?? null;
        $id_piste = $_POST['id_piste'] ?? null;
        if (!is_string($contenu) || $contenu === '' || !isset($id_membre) || !isset($id_piste)) {
            die("Paramètre manquant");
        }

        $commentaire = new Commentaire(0, $contenu, $id_membre, $id_piste);
        $this->repo->publier($commentaire);
        header('Location: index.php?module=piste&action=detail&id='.$id_piste);
        exit();
    }

    public function afficherValidationSuppression(){
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            die("Mauvaise méthode HTTP");
        }
        $commentaire = $this->repo->findById((int) $_GET['id_commentaire']);
        if(isset($commentaire))
            $this->vue->afficherValidationSuppression($commentaire->getId_commentaire(), $commentaire->getId_piste(), $commentaire->getContenu());
        else
            die("Commentaire non trouvé");
    }

    public function supprimerCommentaire()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Mauvaise méthode HTTP");
        }

        if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }

        $commentaire = $this->repo->findById($_POST['id_commentaire']);
        if(!isset($commentaire))
            die("Commentaire introuvable");
        $id_piste = $commentaire->getId_piste();

        if(!Autorisations::estConnectéEnAdmin())
            Utilitaires::redirigerAccueilSi(!$this->repo->estAutheur($commentaire));

        $this->repo->supprimerCommentaire($commentaire);
        header('Location: index.php?module=piste&action=detail&id='.$id_piste);
        exit();
    }

    public function signaler(): void{

        Utilitaires::redirigerAccueilSi(!Autorisations::estConnecté());

        $idCommentaire = filter_var($_GET['id_commentaire'] ?? null, FILTER_VALIDATE_INT);

        if (!$idCommentaire || $idCommentaire <= 0) {
            http_response_code(404);
            die('Commentaire introuvable');
        }

        $commentaire = $this->repo->findById($idCommentaire);

        if ($commentaire === null) {
            http_response_code(404);
            die('Commentaire introuvable');
        }

        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            die('Mauvaise méthode HTTP');
        }
        $idUtilisateur = (int) $_SESSION['id_utilisateur'];
        $erreurs = [];
        $raison = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
                http_response_code(403);
                die('Jeton CSRF invalide');
            }
            $raison = is_string($_POST['raison'] ?? null) ? trim($_POST['raison']) : '';
            if ($raison === '') {
                $erreurs[] = 'Le motif du signalement est obligatoire.';
            } elseif (mb_strlen($raison, 'UTF-8') > 500) {
                $erreurs[] = 'Le motif ne doit pas dépasser 500 caractères.';
            }

            if (empty($erreurs)) {
                $enregistre = $this->repo->signalerCommentaire($idCommentaire, $idUtilisateur, $raison
                );
                if ($enregistre) {
                    $_SESSION['message_signalement_commentaire'] = 'Votre signalement a bien été enregistré.';
                } else {
                    $_SESSION['message_signalement_commentaire'] = 'Vous avez déjà signalé ce commentaire.';
                }
                header('Location: index.php?module=piste&action=detail&id=' . $commentaire->getId_piste() . '#commentaires');
                exit();
            }
        }
        $this->vue->afficherFormulaireSignalement(
            $commentaire,
            $erreurs,
            $raison
        );
    }
}