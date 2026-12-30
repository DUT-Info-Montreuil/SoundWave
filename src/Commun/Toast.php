<?php
class Toast{

    /**
     * Unset le toast.
     *
     */
    public static function removeToast(): void
    {
        unset($_SESSION['toast']);
    }

    public static function errorToastStopRedirection(string $type, string $message, string $page = "index.php"): void
    {
        self::removeToast();
        self::setToast($type, $message);
        Utilitaires::redirigerAccueilSi(true, $page);
    }

    /**
     * Mettre un toast.
     * @return bool Vrai si le toast a été appliqué, si un toast éxiste déjà alors faux.
     */
    public static function setToast(string $type, string $message, bool $forcer = false): bool
    {
        if ($forcer) {
            self::removeToast();
        }

        if (!self::isToastSet()) {
            $_SESSION['toast']['type'] = $type;
            $_SESSION['toast']['message'] = $message;
            return true;
        }
        return false;
    }

    /**
     * Vérifie si un toast éxiste.
     * @return bool Vrai si un toast éxiste, sinon faux.
     */
    public static function isToastSet(): bool
    {
        return isset($_SESSION['toast']);
    }
}
?>