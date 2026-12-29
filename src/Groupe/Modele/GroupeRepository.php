<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class GroupeRepository extends BDD
{
    public function __construct()
    {
        parent::__construct();
    }

    public function findById(int $idGroupe): ?array
    {
        $req = self::$pdo->prepare("
            SELECT g.id_groupe, g.nom, g.fichier_vignette, ag.id_membre, ag.role
            FROM groupe g
            JOIN appartient_groupe ag ON g.id_groupe = ag.id_groupe
            WHERE g.id_groupe = ?
        ");
        $req->execute([$idGroupe]);
        $groupe = $req->fetch(PDO::FETCH_ASSOC);

        return $groupe === false ? null : $groupe;
    }

    public function creerGroupe(string $nom, int $idMembre, ?string $fichierVignette = null): int
    {
        $req = self::$pdo->prepare(
            "INSERT INTO groupe (nom, fichier_vignette) VALUES (:nom, :fichier_vignette)"
        );
        $req->execute([
            'nom' => $nom,
            'fichier_vignette' => $fichierVignette
        ]);

        $idGroupe = (int) self::$pdo->lastInsertId();

        $reqMembre = self::$pdo->prepare(
            "INSERT INTO appartient_groupe (id_membre, id_groupe, role)
             VALUES (:id_membre, :id_groupe, 'administrateur')"
        );
        $reqMembre->execute([
            'id_membre' => $idMembre,
            'id_groupe' => $idGroupe
        ]);

        return $idGroupe;
    }
}