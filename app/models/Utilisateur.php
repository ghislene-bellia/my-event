
<?php

class Utilisateur
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function trouverParEmail(string $email): array|false
    {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function creer(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse
    ): bool {
        $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe)
                VALUES (:nom, :prenom, :email, :mot_de_passe)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT)
        ]);
    }

    // Supprimer le compte et toutes ses données
    public function supprimerCompte(int $idUtilisateur): bool
    {
        try {
            $this->pdo->beginTransaction();

            // Supprimer les invités des événements de l'utilisateur
            $sql = "DELETE FROM invite
                    WHERE id_evenement IN (
                        SELECT id_evenement
                        FROM (
                            SELECT id_evenement
                            FROM evenement
                            WHERE id_utilisateur = :id_utilisateur
                        ) AS evenements_utilisateur
                    )";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id_utilisateur' => $idUtilisateur]);

            // Supprimer les événements de l'utilisateur
            $sql = "DELETE FROM evenement
                    WHERE id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id_utilisateur' => $idUtilisateur]);

            // Supprimer le compte utilisateur
            $sql = "DELETE FROM utilisateur
                    WHERE id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id_utilisateur' => $idUtilisateur]);

            if ($stmt->rowCount() === 0) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }
}
