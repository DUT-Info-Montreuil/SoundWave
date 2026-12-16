
<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Utilitaires.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisations.php';

class PisteVue extends Vue{

    public function afficherAjoutPiste(
            array $genres,
            array $tags,
            array $groupes,
            array $erreurs = []
    ): void{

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

        <form class="form-panel"
              method="post"
              action="index.php?module=piste&amp;action=publier"
              enctype="multipart/form-data">

            <div class="form-group">

                <label for="id_groupe">
                    Publier au nom du groupe *
                </label>

                <?php if (empty($groupes)): ?>

                    <p class="form-info">

                        Vous n'appartenez à aucun groupe.

                        <a class="form-lien"
                           href="index.php?module=groupe&amp;action=creer">

                            Créer un groupe

                        </a>

                        avant de publier.

                    </p>

                <?php else: ?>

                    <select class="filter-select"
                            name="id_groupe"
                            id="id_groupe"
                            required>

                        <option value="">
                            -- Choisir un groupe --
                        </option>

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

                <input class="filter-input"
                       type="text"
                       name="titre"
                       id="titre"
                       required>

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <textarea class="filter-input"
                          name="description"
                          id="description"
                          rows="4"></textarea>

            </div>

            <div class="form-group">

                <p class="form-label">Genres *</p>

                <div class="library-chips">

                    <?php foreach ($genres as $genre): ?>

                        <label class="choice-chip">

                            <input type="checkbox"
                                   name="genres[]"
                                   value="<?= (int) $genre['id_genre'] ?>">

                            <span>
                                <?= e(ucfirst((string) $genre['nom'])) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="form-group">

                <p class="form-label">Tags *</p>

                <div class="library-chips">

                    <?php foreach ($tags as $tag): ?>

                        <label class="choice-chip">

                            <input type="checkbox"
                                   name="tags[]"
                                   value="<?= (int) $tag['id_tag'] ?>">

                            <span>
                                <?= e(ucfirst((string) $tag['nom'])) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="form-group">

                <label for="fichier_audio">
                    Fichier audio (MP3 uniquement) *
                </label>

                <input class="filter-input"
                       type="file"
                       name="fichier_audio"
                       id="fichier_audio"
                       accept=".mp3"
                       required>

            </div>

            <button type="submit" class="btn-filter-submit">
                Publier
            </button>

        </form>

        <?php

        $this->afficherPage('SoundWave - Publier un son');
    }

    public function afficherListePiste($pistes, $genres, $genreSelectionne, $tags, $tagSelectionne, ?int $idUtilisateur = null): void{

        $this->debutContenu();
        ?>

        <section class="hero-banner">

            <div>

                <span class="hero-tag">
                    À la une sur SoundWave
                </span>

                <h1>Découvrir de nouveaux sons</h1>

                <p>
                    Explorez les dernières pistes publiées sur SoundWave.
                </p>

            </div>

            <a href="#dernieres-pistes" class="hero-cta">
                Écouter maintenant
            </a>

        </section>

        <form class="search-filters-bar"
              method="get"
              action="index.php">

            <input type="hidden" name="module" value="piste">
            <input type="hidden" name="action" value="liste">

            <input type="text"
                   name="s"
                   class="filter-input"
                   placeholder="Rechercher : titre, artiste, groupe, tag, genre"
                   value="<?= e((string) ($_GET['s'] ?? '')) ?>">

            <select name="genre"
                    id="genre"
                    class="filter-select"
                    aria-label="Genre">

                <option value="">Tous les genres</option>

                <?php foreach ($genres as $genre): ?>

                    <option value="<?= e((string) $genre) ?>"
                            <?= $genreSelectionne === $genre ? 'selected' : '' ?>>

                        <?= e(ucfirst((string) $genre)) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <select name="tag" class="filter-select" aria-label="Tag">

                <option value="">Tous les tags</option>

                <?php foreach ($tags as $tag): ?>

                    <option value="<?= e((string) $tag) ?>"
                            <?= $tagSelectionne === $tag ? 'selected' : '' ?>>

                        <?= e(ucfirst((string) $tag)) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn-filter-submit">
                Filtrer
            </button>

        </form>

        <section id="dernieres-pistes">

            <div class="section-header">

                <h2 class="section-titre">
                    Dernières pistes publiées
                </h2>

            </div>

            <?php if (empty($pistes)): ?>

                <p class="message-vide">
                    Aucune piste publiée pour le moment
                </p>

            <?php else: ?>

                <ul class="pistes-liste">

                    <?php foreach ($pistes as $piste): ?>

                        <li class="piste-row piste-row-likes" id="piste-<?= (int) $piste['id_piste'] ?>">

                            <div class="piste-cover">

                                <?= e(Utilitaires::initiale($piste['titre'])) ?>

                            </div>

                            <div class="piste-infos">

                                <a class="piste-titre" href="index.php?module=piste&amp;action=detail&amp;id=<?= (int) $piste['id_piste'] ?>">

                                    <?= e((string) $piste['titre']) ?>

                                </a>

                            </div>


                            <div class="piste-sous-titre">

                                <span>
                                    <?= e((string) $piste['nombre_ecoutes']) ?>
                                    écoutes
                                </span>

                                <span>•</span>

                                <span class="badge-genre">

                                    <?= e((string) $piste['date_publication']) ?>

                                </span>

                            </div>

                            <div class="liste-like">

                                <?php if ($idUtilisateur !== null): ?>

                                    <form method="post"
                                          action="index.php?module=piste&amp;action=liker">

                                        <input type="hidden"
                                               name="csrf"
                                               value="<?= e(Csrf::jeton()) ?>">

                                        <input type="hidden"
                                               name="id_piste"
                                               value="<?= (int) $piste['id_piste'] ?>">

                                        <input type="hidden"
                                               name="retour"
                                               value="liste">

                                        <input type="hidden"
                                               name="genre"
                                               value="<?= e($genreSelectionne) ?>">

                                        <input type="hidden"
                                               name="tag"
                                               value="<?= e($tagSelectionne) ?>">

                                        <input type="hidden"
                                               name="s"
                                               value="<?= e((string) ($_GET['s'] ?? '')) ?>">

                                        <button type="submit"
                                                class="btn-like <?= $piste['est_likee'] ? 'like-actif' : '' ?>"
                                                title="<?= $piste['est_likee'] ? 'Retirer le J’aime' : 'Aimer la piste' ?>"
                                                aria-label="<?= $piste['est_likee'] ? 'Retirer le J’aime' : 'Aimer la piste' ?>"
                                                aria-pressed="<?= $piste['est_likee'] ? 'true' : 'false' ?>">

                                            <?= $piste['est_likee'] ? '♥' : '♡' ?>

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <a class="btn-like"
                                       href="index.php?module=utilisateur&amp;action=formulaireConnexion"
                                       title="Connectez-vous pour aimer cette piste"
                                       aria-label="Connectez-vous pour aimer cette piste">

                                        ♡

                                    </a>

                                <?php endif; ?>

                            </div>

                            <div class="piste-actions">

                                <a class="btn-ecouter"
                                   href="index.php?module=piste&amp;action=detail&amp;id=<?= (int) $piste['id_piste'] ?>">

                                    ▶ Écouter

                                </a>

                                <a class="btn-voir"
                                   href="index.php?module=piste&amp;action=detail&amp;id=<?= (int) $piste['id_piste'] ?>">

                                    Voir

                                </a>

                            </div>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </section>

        <?php

        $this->afficherPage('SoundWave - Accueil');
    }


    public function afficherDetailPiste(Piste $piste, array $auteurs, int $nbLikes, bool $estLikee, string $sectionCommentaires): void{

        $this->debutContenu();

        $idPiste = $piste->getIdPiste();

        $nomsAuteurs = array_map(static fn(array $a): string => (string) $a['nom'], $auteurs);

        $texteAuteurs = !empty($nomsAuteurs) ? implode(', ', $nomsAuteurs) : 'Artiste inconnu';
        ?>

        <div>

            <a href="index.php?module=piste&amp;action=liste"
               class="btn-voir">

                ← Retour aux pistes

            </a>

        </div>

        <section class="hero-banner detail-header">

            <div class="detail-header-main">

                <div class="detail-cover">

                    <?= e(Utilitaires::initiale($piste->getTitre())) ?>

                </div>

                <div>

                    <span class="hero-tag">

                        Piste audio • Publiée le

                        <?= e($piste->getDate_publication()) ?>

                    </span>

                    <h1><?= e($piste->getTitre()) ?></h1>

                    <p class="detail-auteurs">

                        Par <strong><?= e($texteAuteurs) ?></strong>

                    </p>

                    <div class="detail-badges">

                        <?php foreach ($piste->getGenres() as $genre): ?>

                            <span class="badge-genre">

                                <?= e((string) $genre['nom']) ?>

                            </span>

                        <?php endforeach; ?>

                        <?php foreach ($piste->getTags() as $tag): ?>

                            <span class="badge-tag">

                                #<?= e((string) $tag['nom']) ?>

                            </span>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </section>

        <?php if (isset($_SESSION['message_signalement'])): ?>

            <p class="message-signalement" role="status">

                <?= e($_SESSION['message_signalement']) ?>

            </p>

            <?php unset($_SESSION['message_signalement']); ?>

        <?php endif; ?>

        <section class="detail-card">

            <div class="detail-stats-actions">

                <div class="detail-stats">

                    <span>

                        🎧

                        <strong id="nombre-ecoutes">
                            <?= $piste->getNombre_ecoutes() ?>
                        </strong>

                        écoutes

                    </span>

                    <span>•</span>

                    <span>

                        ♥ <strong><?= $nbLikes ?></strong> J'aime

                    </span>

                </div>

                <?php if (Autorisations::estConnecté()): ?>

                    <div class="detail-actions-group">

                        <form method="post" action="index.php?module=piste&amp;action=liker">

                            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

                            <input type="hidden" name="id_piste" value="<?= $idPiste ?>">

                            <button type="submit" class="<?= $estLikee ? 'btn-purple' : 'btn-voir' ?>">

                                <?= $estLikee ? '♥ Retirer J\'aime' : 'J\'aime' ?>

                                (<?= $nbLikes ?>)

                            </button>

                        </form>

                        <a class="btn-signaler"
                           href="index.php?module=piste&amp;action=signaler&amp;id=<?= $idPiste ?>">

                            Signaler la piste

                        </a>

                    </div>

                <?php else: ?>

                    <p class="detail-login-hint">

                        <a href="index.php?module=utilisateur&amp;action=formulaireConnexion" class="piste-titre">

                            Connectez-vous

                        </a>

                        pour aimer, commenter ou signaler cette piste.

                    </p>

                <?php endif; ?>

            </div>

            <div class="detail-description">

                <h3>Description de la piste</h3>

                <p>

                    <?= $piste->getDescription() !== null && trim($piste->getDescription()) !== '' ? nl2br(e($piste->getDescription())) : 'Aucune description fournie pour cette piste.' ?>

                </p>

            </div>

        </section>

        <?php if (Autorisations::estConnecté()): ?>

            <section class="detail-card">

                <div class="div-publier-commentaire">

                    <form method="post" enctype="multipart/form-data" action="index.php?module=commentaire&amp;action=publier" class="form-commentaire">

                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

                        <input type="hidden" name="id_membre" value="<?= (int) $_SESSION['id_utilisateur'] ?>">

                        <input type="hidden" name="id_piste" value="<?= $idPiste ?>">

                        <div class="div-nv-contenu-commentaire">

                            <label for="contenu" class="label-commentaire">

                                Commentaire :

                            </label>

                            <input type="text" name="contenu" class="input-commentaire" id="contenu" required>

                            <button type="submit" class="submit-commentaire btn-purple">

                                Publier

                            </button>

                        </div>

                    </form>

                </div>

            </section>

        <?php endif; ?>

        <?= $sectionCommentaires ?>

        <?php

        $this->afficherPage('SoundWave - ' . $piste->getTitre(), ['piste' => $piste]);
    }


    public function afficherMesPistes(array $pistes): void{

        $this->debutContenu();
        ?>

        <div class="hero-banner">

            <div>

                <span class="hero-tag">Mon espace</span>

                <h1>Mes pistes publiées</h1>

            </div>

            <a class="hero-cta"
               href="index.php?module=piste&amp;action=publier">

                Publier un son

            </a>

        </div>

        <div class="table-panel">

            <table class="table-pistes">

                <thead>

                <tr>

                    <th>Titre</th>
                    <th>Groupe</th>
                    <th>Date de publication</th>
                    <th>Écoutes</th>
                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php foreach ($pistes as $piste): ?>

                    <tr>

                        <td>

                            <a class="table-lien" href="index.php?module=piste&amp;action=detail&amp;id=<?= (int) $piste['id_piste'] ?>">

                                <?= e($piste['titre']) ?>

                            </a>

                        </td>

                        <td><?= e($piste['nom_groupe']) ?></td>

                        <td><?= e($piste['date_publication']) ?></td>

                        <td><?= (int) $piste['nombre_ecoutes'] ?></td>

                        <td>

                            <form class="form-inline"
                                  method="post"
                                  action="index.php?module=piste&amp;action=supprimer">

                                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

                                <input type="hidden" name="id_piste" value="<?= (int) $piste['id_piste'] ?>">

                                <button type="submit" class="btn-supprimer">

                                    Supprimer

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <p class="lien-retour">

            <a class="btn-voir"
               href="index.php?module=piste&amp;action=liste">

                ← Retour à l'accueil

            </a>

        </p>

        <?php

        $this->afficherPage('Mes pistes');
    }

    public function afficherFormulaireSignalement(Piste $piste, array $erreurs = [], string $raison = ''): void{

        $this->debutContenu();

        $idPiste = $piste->getIdPiste();

        ?>

        <section class="hero-banner">

            <div>

                <span class="hero-tag">Modération</span>

                <h1>Signaler une piste</h1>

                <p>
                    Indiquez pourquoi cette piste vous semble inappropriée.
                </p>

            </div>

        </section>

        <section class="detail-card formulaire-signalement">

            <div>

                <h3>Piste concernée</h3>

                <p><?= e($piste->getTitre()) ?></p>

            </div>

            <?php if (!empty($erreurs)): ?>

                <ul class="form-erreurs" role="alert">

                    <?php foreach ($erreurs as $erreur): ?>

                        <li><?= e($erreur) ?></li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

            <form method="post" action="index.php?module=piste&amp;action=signaler&amp;id=<?= $idPiste ?>">

                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">

                <div class="signalement-champ">

                    <label for="raison">

                        Motif du signalement *

                    </label>

                    <textarea class="filter-input" name="raison" id="raison" rows="5" maxlength="500" placeholder="Expliquez pourquoi vous souhaitez signaler cette piste..." required><?= e($raison) ?></textarea>

                    <small>500 caractères maximum.</small>

                </div>

                <p class="form-info">

                    Le signalement sera enregistré uniquement
                    après confirmation.

                </p>

                <div class="detail-actions-group">

                    <button class="btn-signaler-confirmation"
                            type="submit">

                        Confirmer le signalement

                    </button>

                    <a class="btn-voir"
                       href="index.php?module=piste&amp;action=detail&amp;id=<?= $idPiste ?>">

                        Annuler

                    </a>

                </div>

            </form>

        </section>

        <?php

        $this->afficherPage('SoundWave - Signalement');
    }

    public function afficherErreur(int $code, string $message): void{

        http_response_code($code);

        $this->debutContenu();
        ?>

        <section class="hero-banner">

            <div>

                <span class="hero-tag">
                    Erreur <?= $code ?>
                </span>

                <h1><?= e($message) ?></h1>

            </div>

        </section>

        <section class="detail-card">

            <p>
                Impossible d'effectuer cette action.
            </p>

            <div>

                <a class="btn-voir"
                   href="index.php?module=piste&amp;action=liste">

                    ← Retour à l'accueil

                </a>

            </div>

        </section>

        <?php

        $this->afficherPage('SoundWave - Erreur');
    }

    public function afficherJson(int $code, array $donnees): void{
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8'); ?>
        <?= json_encode($donnees, JSON_UNESCAPED_UNICODE) ?><?php
    }
}
