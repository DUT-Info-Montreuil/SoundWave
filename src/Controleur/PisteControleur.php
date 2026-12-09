<?php

require_once __DIR__ . '/../Modele/PisteRepository.php'; 
require_once __DIR__ . '/../Vue/PisteListeVue.php';
require_once __DIR__ . '/../Vue/PisteAjoutVue.php';
require_once __DIR__ . '/../Commun/Csrf.php'; 
require_once __DIR__ . '/../Vue/PisteDetailVue.php';

class PisteControleur
{
    private PisteRepository $repo;
    private PisteListeVue $vue; 
    private PisteDetailVue $detailVue;

    public function __construct(PisteRepository $repo, PisteListeVue $vue, ?PisteDetailVue $detailVue)
    {
        $this->repo = $repo; 
        $this->vue = $vue;
        $this->detailVue = $detailVue ?? new PisteDetailVue();
    }

    public function liste(): void
    {
        $genre = isset($_GET['genre']) ? trim((string) $_GET['genre']) : '';
        $tag = isset($_GET['tag']) ? trim((string) $_GET['tag']) : '';

        $genres = $this->repo->tousLesGenres();
        $tags = $this->repo->tousLesTags();

        if ($genre !== '' and $tag !== '') {
            $pistes = $this->repo->pistesParGenreEtTag($genre, $tag);
        } elseif ($genre !== '') {
            $pistes = $this->repo->pistesParGenre($genre);
        }elseif ($tag !== '') {
            $pistes = $this->repo->pistesParTag($tag);
        }else{
            $pistes = $this->repo->dernieresPistes();
        }

        $this->vue->afficher($pistes, $genres, $genre, $tags, $tag);
    }

    public function detail(): void
    {
       $id = isset($_GET['id']) ? (int) $_GET['id']: 0;
       if($id <= 0){
           http_response_code(404);
           echo'Piste introuvable';
           return;
       }

       $piste = $this->repo->findById($id);
       if($piste === null){
           http_response_code(404);
           echo 'Piste introuvable';
           return;
       }

       if(!isset($_GET['like'])) {
           $piste = $this->repo->findById($id) ?? $piste;
       }

       $auteurs = $this->repo->auteursDe($piste);
       $nbLikes = $this->repo->nombreLikes($id);
       $idUtilisateur = isset($_SESSION['id_utilisateur']) ? (int) $_SESSION['id_utilisateur'] : null;
       $estLikee = $idUtilisateur !== null ? $this->repo->estLikeePar($id, $idUtilisateur) : false;
       $this -> detailVue->afficher(
           $piste,
           $auteurs,
           $nbLikes,
           $estLikee,
           $idUtilisateur
       );
    }

    public function liker(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            die('Methode HTTP non autorisé');
        }

        if(!csrf::verifierValeur($_POST['csrf'] ?? null)){
            http_response_code(403);
            die('Jeton CSRF invalide');
        }

        if(!isset($_SESSION['id_utilisateur'])){
            header('Location: index.php?module=utilisateur&action=formulaireConnexion');
            exit();
        }

        $idPiste = isset($_POST['id_piste']) ? (int) $_POST['id_piste']: 0;
        if($idPiste <= 0){
            http_response_code(400);
            die('Piste invalide');
        }

        $this ->repo->basculerLike($idPiste, (int) $_SESSION['id_utilisateur']);
        header('Location: index.php?module=piste&action=detail&id=' . $idPiste . '&like=1');
        exit();
    }

    public function publier(): void
    {
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php?module=utilisateur&action=formulaireConnexion');
            exit();
        }

        $idUtilisateur = (int) $_SESSION['id_utilisateur'];
        $groupesMembre = $this->repo->groupesDuMembre($idUtilisateur);
        $idsGroupesAutorises = array_map('intval', array_column($groupesMembre, 'id_groupe'));

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = isset($_POST['titre']) ? trim((string) $_POST['titre']) : '';
            $description = isset($_POST['description']) ? trim((string) $_POST['description']) : '';
            $genresChoisis = isset($_POST['genres']) && is_array($_POST['genres']) ? $_POST['genres'] : [];
            $tagsChoisis = isset($_POST['tags']) && is_array($_POST['tags']) ? $_POST['tags'] : [];
            $idGroupe = isset($_POST['id_groupe']) ? (int) $_POST['id_groupe'] : 0;

            if ($titre === '') {
                $erreurs[] = 'Le titre est obligatoire.';
            }
            if ($idGroupe <= 0) {
                $erreurs[] = 'Veuillez sélectionner un groupe.';
            } elseif (!in_array($idGroupe, $idsGroupesAutorises, true)) {
                $erreurs[] = 'Vous ne pouvez publier qu\'au nom d\'un groupe dont vous êtes membre.';
            }
            if (empty($genresChoisis)) {
                $erreurs[] = 'Veuillez choisir un genre.';
            }
            if (empty($tagsChoisis)) {
                $erreurs[] = 'Veuillez choisir un tag.';
            }

            if (!isset($_FILES['fichier_audio']) || $_FILES['fichier_audio']['error'] !== 0) {
                $erreurs[] = 'Veuillez envoyer un fichier audio.';
            } else {
                $nomFichier = basename($_FILES['fichier_audio']['name']);

                if (!str_ends_with(strtolower($nomFichier), '.mp3')) {
                    $erreurs[] = 'Seuls les fichiers .mp3 sont autorisés.';
                }
            }

            if (empty($erreurs)) {
                $dossierUploads = __DIR__ . '/../../data/pistes/';
                $destination = $dossierUploads . $nomFichier;

                if (move_uploaded_file($_FILES['fichier_audio']['tmp_name'], $destination)) {
                    $this->repo->ajouterPiste($titre, $description, $nomFichier, $genresChoisis, $tagsChoisis, [$idGroupe]);
                    header('Location: index.php?module=piste&action=liste');
                    exit();
                } else {
                    $erreurs[] = 'Impossible d\'enregistrer le fichier.';
                }
            }
        }

        $genres = $this->repo->tousLesGenresAvecId();
        $tags = $this->repo->tousLesTagsAvecId();
        $ajoutVue = new PisteAjoutVue();
        $ajoutVue->afficher($genres, $tags, $groupesMembre, $erreurs);
    }
}