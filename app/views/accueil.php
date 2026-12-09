
<?php
// Vérifier si un utilisateur est connecté
$utilisateurConnecte = isset($_SESSION['utilisateur']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Event - Trouvez votre prochain événement</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>

<body>

   <?php include __DIR__ . '/layouts/navbar.php'; ?>


    <!-- INTRODUCTION -->
    <main>

        <section class="accueil-hero">

            <p class="surtitre">IMAGINEZ. ORGANISEZ. CÉLÉBREZ.</p>

            <h1>
                Les beaux moments<br>
                commencent ici.
            </h1>

            <p class="hero-description">
                Découvrez les événements autour de vous
                et imaginez vos propres moments inoubliables.
            </p>

            <a href="#evenements" class="btn-principal">
                Découvrir les événements
            </a>

        </section>


        <!-- ÉVÉNEMENTS PRÈS DE CHEZ VOUS -->
        <section class="section-evenements" id="evenements">

            <div class="section-titre">
                <div>
                    <p class="surtitre">À PROXIMITÉ</p>
                    <h2>Événements près de chez vous</h2>
                    <p>Découvrez ce qui se passe autour de vous.</p>
                </div>
            </div>


<!-- RECHERCHE -->
<form action="index.php#evenements" method="GET" class="form-recherche">

    <input type="hidden" name="action" value="accueil">

    <input
        type="text"
        name="recherche"
        placeholder="Votre ville ou code postal..."
        value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <select name="periode">
        <option value="3" <?= ($periode ?? '7') === '3' ? 'selected' : '' ?>>
            3 prochains jours
        </option>

        <option value="7" <?= ($periode ?? '7') === '7' ? 'selected' : '' ?>>
            7 prochains jours
        </option>

        <option value="month" <?= ($periode ?? '7') === 'month' ? 'selected' : '' ?>>
            Ce mois-ci
        </option>

        <option value="all" <?= ($periode ?? '7') === 'all' ? 'selected' : '' ?>>
            Tous les événements
        </option>
    </select>

    <button type="submit">Rechercher</button>

</form>

<!-- LISTE DES ÉVÉNEMENTS -->

<div class="evenements-grid">

    <!-- ÉVÉNEMENTS CRÉÉS PAR LES MEMBRES DE MY EVENT -->
    <?php if (!empty($evenementsPublics)): ?>

        <?php foreach ($evenementsPublics as $evenement): ?>

            <article class="evenement-card">

                <div class="evenement-image">
                    <span>Événement My Event</span>
                </div>

                <div class="evenement-infos">

                    <p class="evenement-date">
                        <?= !empty($evenement['date_evenement'])
                            ? date('d/m/Y', strtotime($evenement['date_evenement']))
                            : 'Date à venir' ?>
                    </p>

                    <h3>
                        <?= htmlspecialchars($evenement['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($evenement['ville'] ?? 'Ville non renseignée', ENT_QUOTES, 'UTF-8') ?>
                        <?php if (!empty($evenement['code_postal'])): ?>
                            (<?= htmlspecialchars($evenement['code_postal'], ENT_QUOTES, 'UTF-8') ?>)
                        <?php endif; ?>
                    </p>

                    <?php if (!empty($evenement['lieu'])): ?>
                        <p>
                            <?= htmlspecialchars($evenement['lieu'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                    <p>
                        <?= htmlspecialchars($evenement['type'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

    

    <!-- ÉVÉNEMENTS CULTURELS DE BORDEAUX -->
    <?php if (!empty($evenementsCulturels)): ?>

        <?php foreach ($evenementsCulturels as $evenement): ?>
            

            <article class="evenement-card">

                <div class="evenement-image">
                    <span>Événement culturel</span>
                </div>

                <div class="evenement-infos">

                    <p class="evenement-date">
                        <?= !empty($evenement['firstdate_begin'])
                            ? date('d/m/Y', strtotime($evenement['firstdate_begin']))
                            : 'Date à venir' ?>
                    </p>

                    <h3>
                        <?= htmlspecialchars($evenement['title_fr'] ?? 'Événement sans titre', ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($evenement['location_city'] ?? 'Bordeaux', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <?php if (!empty($evenement['location_address'])): ?>
                        <p>
                            <?= htmlspecialchars($evenement['location_address'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>


    <?php if (empty($evenementsPublics) && empty($evenementsCulturels)): ?>

        <p class="aucun-evenement">
            Aucun événement à venir pour le moment.
            Revenez bientôt découvrir les nouveautés !
        </p>

    <?php endif; ?>

</div>


</section>


        <!-- COMMUNAUTÉ MY EVENT -->
        <section class="section-communaute" id="communaute">

            <p class="surtitre">LA COMMUNAUTÉ MY EVENT</p>

            <h2>Des moments partagés, des souvenirs créés.</h2>

            <p>
                Découvrez les événements imaginés et publiés
                par les membres de notre communauté.
            </p>

            <div class="communaute-actions">

                <?php if ($utilisateurConnecte): ?>

                    <a href="index.php?action=creation_evenement" class="btn-principal">
                        Créer mon événement
                    </a>

                <?php else: ?>

                    <a href="index.php?action=inscription" class="btn-principal">
                        Rejoindre My Event
                    </a>

                <?php endif; ?>

            </div>

        </section>

    </main>


    <!-- PIED DE PAGE -->
    <footer class="accueil-footer">

        <a href="index.php" class="logo">my event.</a>

        <p>Imaginez vos plus beaux événements.</p>

        <div class="footer-liens">
            <a href="#">Mentions légales</a>
            <a href="#">Politique de confidentialité</a>
        </div>

        <p class="copyright">
            © <?= date('Y') ?> My Event. Tous droits réservés.
        </p>

    </footer>

</body>
</html>
