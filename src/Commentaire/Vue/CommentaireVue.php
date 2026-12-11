<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';

class CommentaireVue extends Vue
{
    /**
     * Affiche le formulaire pour publier un commentaire.
     * @return void
     */
    public function formulaireCommentaire(): void {
        $this->debutContenu();
        ?>
        <section >
            <form method="post" enctype="multipart/form-data" action="index.php?module=commentaire&action=publier" class="form-commentaire">
                <input type="hidden" name="id_membre" value="<?= $_SESSION['id_utilisateur'] ?>">
                <input type="hidden" name="id_piste" value="<?= $_GET['id'] ?>">
                <div class="div-contenu-commentaire">
                    <label for="contenu">Commentaire : </label>
                    <input type="text" name="contenu" required>
                    <button type="submit" class="btn-purple">Publier</button>
                </div>
            </form>
        </section>
        <?php
        $this->afficherPage('Publier un commentaire');
    }
}