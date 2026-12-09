
<?php
$etapes = [
    'Événement',
    'Ambiance',
    'Couleurs',
    'Décoration',
    'Gâteau',
    'Budget',
    'Prestataires'
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construis ton événement - My Event</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="page-constructeur">
    <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="dashboard-layout">

    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-contenu">
        <div class="constructeur-container">
<div class="progression">
    <span id="nom-etape">Événement</span>

    <div class="progression-barre">
        <div id="progression-remplissage"></div>
    </div>
</div>

        <form id="formulaire-constructeur">
<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>
            <!-- ÉTAPE 1 : TYPE D'ÉVÉNEMENT -->
            <section class="etape active" data-etape="0">

                <h2>Quelle occasion souhaites-tu célébrer ?</h2>
                <p class="etape-description">
                    Commençons par choisir le type d'événement.
                </p>

                <div class="cartes-choix">

                    <label class="carte-choix">
                        <input type="radio" name="evenement" value="Mariage">
                        <span class="carte-emoji">💍</span>
                        <span class="carte-titre">Mariage</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="evenement" value="Anniversaire">
                        <span class="carte-emoji">🎂</span>
                        <span class="carte-titre">Anniversaire</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="evenement" value="Baby shower">
                        <span class="carte-emoji">🧸</span>
                        <span class="carte-titre">Baby shower</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="evenement" value="Remise de diplôme">
                        <span class="carte-emoji">🎓</span>
                        <span class="carte-titre">Remise de diplôme</span>
                    </label>

                </div>
            </section>

            <!-- ÉTAPE 2 : AMBIANCE -->
            <section class="etape" data-etape="1">

                <h2>Quelle ambiance imagines-tu ?</h2>
                <p class="etape-description">
                    Choisis l'univers qui correspond à tes envies.
                </p>

                <div class="cartes-choix">

                    <label class="carte-choix">
                        <input type="radio" name="ambiance" value="Chic et élégant">
                        <span class="carte-emoji">✨</span>
                        <span class="carte-titre">Chic et élégant</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="ambiance" value="Bohème">
                        <span class="carte-emoji">🌿</span>
                        <span class="carte-titre">Bohème</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="ambiance" value="Romantique">
                        <span class="carte-emoji">🌸</span>
                        <span class="carte-titre">Romantique</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="ambiance" value="Festif">
                        <span class="carte-emoji">🎉</span>
                        <span class="carte-titre">Festif</span>
                    </label>

                </div>
            </section>

            <!-- ÉTAPE 3 : COULEURS -->
            <section class="etape" data-etape="2">

                <h2>Choisis ta palette de couleurs</h2>
                <p class="etape-description">
                    Quelle palette donnera le ton à ton événement ?
                </p>

                <div class="cartes-choix">

                    <label class="carte-choix carte-couleur">
                        <input type="radio" name="couleur" value="Beige et blanc">
                        <span class="palette">
                            <i style="background:#e8dccb"></i>
                            <i style="background:#fffaf0"></i>
                            <i style="background:#b6a58c"></i>
                        </span>
                        <span class="carte-titre">Beige et blanc</span>
                    </label>

                    <label class="carte-choix carte-couleur">
                        <input type="radio" name="couleur" value="Rose poudré">
                        <span class="palette">
                            <i style="background:#e8bfc5"></i>
                            <i style="background:#f8e6e5"></i>
                            <i style="background:#b97885"></i>
                        </span>
                        <span class="carte-titre">Rose poudré</span>
                    </label>

                    <label class="carte-choix carte-couleur">
                        <input type="radio" name="couleur" value="Terracotta">
                        <span class="palette">
                            <i style="background:#c66f4e"></i>
                            <i style="background:#e9b18f"></i>
                            <i style="background:#8c4937"></i>
                        </span>
                        <span class="carte-titre">Terracotta</span>
                    </label>

                    <label class="carte-choix carte-couleur">
                        <input type="radio" name="couleur" value="Vert sauge">
                        <span class="palette">
                            <i style="background:#a8b5a0"></i>
                            <i style="background:#dce2d5"></i>
                            <i style="background:#667761"></i>
                        </span>
                        <span class="carte-titre">Vert sauge</span>
                    </label>

                </div>
            </section>

            <!-- ÉTAPE 4 : DÉCORATION -->
            <section class="etape" data-etape="3">

                <h2>Comment souhaites-tu décorer ?</h2>
                <p class="etape-description">
                    Sélectionne ton style de décoration.
                </p>

                <div class="cartes-choix">

                    <label class="carte-choix">
                        <input type="radio" name="decoration" value="Fleurs">
                        <span class="carte-emoji">💐</span>
                        <span class="carte-titre">Fleurs</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="decoration" value="Bougies">
                        <span class="carte-emoji">🕯️</span>
                        <span class="carte-titre">Bougies</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="decoration" value="Ballons">
                        <span class="carte-emoji">🎈</span>
                        <span class="carte-titre">Ballons</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="decoration" value="Décoration minimaliste">
                        <span class="carte-emoji">🤍</span>
                        <span class="carte-titre">Minimaliste</span>
                    </label>

                </div>
            </section>

            <!-- ÉTAPE 5 : GÂTEAU -->
            <section class="etape" data-etape="4">

                <h2>Et pour le gâteau ?</h2>
                <p class="etape-description">
                    Choisis le gâteau qui accompagnera ta célébration.
                </p>

                <div class="cartes-choix">

                    <label class="carte-choix">
                        <input type="radio" name="gateau" value="1 étage">
                        <span class="carte-emoji">🍰</span>
                        <span class="carte-titre">1 étage</span>
                        <span class="carte-description">Simple et élégant</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="gateau" value="2 étages">
                        <span class="carte-emoji">🎂</span>
                        <span class="carte-titre">2 étages</span>
                        <span class="carte-description">Chic et raffiné</span>
                    </label>

                    <label class="carte-choix">
                        <input type="radio" name="gateau" value="3 étages ou plus">
                        <span class="carte-emoji">🎂</span>
                        <span class="carte-titre">3 étages ou plus</span>
                        <span class="carte-description">Impressionnant</span>
                    </label>

                </div>
            </section>

            <!-- ÉTAPE 6 : BUDGET ET INVITÉS -->
            <section class="etape" data-etape="5">

                <h2>Les derniers détails</h2>
                <p class="etape-description">
                    Définis ton budget et le nombre d'invités.
                </p>

                <div class="champs-finaux">

                <label for="nom">Comment souhaites-tu appeler ton événement ?</label>
<input
    type="text"
    id="nom"
    name="nom"
    placeholder="Exemple : Mon mariage"
    required
>

                    <label for="budget">Quel est ton budget estimé ?</label>
                    <select id="budget" name="budget" required>
                        <option value="">Choisir un budget</option>
                        <option value="Moins de 500 €">Moins de 500 €</option>
                        <option value="500 à 1 000 €">500 à 1 000 €</option>
                        <option value="1 000 à 3 000 €">1 000 à 3 000 €</option>
                        <option value="3 000 à 5 000 €">3 000 à 5 000 €</option>
                        <option value="Plus de 5 000 €">Plus de 5 000 €</option>
                    </select>

                    <label for="invites">Combien de personnes souhaites-tu inviter ?</label>
                    <input type="number" id="invites" name="invites"
                        min="1" placeholder="Exemple : 50" required>

                </div>
</section>

                <!-- ÉTAPE 7 : PRESTATAIRES -->
<section class="etape" data-etape="6">

    <h2>De quels prestataires auras-tu besoin ?</h2>

    <p class="etape-description">
        Sélectionne toutes les catégories qui pourraient t'intéresser.
        Tu peux en choisir plusieurs ou passer cette étape.
    </p>

    <div class="cartes-choix">

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Pâtissier">
            <span class="carte-emoji">🎂</span>
            <span class="carte-titre">Pâtissier</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Traiteur">
            <span class="carte-emoji">🍽️</span>
            <span class="carte-titre">Traiteur</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Fleuriste">
            <span class="carte-emoji">💐</span>
            <span class="carte-titre">Fleuriste</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Décorateur">
            <span class="carte-emoji">🕯️</span>
            <span class="carte-titre">Décorateur</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Photographe">
            <span class="carte-emoji">📸</span>
            <span class="carte-titre">Photographe</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Vidéaste">
            <span class="carte-emoji">🎥</span>
            <span class="carte-titre">Vidéaste</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="DJ">
            <span class="carte-emoji">🎧</span>
            <span class="carte-titre">DJ</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Maquilleur">
            <span class="carte-emoji">💄</span>
            <span class="carte-titre">Maquilleur</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Coiffeur">
            <span class="carte-emoji">💇</span>
            <span class="carte-titre">Coiffeur</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Salle de réception">
            <span class="carte-emoji">🏛️</span>
            <span class="carte-titre">Salle de réception</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Location de matériel">
            <span class="carte-emoji">🪑</span>
            <span class="carte-titre">Location de matériel</span>
        </label>

        <label class="carte-choix">
            <input type="checkbox" name="prestataires[]" value="Animateur">
            <span class="carte-emoji">🎤</span>
            <span class="carte-titre">Animateur</span>
        </label>

    </div>
</section>

            

            <!-- NAVIGATION -->
            <div class="navigation-etapes">

                <button type="button" id="precedent" class="bouton-precedent" disabled>
                    Précédent
                </button>

                <button type="button" id="suivant" class="bouton-suivant">
                    Continuer
                </button>

                <button type="button" id="terminer" class="bouton-suivant" hidden>
                    Découvrir mon moodboard
                </button>

            </div>

        </form>

        <!-- MOODBOARD FINAL -->
        <section id="moodboard" hidden>
            <div class="moodboard-introduction">
                <span class="surtitre">TON UNIVERS PREND VIE</span>
                <h2>Voici ton moodboard !</h2>
                <p>Un aperçu de l'événement que tu viens d'imaginer.</p>
            </div>

            <div id="moodboard-contenu" class="moodboard-grille"></div>

          <div class="navigation-etapes">

    <button type="button" id="recommencer" class="bouton-precedent">
        Recommencer
    </button>

    <button type="button" id="enregistrer" class="bouton-suivant">
        Enregistrer mon événement
    </button>

</div>
        </section>

    </main>
        </div>
    </main>
</div>
   <script src="assets/js/constructeur.js" defer></script>

</body>
</html>
