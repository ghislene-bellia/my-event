
<?php

session_start();
// Générer un jeton CSRF si nécessaire
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/EvenementController.php';
require_once __DIR__ . '/../app/controllers/InviteController.php';
require_once __DIR__ . '/../app/models/AgendaExterne.php';

$authController = new AuthController($pdo);
$evenementController = new EvenementController($pdo);
$inviteController = new InviteController($pdo);
$agendaExterne = new AgendaExterne();

$message = '';
$action = $_POST['action'] ?? $_GET['action'] ?? 'accueil';
// Vérifier le jeton CSRF pour toutes les requêtes POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Requête refusée : jeton de sécurité invalide.');
    }
}

// TRAITEMENT DES FORMULAIRES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    // INSCRIPTION
    if ($action === 'inscription') {

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || $motDePasse === '') {
            $message = "Tous les champs sont obligatoires.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "L'adresse email n'est pas valide.";

        } else {
            $inscriptionReussie = $authController->inscrire(
                $nom,
                $prenom,
                $email,
                $motDePasse
            );

            if ($inscriptionReussie) {
                header('Location: index.php?action=connexion');
                exit;
            } else {
                $message = "Cette adresse email est déjà utilisée.";
            }
        }
    }
   

    // CONNEXION
    elseif ($action === 'connexion') {

        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        $utilisateur = $authController->connecter($email, $motDePasse);

        if ($utilisateur) {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = $utilisateur;

            header('Location: index.php?action=dashboard');
            exit;
        } else {
            $message = "Adresse e-mail ou mot de passe incorrect.";
        }
    }

    // CREATION D'UN EVENEMENT
    
    // ENREGISTRER UN EVENEMENT CREE AVEC LE MOODBOARD
    elseif ($action === 'enregistrer_moodboard') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $type = trim($_POST['evenement'] ?? '');
        $ambiance = trim($_POST['ambiance'] ?? '');
        $couleur = trim($_POST['couleur'] ?? '');
        $decoration = trim($_POST['decoration'] ?? '');
        $gateau = trim($_POST['gateau'] ?? '');
        $budgetTranche = trim($_POST['budget'] ?? '');
        $nombreInvites = (int) ($_POST['invites'] ?? 0);

        $prestataires = $_POST['prestataires'] ?? [];

        // Vérifier que les prestataires reçus sont bien une liste
        if (!is_array($prestataires)) {
            $prestataires = [];
        }

        $categoriesAutorisees = [
            'Pâtissier',
            'Traiteur',
            'Fleuriste',
            'Décorateur',
            'Photographe',
            'Vidéaste',
            'DJ',
            'Maquilleur',
            'Coiffeur',
            'Salle de réception',
            'Location de matériel',
            'Animateur'
        ];

        $prestataires = array_values(array_intersect(
            $prestataires,
            $categoriesAutorisees
        ));

        if (
            $nom !== '' &&
            $type !== '' &&
            $ambiance !== '' &&
            $couleur !== '' &&
            $decoration !== '' &&
            $gateau !== '' &&
            $budgetTranche !== '' &&
            $nombreInvites >= 1
        ) {
            $enregistrementReussi = $evenementController->creer(
                $nom,
                $type,
                null,
                null,
                $ambiance,
                $couleur,
                null,
                (int) $_SESSION['utilisateur']['id_utilisateur'],
                null,
                null,
                0,
                $budgetTranche,
                $nombreInvites,
                $ambiance,
                $decoration,
                $gateau,
                $prestataires
            );

            if ($enregistrementReussi) {
                header('Location: index.php?action=dashboard&enregistrement=ok');
                exit;
            }
        }

        header('Location: index.php?action=creation_evenement&erreur=enregistrement');
        exit;
    }

// CREATION D'UN EVENEMENT
elseif ($action === 'creer_evenement') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $nom = trim($_POST['nom'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $date = ($_POST['date_evenement'] ?? '') !== '' ? $_POST['date_evenement'] : null;
    $lieu = trim($_POST['lieu'] ?? '') ?: null;
    $theme = trim($_POST['theme'] ?? '') ?: null;
    $couleur = trim($_POST['couleur'] ?? '') ?: null;
    $budget = ($_POST['budget'] ?? '') !== '' ? (float) $_POST['budget'] : null;

    $ville = trim($_POST['ville'] ?? '');
    $codePostal = trim($_POST['code_postal'] ?? '');
    $estPublic = (int) ($_POST['est_public'] ?? 0);

    if (
        $nom !== '' &&
        $type !== '' &&
        $ville !== '' &&
        $codePostal !== '' &&
        in_array($estPublic, [0, 1], true)
    ) {
        $evenementController->creer(
            $nom,
            $type,
            $date,
            $lieu,
            $theme,
            $couleur,
            $budget,
            (int) $_SESSION['utilisateur']['id_utilisateur'],
            $ville,
            $codePostal,
            $estPublic
        );
    }

    header('Location: index.php?action=dashboard');
    exit;
}

  
// MODIFICATION D'UN EVENEMENT
elseif ($action === 'modifier_evenement') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $idEvenement = (int) ($_POST['id_evenement'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $date = ($_POST['date_evenement'] ?? '') !== '' ? $_POST['date_evenement'] : null;
    $lieu = trim($_POST['lieu'] ?? '') ?: null;
    $theme = trim($_POST['theme'] ?? '') ?: null;
    $couleur = trim($_POST['couleur'] ?? '') ?: null;
    $budget = ($_POST['budget'] ?? '') !== '' ? (float) $_POST['budget'] : null;

    $ville = trim($_POST['ville'] ?? '');
    $codePostal = trim($_POST['code_postal'] ?? '');
    $estPublic = (int) ($_POST['est_public'] ?? 0);

    if (
        $idEvenement > 0 &&
        $nom !== '' &&
        $type !== '' &&
        $ville !== '' &&
        $codePostal !== '' &&
        in_array($estPublic, [0, 1], true)
    ) {
        $evenementController->modifier(
            $idEvenement,
            $nom,
            $type,
            $date,
            $lieu,
            $theme,
            $couleur,
            $budget,
            (int) $_SESSION['utilisateur']['id_utilisateur'],
            $ville,
            $codePostal,
            $estPublic
        );
    }

    header('Location: index.php?action=dashboard');
    exit;
}

    // SUPPRESSION D'UN EVENEMENT
    elseif ($action === 'supprimer_evenement') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $idEvenement = (int) ($_POST['id_evenement'] ?? 0);

        if ($idEvenement > 0) {
            $evenementController->supprimer(
                $idEvenement,
                (int) $_SESSION['utilisateur']['id_utilisateur']
            );
        }

        header('Location: index.php?action=dashboard');
        exit;
    }

    // AJOUTER UN INVITE
    elseif ($action === 'creer_invite') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $idEvenement = (int) ($_POST['id_evenement'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
$telephone = trim($_POST['telephone'] ?? '') ?: null;

        $evenement = $evenementController->trouver(
            $idEvenement,
            (int) $_SESSION['utilisateur']['id_utilisateur']
        );

        if ($evenement && $nom !== '' && $prenom !== '') {
            $inviteController->creer(
    $nom,
    $prenom,
    $email,
    $telephone,
    $idEvenement
);
        }

        header('Location: index.php?action=invites&id=' . $idEvenement);
        exit;
    }

    // MODIFIER UN INVITE
    elseif ($action === 'modifier_invite') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $idInvite = (int) ($_POST['id_invite'] ?? 0);
        $idEvenement = (int) ($_POST['id_evenement'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
        $telephone = trim($_POST['telephone'] ?? '') ?: null;
        $statutPresence = $_POST['statut_presence'] ?? 'en_attente';

        $evenement = $evenementController->trouver(
            $idEvenement,
            (int) $_SESSION['utilisateur']['id_utilisateur']
        );

        $invite = $inviteController->trouver($idInvite, $idEvenement);

        if (
            $evenement &&
            $invite &&
            $nom !== '' &&
            $prenom !== '' &&
            in_array($statutPresence, ['en_attente', 'present', 'absent'], true)
        ) {
            $inviteController->modifier(
    $idInvite,
    $nom,
    $prenom,
    $email,
    $telephone,
    $statutPresence,
    $idEvenement
);
        }

        header('Location: index.php?action=invites&id=' . $idEvenement);
        exit;
    }

    // SUPPRIMER UN INVITE
    elseif ($action === 'supprimer_invite') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $idInvite = (int) ($_POST['id_invite'] ?? 0);
        $idEvenement = (int) ($_POST['id_evenement'] ?? 0);

        $evenement = $evenementController->trouver(
            $idEvenement,
            (int) $_SESSION['utilisateur']['id_utilisateur']
        );

        if ($evenement && $idInvite > 0) {
            $inviteController->supprimer($idInvite, $idEvenement);
        }

        header('Location: index.php?action=invites&id=' . $idEvenement);
        exit;
    }

    // SUPPRIMER SON COMPTE
    elseif ($action === 'supprimer_compte') {

        if (!isset($_SESSION['utilisateur'])) {
            header('Location: index.php?action=connexion');
            exit;
        }

        $idUtilisateur = (int) $_SESSION['utilisateur']['id_utilisateur'];

        if ($authController->supprimerCompte($idUtilisateur)) {
            session_unset();
            session_destroy();

            header('Location: index.php?action=inscription');
            exit;
        }

        $message = "Impossible de supprimer le compte pour le moment.";
    }
}

 // PAGE D'ACCUEIL : EVENEMENTS PUBLICS ET CULTURELS DE BORDEAUX
if ($action === 'accueil') {

    $recherche = trim($_GET['recherche'] ?? '');

    $periode = $_GET['periode'] ?? '7';

    if (!in_array($periode, ['3', '7', 'month', 'all'], true)) {
        $periode = '7';
    }

    $evenementsPublics = $evenementController->afficherPublics(
        $recherche !== '' ? $recherche : null,
        $periode
    );

    $evenementsCulturels = $agendaExterne->recupererEvenements($periode);

    require_once __DIR__ . '/../app/views/accueil.php';
    exit;
}

// DECONNEXION
if ($action === 'deconnexion') {

    session_unset();
    session_destroy();

    header('Location: index.php?action=connexion');
    exit;
}


// TABLEAU DE BORD
if ($action === 'dashboard') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $evenements = $evenementController->afficherParUtilisateur(
        (int) $_SESSION['utilisateur']['id_utilisateur']
    );

    require_once __DIR__ . '/../app/views/dashboard/index.php';
    exit;
}


// FORMULAIRE DE CREATION D'UN EVENEMENT
if ($action === 'creation_evenement') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    require_once __DIR__ . '/../app/views/events/constructeur.php';
    exit;
}


// FORMULAIRE DE MODIFICATION D'UN EVENEMENT
if ($action === 'modifier') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $idEvenement = (int) ($_GET['id'] ?? 0);

    $evenement = $evenementController->trouver(
        $idEvenement,
        (int) $_SESSION['utilisateur']['id_utilisateur']
    );

    if (!$evenement) {
        header('Location: index.php?action=dashboard');
        exit;
    }
    $evenements = $evenementController->afficherParUtilisateur(
    (int) $_SESSION['utilisateur']['id_utilisateur']
);

    require_once __DIR__ . '/../app/views/events/modification.php';
    exit;
}


// AFFICHER LES INVITES D'UN EVENEMENT
if ($action === 'invites') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $idEvenement = (int) ($_GET['id'] ?? 0);

    $evenement = $evenementController->trouver(
        $idEvenement,
        (int) $_SESSION['utilisateur']['id_utilisateur']
    );

    if (!$evenement) {
        header('Location: index.php?action=dashboard');
        exit;
    }
$invites = $inviteController->afficherParEvenement($idEvenement);

$evenements = $evenementController->afficherParUtilisateur(
    (int) $_SESSION['utilisateur']['id_utilisateur']
);

require_once __DIR__ . '/../app/views/events/invites.php';
exit;
}


// FORMULAIRE DE MODIFICATION D'UN INVITE
if ($action === 'modifier_invite') {

    if (!isset($_SESSION['utilisateur'])) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $idInvite = (int) ($_GET['id_invite'] ?? 0);
    $idEvenement = (int) ($_GET['id_evenement'] ?? 0);

    $evenement = $evenementController->trouver(
        $idEvenement,
        (int) $_SESSION['utilisateur']['id_utilisateur']
    );

    $invite = $inviteController->trouver($idInvite, $idEvenement);

    if (!$evenement || !$invite) {
        header('Location: index.php?action=dashboard');
        exit;
    }
    $evenements = $evenementController->afficherParUtilisateur(
    (int) $_SESSION['utilisateur']['id_utilisateur']
);

    require_once __DIR__ . '/../app/views/events/modification_invite.php';
    exit;
}


// CONNEXION ET INSCRIPTION
if ($action === 'connexion') {

    require_once __DIR__ . '/../app/views/auth/connexion.php';

} else {

    require_once __DIR__ . '/../app/views/auth/inscription.php';
}
