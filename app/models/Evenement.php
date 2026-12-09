
<?php

class Evenement
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Créer un événement avec les informations du moodboard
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

        $sql = "INSERT INTO evenement
                (
                    nom, type, date_evenement, lieu, theme, couleur,
                    budget, id_utilisateur, ville, code_postal, est_public,
                    budget_tranche, nombre_invites, ambiance,
                    decoration, gateau, prestataires
                )
                VALUES
                (
                    :nom, :type, :date, :lieu, :theme, :couleur,
                    :budget, :id_utilisateur, :ville, :code_postal, :est_public,
                    :budget_tranche, :nombre_invites, :ambiance,
                    :decoration, :gateau, :prestataires
                )";

        $stmt = $this->pdo->prepare($sql);

        $prestatairesJson = json_encode(
            $prestataires,
            JSON_UNESCAPED_UNICODE
        );

        return $stmt->execute([
            'nom' => $nom,
            'type' => $type,
            'date' => $date,
            'lieu' => $lieu,
            'theme' => $theme,
            'couleur' => $couleur,
            'budget' => $budget,
            'id_utilisateur' => $idUtilisateur,
            'ville' => $ville,
            'code_postal' => $codePostal,
            'est_public' => $estPublic,
            'budget_tranche' => $budgetTranche,
            'nombre_invites' => $nombreInvites,
            'ambiance' => $ambiance,
            'decoration' => $decoration,
            'gateau' => $gateau,
            'prestataires' => $prestatairesJson
        ]);
    }

    // Afficher les événements d'un utilisateur
    public function trouverParUtilisateur(int $idUtilisateur): array
    {
        $sql = "SELECT * FROM evenement
                WHERE id_utilisateur = :id_utilisateur
                ORDER BY date_evenement ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_utilisateur' => $idUtilisateur]);

        return $stmt->fetchAll();
    }

    // Trouver un événement appartenant à un utilisateur
    public function trouverParId(int $idEvenement, int $idUtilisateur): array|false
    {
        $sql = "SELECT * FROM evenement
                WHERE id_evenement = :id_evenement
                AND id_utilisateur = :id_utilisateur";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id_evenement' => $idEvenement,
            'id_utilisateur' => $idUtilisateur
        ]);

        return $stmt->fetch();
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

        $sql = "UPDATE evenement SET
                nom = :nom,
                type = :type,
                date_evenement = :date,
                lieu = :lieu,
                theme = :theme,
                couleur = :couleur,
                budget = :budget,
                ville = :ville,
                code_postal = :code_postal,
                est_public = :est_public
                WHERE id_evenement = :id_evenement
                AND id_utilisateur = :id_utilisateur";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'type' => $type,
            'date' => $date,
            'lieu' => $lieu,
            'theme' => $theme,
            'couleur' => $couleur,
            'budget' => $budget,
            'ville' => $ville,
            'code_postal' => $codePostal,
            'est_public' => $estPublic,
            'id_evenement' => $idEvenement,
            'id_utilisateur' => $idUtilisateur
        ]);
    }

    // Supprimer un événement
    public function supprimer(int $idEvenement, int $idUtilisateur): bool
    {
        $sql = "DELETE FROM evenement
                WHERE id_evenement = :id_evenement
                AND id_utilisateur = :id_utilisateur";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id_evenement' => $idEvenement,
            'id_utilisateur' => $idUtilisateur
        ]);
    }

    // Afficher les événements publics
    
// Afficher les événements publics
public function afficherPublics(
    ?string $recherche = null,
    string $periode = '7'
): array {
    $debut = date('Y-m-d');

    switch ($periode) {
        case '3':
            $fin = date('Y-m-d', strtotime('+2 days'));
            break;

        case 'month':
            $fin = date('Y-m-t');
            break;

        case 'all':
            $fin = null;
            break;

        case '7':
        default:
            $fin = date('Y-m-d', strtotime('+6 days'));
            break;
    }

    $sql = "SELECT * FROM evenement
            WHERE est_public = 1
            AND date_evenement >= :debut";

    $parametres = ['debut' => $debut];

    if ($fin !== null) {
        $sql .= " AND date_evenement <= :fin";
        $parametres['fin'] = $fin;
    }

    if ($recherche !== null && $recherche !== '') {
        $sql .= " AND (
            ville LIKE :ville
            OR code_postal LIKE :code_postal
            OR nom LIKE :nom
            OR type LIKE :type
        )";

        $recherche = '%' . $recherche . '%';

        $parametres['ville'] = $recherche;
        $parametres['code_postal'] = $recherche;
        $parametres['nom'] = $recherche;
        $parametres['type'] = $recherche;
    }

    $sql .= " ORDER BY date_evenement ASC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($parametres);

    return $stmt->fetchAll();
}
}
