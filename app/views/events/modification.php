
<?php
/** @var array $evenement */
?>

<link rel="stylesheet" href="assets/css/style.css">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-contenu">

        <h1>Modifier mon événement</h1>

        <p>Tu peux modifier les informations de ton événement ci-dessous.</p>
<form method="POST" action="index.php" class="evenement-form">

            <input type="hidden" name="action" value="modifier_evenement">

            <input
                type="hidden"
                name="id_evenement"
                value="<?= (int) $evenement['id_evenement'] ?>"
            >

            <div>
                <label for="nom">Nom de l'événement</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    maxlength="100"
                    value="<?= htmlspecialchars($evenement['nom'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div>
                <label for="type">Type d'événement</label>
                <select id="type" name="type" required>
                    <?php foreach (['Mariage', 'Anniversaire', 'Baby shower', 'Baptême', 'Autre'] as $type): ?>
                        <option
                            value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $evenement['type'] === $type ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="date_evenement">Date</label>
                <input
                    type="date"
                    id="date_evenement"
                    name="date_evenement"
                    value="<?= htmlspecialchars($evenement['date_evenement'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="lieu">Lieu</label>
                <input
                    type="text"
                    id="lieu"
                    name="lieu"
                    maxlength="150"
                    value="<?= htmlspecialchars($evenement['lieu'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="ville">Ville</label>
                <input
                    type="text"
                    id="ville"
                    name="ville"
                    maxlength="100"
                    value="<?= htmlspecialchars($evenement['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div>
                <label for="code_postal">Code postal</label>
                <input
                    type="text"
                    id="code_postal"
                    name="code_postal"
                    maxlength="10"
                    value="<?= htmlspecialchars($evenement['code_postal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div>
                <label for="theme">Thème</label>
                <input
                    type="text"
                    id="theme"
                    name="theme"
                    value="<?= htmlspecialchars($evenement['theme'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="couleur">Couleur</label>
                <input
                    type="text"
                    id="couleur"
                    name="couleur"
                    value="<?= htmlspecialchars($evenement['couleur'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="budget">Budget (€)</label>
                <input
                    type="number"
                    id="budget"
                    name="budget"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars((string) ($evenement['budget'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div>
                <label for="est_public">Visibilité de mon événement</label>
                <select id="est_public" name="est_public" required>
                    <option value="0" <?= (int) $evenement['est_public'] === 0 ? 'selected' : '' ?>>
                        Privé
                    </option>
                    <option value="1" <?= (int) $evenement['est_public'] === 1 ? 'selected' : '' ?>>
                        Public
                    </option>
                </select>
                <p>Un événement public pourra apparaître sur la page d'accueil de My Event.</p>
            </div>

            <button type="submit" class="btn">
                Enregistrer les modifications
            </button>

        </form>

        <a href="index.php?action=dashboard">Retour au tableau de bord</a>

    </main>

</div>
