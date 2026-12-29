<?php

require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Vue.php';

class GroupeVue extends Vue{
    public function afficherFormulaireCreation(array $erreurs = []): void{
        $this->debutContenu();
        ?>
        <div class="hero-banner">
            <div>
                <span class="hero-tag">Communauté</span>
                <h1>Créer un groupe</h1>
                <p>Rassemble d'autres artistes et auditeurs autour de ton univers musical.</p>
            </div>
        </div>

        <?php if (!empty($erreurs)): ?>
        <ul class="form-erreurs">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e((string) $erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

        <form class="form-panel" method="post" action="index.php?module=groupe&amp;action=creer" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

            <div class="form-group">
                <label for="nom">Nom du groupe *</label>
                <input class="filter-input" type="text" name="nom" id="nom" required>
            </div>

            <div class="form-group">
                <label for="vignette">Vignette du groupe (optionnel, JPG, PNG, WEBP)</label>
                <input class="input-fichier" type="file" name="vignette" id="vignette" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="btn-filter-submit">Créer le groupe</button>
        </form>

        <p class="lien-retour">
            <a class="btn-voir" href="index.php?module=piste&amp;action=liste">← Retour</a>
        </p>
        <?php
        $this->afficherPage('Créer un groupe');
    }
}