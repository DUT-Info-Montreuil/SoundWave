<?php

require_once __DIR__ . '/../Vue/GroupeAjoutVue.php';
require_once __DIR__ . '/../Modele/GroupeRepository.php';
require_once __DIR__ . '/../Controleur/GroupeControleur.php';

require_once __DIR__ . '/../Piste/PisteRouteur.php';
require_once __DIR__ . '/../Utilisateur/UtilisateurRouteur.php';

class Routeur{

    public function diriger(array $query): void
    {
        $module = isset($query['module']) ? (string) $query['module'] : 'piste';
        $action = isset($query['action']) ? (string) $query['action'] : 'liste';

        switch($module){
            case 'tamèreEnzo':
                $utilisateurRouteur = new UtilisateurRouteur();
                $utilisateurRouteur->router();
                break;
            case 'tamèremakisan':

                break;
            default:
                $pisteRouteur = new PisteRouteur();
                $pisteRouteur->router();

        }

        if ($module === 'groupe') {
            $groupeRepo = new GroupeRepository();
            $groupeAjoutVue = new GroupeVue();
            $controleur = new GroupeControleur($groupeRepo, $groupeAjoutVue);

            match ($action) {
                'creer' => $controleur->creer(),
                default => $this->introuvable(),
            };
            return;
        }
        $this->introuvable();
    }

    private function introuvable(): void
    {
        http_response_code(404);
        echo 'Page introuvable';
    }
}