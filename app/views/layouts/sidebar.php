
<?php
$evenements = $evenements ?? [];
?>

<aside class="dashboard-sidebar">

    <p class="sidebar-titre">MON ESPACE</p>

    <a href="index.php?action=dashboard" class="sidebar-lien">
        Vue d'ensemble
    </a>

    <div class="sidebar-section">

        <p class="sidebar-titre">MES PROJETS</p>

        <?php if (!empty($evenements)): ?>

            <?php foreach ($evenements as $projet): ?>

                <a
                    href="index.php?action=invites&id=<?= (int) $projet['id_evenement'] ?>"
                    class="sidebar-projet"
                >
                    <?= htmlspecialchars($projet['nom'], ENT_QUOTES, 'UTF-8') ?>
                </a>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="sidebar-vide">Aucun projet</p>

        <?php endif; ?>

    </div>

    <a href="index.php?action=creation_evenement" class="sidebar-creer">
        + Nouveau projet
    </a>

    <a href="index.php?action=deconnexion" class="sidebar-deconnexion">
        Se déconnecter
    </a>

</aside>
