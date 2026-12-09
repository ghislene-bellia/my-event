
<?php
$utilisateurConnecte = isset($_SESSION['utilisateur']);
?>

<header class="site-navbar">

    <a href="index.php" class="site-logo">my event.</a>

    <nav class="site-nav">
        <a href="index.php#evenements">Découvrir</a>
        <a href="index.php#communaute">La communauté</a>

        <?php if ($utilisateurConnecte): ?>

            <a href="index.php?action=dashboard" class="nav-compte">
                Mon espace
            </a>

        <?php else: ?>

            <a href="index.php?action=connexion" class="nav-compte">
                Connexion
            </a>

            <a href="index.php?action=inscription" class="nav-inscription">
                Créer un compte
            </a>

        <?php endif; ?>
    </nav>

</header>
