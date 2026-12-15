<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';

class CommentaireVue extends Vue
{
    public function afficherCommentaires(array $commentaires):string
    {
        $this->debutContenu();
        ?>
        <section class="detail-card">
            <h1>Commentaires - <?= count($commentaires)?></h1>
            <div class="div-liste-commentaires">
                <?php foreach ($commentaires as $commentaire): ?>
                    <div class="div-commentaire">
                        <div class="div-info-commentaire">
                            <a href="" class="profil-membre-commentaire">@<?= e((string) $commentaire['nom_utilisateur'])?></a>
                            <p class="date-commentaire"><<?= e((string) $commentaire['date_publication'])?>></p>
                        </div>
                        <div class="div-contenu-commentaire">
                            <p class="contenu-commentaire"><?= e((string) $commentaire['contenu'])?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
        return $this->finContenu();
    }
}