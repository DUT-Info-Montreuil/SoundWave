<?php

require_once __DIR__ . '/../Commun/BDD.php'; 
require_once __DIR__ . '/Piste.php'; 

class PisteRepository extends BDD{

    function __construct() {
        parent::__construct();
    }

    public function dernieresPistes() : array {
        $requete = self::$pdo->prepare(
            "SELECT
                    p.id_piste,
                    p.titre,
                    p.nombre_ecoutes,
                    STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication
                FROM piste p
                ORDER BY 
                    p.date_publication DESC, 
                    p.id_piste DESC
                LIMIT 10"
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function findById(int $id) : ?Piste {
        $requetePiste = self::$pdo->prepare(
            "SELECT
                    p.id_piste,
                    p.titre,
                    p.description,
                    p.fichier_audio,
                    p.nombre_ecoutes,
                    p.date_publication
                FROM piste p
                WHERE p.id_piste = :id");
        $requetePiste->execute(['id' => $id]);
        $pistesTrouvees = $requetePiste->fetch(PDO::FETCH_ASSOC);
        if ($pistesTrouvees === false){
            return null;
        }

        $requeteGenres = self::$pdo->prepare(
            "SELECT
                    genre.nom
                FROM piste
                JOIN possede_genre USING (id_piste)
                JOIN genre USING (id_genre)
                WHERE piste.id_piste = :id");
        $requeteGenres->execute(['id' => $id]);
        $pistesTrouvees["genres"] = $requeteGenres->fetchAll(PDO::FETCH_ASSOC);

        $requeteTags = self::$pdo->prepare(
            "SELECT
                    tag.nom
                FROM piste
                JOIN possede_tag USING (id_piste)
                JOIN tag USING (id_tag)
                WHERE piste.id_piste = :id");
        $requeteTags->execute(['id' => $id]);
        $pistesTrouvees["tags"] = $requeteTags->fetchAll(PDO::FETCH_ASSOC);

        return Piste::origin($pistesTrouvees);
    }

    public function auteursDe(Piste $piste) : array {
        $requete = self::$pdo->prepare(
            "SELECT
            groupe.nom
            FROM piste
            JOIN auteur USING (id_piste)
            JOIN groupe USING (id_groupe)
            WHERE piste.id_piste = :id"
        );
        $requete->execute(['id' => $piste->getIdPiste()]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesGenres(): array
    {
        $requete = self::$pdo->query("SELECT nom FROM genre ORDER BY nom ASC");
        return $requete->fetchAll(PDO::FETCH_COLUMN);
    }
    public function pistesParGenre(string $genre): array
    {
        $requete = self::$pdo->prepare(
                "SELECT
                    p.id_piste,
                    p.titre,
                    p.nombre_ecoutes,
                    STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication
                FROM piste p
                JOIN possede_genre USING (id_piste)
                JOIN genre USING (id_genre)
                WHERE genre.nom = :genre
                ORDER BY 
                    p.date_publication DESC, 
                    p.id_piste DESC
                LIMIT 10"
        );
        $requete->execute(['genre' => $genre]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }


    public function tousLesGenresAvecId(): array
    {
        $requete = self::$pdo->query("SELECT id_genre, nom FROM genre ORDER BY nom ASC");
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesTagsAvecId(): array
    {
        $requete = self::$pdo->query("SELECT id_tag, nom FROM tag ORDER BY nom ASC");
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterPiste(string $titre, string $description, string $fichierAudio, array $idsGenres, array $idsTags): void
    {
        $piste = self::$pdo->prepare(
            "INSERT INTO piste (titre, description, fichier_audio)
             VALUES (:titre, :description, :fichier_audio)"
        );
        $piste->execute([
            'titre' => $titre,
            'description' => $description,
            'fichier_audio' => $fichierAudio
        ]);


        $idPiste = (int) self::$pdo->lastInsertId();


        $genre = self::$pdo->prepare(
            "INSERT INTO possede_genre (id_piste, id_genre) VALUES (:id_piste, :id_genre)"
        );
        foreach ($idsGenres as $idGenre) {
            $genre->execute([
                'id_piste' => $idPiste,
                'id_genre' => (int) $idGenre
            ]);
        }

        $tag = self::$pdo->prepare(
                "INSERT INTO possede_tag (id_piste, id_tag) VALUES (:id_piste, :id_tag)"
        );
        foreach ($idsTags as $idTag) {
            $tag->execute([
                'id_piste' => $idPiste,
                'id_tag' => (int) $idTag
            ]);
        }
    }

}


?>