<?php
// Vérifier que l'utilisateur est connecté
$utilisateur = $_SESSION['utilisateur'];

// Récupérer les événements transmis par le contrôleur
$evenements = $evenements ?? [];
?>

<link rel="stylesheet" href="assets/css/style.css">

<!-- NAVBAR COMMUNE -->
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- CONTENU PRINCIPAL -->
    <main class="dashboard-contenu" id="accueil-dashboard">

        <section class="dashboard-bienvenue">

            <p class="dashboard-surtitre">TON ESPACE PERSONNEL</p>

            <h1>Bienvenue, <?= htmlspecialchars($utilisateur['prenom'], ENT_QUOTES, 'UTF-8') ?>.</h1>

            <p>
                Retrouve ici tous tes projets et donne vie à tes prochains événements.
            </p>

            <a href="index.php?action=creation_evenement" class="dashboard-bouton">
                Imaginer un événement
            </a>

        </section>


        <!-- MES EVENEMENTS -->
        <section class="dashboard-projets">

            <div class="dashboard-section-titre">
                <div>
                    <p class="dashboard-surtitre">TES CRÉATIONS</p>
                    <h2>Mes événements</h2>
                </div>

                <span><?= count($evenements) ?> projet(s)</span>
            </div>


            <?php if (empty($evenements)): ?>

                <div class="dashboard-vide">
                    <h3>Ton premier événement commence ici.</h3>
                    <p>Imagine ton univers et crée ton premier moodboard.</p>

                    <a href="index.php?action=creation_evenement" class="dashboard-bouton">
                        Créer mon premier événement
                    </a>
                </div>

            <?php else: ?>

                <div class="dashboard-grille">

                    <?php foreach ($evenements as $evenement): ?>

                        <article
                            class="dashboard-carte"
                            id="evenement-<?= (int) $evenement['id_evenement'] ?>"
                        >

                          

<?php
$palettes = [
    'Beige et blanc' => ['#e9dfd2', '#f8f5ef', '#c9b9a5'],
    'Rose poudré' => ['#e8c4c7', '#f7e8e8', '#c58e99'],
    'Terracotta' => ['#bd765c', '#e7b59d', '#a6533d'],
    'Vert sauge' => ['#a8b5a0', '#dce3d6', '#788b75']
];

$couleurChoisie = $evenement['couleur'] ?? 'Beige et blanc';
$couleurs = $palettes[$couleurChoisie] ?? $palettes['Beige et blanc'];
?>

<div class="dashboard-carte-visuel">

    <span class="dashboard-type">
        <?= htmlspecialchars($evenement['type'], ENT_QUOTES, 'UTF-8') ?>
    </span>

    <div class="mini-moodboard">

        <div class="mini-moodboard-haut">
            <span class="mini-emoji">✦</span>
            <span class="mini-ambiance">
                <?= htmlspecialchars($evenement['ambiance'] ?? 'Mon univers', ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="mini-moodboard-bas">

            <div class="mini-couleurs">
                <?php foreach ($couleurs as $couleur): ?>
                    <span class="pastille-couleur"
                        style="background-color: <?= htmlspecialchars($couleur, ENT_QUOTES, 'UTF-8') ?>">
                    </span>
                <?php endforeach; ?>
            </div>

            <div class="mini-details">
                <span>❀ <?= htmlspecialchars($evenement['decoration'] ?? 'Décoration', ENT_QUOTES, 'UTF-8') ?></span>
                <span>♡ <?= htmlspecialchars($evenement['gateau'] ?? 'Gâteau', ENT_QUOTES, 'UTF-8') ?></span>
            </div>

        </div>

    </div>
</div>


                            <div class="dashboard-carte-infos">

                                <h3>
                                    <?= htmlspecialchars($evenement['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p>
                                    Thème :
                                    <?= htmlspecialchars($evenement['theme'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p>
                                    Date :
                                    <?= htmlspecialchars($evenement['date_evenement'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p>
                                    Lieu :
                                    <?= htmlspecialchars($evenement['lieu'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <p>
                                    Budget :
                                    <?= htmlspecialchars($evenement['budget'] ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?> €
                                </p>

                                <div class="dashboard-carte-actions">

                                    <a href="index.php?action=modifier&id=<?= (int) $evenement['id_evenement'] ?>">
                                        Modifier
                                    </a>

                                    <a href="index.php?action=invites&id=<?= (int) $evenement['id_evenement'] ?>">
                                        Mes invités
                                    </a>

                                </div>

                                <form
                                    method="POST"
                                    action="index.php"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet événement et ses invités ?');"
                                >

                                    <input type="hidden" name="action" value="supprimer_evenement">

                                    <input
                                        type="hidden"
                                        name="id_evenement"
                                        value="<?= (int) $evenement['id_evenement'] ?>"
                                    >

                                    <button type="submit" class="dashboard-supprimer">
                                        Supprimer le projet
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>


        <!-- SUPPRESSION DU COMPTE -->
        <section class="dashboard-compte">

            <h2>Gestion de mon compte</h2>

            <p>
                Tu peux supprimer définitivement ton compte et toutes les données associées.
            </p>

            <form
                method="POST"
                action="index.php"
                onsubmit="return confirm('Attention ! Ton compte, tes événements et tes invités seront définitivement supprimés. Continuer ?');"
            >

                <input type="hidden" name="action" value="supprimer_compte">

                <button type="submit">
                    Supprimer définitivement mon compte
                </button>

            </form>

        </section>

    </main>

</div>
