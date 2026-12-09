
<?php

require_once __DIR__ . '/../models/Evenement.php';

class EvenementController
{
    private Evenement $evenement;

    public function __construct(PDO $pdo)
    {
        $this->evenement = new Evenement($pdo);
    }

    // Créer un événement
    public function creer(
        string $nom,
        string $type,
        ?string $date,
        ?string $lieu,
        ?string $theme,
        ?string $couleur,
        ?float $budget,
        int $idUtilisateur,
        ?string $ville,
        ?string $codePostal,
        int $estPublic,
        ?string $budgetTranche = null,
        ?int $nombreInvites = null,
        ?string $ambiance = null,
        ?string $decoration = null,
        ?string $gateau = null,
        array $prestataires = []
    ): bool {
        return $this->evenement->creer(
            $nom,
            $type,
            $date,
            $lieu,
            $theme,
            $couleur,
            $budget,
            $idUtilisateur,
            $ville,
            $codePostal,
            $estPublic,
            $budgetTranche,
            $nombreInvites,
            $ambiance,
            $decoration,
            $gateau,
            $prestataires
        );
    }

    // Afficher les événements d'un utilisateur
    public function afficherParUtilisateur(int $idUtilisateur): array
    {
        return $this->evenement->trouverParUtilisateur($idUtilisateur);
    }

    // Trouver un événement
    public function trouver(int $idEvenement, int $idUtilisateur): array|false
    {
        return $this->evenement->trouverParId(
            $idEvenement,
            $idUtilisateur
        );
    }

    // Modifier un événement
    public function modifier(
        int $idEvenement,
        string $nom,
        string $type,
        ?string $date,
        ?string $lieu,
        ?string $theme,
        ?string $couleur,
        ?float $budget,
        int $idUtilisateur,
        ?string $ville,
        ?string $codePostal,
        int $estPublic
    ): bool {
        return $this->evenement->modifier(
            $idEvenement,
            $nom,
            $type,
            $date,
            $lieu,
            $theme,
            $couleur,
            $budget,
            $idUtilisateur,
            $ville,
            $codePostal,
            $estPublic
        );
    }

    // Supprimer un événement
    public function supprimer(int $idEvenement, int $idUtilisateur): bool
    {
        return $this->evenement->supprimer(
            $idEvenement,
            $idUtilisateur
        );
    }

    // Afficher les événements publics avec recherche et période
    public function afficherPublics(
        ?string $recherche = null,
        string $periode = '7'
    ): array {
        return $this->evenement->afficherPublics($recherche, $periode);
    }
}
