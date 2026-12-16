
<?php

require_once __DIR__ . '/../Utilitaires.php';
require_once __DIR__ . '/../Csrf.php';

$piste = $contexte['piste'] ?? null;

?>

<footer class="player-bar">

    <div class="player-now">

        <span class="player-thumb">

            <?php if (isset($piste)) : ?>

                <?= e(Utilitaires::initiale($piste->getTitre())) ?>

            <?php else : ?>

                <?= '♪' ?>

            <?php endif ?>

        </span>

        <?php if (!isset($piste)): ?>

            <div>

                <div class="player-track-name">
                    SoundWave Player
                </div>

                <div>
                    Sélectionnez une piste à écouter
                </div>

            </div>

        <?php endif ?>

    </div>

    <?php if (isset($piste)) : ?>

        <div class="player-controls">
            <div class="player-buttons">

                <button>⏮</button>

                <button onclick="reculer()">⟲</button>

                <button class="player-play-btn" id="playbutton" onclick="jouer()">▶</button>

                <button onclick="avancer()">⟳</button>

                <button>⏭</button>

            </div>

            <div class="player-progress">

                <span id="progression">0:00</span>

                <div class="progress-track">

                    <div class="progress-fill" id="progress-fill"></div>

                </div>

                <span id="max-duration">0:00</span>

            </div>
            <audio id="player"
                   src="../data/pistes/<?= e($piste->getFichier_audio()) ?>"
                   data-id-piste="<?= $piste->getIdPiste() ?>"
                   data-csrf="<?= e(Csrf::jeton()) ?>">
            </audio>
        </div>

        <div class="volume-controls">

            <div class="volume-void"></div>

            <div class="volume-track">

                <div class="volume-fill"
                     id="volume-fill">
                </div>

            </div>

            <span id="volume"></span>

        </div>

    <?php endif; ?>

</footer>

<script src="js/lecteur.js"></script>
