<?php
    require_once __DIR__ . '/../Autorisations.php';
	require_once __DIR__ . '/../Template.php';
	require_once __DIR__ . '/../Xss.php';
    require_once __DIR__ . '/../Toast.php';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/toast.js"></script>
</head>
<body>
<header class="global-topbar">
    <div class="topbar-brand">
        <a href="index.php?module=piste&action=liste" class="logo">
            <span class="logo-badge">♫</span>
            <span>Sound<span>Wave</span></span>
            <?php if (Autorisations::estAdministrateur()): ?>
                <a href="index.php?module=utilisateur&amp;action=gestionAdministrateurs" class="btn-purple">Gérer les administrateurs</a>
            <?php endif; ?>
        </a>
    </div>

    <div class="topbar-center">
        <a href="index.php?module=piste&action=liste" class="btn-home-round" title="Accueil">⌂</a>
        <form class="global-search-form" method="get" action="index.php">
            <input type="hidden" name="module" value="piste">
            <input type="hidden" name="action" value="liste">
            <span class="search-icon">🔍</span>
            <input
                    type="text"
                    name="s"
                    class="global-search-input"
                    placeholder="Que souhaitez-vous écouter ? Titre, artiste, groupe, tag, genre..."
                    value="<?= e((string) ($_GET['s'] ?? '')) ?>"
            >
        </form>
    </div>

    <div class="topbar-auth">
        <?php if(!Autorisations::estConnecté()): ?>
        <a href="index.php?module=utilisateur&action=formulaireInscription" class="btn-ghost">Inscription</a>
        <a href="index.php?module=utilisateur&action=formulaireConnexion" class="btn-purple">Connexion</a>
        <?php else: ?>
        <a href="index.php?module=piste&action=mesPistes" class="btn-purple">Mes Pistes</a>
        <a href="index.php?module=groupe&action=creer" class="btn-purple">Créer un groupe</a>
        <a href="index.php?module=utilisateur&action=validationDeconnexion" class="btn-deconnexion">Deconnexion</a>
        <?php endif; ?>
    </div>
</header>

<div class="app-shell">
    <?php require __DIR__ . '/entete.php'; ?>

    <main class="main-panel">
        <?= $contenu ?>
    </main>
</div>

<?php require __DIR__ . '/pied.php'; ?>
<?php if(Toast::isToastSet()):?>
    <script id="toast-call">createToast({type: "<?=e($_SESSION['toast']['type']);?>", message: "<?=e($_SESSION['toast']['message']);?>"});</script>
    <?php Toast::removeToast();?>
<?php endif;?>
</body>
</html>