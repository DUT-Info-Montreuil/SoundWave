<?php

require_once __DIR__ . '/Template.php';

abstract class Vue
{
    protected function debutContenu()
    {
        ob_start();
    }

    protected function finContenu():string
    {
        $contenu = ob_get_clean();
        if ($contenu === false)
            $contenu = '';
        return $contenu;
    }

    protected function afficherPage(string $titre, array $contexte = [])
    {
        $contenu = $this->finContenu();
        Template::afficher($titre, $contenu, $contexte);
    }
}