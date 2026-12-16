<?php
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Vue.php';

class UtilisateurVue extends Vue{

	public function formulaireInscription(): void {
		$this->debutContenu();
		?>
        <section class="section-forms">
            <form method="post" enctype="multipart/form-data" action="index.php?module=utilisateur&action=inscrire" class="form-inscription">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <div class="div-nom">
                    <label for="nom">Nom : </label>
                    <input type="text" name="nom" required>
                </div>
                <div class="div-email">
                    <label for="email">Email : </label>
                    <input type="email" name="email" required>
                </div>
                <div class="div-mdp">
                    <label for="mot_de_passe">Mot de passe : </label>
                    <input type="password" name="mot_de_passe" required>
                </div>
                <div class="div-submit">
                    <button type="submit" class="btn-purple">S'inscrire</button>
                </div>
            </form>
        </section>
		<?php
		$this->afficherPage('Inscription');
	}

	public function formulaireConnexion(): void {
		$this->debutContenu();
		?>
        <section class="section-forms">
            <form method="post" enctype="multipart/form-data" action="index.php?module=utilisateur&action=connecter" class="form-connexion">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <div class="div-email">
                    <label for="email">Email : </label>
                    <input type="email" name="email" required>
                </div>
                <div class="div-mpd">
                    <label for="mot_de_passe">Mot de passe : </label>
                    <input type="password" name="mot_de_passe" required>
                </div>
                <div class="div-submit">
                    <button type="submit" class="btn-purple">Se connecter</button>
                </div>
            </form>
		</section>
		<?php
		$this->afficherPage('Connexion');
	}

    public function validationDeconnexion():void {
        $this->debutContenu();
        ?>
        <section class="section-forms">
            <form method="post" enctype="multipart/form-data" action="index.php?module=utilisateur&action=deconnecter" class="form-deconnexion">
                <div class="div-submit">
                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                    <button type="submit" class="btn-deconnexion">Se Déconnecter</button>
                </div>
            </form>
            <a href="index.php?module=piste&action=liste" class="btn-ghost btn-cancel">Rester connecté</a>
        </section>
        <?php
        $this->afficherPage('Deconnexion');
    }
    public function afficherGestionAdministrateurs(array $membres, int $idConnecte): void {
        $this->debutContenu();
        ?>
        <div class="hero-banner">
            <div>
                <span class="hero-tag">Administration</span>
                <h1>Gestion des administrateurs</h1>
                <p>Nomme ou retire les droits d'administration des membres.</p>
            </div>
        </div>

        <div class="table-panel">
            <table class="table-pistes">
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle actuel</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($membres as $membre): ?>
                    <tr>
                        <td class="cell-principale"><?= e($membre->getNom()) ?></td>
                        <td><?= e($membre->getEmail()) ?></td>
                        <td>
                        <span class="badge-role <?= $membre->getRole() === 'administrateur' ? 'badge-role-admin' : '' ?>">
                            <?= e($membre->getRole()) ?>
                        </span>
                        </td>
                        <td>
                            <?php if ($membre->getId_membre() === $idConnecte): ?>
                                <span class="texte-discret">Votre compte</span>
                            <?php elseif ($membre->getRole() === 'membre'): ?>
                                <form class="form-inline" method="post" action="index.php?module=utilisateur&amp;action=changerRole">
                                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                                    <input type="hidden" name="id_membre" value="<?= (int) $membre->getId_membre() ?>">
                                    <input type="hidden" name="role" value="administrateur">
                                    <button type="submit" class="btn-nommer">Nommer administrateur</button>
                                </form>
                            <?php else: ?>
                                <form class="form-inline" method="post" action="index.php?module=utilisateur&amp;action=changerRole">
                                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                                    <input type="hidden" name="id_membre" value="<?= (int) $membre->getId_membre() ?>">
                                    <input type="hidden" name="role" value="membre">
                                    <button type="submit" class="btn-supprimer">Retirer les droits admin</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($membre->getId_membre() === $idConnecte): ?>
                                <span class="texte-discret">Votre compte</span>
                            <?php else: ?>
                                <form class="form-inline" method="post" action="index.php?module=utilisateur&amp;action=supprimer">
                                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                                    <input type="hidden" name="id_membre" value="<?= (int) $membre->getId_membre() ?>">
                                    <button type="submit" class="btn-supprimer">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="lien-retour">
            <a class="btn-voir" href="index.php?module=piste&amp;action=liste">← Retour à l'accueil</a>
        </p>
        <?php
        $this->afficherPage('Gestion des administrateurs');
    }
}

?>