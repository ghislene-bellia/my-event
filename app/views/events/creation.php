
<link rel="stylesheet" href="assets/css/style.css">

<h1>Créer mon événement</h1>

<p>Remplis les informations pour commencer à organiser ton événement.</p>

<form method="POST" action="index.php">

<input type="hidden" name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    
    <input type="hidden" name="action" value="creer_evenement">

    <div>
        <label for="nom">Nom de mon événement</label>
        <input
            type="text"
            id="nom"
            name="nom"
            maxlength="100"
            placeholder="Exemple : Mon mariage"
            required
        >
    </div>

    <div>
        <label for="type">Type d'événement</label>
        <select id="type" name="type" required>
            <option value="">Choisir un événement</option>
            <option value="Mariage">Mariage</option>
            <option value="Anniversaire">Anniversaire</option>
            <option value="Baby shower">Baby shower</option>
            <option value="Baptême">Baptême</option>
            <option value="Autre">Autre</option>
        </select>
    </div>

    <div>
        <label for="date_evenement">Date de l'événement</label>
        <input type="date" id="date_evenement" name="date_evenement">
    </div>

    <div>
        <label for="lieu">Lieu</label>
        <input
            type="text"
            id="lieu"
            name="lieu"
            maxlength="150"
            placeholder="Exemple : Château de la mairie"
        >
    </div>

    <div>
        <label for="ville">Ville</label>
        <input
            type="text"
            id="ville"
            name="ville"
            maxlength="100"
            placeholder="Exemple : Bordeaux"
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
            placeholder="Exemple : 33000"
            required
        >
    </div>

    <div>
        <label for="theme">Thème</label>
        <input
            type="text"
            id="theme"
            name="theme"
            maxlength="50"
            placeholder="Exemple : Bohème"
        >
    </div>

    <div>
        <label for="couleur">Couleur principale</label>
        <input
            type="text"
            id="couleur"
            name="couleur"
            maxlength="30"
            placeholder="Exemple : Rose poudré"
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
            placeholder="Exemple : 3000"
        >
    </div>

    <div>
        <label for="est_public">Visibilité de mon événement</label>
        <select id="est_public" name="est_public" required>
            <option value="0" selected>Privé</option>
            <option value="1">Public</option>
        </select>
        <p>Un événement public pourra apparaître sur la page d'accueil de My Event.</p>
    </div>

    <button type="submit">Créer mon événement</button>

</form>

<br>

<a href="index.php?action=dashboard">Retour au tableau de bord</a>
