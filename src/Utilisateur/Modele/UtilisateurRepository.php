<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';
require_once __DIR__ . '/../../Commun/Toast.php';
require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/../../Piste/Modele/PisteRepository.php';

class UtilisateurRepository extends BDD {

    public function __construct() {
        parent::__construct();
    }

    public function findById(int $id):?Utilisateur {
        
		$requete = self::$pdo->prepare("SELECT * FROM membre WHERE id_membre=?");
		$requete->execute([$id]);
		$users = $requete->fetch(PDO::FETCH_ASSOC);

		return $users === false ? null : Utilisateur::origin($users);
    }
    
    public function findByEmail(string $email):?Utilisateur {

        $requete = self::$pdo->prepare("SELECT * FROM membre WHERE email=?");
        $requete->execute([$email]);
        $user = $requete->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : Utilisateur::origin($user);
    }

    public function inscrire(Utilisateur $utilisateur):int {
        if ($this->findByEmail($utilisateur->getEmail()) !== null) {
            Toast::errorToastStopRedirection("error", "L'utilisateur existe déjà.", "index.php?module=utilisateur&action=formulaireInscription");
        }

        if (strlen($utilisateur->getMot_de_passe()) < 8 || strlen($utilisateur->getMot_de_passe()) > 20) {
            if (strlen($utilisateur->getMot_de_passe()) < 8) {
                Toast::errorToastStopRedirection("error", "Le mot de passe doit contenir au minimum 8 caractères.", "index.php?module=utilisateur&action=formulaireInscription");
            }else{
                Toast::errorToastStopRedirection("error", "Le mot de passe doit contenir au maximum 20 caractères.", "index.php?module=utilisateur&action=formulaireInscription");
            }
        }

        if($utilisateur->getRole() !== 'membre' && $utilisateur->getRole() !=='administrateur'){
            Toast::errorToastStopRedirection("error", "Le role de l'utilisateur est incorrect.", "index.php?module=utilisateur&action=formulaireInscription");
        }

        $requete = self::$pdo->prepare(
            "INSERT INTO membre (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)"
        );
        $requete->execute([
            $utilisateur->getNom(),
            $utilisateur->getEmail(),
            password_hash($utilisateur->getMot_de_passe(), PASSWORD_DEFAULT),
            $utilisateur->getRole()
        ]);

        return (int) self::$pdo->lastInsertId();
    }

    public function changerRole(int $id, string $role): bool {
        if($role !== 'membre' && $role !=='administrateur'){
            Toast::errorToastStopRedirection("error", "Le role de l'utilisateur est incorrect.");
        }

        $requete = self::$pdo->prepare("UPDATE membre SET role = :role WHERE id_membre = :id");
        return $requete->execute([
            ':role' => $role,
            ':id' => $id,
        ]) && $requete->rowCount() === 1;
    }
    public function tousLesMembres(): array {
        $requete = self::$pdo->query("SELECT * FROM membre ORDER BY nom ASC");
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        $membres = [];
        foreach ($lignes as $ligne) {
            $membres[] = Utilisateur::origin($ligne);
        }

        return $membres;
    }

    public function supprimerUtilisateur(int $id_membre){
        try {
            self::$pdo->beginTransaction();
            $pisteRepo = new PisteRepository();

            $playlists = self::$pdo->prepare("SELECT id_playlist FROM playlist WHERE id_membre = :id");
            $playlists->execute(['id' => $id_membre]);

            foreach ($playlists->fetchAll(PDO::FETCH_ASSOC) as $playlist) {
                $requetePrepare = self::$pdo->prepare("DELETE FROM contient WHERE id_playlist = :id");
                $requetePrepare->execute(['id' => $playlist['id_playlist']]);
            }

            $commentaires = self::$pdo->prepare("SELECT id_playlist FROM playlist WHERE id_membre = :id");
            $commentaires->execute(['id' => $id_membre]);

            foreach ($commentaires->fetchAll(PDO::FETCH_ASSOC) as $commentaire) {
                $requetePrepare = self::$pdo->prepare("DELETE FROM signalement_commentaire WHERE id_commentaire = :id");
                $requetePrepare->execute(['id' => $commentaire['id_commentaire']]);
            }

            $groupes = self::$pdo->prepare("SELECT id_groupe FROM appartient_groupe WHERE id_membre = :id");
            $groupes->execute(['id' => $id_membre]);

            foreach ($groupes->fetchAll(PDO::FETCH_ASSOC) as $groupe) {
                $requetePrepare = self::$pdo->prepare("SELECT COUNT(*) FROM groupe WHERE id_groupe = :id");
                $requetePrepare->execute(['id' => $groupe['id_groupe']]);
                if ($requetePrepare->fetchColumn() == 1) {
                    $pistes = self::$pdo->prepare("
                            SELECT id_piste 
                            FROM piste
                            JOIN auteur USING(id_piste)
                            WHERE id_groupe = :id
                        ");
                    $pistes->execute(['id' => $groupe['id_groupe']]);

                    foreach ($pistes->fetchAll(PDO::FETCH_ASSOC) as $piste) {
                        $pisteRepo->supprimerPiste($piste['id_piste']);
                    }

                    $requetePrepare = self::$pdo->prepare("DELETE FROM appartient_groupe WHERE id_groupe = :id");
                    $requetePrepare->execute(['id' => $groupe['id_groupe']]);

                    $requetePrepare = self::$pdo->prepare("DELETE FROM groupe WHERE id_groupe = :id");
                    $requetePrepare->execute(['id' => $groupe['id_groupe']]);
                }
            }

            $tablesLiees = ['commentaire', 'appartient_groupe', 'playlist',
                'like_piste', 'signalement_piste', 'signalement_commentaire'];

            foreach ($tablesLiees as $table) {
                $requetePrepare = self::$pdo->prepare(
                    "DELETE FROM $table WHERE id_membre = :id"
                );
                $requetePrepare->execute(['id' => $id_membre]);
            }

            $requetePrepare = self::$pdo->prepare(
                "DELETE FROM membre WHERE id_membre = :id"
            );

            $requetePrepare->execute(['id' => $id_membre]);
            self::$pdo->commit();
        } catch (PDOException $e) {
            if (self::$pdo->inTransaction()) {
                self::$pdo->rollBack();
            }
            throw $e;
        }
    }
}

?>