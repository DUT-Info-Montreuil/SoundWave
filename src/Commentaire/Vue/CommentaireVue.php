<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Autorisations.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class CommentaireVue extends Vue
{
    public function afficherCommentaires(array $commentaires):string
    {
        $this->debutContenu();
        ?>
        <section class="detail-card" id="commentaires">
            <h1>Commentaires - <?= count($commentaires)?></h1>

            <?php if(isset($_SESSION['message_signalement_commentaire'])): ?>
                <p class="message-signalement" role="status"><?= e($_SESSION['message_signalement_commentaire']) ?></p>
                <?php unset($_SESSION['message_signalement_commentaire']); ?>
            <?php endif; ?>

            <div class="div-liste-commentaires">
                <?php foreach ($commentaires as $commentaire): ?>
                    <div class="div-commentaire">
                        <div class="div-info-commentaire">
                            <a href="" class="profil-membre-commentaire">@<?= e((string) $commentaire['nom_utilisateur'])?></a>
                            <p class="date-commentaire">&lt;<?= e((string) $commentaire['date_publication'])?>&gt;</p>
                        </div>
                        <div class="div-contenu-commentaire">
                            <p class="contenu-commentaire"><?= e((string) $commentaire['contenu'])?></p>
                        </div>
                        <?php if(Autorisations::estConnecté()):?>
                            <div class="div-action-commentaire">
                                <?php if(Autorisations::estConnectéEnAdmin() || $commentaire['id_membre'] === $_SESSION['id_utilisateur']):?>
                                    <a class="button-supprimer-commentaire btn-supprimer" href="index.php?module=commentaire&action=validationSuppression&id_commentaire=<?=$commentaire['id_commentaire']?>">Supprimer</a>
                                <?php endif; ?>
                                <!-- MODIFICATION EB : Redirection vers le formulaire de signalement -->
                                <a class="button-signaler-commentaire btn-signaler" href="index.php?module=commentaire&action=signaler&id_commentaire=<?=$commentaire['id_commentaire']?>">Signaler</a>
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

    public function afficherFormulaireSignalement(Commentaire $commentaire, array $erreurs = [], string $raison = ''):void
    {
        $this->debutContenu();
        $idCommentaire = $commentaire->getId_commentaire();
        $idPiste = $commentaire->getId_piste();
        ?>
        <section class="hero-banner">
            <div>
                <span class="hero-tag">Modération</span>
                <h1>Signaler un commentaire</h1>
                <p>Indiquez pourquoi ce commentaire vous semble inapproprié.</p>
            </div>
        </section>

        <section class="detail-card formulaire-signalement">
            <div>
                <h3>Commentaire concerné</h3>
                <p class="commentaire-concerne"><?= e($commentaire->getContenu()) ?></p>
            </div>

            <?php if(!empty($erreurs)): ?>
                <ul class="form-erreurs" role="alert">
                    <?php foreach($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="index.php?module=commentaire&action=signaler&id_commentaire=<?= $idCommentaire ?>">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <div class="signalement-champ">
                    <label for="raison">Motif du signalement *</label>
                    <textarea class="filter-input" name="raison" id="raison" rows="5" maxlength="500" placeholder="Expliquez pourquoi vous souhaitez signaler ce commentaire..." required><?= e($raison) ?></textarea>
                    <small>500 caractères maximum.</small>
                </div>

                <p class="form-info">Le signalement sera enregistré uniquement après confirmation.</p>

                <div class="detail-actions-group">
                    <button class="btn-signaler-confirmation" type="submit">Confirmer le signalement</button>
                    <a class="btn-voir" href="index.php?module=piste&action=detail&id=<?= $idPiste ?>#commentaires">Annuler</a>
                </div>
            </form>
        </section>
        <?php
        $this->afficherPage('SoundWave - Signalement commentaire');
    }
}