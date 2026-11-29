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
            $idGenre = isset($_POST['id_genre']) ? (int) $_POST['id_genre'] : 0;
            $idTag = isset($_POST['id_tag']) ? (int) $_POST['id_tag'] : 0;

            if ($titre === '') {
                $erreurs[] = 'Le titre est obligatoire.';
            }
            if ($idGenre <= 0) {
                $erreurs[] = 'Veuillez choisir un genre.';
            }

            // Vérification du fichier audio
            if (!isset($_FILES['fichier_audio']) || $_FILES['fichier_audio']['error'] !== UPLOAD_ERR_OK) {
                $erreurs[] = 'Veuillez envoyer un fichier audio.';
            } else {
                $nomOriginal = $_FILES['fichier_audio']['name'];
                $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

                if (!in_array($extension, ['mp3', 'wav'], true)) {
                    $erreurs[] = 'Seuls les fichiers .mp3 et .wav sont autorisés.';
                }
            }

            if (empty($erreurs)) {
                $nomFichier = basename($_FILES['fichier_audio']['name']);
                $destination = __DIR__ . '/../../data/pistes/' . $nomFichier;

                if (move_uploaded_file($_FILES['fichier_audio']['tmp_name'], $destination)) {
                    $this->repo->ajouterPiste($titre, $description, $nomFichier, $idGenre, $idTag);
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