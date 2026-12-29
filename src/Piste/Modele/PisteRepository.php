<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Piste.php';

class PisteRepository extends BDD{

    public function __construct(){
        parent::__construct();
    }

    public function dernieresPistes(): array{
        $requete = self::$pdo->prepare(
            "SELECT
                p.id_piste,
                p.titre,
                p.nombre_ecoutes,
                STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication
            FROM piste p
            ORDER BY p.date_publication DESC, p.id_piste DESC
            LIMIT 10"
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Piste{
        $requetePiste = self::$pdo->prepare(
            "SELECT
                p.id_piste,
                p.titre,
                p.description,
                p.fichier_audio,
                p.nombre_ecoutes,
                p.date_publication
            FROM piste p
            WHERE p.id_piste = :id"
        );
        $requetePiste->execute(['id' => $id]);
        $pistesTrouvees = $requetePiste->fetch(PDO::FETCH_ASSOC);
        $piste = null;
        if ($pistesTrouvees !== false) {
            $requeteGenres = self::$pdo->prepare(
                "SELECT genre.nom
                FROM piste
                JOIN possede_genre USING (id_piste)
                JOIN genre USING (id_genre)
                WHERE piste.id_piste = :id"
            );
            $requeteGenres->execute(['id' => $id]);
            $pistesTrouvees['genres'] = $requeteGenres->fetchAll(PDO::FETCH_ASSOC);
            $requeteTags = self::$pdo->prepare(
                "SELECT tag.nom
                FROM piste
                JOIN possede_tag USING (id_piste)
                JOIN tag USING (id_tag)
                WHERE piste.id_piste = :id"
            );
            $requeteTags->execute(['id' => $id]);
            $pistesTrouvees['tags'] =
                $requeteTags->fetchAll(PDO::FETCH_ASSOC);
            $piste = Piste::origin($pistesTrouvees);
        }
        return $piste;
    }

    public function auteursDe(Piste $piste): array{
        $requete = self::$pdo->prepare(
            "SELECT groupe.nom
            FROM piste
            JOIN auteur USING (id_piste)
            JOIN groupe USING (id_groupe)
            WHERE piste.id_piste = :id"
        );
        $requete->execute(['id' => $piste->getIdPiste()]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesGenres(): array{
        $requete = self::$pdo->query(
            "SELECT nom FROM genre ORDER BY nom ASC"
        );
        return $requete->fetchAll(PDO::FETCH_COLUMN);
    }

    public function pistesParGenre(string $genre): array{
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
            ORDER BY p.date_publication DESC, p.id_piste DESC
            LIMIT 10"
        );
        $requete->execute(['genre' => $genre]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesGenresAvecId(): array{
        $requete = self::$pdo->query(
            "SELECT id_genre, nom
            FROM genre
            ORDER BY nom ASC"
        );
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tousLesTagsAvecId(): array{
        $requete = self::$pdo->query(
            "SELECT id_tag, nom
            FROM tag
            ORDER BY nom ASC"
        );
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterPiste(string $titre, string $description, string $fichierAudio, array $idsGenres, array $idsTags, array $idsGroupes): void{
        $piste = self::$pdo->prepare(
            "INSERT INTO piste (titre, description, fichier_audio)
            VALUES (:titre, :description, :fichier_audio)"
        );
        $piste->execute(['titre' => $titre, 'description' => $description, 'fichier_audio' => $fichierAudio]);
        $idPiste = (int) self::$pdo->lastInsertId();
        $genre = self::$pdo->prepare(
            "INSERT INTO possede_genre (id_piste, id_genre)
            VALUES (:id_piste, :id_genre)"
        );
        foreach ($idsGenres as $idGenre) {
            $genre->execute(['id_piste' => $idPiste, 'id_genre' => (int) $idGenre]);
        }
        $tag = self::$pdo->prepare(
            "INSERT INTO possede_tag (id_piste, id_tag)
            VALUES (:id_piste, :id_tag)"
        );
        foreach ($idsTags as $idTag) {
            $tag->execute(['id_piste' => $idPiste, 'id_tag' => (int) $idTag]);
        }
        $auteur = self::$pdo->prepare(
            "INSERT INTO auteur (id_groupe, id_piste)
            VALUES (:id_groupe, :id_piste)"
        );
        foreach ($idsGroupes as $idGroupe) {
            $auteur->execute(['id_groupe' => (int) $idGroupe, 'id_piste' => $idPiste]);
        }
    }
    public function tousLesTags(): array{
        $requete = self::$pdo->query("SELECT nom FROM tag ORDER BY nom ASC");
        return $requete->fetchAll(PDO::FETCH_COLUMN);
    }

    public function pistesParTag(string $tag): array{
        $requete = self::$pdo->prepare(
            "SELECT
                p.id_piste,
                p.titre,
                p.nombre_ecoutes,
                STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication
            FROM piste p
            JOIN possede_tag USING (id_piste)
            JOIN tag USING (id_tag)
            WHERE tag.nom = :tag
            ORDER BY p.date_publication DESC, p.id_piste DESC
            LIMIT 10"
        );
        $requete->execute(['tag' => $tag]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pistesParGenreEtTag(string $genre, string $tag): array{
        $requete = self::$pdo->prepare(
            "SELECT
                p.id_piste,
                p.titre,
                p.nombre_ecoutes,
                STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication
            FROM piste p
            JOIN possede_genre USING (id_piste)
            JOIN genre USING (id_genre)
            JOIN possede_tag USING (id_piste)
            JOIN tag USING (id_tag)
            WHERE genre.nom = :genre AND tag.nom = :tag
            ORDER BY p.date_publication DESC, p.id_piste DESC
            LIMIT 10"
        );
        $requete->execute(['genre' => $genre, 'tag' => $tag]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function incrementerEcoutes(int $idPiste): void{
        $requete = self::$pdo->prepare(
            "UPDATE piste
            SET nombre_ecoutes = nombre_ecoutes + 1
            WHERE id_piste = :id"
        );
        $requete->execute(['id' => $idPiste]);
    }

    public function nombreLikes(int $idPiste): int{
        $requete = self::$pdo->prepare(
            "SELECT COUNT(*)
            FROM like_piste
            WHERE id_piste = :id"
        );
        $requete->execute(['id' => $idPiste]);
        return (int) $requete->fetchColumn();
    }

    public function estLikeePar(int $idPiste, int $idMembre): bool{
        $requete = self::$pdo->prepare(
            "SELECT 1
            FROM like_piste
            WHERE id_piste = :id_piste
            AND id_membre = :id_membre"
        );
        $requete->execute(['id_piste' => $idPiste, 'id_membre' => $idMembre]);
        return $requete->fetchColumn() !== false;
    }

    public function basculerLike(int $idPiste, int $idMembre): void{
        if ($this->estLikeePar($idPiste, $idMembre)) {
            $requete = self::$pdo->prepare(
                "DELETE FROM like_piste
                WHERE id_piste = :id_piste
                AND id_membre = :id_membre"
            );
        } else {
            $requete = self::$pdo->prepare(
                "INSERT INTO like_piste (id_membre, id_piste)
                VALUES (:id_membre, :id_piste)"
            );
        }
        $requete->execute(['id_membre' => $idMembre, 'id_piste' => $idPiste]);
    }

    public function groupesDuMembre(int $idMembre): array{
        $requete = self::$pdo->prepare(
            "SELECT
                g.id_groupe,
                g.nom,
                COUNT(ag_tous.id_membre) AS nb_membres
            FROM groupe g
            JOIN appartient_groupe ag ON ag.id_groupe = g.id_groupe
            JOIN appartient_groupe ag_tous ON ag_tous.id_groupe = g.id_groupe
            WHERE ag.id_membre = :id_membre
            GROUP BY g.id_groupe, g.nom
            ORDER BY g.nom ASC"
        );
        $requete->execute(['id_membre' => $idMembre]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function pistesDuMembre(int $idMembre): array{
        $requete = self::$pdo->prepare(
            "SELECT DISTINCT
                p.id_piste,
                p.titre,
                p.fichier_audio,
                p.nombre_ecoutes,
                STRFTIME('%d/%m/%Y', p.date_publication) AS date_publication,
                g.nom AS nom_groupe
            FROM piste p
            JOIN auteur a USING (id_piste)
            JOIN groupe g USING (id_groupe)
            JOIN appartient_groupe ag USING (id_groupe)
            WHERE ag.id_membre = :id_membre
            ORDER BY p.date_publication DESC, p.id_piste DESC"
        );

        $requete->execute(['id_membre' => $idMembre]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estAuteurDeLaPiste(int $idPiste, int $idMembre): bool{
        $requete = self::$pdo->prepare(
            "SELECT 1
            FROM auteur a
            JOIN appartient_groupe ag USING (id_groupe)
            WHERE a.id_piste = :id_piste
            AND ag.id_membre = :id_membre"
        );

        $requete->execute(['id_piste' => $idPiste, 'id_membre' => $idMembre]);

        return $requete->fetchColumn() !== false;
    }

    public function supprimerPiste(int $idPiste): ?string{
        $Fichier = self::$pdo->prepare(
            "SELECT fichier_audio
            FROM piste
            WHERE id_piste = :id"
        );
        $Fichier->execute(['id' => $idPiste]);
        $fichierAudio = $Fichier->fetchColumn();
        $resultat = null;
        if ($fichierAudio !== false) {
            try {
                self::$pdo->beginTransaction();
                $SigCom = self::$pdo->prepare(
                    "DELETE FROM signalement_commentaire
                    WHERE id_commentaire IN (
                        SELECT id_commentaire
                        FROM commentaire
                        WHERE id_piste = :id
                    )"
                );
                $SigCom->execute(['id' => $idPiste]);
                $tablesLiees = ['auteur', 'possede_genre', 'possede_tag', 'like_piste', 'contient', 'signalement_piste', 'commentaire'];
                foreach ($tablesLiees as $table) {
                    $requetePrepare = self::$pdo->prepare(
                        "DELETE FROM $table WHERE id_piste = :id"
                    );
                    $requetePrepare->execute(['id' => $idPiste]);
                }
                $Piste = self::$pdo->prepare(
                    "DELETE FROM piste WHERE id_piste = :id"
                );
                $Piste->execute(['id' => $idPiste]);
                self::$pdo->commit();
                $resultat = (string) $fichierAudio;
            } catch (PDOException $e) {
                if (self::$pdo->inTransaction()) {
                    self::$pdo->rollBack();
                }
                throw $e;
            }
        }
        return $resultat;
    }

    public function signalerPiste(int $idPiste, int $idMembre, string $raison): bool{
        $requete = self::$pdo->prepare(
            "INSERT INTO signalement_piste
                (id_membre, id_piste, raison)
            VALUES
                (:id_membre, :id_piste, :raison)
            ON CONFLICT (id_membre, id_piste)
            DO NOTHING"
        );
        $requete->execute(['id_membre' => $idMembre, 'id_piste' => $idPiste, 'raison' => $raison]);
        return $requete->rowCount() === 1;
    }
}

?>