document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("inviteForm");

  if (!form) return;

  const confirmationModal = document.getElementById("confirmationModal");
  const envoiModal = document.getElementById("envoiModal");
  const choixEnvoiModal = document.getElementById("choixEnvoiModal");

  const nom = document.getElementById("nom");
  const prenom = document.getElementById("prenom");
  const email = document.getElementById("email");
  const telephone = document.getElementById("telephone");

  let donneesInvite = null;

  // Ouvrir et fermer les fenêtres
  function ouvrirModal(modal) {
    modal.classList.add("active");
  }

  function fermerModal(modal) {
    modal.classList.remove("active");
  }

  // Première fenêtre : confirmer l'ajout
  form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!form.reportValidity()) {
      return;
    }

    document.getElementById("nomInviteConfirmation").textContent =
      prenom.value + " " + nom.value;

    ouvrirModal(confirmationModal);
  });

  document.getElementById("cancelAdd").addEventListener("click", function () {
    fermerModal(confirmationModal);
  });

  document
    .getElementById("closeConfirmation")
    .addEventListener("click", function () {
      fermerModal(confirmationModal);
    });

  // Confirmer et enregistrer l'invité
  document.getElementById("confirmAdd").addEventListener("click", function () {
    donneesInvite = {
      nom: nom.value,
      prenom: prenom.value,
      email: email.value,
      telephone: telephone.value,

      // Récupération des informations transmises par PHP
      evenement: form.dataset.evenement,
      type: form.dataset.type,
      theme: form.dataset.theme,
      date: form.dataset.date,
      lieu: form.dataset.lieu,
    };

    sessionStorage.setItem(
      "myEventInvitePending",
      JSON.stringify(donneesInvite),
    );

    fermerModal(confirmationModal);

    form.submit();
  });

  // Après le retour de la page, proposer l'envoi
  const inviteEnAttente = sessionStorage.getItem("myEventInvitePending");

  if (inviteEnAttente) {
    try {
      donneesInvite = JSON.parse(inviteEnAttente);

      sessionStorage.removeItem("myEventInvitePending");

      document.getElementById("nomInviteEnvoi").textContent =
        donneesInvite.prenom + " " + donneesInvite.nom;

      ouvrirModal(envoiModal);
    } catch (error) {
      sessionStorage.removeItem("myEventInvitePending");
    }
  }

  // Refuser l'envoi
  document.getElementById("noSend").addEventListener("click", function () {
    fermerModal(envoiModal);
  });

  document.getElementById("closeEnvoi").addEventListener("click", function () {
    fermerModal(envoiModal);
  });

  // Accepter l'envoi : afficher le choix email / SMS
  document.getElementById("yesSend").addEventListener("click", function () {
    fermerModal(envoiModal);

    const message = construireMessage(donneesInvite);

    const emailLink = document.getElementById("sendEmail");
    const smsLink = document.getElementById("sendSms");
    const aucunContact = document.getElementById("aucunContact");

    emailLink.style.display = "none";
    smsLink.style.display = "none";
    aucunContact.style.display = "none";

    if (donneesInvite.email.trim() !== "") {
      emailLink.href =
        "mailto:" +
        donneesInvite.email +
        "?subject=" +
        encodeURIComponent("Invitation - " + donneesInvite.evenement) +
        "&body=" +
        encodeURIComponent(message);

      emailLink.style.display = "block";
    }

    if (donneesInvite.telephone.trim() !== "") {
      const numero = donneesInvite.telephone.replace(/[^0-9+]/g, "");

      smsLink.href = "sms:" + numero + "?body=" + encodeURIComponent(message);

      smsLink.style.display = "block";
    }

    if (
      donneesInvite.email.trim() === "" &&
      donneesInvite.telephone.trim() === ""
    ) {
      aucunContact.style.display = "block";
    }

    ouvrirModal(choixEnvoiModal);
  });

  document.getElementById("closeChoix").addEventListener("click", function () {
    fermerModal(choixEnvoiModal);
  });

  // Construire le message personnalisé
  function construireMessage(invite) {
    let message = "Bonjour " + invite.prenom + " !\n\n";

    message +=
      "J’ai le plaisir de t’inviter à notre événement : " +
      invite.evenement +
      " !\n\n";

    if (invite.theme !== "") {
      message +=
        "L’événement sera organisé autour du thème " + invite.theme + ".\n";
    }

    if (invite.date !== "") {
      const date = new Date(invite.date + "T00:00:00");

      message += "Date : " + date.toLocaleDateString("fr-FR") + "\n";
    }

    if (invite.lieu !== "") {
      message += "Lieu : " + invite.lieu + "\n";
    }

    message += "\nJ’espère vraiment partager ce beau moment avec toi !\n";
    message += "À très bientôt ! 💗";

    return message;
  }

  // Retour à la liste des invités
  document.getElementById("retourListe").addEventListener("click", function () {
    fermerModal(choixEnvoiModal);
  });

  // Après le choix de l'email
  emailLinkActualisation("sendEmail");

  // Après le choix du SMS
  emailLinkActualisation("sendSms");

  function emailLinkActualisation(id) {
    document.getElementById(id).addEventListener("click", function () {
      fermerModal(choixEnvoiModal);

      setTimeout(function () {
        window.location.reload();
      }, 1500);
    });
  }
});
