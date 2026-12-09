
<?php

require_once __DIR__ . '/../models/Invite.php';

class InviteController
{
    private Invite $invite;

    public function __construct(PDO $pdo)
    {
        $this->invite = new Invite($pdo);
    }

    public function creer(
        string $nom,
        string $prenom,
        ?string $email,
        ?string $telephone,
        int $idEvenement
    ): bool {
        return $this->invite->creer(
            $nom,
            $prenom,
            $email,
            $telephone,
            $idEvenement
        );
    }

    public function afficherParEvenement(int $idEvenement): array
    {
        return $this->invite->trouverParEvenement($idEvenement);
    }

    public function trouver(int $idInvite, int $idEvenement): array|false
    {
        return $this->invite->trouverParId($idInvite, $idEvenement);
    }

    public function modifier(
        int $idInvite,
        string $nom,
        string $prenom,
        ?string $email,
        ?string $telephone,
        string $statutPresence,
        int $idEvenement
    ): bool {
        return $this->invite->modifier(
            $idInvite,
            $nom,
            $prenom,
            $email,
            $telephone,
            $statutPresence,
            $idEvenement
        );
    }

    public function supprimer(int $idInvite, int $idEvenement): bool
    {
        return $this->invite->supprimer($idInvite, $idEvenement);
    }
}
