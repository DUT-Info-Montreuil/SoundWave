<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Autorisations.php';
require_once __DIR__ . '/Commentaire.php';

require_once __DIR__ . '/../../Piste/Modele/PisteRepository.php';
require_once __DIR__ . '/../../Utilisateur/Modele/UtilisateurRepository.php';

class CommentaireRepository extends BDD{
    public function __construct() {
        parent::__construct();
    }

    /**
     * Retourne un commentaire (Objet)
     * @param int $id_commentaire
     * @return Commentaire|null
     */
    public function findById(int $id_commentaire):?Commentaire {
        $requete = self::$pdo->prepare("SELECT * FROM commentaire WHERE id_commentaire=?");
        $requete->execute([$id_commentaire]);
        $commentaire = $requete->fetch(PDO::FETCH_ASSOC);

        return $commentaire === false ? null : Commentaire::origin($commentaire);
    }

    public function findListeByPiste(int $id_piste):array {
        $requete = self::$pdo->prepare("SELECT c.id_commentaire, c.contenu, c.id_membre, c.id_piste, c.date_publication, m.nom AS nom_utilisateur FROM commentaire c INNER JOIN membre m USING(id_membre) WHERE id_piste=?");
        $requete->execute([$id_piste]);
        $commentaires = $requete->fetchAll(PDO::FETCH_ASSOC);

        return $commentaires;
    }

    /**
     * Ajoute un commentaire à la BD
     * @param Commentaire $commentaire
     * @return int retourne l'id du commentaire.
     */
    public function publier(Commentaire $commentaire):int{
        if(strlen($commentaire->getContenu()<=0)){
            die("Le commentaire n'a pas de contenu.");
        }

        $requete = self::$pdo->prepare("SELECT MAX(id_piste) FROM piste");
        $requete->execute();
        $max = ($requete->fetch(PDO::FETCH_ASSOC));
        if($commentaire->getId_piste()<0 || $commentaire->getId_piste()>$max ||
            (new PisteRepository())->findById($commentaire->getId_piste()) === null)
        {
            die("La piste n'existe pas.");
        }

        $requete = self::$pdo->prepare("SELECT MAX(id_membre) FROM membre");
        $requete->execute();
        $max =($requete->fetch(PDO::FETCH_ASSOC));
        if($commentaire->getId_membre()<0 || $commentaire->getId_membre()>$max ||
            (new UtilisateurRepository())->findById($commentaire->getId_membre()) === null)
        {
            die("L'utilisateur n'existe pas.");
        }

        $requete = self::$pdo->prepare(
            "INSERT INTO commentaire (contenu, id_membre, id_piste)
             VALUES (:contenu, :id_membre, :id_piste)"
        );
        $requete->execute([
            'contenu' => $commentaire->getContenu(),
            'id_membre' => $commentaire->getId_membre(),
            'id_piste' => $commentaire->getId_piste()
        ]);

        return (int) self::$pdo->lastInsertId();
    }

    public function estAutheur(Commentaire $commentaire):bool{
        return ($commentaire->getId_membre() === $_SESSION['id_utilisateur'] && Autorisations::estConnecté());
    }

    public function supprimerCommentaire(Commentaire $commentaire):void
    {
        //supprime les signalements du commentaire
        $requete = self::$pdo->prepare(
            "DELETE FROM signalement_commentaire WHERE id_commentaire = :id_commentaire"
        );
        $requete->execute([
            'id_commentaire' => $commentaire->getId_commentaire()
        ]);

        //Supprime le commentaire dans la table
        $requete = self::$pdo->prepare(
            "DELETE FROM commentaire WHERE id_commentaire=:id_commentaire"
        );
        $requete->execute([
            'id_commentaire' => $commentaire->getId_commentaire()
        ]);
    }
    public function signalerCommentaire(int $idCommentaire, int $idMembre, string $raison): bool{
        $requete = self::$pdo->prepare(
            "INSERT INTO signalement_commentaire (id_membre, id_commentaire, raison)
             VALUES (:id_membre, :id_commentaire, :raison)
             ON CONFLICT (id_membre, id_commentaire)
             DO NOTHING"
        );
        $requete->execute(['id_membre' => $idMembre, 'id_commentaire' => $idCommentaire, 'raison' => $raison]);
        return $requete->rowCount() === 1;
    }
}