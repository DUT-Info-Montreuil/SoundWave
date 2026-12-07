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

    public static function estConnecté():bool{
        return (isset($_SESSION['jeton']) && isset($_SESSION['id_utilisateur']));
    }

    public static function redirigerAccueilSi(bool $conditiondeRedirection):void{
        if($conditiondeRedirection){
            header('Location: index.php?module=piste&action=liste');
            exit();
        }
    }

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
}