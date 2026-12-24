
<?php



function afficherConnexion(): void
{
    require_once __DIR__ . '/../vues/authentification/connexion.php';
}

function afficherInscription(): void
{
    require_once __DIR__ . '/../vues/authentification/inscription.php';
}

function afficherInscriptionCandidat(): void
{
    require_once __DIR__ . '/../vues/authentification/inscriptioncandidat.php';
}

function afficherInscriptionRecruteur(): void
{
    require_once __DIR__ . '/../vues/authentification/inscriptionrecruteur.php';
}


// ======================================================
// VERIFICATION DE L'ADRESSE EMAIL
// ======================================================

function emailExiste(PDO $pdo, string $email): bool
{
    $requete = $pdo->prepare(
        "SELECT id FROM utilisateurs WHERE email = :email LIMIT 1"
    );

    $requete->execute(['email' => $email]);

    return (bool) $requete->fetch();
}


// ======================================================
// VALIDATION DES DONNEES D'INSCRIPTION
// ======================================================

function validerDonneesInscription(
    array $donnees,
    string $role
): array {

    // Vérification du rôle
    if (!in_array($role, ['CANDIDAT', 'RECRUTEUR'], true)) {
        throw new InvalidArgumentException("Type de compte invalide.");
    }

    $email = strtolower(trim($donnees['email'] ?? ''));
    $motDePasse = $donnees['mot_de_passe'] ?? '';
    $confirmation = $donnees['confirmation_mot_de_passe'] ?? '';

    // Vérification des données communes
    $erreurs = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse e-mail invalide.";
    }

    if (strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    // Vérification des données propres au rôle
    switch ($role) {

        case 'CANDIDAT':

            foreach (['nom', 'prenom', 'telephone', 'ville'] as $champ) {
                if (trim($donnees[$champ] ?? '') === '') {
                    $erreurs[] = "Le champ $champ est obligatoire.";
                }
            }

            break;

        case 'RECRUTEUR':

            foreach (
                ['nom_entreprise', 'secteur_activite', 'telephone', 'ville', 'numero_contribuable']
                as $champ
            ) {
                if (trim($donnees[$champ] ?? '') === '') {
                    $erreurs[] = "Le champ $champ est obligatoire.";
                }
            }

            break;
    }

    if (!empty($erreurs)) {
        throw new InvalidArgumentException(implode("\n", $erreurs));
    }

    return [
        'email' => $email,
        'mot_de_passe' => $motDePasse
    ];
}



function inscrireUtilisateur(
    PDO $pdo,
    array $donnees,
    string $role
): void {

    // Validation centralisée
    $donneesValidees = validerDonneesInscription($donnees, $role);

    $email = $donneesValidees['email'];
    $motDePasse = $donneesValidees['mot_de_passe'];

    // Vérification de l'unicité de l'adresse e-mail
    if (emailExiste($pdo, $email)) {
        throw new RuntimeException(
            "Cette adresse e-mail est déjà utilisée."
        );
    }

    // Sécurisation du mot de passe
    $motDePasseHash = password_hash(
        $motDePasse,
        PASSWORD_DEFAULT
    );

    try {

        $pdo->beginTransaction();

        // Création du compte principal
        $requeteUtilisateur = $pdo->prepare(
            "INSERT INTO utilisateurs
                (email, mot_de_passe, role, statut)
             VALUES
                (:email, :mot_de_passe, :role, 'ACTIF')"
        );

        $requeteUtilisateur->execute([
            'email' => $email,
            'mot_de_passe' => $motDePasseHash,
            'role' => $role
        ]);

        $utilisateurId = (int) $pdo->lastInsertId();

        // Création du profil selon le rôle
        switch ($role) {

            case 'CANDIDAT':

                $requeteProfil = $pdo->prepare(
                    "INSERT INTO candidats (
                        utilisateur_id,
                        nom,
                        prenom,
                        telephone,
                        ville,
                        titre_professionnel,
                        domaine,
                        niveau_etude,
                        biographie,
                        linkedin_url,
                        portfolio_url
                    ) VALUES (
                        :utilisateur_id,
                        :nom,
                        :prenom,
                        :telephone,
                        :ville,
                        :titre_professionnel,
                        :domaine,
                        :niveau_etude,
                        :biographie,
                        :linkedin_url,
                        :portfolio_url
                    )"
                );

                $requeteProfil->execute([
                    'utilisateur_id' => $utilisateurId,
                    'nom' => trim($donnees['nom'] ?? ''),
                    'prenom' => trim($donnees['prenom'] ?? ''),
                    'telephone' => trim($donnees['telephone'] ?? ''),
                    'ville' => trim($donnees['ville'] ?? ''),
                    'titre_professionnel' => trim($donnees['titre_professionnel'] ?? ''),
                    'domaine' => trim($donnees['domaine'] ?? ''),
                    'niveau_etude' => trim($donnees['niveau_etude'] ?? ''),
                    'biographie' => trim($donnees['biographie'] ?? ''),
                    'linkedin_url' => trim(
                        $donnees['linkedin_url'] ?? $donnees['linkedin'] ?? ''
                    ) ?: null,
                    'portfolio_url' => trim(
                        $donnees['portfolio_url'] ?? $donnees['portfolio'] ?? ''
                    ) ?: null
                ]);

                break;


            case 'RECRUTEUR':

                $requeteProfil = $pdo->prepare(
                    "INSERT INTO recruteurs (
                        utilisateur_id,
                        nom_entreprise,
                        secteur_activite,
                        description,
                        telephone,
                        ville,
                        adresse,
                        site_web,
                        numero_contribuable,
                        statut_validation
                    ) VALUES (
                        :utilisateur_id,
                        :nom_entreprise,
                        :secteur_activite,
                        :description,
                        :telephone,
                        :ville,
                        :adresse,
                        :site_web,
                        :numero_contribuable,
                        'EN_ATTENTE'
                    )"
                );

                $requeteProfil->execute([
                    'utilisateur_id' => $utilisateurId,
                    'nom_entreprise' => trim($donnees['nom_entreprise'] ?? ''),
                    'secteur_activite' => trim($donnees['secteur_activite'] ?? ''),
                    'description' => trim($donnees['description'] ?? ''),
                    'telephone' => trim($donnees['telephone'] ?? ''),
                    'ville' => trim($donnees['ville'] ?? ''),
                    'adresse' => trim($donnees['adresse'] ?? ''),
                    'site_web' => trim($donnees['site_web'] ?? '') ?: null,
                    'numero_contribuable' => trim($donnees['numero_contribuable'] ?? '')
                ]);

                break;
        }

        // Validation de la transaction
        $pdo->commit();

        // Ouverture de la session
        session_regenerate_id(true);

        $_SESSION['utilisateur_id'] = $utilisateurId;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;

        // Redirection
        afficherDashboard();

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}


// ======================================================
// CONNEXION D'UN UTILISATEUR
// ======================================================

function connecterUtilisateur(
    PDO $pdo,
    string $email,
    string $motDePasse
): void {

    $email = strtolower(trim($email));

    // Recherche du compte
    $requete = $pdo->prepare(
        "SELECT id, email, mot_de_passe, role, statut
         FROM utilisateurs
         WHERE email = :email
         LIMIT 1"
    );

    $requete->execute(['email' => $email]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    // Vérification des identifiants
    if (
        !$utilisateur ||
        !password_verify($motDePasse, $utilisateur['mot_de_passe'])
    ) {
        throw new RuntimeException(
            "Adresse e-mail ou mot de passe incorrect."
        );
    }

    // Vérification du statut du compte
    if ($utilisateur['statut'] !== 'ACTIF') {
        throw new RuntimeException(
            "Votre compte est inactif ou suspendu."
        );
    }

    // Vérification du rôle
    if (!in_array(
        $utilisateur['role'],
        ['CANDIDAT', 'RECRUTEUR', 'ADMIN'],
        true
    )) {
        throw new RuntimeException("Rôle utilisateur non reconnu.");
    }

    // Création de la session
    session_regenerate_id(true);

    $_SESSION['utilisateur_id'] = (int) $utilisateur['id'];
    $_SESSION['email'] = $utilisateur['email'];
    $_SESSION['role'] = $utilisateur['role'];

    afficherDashboard();
}


// ======================================================
// REDIRECTION VERS LE DASHBOARD
// ======================================================

function afficherDashboard(): void
{
    if (
        !isset($_SESSION['utilisateur_id']) ||
        !isset($_SESSION['role'])
    ) {
        header('Location: index.php?page=connexion');
        exit;
    }

    switch ($_SESSION['role']) {

        case 'CANDIDAT':
            header('Location: index.php?page=dashboard_candidat');
            break;

        case 'RECRUTEUR':
            header('Location: index.php?page=dashboard_recruteur');
            break;

        case 'ADMIN':
            header('Location: index.php?page=dashboard_admin');
            break;

        default:
            session_unset();
            session_destroy();
            header('Location: index.php?page=connexion');
            break;
    }

    exit;
}

function exigerRole(string $roleAutorise): void
{
    if (
        empty($_SESSION['utilisateur_id']) ||
        empty($_SESSION['role'])
    ) {
        header('Location: index.php?page=connexion');
        exit;
    }

    if ($_SESSION['role'] !== $roleAutorise) {
        afficherDashboard();
        exit;
    }
}



?>