<?php

require_once __DIR__ . '/../Commun/BDD.php';

class GroupeRepository extends BDD
{
    public function __construct()
    {
        parent::__construct();
    }

    public function findById(int $idGroupe): ?array
    {
        $req = self::$pdo->prepare("
            SELECT g.id_groupe, g.nom, ag.id_membre, ag.role
            FROM groupe g
            JOIN appartient_groupe ag ON g.id_groupe = ag.id_groupe
            WHERE g.id_groupe = ?
        ");
        $req->execute([$idGroupe]);
        $groupe = $req->fetch(PDO::FETCH_ASSOC);

        return $groupe === false ? null : $groupe;
    }

    public function creerGroupe(string $nom, int $idMembre): int
    {
        // 1. Insertion dans la table groupe
        $req = self::$pdo->prepare("INSERT INTO groupe (nom) VALUES (:nom)");
        $req->execute(['nom' => $nom]);

        // Récupération de l'id_groupe créé
        $idGroupe = (int) self::$pdo->lastInsertId();

        // 2. Ajout du créateur dans appartient_groupe en tant qu'administrateur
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