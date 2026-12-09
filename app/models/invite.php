
<?php

class Invite
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Ajouter un invité
    public function creer(
        string $nom,
        string $prenom,
        ?string $email,
        ?string $telephone,
        int $idEvenement
    ): bool {
        $sql = "INSERT INTO invite
                (nom, prenom, email, telephone, id_evenement)
                VALUES
                (:nom, :prenom, :email, :telephone, :id_evenement)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'id_evenement' => $idEvenement
        ]);
    }

    // Afficher les invités d'un événement
    public function trouverParEvenement(int $idEvenement): array
    {
        $sql = "SELECT * FROM invite
                WHERE id_evenement = :id_evenement
                ORDER BY nom ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_evenement' => $idEvenement]);

        return $stmt->fetchAll();
    }

    // Trouver un invité
    public function trouverParId(int $idInvite, int $idEvenement): array|false
    {
        $sql = "SELECT * FROM invite
                WHERE id_invite = :id_invite
                AND id_evenement = :id_evenement";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_invite' => $idInvite,
            'id_evenement' => $idEvenement
        ]);

        return $stmt->fetch();
    }

    // Modifier un invité
    public function modifier(
        int $idInvite,
        string $nom,
        string $prenom,
        ?string $email,
        ?string $telephone,
        string $statutPresence,
        int $idEvenement
    ): bool {
        $sql = "UPDATE invite SET
                nom = :nom,
                prenom = :prenom,
                email = :email,
                telephone = :telephone,
                statut_presence = :statut_presence
                WHERE id_invite = :id_invite
                AND id_evenement = :id_evenement";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'statut_presence' => $statutPresence,
            'id_invite' => $idInvite,
            'id_evenement' => $idEvenement
        ]);
    }

    // Supprimer un invité
    public function supprimer(int $idInvite, int $idEvenement): bool
    {
        $sql = "DELETE FROM invite
                WHERE id_invite = :id_invite
                AND id_evenement = :id_evenement";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id_invite' => $idInvite,
            'id_evenement' => $idEvenement
        ]);
    }
}
