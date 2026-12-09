<?php

require_once __DIR__ . '/../Commun/Vue.php';

class PisteAjoutVue extends Vue
{
    public function afficher(array $genres, array $tags, array $groupes, array $erreurs = []): void
    {
        $this->debutContenu();
        ?>
        <div class="hero-banner">
            <div>
                <span class="hero-tag">Nouveau son</span>
                <h1>Publier un son</h1>
                <p>Partage ta création avec la communauté SoundWave.</p>
            </div>
        </div>

        <?php if (!empty($erreurs)): ?>
        <ul class="form-erreurs">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e((string) $erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

        <form class="form-panel" method="post" action="index.php?module=piste&amp;action=publier" enctype="multipart/form-data">

            <div class="form-group">
                <label for="id_groupe">Publier au nom du groupe *</label>
                <?php if (empty($groupes)): ?>
                    <p class="form-info">
                        Vous n'appartenez à aucun groupe.
                        <a class="form-lien" href="index.php?module=groupe&amp;action=creer">Créer un groupe</a>
                        avant de publier.
                    </p>
                <?php else: ?>
                    <select class="filter-select" name="id_groupe" id="id_groupe" required>
                        <option value="">-- Choisir un groupe --</option>
                        <?php foreach ($groupes as $groupe): ?>
                            <option value="<?= (int) $groupe['id_groupe'] ?>">
                                <?= e((string) $groupe['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="titre">Titre *</label>
                <input class="filter-input" type="text" name="titre" id="titre" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="filter-input" name="description" id="description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <p class="form-label">Genres *</p>
                <div class="library-chips">
                    <?php foreach ($genres as $genre): ?>
                        <label class="choice-chip">
                            <input type="checkbox" name="genres[]" value="<?= (int) $genre['id_genre'] ?>">
                            <span><?= e(ucfirst((string) $genre['nom'])) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <p class="form-label">Tags *</p>
                <div class="library-chips">
                    <?php foreach ($tags as $tag): ?>
                        <label class="choice-chip">
                            <input type="checkbox" name="tags[]" value="<?= (int) $tag['id_tag'] ?>">
                            <span><?= e(ucfirst((string) $tag['nom'])) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="fichier_audio">Fichier audio (MP3 uniquement) *</label>
                <input class="filter-input" type="file" name="fichier_audio" id="fichier_audio" accept=".mp3" required>
            </div>

            <button type="submit" class="btn-filter-submit">Publier</button>
        </form>
        <?php
        $this->afficherPage('SoundWave - Publier un son');
    }
}