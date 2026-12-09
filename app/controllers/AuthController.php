
<?php

require_once __DIR__ . '/../models/Utilisateur.php';

class AuthController
{
    private Utilisateur $utilisateur;

    public function __construct(PDO $pdo)
    {
        $this->utilisateur = new Utilisateur($pdo);
    }

    public function inscrire(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse
    ): bool {
        $utilisateurExistant = $this->utilisateur->trouverParEmail($email);

        if ($utilisateurExistant) {
            return false;
        }

        return $this->utilisateur->creer(
            $nom,
            $prenom,
            $email,
            $motDePasse
        );
    }

    public function connecter(string $email, string $motDePasse): array|false
    {
        $utilisateur = $this->utilisateur->trouverParEmail($email);

        if (!$utilisateur) {
            return false;
        }

        if (!password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            return false;
        }

        unset($utilisateur['mot_de_passe']);

        return $utilisateur;
    }

    // Supprimer un compte
    public function supprimerCompte(int $idUtilisateur): bool
    {
        return $this->utilisateur->supprimerCompte($idUtilisateur);
    }
}
