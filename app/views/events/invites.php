
<?php
/** @var array $evenement */
/** @var array $invites */

$nomEvenement = $evenement['nom'] ?? 'notre événement';
$typeEvenement = $evenement['type'] ?? 'événement';
$themeEvenement = $evenement['theme'] ?? '';
$dateEvenement = $evenement['date_evenement'] ?? '';
$lieuEvenement = $evenement['lieu'] ?? '';
?>

<link rel="stylesheet" href="assets/css/style.css">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-contenu">

        <div class="dashboard dashboard-invites">

   <p class="dashboard-surtitre">TON ÉVÉNEMENT</p>

<h1>Gestion des invités</h1>

<span class="invite-evenement-nom">
    <?= htmlspecialchars($nomEvenement, ENT_QUOTES, 'UTF-8') ?>
</span>

<p class="invite-description">
    Ajoute et gère les invités de ton événement.
</p>

<h2 class="invite-section-titre">Ajouter un invité</h2>
    
<form method="POST"
      action="index.php"
      class="invite-form"
      id="inviteForm"
      data-evenement="<?= htmlspecialchars($nomEvenement, ENT_QUOTES, 'UTF-8') ?>"
      data-type="<?= htmlspecialchars($typeEvenement, ENT_QUOTES, 'UTF-8') ?>"
      data-theme="<?= htmlspecialchars($themeEvenement, ENT_QUOTES, 'UTF-8') ?>"
      data-date="<?= htmlspecialchars($dateEvenement, ENT_QUOTES, 'UTF-8') ?>"
      data-lieu="<?= htmlspecialchars($lieuEvenement, ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="action" value="creer_invite">
        <input type="hidden" name="id_evenement" value="<?= (int) $evenement['id_evenement'] ?>">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required>

        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email">

        <label for="telephone">Numéro de téléphone</label>
        <input type="tel" id="telephone" name="telephone" placeholder="06 12 34 56 78">

        <button type="submit" class="btn">
            Ajouter l'invité
        </button>

    </form>

    <hr>

    <h2 class="invite-section-titre">
    Liste des invités
    <span class="invite-compteur"><?= count($invites) ?></span>
</h2>

    <?php if (empty($invites)): ?>

        <p>Aucun invité pour le moment.</p>

    <?php else: ?>

       <?php foreach ($invites as $invite): ?>

    <article class="invite-card">

        <div class="invite-card-entete">
            <h3>
                <?= htmlspecialchars($invite['prenom'], ENT_QUOTES, 'UTF-8') ?>
                <?= htmlspecialchars($invite['nom'], ENT_QUOTES, 'UTF-8') ?>
            </h3>

            <span class="invite-statut statut-<?= htmlspecialchars($invite['statut_presence'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($invite['statut_presence'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <p>✉ <?= htmlspecialchars($invite['email'] ?: 'Non renseigné', ENT_QUOTES, 'UTF-8') ?></p>

        <p>☎ <?= htmlspecialchars($invite['telephone'] ?: 'Non renseigné', ENT_QUOTES, 'UTF-8') ?></p>

        <div class="invite-actions">

            <a class="invite-modifier"
               href="index.php?action=modifier_invite&id_invite=<?= (int) $invite['id_invite'] ?>&id_evenement=<?= (int) $evenement['id_evenement'] ?>">
                Modifier
            </a>

            <form method="POST" action="index.php"
                  onsubmit="return confirm('Supprimer cet invité ?');">

                <input type="hidden" name="action" value="supprimer_invite">
                <input type="hidden" name="id_invite" value="<?= (int) $invite['id_invite'] ?>">
                <input type="hidden" name="id_evenement" value="<?= (int) $evenement['id_evenement'] ?>">

                <button type="submit" class="invite-supprimer">
                    Supprimer
                </button>

            </form>

        </div>

    </article>

<?php endforeach; ?>
    <?php endif; ?>

    <a href="index.php?action=dashboard">Retour au tableau de bord</a>

        </div>

    </main>

</div>


<!-- FENÊTRE 1 : CONFIRMATION DE L'AJOUT -->

<div class="modal-overlay" id="confirmationModal">

    <div class="modal-content">

        <button type="button" class="modal-close" id="closeConfirmation">&times;</button>

        <h2>Ajouter cet invité ?</h2>

        <p>
            Es-tu sûre de vouloir ajouter
            <strong id="nomInviteConfirmation"></strong>
            à la liste des invités de ton événement ?
        </p>

        <div class="modal-actions">

            <button type="button" class="btn-secondary" id="cancelAdd">
                Annuler
            </button>

            <button type="button" class="btn" id="confirmAdd">
                Oui, ajouter
            </button>

        </div>

    </div>

</div>


<!-- FENÊTRE 2 : PROPOSITION D'ENVOI -->

<div class="modal-overlay" id="envoiModal">

    <div class="modal-content">

        <button type="button" class="modal-close" id="closeEnvoi">&times;</button>

        <h2>Invité ajouté avec succès ! 💗</h2>

        <p>
            Souhaites-tu envoyer une invitation personnalisée à
            <strong id="nomInviteEnvoi"></strong> ?
        </p>

        <div class="modal-actions">

            <button type="button" class="btn-secondary" id="noSend">
                Non, plus tard
            </button>

            <button type="button" class="btn" id="yesSend">
                Oui, envoyer
            </button>

        </div>

    </div>

</div>


<!-- FENÊTRE 3 : CHOIX DU MOYEN D'ENVOI -->

<div class="modal-overlay" id="choixEnvoiModal">

    <div class="modal-content">

        <button type="button" class="modal-close" id="closeChoix">&times;</button>

        <h2>Envoyer l'invitation ?</h2>

        <p>Comment souhaites-tu envoyer ton invitation ?</p>

        <div class="modal-actions modal-actions-vertical">

            <a href="#" class="btn" id="sendEmail">
                Envoyer par email
            </a>

            <a href="#" class="btn" id="sendSms">
                Envoyer par SMS
            </a>

        </div>
<p id="aucunContact" class="modal-info">
    Aucun email ou numéro de téléphone n'a été renseigné pour cet invité.
    Tu pourras ajouter ses coordonnées en cliquant sur Modifier.
</p>

<div class="modal-actions">
    <button type="button" class="btn-secondary" id="retourListe">
        Retour à la liste des invités
    </button>
</div>

    </div>

</div>


<script src="assets/js/invites.js" defer></script>