<?php

require_once __DIR__ . '/../Modele/CommentaireRepository.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Vue/CommentaireVue.php';
require_once __DIR__ . "/../../Commun/Autorisations.php";

class CommentaireControleur
{
    private CommentaireRepository $repo;
    private CommentaireVue $vue;

    public function __construct(CommentaireRepository $repo, CommentaireVue $vue)
    {
        $this->repo = $repo;
        $this->vue = $vue;
    }

    public function publier(){
        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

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


}