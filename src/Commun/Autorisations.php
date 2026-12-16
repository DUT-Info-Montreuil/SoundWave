<?php

require_once __DIR__ . '/BDD.php';

class Autorisations extends BDD{
    private static ?Autorisations $instance = null;

    private function __construct(){
        parent::__construct();
    }

    private static function getInstance():Autorisations{
        if(!isset(self::$instance)){
            self::$instance = new Autorisations;
        }
        return self::$instance;
    }

    /**
     * Vérifie si l'utilisateur est connecté.
     * @return bool Vrai si l'utilisateur est connecté, sinon Faux.
     */
    public static function estConnecté():bool{
        return (isset($_SESSION['jeton']) && isset($_SESSION['id_utilisateur']));
    }

    /**
     * Redirige la personne à "index.php" si la condition est validé.
     * @param bool $conditiondeRedirection condition à valider pour la redirection
     * @return void
     */
    public static function redirigerAccueilSi(bool $conditiondeRedirection):void{
        if($conditiondeRedirection){
            header('Location: index.php');
            exit();
        }
    }

    /**
     * Vérifie si l'utilisateur est connecté et s'il est Administrateur.
     * @return bool Vrai si l'utilisateur est connecté et s'il est un Administrateur, sinon Faux.
     */
    public static function estConnectéEnAdmin():bool{
        if(self::estConnecté()){
            $requete = self::getInstance()::$pdo->prepare("SELECT * FROM membre WHERE id_membre = ?");
            $requete->execute([$_SESSION['id_utilisateur']]);
            $resultat = $requete->fetch(PDO::FETCH_ASSOC);
            if($resultat['role'] === 'administrateur'){
                return true;
            }
        }
        return false;
    }
    public static function estAdministrateur(): bool {
        if (!self::estConnecté()) {
            return false;
        }

        $repo = new UtilisateurRepository();
        $utilisateur = $repo->findById((int) $_SESSION['id_utilisateur']);

        return $utilisateur !== null && $utilisateur->getRole() === 'administrateur';
    }
}