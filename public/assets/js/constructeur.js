// Récupération des éléments HTML
const etapes = document.querySelectorAll(".etape");
const boutonPrecedent = document.getElementById("precedent");
const boutonSuivant = document.getElementById("suivant");
const boutonTerminer = document.getElementById("terminer");

const nomEtape = document.getElementById("nom-etape");
const progression = document.getElementById("progression-remplissage");

const formulaire = document.getElementById("formulaire-constructeur");
const moodboard = document.getElementById("moodboard");
const contenuMoodboard = document.getElementById("moodboard-contenu");
const boutonRecommencer = document.getElementById("recommencer");
const boutonEnregistrer = document.getElementById("enregistrer");

// Noms des étapes
const nomsEtapes = [
  "Événement",
  "Ambiance",
  "Couleurs",
  "Décoration",
  "Gâteau",
  "Budget",
  "Prestataires",
];

// Étape actuellement affichée
let etapeActuelle = 0;

// Afficher une étape
function afficherEtape() {
  etapes.forEach((etape, index) => {
    etape.classList.toggle("active", index === etapeActuelle);
  });

  nomEtape.textContent = nomsEtapes[etapeActuelle];

  const pourcentage = ((etapeActuelle + 1) / etapes.length) * 100;
  progression.style.width = `${pourcentage}%`;

  boutonPrecedent.disabled = etapeActuelle === 0;
  boutonSuivant.hidden = etapeActuelle === etapes.length - 1;
  boutonTerminer.hidden = etapeActuelle !== etapes.length - 1;
}

// Vérifier que l'étape est remplie
function verifierEtape() {
  const etape = etapes[etapeActuelle];

  // Étape 6 : budget, invités et nom
  if (etapeActuelle === 5) {
    const nom = document.getElementById("nom");
    const budget = document.getElementById("budget");
    const invites = document.getElementById("invites");

    if (
      nom.value.trim() === "" ||
      budget.value === "" ||
      invites.value === "" ||
      Number(invites.value) < 1
    ) {
      alert("Merci de renseigner le nom, le budget et le nombre d'invités.");
      return false;
    }

    return true;
  }

  // Étape 7 : les prestataires sont facultatifs
  if (etapeActuelle === 6) {
    return true;
  }

  // Vérifier qu'une option est sélectionnée
  const choix = etape.querySelector('input[type="radio"]:checked');

  if (!choix) {
    alert("Choisis une option pour continuer !");
    return false;
  }

  return true;
}

// Passer à l'étape suivante
boutonSuivant.addEventListener("click", function () {
  if (!verifierEtape()) return;

  etapeActuelle++;
  afficherEtape();
});

// Revenir à l'étape précédente
boutonPrecedent.addEventListener("click", function () {
  if (etapeActuelle > 0) {
    etapeActuelle--;
    afficherEtape();
  }
});

// Mettre en évidence les cartes sélectionnées
document.querySelectorAll(".carte-choix input").forEach((input) => {
  input.addEventListener("change", function () {
    const cartes = input.closest(".cartes-choix");

    // Cases à cocher : plusieurs choix possibles
    if (input.type === "checkbox") {
      input
        .closest(".carte-choix")
        .classList.toggle("selectionnee", input.checked);
      return;
    }

    // Boutons radio : un seul choix possible
    cartes.querySelectorAll(".carte-choix").forEach((carte) => {
      carte.classList.remove("selectionnee");
    });

    input.closest(".carte-choix").classList.add("selectionnee");
  });
});

// Récupérer tous les choix
function recupererChoix() {
  const donnees = new FormData(formulaire);

  return {
    nom: donnees.get("nom"),
    evenement: donnees.get("evenement"),
    ambiance: donnees.get("ambiance"),
    couleur: donnees.get("couleur"),
    decoration: donnees.get("decoration"),
    gateau: donnees.get("gateau"),
    budget: donnees.get("budget"),
    invites: donnees.get("invites"),
    prestataires: donnees.getAll("prestataires[]"),
  };
}

// Sécuriser le texte affiché dans le moodboard
function echapperHTML(texte) {
  return String(texte ?? "").replace(/[&<>"']/g, function (caractere) {
    const caracteres = {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;",
    };

    return caracteres[caractere];
  });
}

// Construire le moodboard
function creerMoodboard() {
  const choix = recupererChoix();

  const listePrestataires = choix.prestataires.length
    ? choix.prestataires.map(echapperHTML).join(", ")
    : "Aucun prestataire sélectionné";

  contenuMoodboard.innerHTML = `
        <article class="moodboard-carte carte-evenement">
            <span class="moodboard-etiquette">L'occasion</span>
            <div class="moodboard-visuel">💍</div>
            <h3>${echapperHTML(choix.nom)}</h3>
            <p>${echapperHTML(choix.evenement)}</p>
        </article>

        <article class="moodboard-carte carte-ambiance">
            <span class="moodboard-etiquette">L'univers</span>
            <div class="moodboard-visuel">🌿</div>
            <h3>${echapperHTML(choix.ambiance)}</h3>
            <p>L'atmosphère de ton événement</p>
        </article>

        <article class="moodboard-carte carte-couleur">
            <span class="moodboard-etiquette">La palette</span>
            <div class="palette-couleurs">
                <span></span><span></span><span></span><span></span>
            </div>
            <h3>${echapperHTML(choix.couleur)}</h3>
            <p>Les couleurs de ta décoration</p>
        </article>

        <article class="moodboard-carte carte-decoration">
            <span class="moodboard-etiquette">Les détails</span>
            <div class="moodboard-visuel">🕯️</div>
            <h3>${echapperHTML(choix.decoration)}</h3>
            <p>La décoration imaginée</p>
        </article>

        <article class="moodboard-carte carte-gateau">
            <span class="moodboard-etiquette">La gourmandise</span>
            <div class="moodboard-visuel">🎂</div>
            <h3>${echapperHTML(choix.gateau)}</h3>
            <p>La touche sucrée</p>
        </article>

        <article class="moodboard-carte carte-budget">
            <span class="moodboard-etiquette">L'organisation</span>
            <div class="moodboard-visuel">✉️</div>
            <h3>${echapperHTML(choix.budget)}</h3>
            <p>${echapperHTML(choix.invites)} invités prévus</p>
        </article>

        <article class="moodboard-carte carte-prestataires">
            <span class="moodboard-etiquette">Les prestataires</span>
            <div class="moodboard-visuel">🤝</div>
            <h3>Mes besoins</h3>
            <p>${listePrestataires}</p>
        </article>
    `;

  formulaire.hidden = true;
  moodboard.hidden = false;
}

// Terminer le constructeur
boutonTerminer.addEventListener("click", function () {
  if (!verifierEtape()) return;

  creerMoodboard();
});

// Enregistrer le moodboard dans la base de données
boutonEnregistrer.addEventListener("click", function () {
  const choix = recupererChoix();

  const formulaireEnvoi = document.createElement("form");
  formulaireEnvoi.method = "POST";
  formulaireEnvoi.action = "index.php";

  function ajouterChamp(nom, valeur) {
    const champ = document.createElement("input");

    champ.type = "hidden";
    champ.name = nom;
    champ.value = valeur ?? "";

    formulaireEnvoi.appendChild(champ);
  }
  ajouterChamp("action", "enregistrer_moodboard");

  // Transmettre le jeton CSRF au serveur
  const csrfToken = formulaire.querySelector('[name="csrf_token"]').value;
  ajouterChamp("csrf_token", csrfToken);

  ajouterChamp("nom", choix.nom);
  ajouterChamp("evenement", choix.evenement);
  ajouterChamp("ambiance", choix.ambiance);
  ajouterChamp("couleur", choix.couleur);
  ajouterChamp("decoration", choix.decoration);
  ajouterChamp("gateau", choix.gateau);
  ajouterChamp("budget", choix.budget);
  ajouterChamp("invites", choix.invites);

  // Envoyer chaque prestataire sélectionné
  choix.prestataires.forEach((prestataire) => {
    ajouterChamp("prestataires[]", prestataire);
  });

  document.body.appendChild(formulaireEnvoi);
  formulaireEnvoi.submit();
});

// Recommencer le constructeur
boutonRecommencer.addEventListener("click", function () {
  formulaire.reset();

  document.querySelectorAll(".carte-choix").forEach((carte) => {
    carte.classList.remove("selectionnee");
  });

  etapeActuelle = 0;

  formulaire.hidden = false;
  moodboard.hidden = true;

  afficherEtape();
});

// Initialisation
afficherEtape();
