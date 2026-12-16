<?php

require_once __DIR__ . '/../Modele/PisteRepository.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Vue/PisteVue.php';
require_once __DIR__ . '/../../Commun/Autorisations.php';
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

        if ($genre !== '' && $tag !== '') {
            $pistes = $this->repo->pistesParGenreEtTag($genre, $tag);
        } elseif ($genre !== '') {
            $pistes = $this->repo->pistesParGenre($genre);
        } elseif ($tag !== '') {
            $pistes = $this->repo->pistesParTag($tag);
        } else {
            $pistes = $this->repo->dernieresPistes();
        }

        $idUtilisateur = Autorisations::estConnecté() ? (int) $_SESSION['id_utilisateur'] : null;

        foreach ($pistes as $indice => $piste) {
            $pistes[$indice]['est_likee'] = $idUtilisateur !== null && $this->repo->estLikeePar((int) $piste['id_piste'], $idUtilisateur);
        }

        $this->vue->afficherListePiste($pistes, $genres, $genre, $tags, $tag, $idUtilisateur);
    }

    public function afficherDetail(): void{

        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {

            $this->vue->afficherErreur(404, 'Piste introuvable');

        } else {

            $piste = $this->repo->findById($id);

            if ($piste === null) {

                $this->vue->afficherErreur(404, 'Piste introuvable');

            } else {

                $auteurs = $this->repo->auteursDe($piste);
                $nbLikes = $this->repo->nombreLikes($id);

                $estLikee = Autorisations::estConnecté() && $this->repo->estLikeePar($id, (int) $_SESSION['id_utilisateur']);

                $sectionCommentaires = (new CommentaireControleur())->stringListeCommenaires($piste->getIdPiste());

                $this->vue->afficherDetailPiste($piste, $auteurs, $nbLikes, $estLikee, $sectionCommentaires);
            }
        }
    }

    public function liker(): void{

        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->vue->afficherErreur(405, 'Méthode HTTP non autorisée');

        } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {

            $this->vue->afficherErreur(403, 'Jeton CSRF invalide');

        } else {

            $idPiste = isset($_POST['id_piste']) ? (int) $_POST['id_piste'] : 0;

            if ($idPiste <= 0 || $this->repo->findById($idPiste) === null) {

                $this->vue->afficherErreur(400, 'Piste invalide');

            } else {

                $this->repo->basculerLike($idPiste, (int) $_SESSION['id_utilisateur']);

                if (($_POST['retour'] ?? '') === 'liste') {

                    $parametres = ['module' => 'piste', 'action' => 'liste'];

                    foreach (['genre', 'tag', 's'] as $filtre) {

                        if (isset($_POST[$filtre]) && is_string($_POST[$filtre])) {
                            $parametres[$filtre] = $_POST[$filtre];
                        }
                    }

                    header('Location: index.php?' . http_build_query($parametres) . '#piste-' . $idPiste);

                } else {

                    header('Location: index.php?module=piste&action=detail&id=' . $idPiste . '&like=1');
                }

                exit();
            }
        }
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

                    $this->repo->ajouterPiste(
                        $titre,
                        $description,
                        $nomFichier,
                        $genresChoisis,
                        $tagsChoisis,
                        [$idGroupe]
                    );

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

    public function supprimer(): void{

        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->vue->afficherErreur(405, 'Méthode HTTP non autorisée');


        } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {

            $this->vue->afficherErreur(403, 'Jeton CSRF invalide');

        } else {

            $idUtilisateur = (int) $_SESSION['id_utilisateur'];

            $idPiste = isset($_POST['id_piste']) ? (int) $_POST['id_piste'] : 0;

            if ($idPiste <= 0) {

                $this->vue->afficherErreur(400, 'Piste invalide');

            } elseif (!$this->repo->estAuteurDeLaPiste($idPiste, $idUtilisateur)) {

                $this->vue->afficherErreur(
                    403,
                    'Action non autorisée sur cette piste'
                );

            } else {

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
        }
    }

    public function ecouter(): void{

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->vue->afficherJson(405, ['succes' => false, 'message' => 'Méthode HTTP non autorisée']);

        } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {

            $this->vue->afficherJson(403, ['succes' => false, 'message' => 'Jeton CSRF invalide']);

        } else {

            $idPiste = filter_var($_POST['id_piste'] ?? null, FILTER_VALIDATE_INT);

            if (!$idPiste || $idPiste <= 0) {

                $this->vue->afficherJson(400, ['succes' => false, 'message' => 'Piste invalide']);

            } else {

                $piste = $this->repo->findById($idPiste);

                if ($piste === null) {

                    $this->vue->afficherJson(404, ['succes' => false, 'message' => 'Piste introuvable']);

                } else {

                    $this->repo->incrementerEcoutes($idPiste);

                    $piste = $this->repo->findById($idPiste);

                    if ($piste === null) {

                        $this->vue->afficherJson(404, ['succes' => false, 'message' => 'Piste introuvable']);

                    } else {

                        $this->vue->afficherJson(200, ['succes' => true, 'nombre_ecoutes' => $piste->getNombre_ecoutes()]);
                    }
                }
            }
        }
    }

    public function signaler(): void{

        Autorisations::redirigerAccueilSi(!Autorisations::estConnecté());

        $idPiste = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idPiste || $idPiste <= 0) {

            $this->vue->afficherErreur(404, 'Piste introuvable');

        } else {

            $piste = $this->repo->findById($idPiste);

            if ($piste === null) {

                $this->vue->afficherErreur(404, 'Piste introuvable');

            } elseif (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {

                $this->vue->afficherErreur(405, 'Méthode HTTP non autorisée');

            } else {

                $idUtilisateur = (int) $_SESSION['id_utilisateur'];

                $erreurs = [];
                $raison = '';

                if ($_SERVER['REQUEST_METHOD'] === 'GET') {

                    $this->vue->afficherFormulaireSignalement($piste, $erreurs, $raison);

                } elseif (!Csrf::verifierValeur($_POST['csrf'] ?? null)) {

                    $this->vue->afficherErreur(403, 'Jeton CSRF invalide');

                } else {

                    $raison = is_string($_POST['raison'] ?? null) ? trim($_POST['raison']) : '';

                    if ($raison === '') {
                        $erreurs[] = 'Le motif du signalement est obligatoire.';

                    } elseif (mb_strlen($raison, 'UTF-8') > 500) {
                        $erreurs[] = 'Le motif ne doit pas dépasser 500 caractères.';
                    }

                    if (empty($erreurs)) {

                        $enregistre = $this->repo->signalerPiste($idPiste, $idUtilisateur, $raison);

                        if ($enregistre) {

                            $_SESSION['message_signalement'] = 'Votre signalement a bien été enregistré.';

                        } else {

                            $_SESSION['message_signalement'] = 'Vous avez déjà signalé cette piste.';
                        }

                        header('Location: index.php?module=piste&action=detail&id=' . $idPiste);

                        exit();

                    } else {

                        $this->vue->afficherFormulaireSignalement($piste, $erreurs, $raison);
                    }
                }
            }
        }
    }
}