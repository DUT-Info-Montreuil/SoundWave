<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Autorisations.php';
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
                        <?php if(Autorisations::estConnecté()):?>
                        <div class="div-action-commentaire">
                            <?php if(Autorisations::estConnectéEnAdmin() || $commentaire['id_membre'] === $_SESSION['id_utilisateur']):?>
                            <a class="button-supprimer-commentaire btn-supprimer" href="index.php?module=commentaire&action=validationSuppression&id_commentaire=<?=$commentaire['id_commentaire']?>">Supprimer</a>
                            <?php endif; ?>
                            <a class="button-signaler-commentaire btn-purple" href="index.php?module=commentaire&action=validationSuppression&id_commentaire=<?=$commentaire['id_commentaire']?>">Signaler</a>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
        return $this->finContenu();
    }

    public function afficherValidationSuppression(int $id_commentaire, int $id_piste, string $contenu)
    {
        $this->debutContenu();
        ?>
        <section class="section-forms">
            <div class="">
                <h1>Le commentaire contient :</h1>
                <p>"<?= e($contenu) ?>"</p>
            </div>
            <br>
            <form method="post" enctype="multipart/form-data" action="index.php?module=commentaire&action=supprimerCommentaire" class="form-supprimmer-commentaire">
                <div class="div-submit">
                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                    <input type="hidden" name="id_commentaire" value="<?= $id_commentaire ?>">
                    <button type="submit" class="btn-deconnexion">Supprimer</button>
                </div>
            </form>
            <a href="index.php?module=piste&action=detail&id=<?= $id_piste ?>" class="btn-ghost btn-cancel">Laisser</a>
        </section>
        <?php
        $this->afficherPage('Supprimer votre commentaire');
    }
}