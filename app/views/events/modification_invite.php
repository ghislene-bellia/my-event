
<?php
/** @var array $evenement */
/** @var array $invite */
/** @var array $evenements */
?>

<link rel="stylesheet" href="assets/css/style.css">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-contenu">

        <div class="dashboard invite-edit-page">

            <p class="dashboard-surtitre">TON ÉVÉNEMENT</p>

            <h1>Modifier un invité</h1>

            <p class="invite-edit-event">
                Événement :
                <strong><?= htmlspecialchars($evenement['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
            </p>

            <form method="POST" action="index.php" class="invite-edit-form">

                <input type="hidden" name="action" value="modifier_invite">
                <input type="hidden" name="id_invite" value="<?= (int) $invite['id_invite'] ?>">
                <input type="hidden" name="id_evenement" value="<?= (int) $evenement['id_evenement'] ?>">

                <label for="nom">Nom</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($invite['nom'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="prenom">Prénom</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= htmlspecialchars($invite['prenom'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($invite['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="telephone">Numéro de téléphone</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    value="<?= htmlspecialchars($invite['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="statut_presence">Statut de présence</label>

                <select id="statut_presence" name="statut_presence">

                    <option value="en_attente"
                        <?= $invite['statut_presence'] === 'en_attente' ? 'selected' : '' ?>>
                        En attente
                    </option>

                    <option value="present"
                        <?= $invite['statut_presence'] === 'present' ? 'selected' : '' ?>>
                        Présent
                    </option>

                    <option value="absent"
                        <?= $invite['statut_presence'] === 'absent' ? 'selected' : '' ?>>
                        Absent
                    </option>

                </select>

                <button type="submit" class="btn">
                    Enregistrer les modifications
                </button>

            </form>

            <a class="invite-edit-back"
               href="index.php?action=invites&id=<?= (int) $evenement['id_evenement'] ?>">
                ← Retour à la liste des invités
            </a>

        </div>

    </main>

</div>
