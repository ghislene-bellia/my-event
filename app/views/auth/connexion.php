
<link rel="stylesheet" href="assets/css/style.css">

<form method="POST" action="">
    <input type="hidden" name="action" value="connexion">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <h1>Se connecter</h1>

    <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div>
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>

    <button type="submit">Se connecter</button>
</form>

<p>
    Pas encore de compte ?
    <a href="index.php?action=inscription">Créer un compte</a>
</p>
