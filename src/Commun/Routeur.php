<?php
require_once __DIR__ . '/../Piste/PisteRouteur.php';
require_once __DIR__ . '/../Utilisateur/UtilisateurRouteur.php';
require_once __DIR__ . '/../Groupe/GroupeRouteur.php';
require_once __DIR__ . '/../Commentaire/CommentaireRouteur.php';

class Routeur{

    public function diriger(array $query): void {
        $module = isset($query['module']) ? (string) $query['module'] : 'piste';

        switch($module){
            case 'visiteur':
            case 'utilisateur':
                $utilisateurRouteur = new UtilisateurRouteur();
                $utilisateurRouteur->router();
                break;
            case 'groupe':
                $groupeRouteur = new GroupeRouteur();
                $groupeRouteur->router();
                break;
            case 'commentaire':
                $commentaireRouteur = new CommentaireRouteur();
                $commentaireRouteur->router();
                break;
            default:
                $pisteRouteur = new PisteRouteur();
                $pisteRouteur->router();
        }
    }

    private function introuvable(): void {
        http_response_code(404);
        echo 'Page introuvable';
    }
}