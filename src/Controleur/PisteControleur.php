<?php

require_once __DIR__ . '/../Modele/PisteRepository.php'; 
require_once __DIR__ . '/../Vue/PisteListeVue.php';
require_once __DIR__ . '/../Vue/PisteAjoutVue.php';

class PisteControleur
{
    private PisteRepository $repo;
    private PisteListeVue $vue; 

    public function __construct(PisteRepository $repo, PisteListeVue $vue)
    {
        $this->repo = $repo; 
        $this->vue = $vue;
    }

    public function liste(): void
    {
        $genre = isset($_GET['genre']) ? trim((string) $_GET['genre']) : '';
        $genres = $this->repo->tousLesGenres();

        if ($genre !== '') {
            $pistes = $this->repo->pistesParGenre($genre);
        } else {
            $pistes = $this->repo->dernieresPistes();
        }

        $this->vue->afficher($pistes, $genres, $genre);
    }

    public function publier(): void
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = isset($_POST['titre']) ? trim((string) $_POST['titre']) : '';
            $description = isset($_POST['description']) ? trim((string) $_POST['description']) : '';
            $genresChoisis = isset($_POST['genres']) && is_array($_POST['genres']) ? $_POST['genres'] : [];
            $tagsChoisis = isset($_POST['tags']) && is_array($_POST['tags']) ? $_POST['tags'] : [];

            if ($titre === '') {
                $erreurs[] = 'Le titre est obligatoire.';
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
                $nomFichier = $_FILES['fichier_audio']['name'];

                if (!str_ends_with(strtolower($nomFichier), '.mp3')) {
                    $erreurs[] = 'Seuls les fichiers .mp3 sont autorisés.';
                }
            }

            if (empty($erreurs)) {
                $dossierUploads = __DIR__ . '/../../data/pistes/';
                $destination = $dossierUploads . $nomFichier;

                if (move_uploaded_file($_FILES['fichier_audio']['tmp_name'], $destination)) {
                    $this->repo->ajouterPiste($titre, $description, $nomFichier, $genresChoisis, $tagsChoisis);
                    header('Location: index.php?module=piste&action=liste');
                    exit;
                } else {
                    $erreurs[] = 'Impossible d\'enregistrer le fichier.';
                }
            }
        }

        $genres = $this->repo->tousLesGenresAvecId();
        $tags = $this->repo->tousLesTagsAvecId();
        $ajoutVue = new PisteAjoutVue();
        $ajoutVue->afficher($genres, $tags, $erreurs);
    }
}