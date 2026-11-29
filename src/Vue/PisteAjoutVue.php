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
                <label for="id_genre">Genre * :</label>
                <select name="id_genre" id="id_genre" required>
                    <option value="">Choisir un genre</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= (int) $genre['id_genre'] ?>">
                            <?= e(ucfirst((string) $genre['nom'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="id_tag">Tag :</label>
                <select name="id_tag" id="id_tag" required>
                    <option value="">Aucun tag</option>
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?= (int) $tag['id_tag'] ?>">
                            <?= e(ucfirst((string) $tag['nom'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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
