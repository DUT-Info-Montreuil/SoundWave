<?php

class Utilitaires {

    public static function initiale(?string $texte): string {
        $initiale = '';
        if (isset($texte)) {
            $initiale = mb_strtoupper(mb_substr($texte, 0, 1, 'UTF-8'), 'UTF-8');
        }
        return $initiale !== '' ? $initiale : '♪';
    }

    /**
     * Redirige la personne à "index.php" si la condition est validé.
     * @param bool $conditiondeRedirection condition à valider pour la redirection
     * @return void
     */
    public static function redirigerAccueilSi(bool $conditiondeRedirection, string $location = "index.php"):void{
        if($conditiondeRedirection){
            header('Location: ' . $location);
            exit();
        }
    }
}
