<?php

require_once __DIR__ . '/../Commun/Vue.php';
require_once __DIR__ . '/../Commun/Csrf.php';

class PisteAjoutVue extends Vue
{
    public function afficher(array $genres, array $tags, array $erreurs = []): void
    {
        $this->debutContenu();
        ?>
        <h1>Publier un son</h1>

        <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e((string) $erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

        <form method="post" action="index.php?module=piste&amp;action=publier" enctype="multipart/form-data">

            <div>
                <label for="titre">Titre * :</label>
                <input type="text" name="titre" id="titre" required>
            </div>

            <div>
                <label for="description">Description :</label>
                <textarea name="description" id="description"></textarea>
            </div>

            <div>
                <p>Genres * :</p>
                <?php foreach ($genres as $genre): ?>
                    <label>
                        <input type="checkbox" name="genres[]" value="<?= (int) $genre['id_genre'] ?>">
                        <?= e(ucfirst((string) $genre['nom'])) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div>
                <p>Tags * :</p>
                <?php foreach ($tags as $tag): ?>
                    <label>
                        <input type="checkbox" name="tags[]" value="<?= (int) $tag['id_tag'] ?>">
                        <?= e(ucfirst((string) $tag['nom'])) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div>
                <div>
                    <label for="fichier_audio">Fichier audio (MP3 uniquement) * :</label>
                    <input type="file" name="fichier_audio" id="fichier_audio" accept=".mp3" required>
                </div>
            </div>

            <button type="submit">Publier</button>
        </form>
        <?php
        $this->afficherPage('SoundWave - Publier un son');
    }
}
