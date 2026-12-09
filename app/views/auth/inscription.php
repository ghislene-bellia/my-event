
<link rel="stylesheet" href="assets/css/style.css">

<form method="POST" action="">
    <input type="hidden" name="action" value="inscription">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <h1>Créer un compte</h1>

    <div>
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
    </div>

    <div>
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required>
    </div>

    <div>
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>

    <button type="submit">Créer mon compte</button>
</form>

<p>
    Déjà un compte ?
    <a href="index.php?action=connexion">Se connecter</a>
</p>
