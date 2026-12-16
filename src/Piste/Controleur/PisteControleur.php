<?php

require_once __DIR__ . '/../Modele/PisteRepository.php';
require_once __DIR__ . '/../../Commun/Csrf.php'; 
require_once __DIR__ . '/../Vue/PisteVue.php';
require_once __DIR__ . "/../../Commun/Autorisations.php";
require_once __DIR__ . '/../../Commentaire/Controleur/CommentaireControleur.php';

class PisteControleur{
    private PisteRepository $repo;
    private PisteVue $vue;

    public function __construct(){
        $this->repo = new PisteRepository();
        $this->vue = new PisteVue();
    }

    public function afficherListe(): void{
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

        $this->vue->afficherListePiste($pistes, $genres, $genre, $tags, $tag);
    }

    public function afficherDetail(): void{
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

       $estLikee = Autorisations::estConnecté() && $this->repo->estLikeePar($id, $_SESSION['id_utilisateur']);
       //Créer un Commentaire Repository uniquement pour enregistrer les commentaires.
       $sectionCommentaires = (new CommentaireControleur())->stringListeCommenaires($piste->getIdPiste());
       $this->vue->afficherDetailPiste($piste, $auteurs, $nbLikes, $estLikee, $sectionCommentaires);
    }

    public function liker(): void{
        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            die('Methode HTTP non autorisé');
        }

        if(!csrf::verifierValeur($_POST['csrf'] ?? null)){
            http_response_code(403);
            die('Jeton CSRF invalide');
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

    public function publier(): void{
        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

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
                $dossierUploads = __DIR__ . '/../../../data/pistes/';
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
        $this->vue->afficherAjoutPiste($genres, $tags, $groupesMembre, $erreurs);
    }

    public function afficherMesPistes(): void{
        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        $idUtilisateur = (int) $_SESSION['id_utilisateur'];
        $pistes = $this->repo->pistesDuMembre($idUtilisateur);
        $this->vue->afficherMesPistes($pistes);
    }

    public function supprimer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Méthode HTTP non autorisée');
        }

        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        $idUtilisateur = (int) $_SESSION['id_utilisateur'];
        $idPiste = isset($_POST['id_piste']) ? (int) $_POST['id_piste'] : 0;

        if ($idPiste <= 0) {
            http_response_code(400);
            die('Piste invalide');
        }

        if (!$this->repo->estAuteurDeLaPiste($idPiste, $idUtilisateur)) {
            http_response_code(403);
            die('Action non autorisée sur cette piste');
        }

        $fichierAudio = $this->repo->supprimerPiste($idPiste);

        if ($fichierAudio !== null) {
            $cheminFichier = __DIR__ . '/../../../data/pistes/' . $fichierAudio;
            if (is_file($cheminFichier)) {
                unlink($cheminFichier);
            }
        }

        header('Location: index.php?module=piste&action=mesPistes');
        exit();
    }

    // =============================================
// DEBUT MODIFICATION EB - Compteur d'écoutes
// =============================================

    public function ecouter(): void{

        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $reponse = ['succes' => false, 'message' => 'Méthode HTTP non autorisée'];

        } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {
            http_response_code(403);
            $reponse = ['succes' => false, 'message' => 'Jeton CSRF invalide'];

        } else {
            $idPiste = filter_var($_POST['id_piste'] ?? null, FILTER_VALIDATE_INT);

            if (!$idPiste || $idPiste <= 0) {
                http_response_code(400);
                $reponse = ['succes' => false, 'message' => 'Piste invalide'];
            } else {
                $piste = $this->repo->findById($idPiste);

                if ($piste === null) {
                    http_response_code(404);
                    $reponse = ['succes' => false, 'message' => 'Piste introuvable'];
                } else {
                    $this->repo->incrementerEcoutes($idPiste);
                    $piste = $this->repo->findById($idPiste);

                    if ($piste === null) {
                        http_response_code(404);
                        $reponse = ['succes' => false, 'message' => 'Piste introuvable'];
                    } else {
                        $reponse = ['succes' => true, 'nombre_ecoutes' => $piste->getNombre_ecoutes()];
                    }
                }
            }
        }
        echo json_encode($reponse);
    }
}