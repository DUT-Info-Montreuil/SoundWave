<?php

require_once __DIR__ . '/../Commun/Xss.php';
require_once __DIR__ . '/../Commun/Csrf.php';
require_once __DIR__ . '/../Commun/Vue.php';

class GroupeAjoutVue extends Vue
{
    public function afficher(array $erreurs = []): void
    {
        $this->debutContenu();
        ?>
        <h1>Créer un groupe</h1>

        <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e((string) $erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

        <form method="post" action="index.php?module=groupe&amp;action=creer">
            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

            <div>
                <label for="nom">Nom du groupe * :</label>
                <input type="text" name="nom" id="nom" required>
            </div>

            <button type="submit">Créer le groupe</button>
        </form>

        <p><a href="index.php?module=piste&amp;action=liste">Retour</a></p>
        <?php
        $this->afficherPage('Créer un groupe');
    }
}