<?php

// ======================================================
// AFFICHAGE DES VUES
// ======================================================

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
// VERIFICATION EMAIL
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
// VALIDATION GENERALE
// ======================================================

function validerDonneesInscription(array $donnees, string $role): array
{
    if (!in_array($role, ['CANDIDAT', 'RECRUTEUR'], true)) {
        throw new InvalidArgumentException("Type de compte invalide.");
    }

    $erreurs = [];

    $email = strtolower(trim($donnees['email'] ?? ''));
    $motDePasse = $donnees['mot_de_passe'] ?? '';
    $confirmation = $donnees['confirmation_mot_de_passe'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse e-mail invalide.";
    }

    if (strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    $champsObligatoires = [
        'CANDIDAT' => [
            'nom',
            'prenom',
            'telephone',
            'ville',
            'titre_professionnel',
            'domaine',
            'niveau_etude',
            'biographie'
        ],

        'RECRUTEUR' => [
            'nom_entreprise',
            'secteur_activite',
            'telephone',
            'ville',
            'numero_contribuable'
        ]
    ];

    foreach ($champsObligatoires[$role] as $champ) {
        if (trim($donnees[$champ] ?? '') === '') {
            $erreurs[] = "Le champ $champ est obligatoire.";
        }
    }

    if ($erreurs) {
        throw new InvalidArgumentException(implode("\n", $erreurs));
    }

    return [
        'email' => $email,
        'mot_de_passe' => $motDePasse
    ];
}


// ======================================================
// ENREGISTREMENT SECURISE DES FICHIERS
// ======================================================

function enregistrerFichier(
    array $fichier,
    string $type
): string {

    if (!isset($fichier['error']) || $fichier['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Erreur lors de l'envoi du fichier : $type.");
    }

    $extensions = [
        'cv' => ['pdf', 'doc', 'docx'],
        'photo' => ['jpg', 'jpeg', 'png', 'webp']
    ];

    $taillesMax = [
        'cv' => 5 * 1024 * 1024,
        'photo' => 2 * 1024 * 1024
    ];

    $extension = strtolower(
        pathinfo($fichier['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($extension, $extensions[$type], true)) {
        throw new RuntimeException("Format de fichier non autorisé : $type.");
    }

    if ($fichier['size'] > $taillesMax[$type]) {
        throw new RuntimeException("Le fichier $type dépasse la taille autorisée.");
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

    $mimeAutorises = [
        'cv' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream'
        ],
        'photo' => [
            'image/jpeg',
            'image/png',
            'image/webp'
        ]
    ];

    if (!in_array($mime, $mimeAutorises[$type], true)) {
        throw new RuntimeException("Le contenu du fichier $type est invalide.");
    }

    $dossier = __DIR__ . '/../assets/uploads/' . $type . '/';

    if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
        throw new RuntimeException("Impossible de créer le dossier de stockage.");
    }

    $nomFichier = bin2hex(random_bytes(16)) . '.' . $extension;

    if (!move_uploaded_file(
        $fichier['tmp_name'],
        $dossier . $nomFichier
    )) {
        throw new RuntimeException("Impossible d'enregistrer le fichier $type.");
    }

    return 'assets/uploads/' . $type . '/' . $nomFichier;
}


// ======================================================
// INSCRIPTION UTILISATEUR
// ======================================================

function inscrireUtilisateur(
    PDO $pdo,
    array $donnees,
    string $role,
    array $fichiers = []
): void {

    $donneesValidees = validerDonneesInscription($donnees, $role);

    $email = $donneesValidees['email'];
    $motDePasse = $donneesValidees['mot_de_passe'];

    if (emailExiste($pdo, $email)) {
        throw new RuntimeException("Cette adresse e-mail est déjà utilisée.");
    }

    $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $fichiersEnregistres = [];

    try {

        // Gestion des documents du candidat
        if ($role === 'CANDIDAT') {

            foreach (['cv', 'photo_profil'] as $champ) {
                if (
                    !isset($fichiers[$champ]) ||
                    $fichiers[$champ]['error'] !== UPLOAD_ERR_OK
                ) {
                    throw new RuntimeException(
                        "Veuillez fournir votre " .
                        ($champ === 'cv' ? 'CV.' : 'photo de profil.')
                    );
                }
            }

            $cvPath = enregistrerFichier($fichiers['cv'], 'cv');
            $fichiersEnregistres[] = $cvPath;

            $photoPath = enregistrerFichier($fichiers['photo_profil'], 'photo');
            $fichiersEnregistres[] = $photoPath;
        }

        $pdo->beginTransaction();

        // Création du compte
        $requete = $pdo->prepare(
            "INSERT INTO utilisateurs
                (email, mot_de_passe, role, statut)
             VALUES
                (:email, :mot_de_passe, :role, 'ACTIF')"
        );

        $requete->execute([
            'email' => $email,
            'mot_de_passe' => $motDePasseHash,
            'role' => $role
        ]);

        $utilisateurId = (int) $pdo->lastInsertId();

        // Création du profil
        switch ($role) {

            case 'CANDIDAT':

                $requete = $pdo->prepare(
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
                        cv_path,
                        photo_path,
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
                        :cv_path,
                        :photo_path,
                        :linkedin_url,
                        :portfolio_url
                    )"
                );

                $requete->execute([
                    'utilisateur_id' => $utilisateurId,
                    'nom' => trim($donnees['nom']),
                    'prenom' => trim($donnees['prenom']),
                    'telephone' => trim($donnees['telephone']),
                    'ville' => trim($donnees['ville']),
                    'titre_professionnel' => trim($donnees['titre_professionnel']),
                    'domaine' => trim($donnees['domaine']),
                    'niveau_etude' => trim($donnees['niveau_etude']),
                    'biographie' => trim($donnees['biographie']),
                    'cv_path' => $cvPath,
                    'photo_path' => $photoPath,
                    'linkedin_url' => trim($donnees['linkedin'] ?? '') ?: null,
                    'portfolio_url' => trim($donnees['portfolio'] ?? '') ?: null
                ]);

                break;


            case 'RECRUTEUR':

                $requete = $pdo->prepare(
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

                $requete->execute([
                    'utilisateur_id' => $utilisateurId,
                    'nom_entreprise' => trim($donnees['nom_entreprise']),
                    'secteur_activite' => trim($donnees['secteur_activite']),
                    'description' => trim($donnees['description'] ?? ''),
                    'telephone' => trim($donnees['telephone']),
                    'ville' => trim($donnees['ville']),
                    'adresse' => trim($donnees['adresse'] ?? ''),
                    'site_web' => trim($donnees['site_web'] ?? '') ?: null,
                    'numero_contribuable' => trim($donnees['numero_contribuable'])
                ]);

                break;
        }

        $pdo->commit();

        session_regenerate_id(true);

        $_SESSION['utilisateur_id'] = $utilisateurId;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;

        afficherDashboard();

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Suppression des fichiers si l'inscription échoue
        foreach ($fichiersEnregistres as $chemin) {
            $cheminComplet = __DIR__ . '/../' . $chemin;

            if (is_file($cheminComplet)) {
                unlink($cheminComplet);
            }
        }

        throw $e;
    }
}


// ======================================================
// CONNEXION
// ======================================================

function connecterUtilisateur(
    PDO $pdo,
    string $email,
    string $motDePasse
): void {

    $email = strtolower(trim($email));

    $requete = $pdo->prepare(
        "SELECT id, email, mot_de_passe, role, statut
         FROM utilisateurs
         WHERE email = :email
         LIMIT 1"
    );

    $requete->execute(['email' => $email]);

    $utilisateur = $requete->fetch();

    if (
        !$utilisateur ||
        !password_verify($motDePasse, $utilisateur['mot_de_passe'])
    ) {
        throw new RuntimeException(
            "Adresse e-mail ou mot de passe incorrect."
        );
    }

    if ($utilisateur['statut'] !== 'ACTIF') {
        throw new RuntimeException("Votre compte est inactif ou suspendu.");
    }

    if (!in_array(
        $utilisateur['role'],
        ['CANDIDAT', 'RECRUTEUR', 'ADMIN'],
        true
    )) {
        throw new RuntimeException("Rôle utilisateur non reconnu.");
    }

    session_regenerate_id(true);

    $_SESSION['utilisateur_id'] = (int) $utilisateur['id'];
    $_SESSION['email'] = $utilisateur['email'];
    $_SESSION['role'] = $utilisateur['role'];

    afficherDashboard();
}


// ======================================================
// REDIRECTION DASHBOARD
// ======================================================

function afficherDashboard(): void
{
    if (empty($_SESSION['utilisateur_id']) || empty($_SESSION['role'])) {
        header('Location: index.php?page=connexion');
        exit;
    }

    $destinations = [
        'CANDIDAT' => 'dashboard_candidat',
        'RECRUTEUR' => 'dashboard_recruteur',
        'ADMIN' => 'dashboard_admin'
    ];

    if (!isset($destinations[$_SESSION['role']])) {
        session_unset();
        session_destroy();

        header('Location: index.php?page=connexion');
        exit;
    }

    header('Location: index.php?page=' . $destinations[$_SESSION['role']]);
    exit;
}


// ======================================================
// PROTECTION DES DASHBOARDS
// ======================================================

function exigerRole(string $roleAutorise): void
{
    if (empty($_SESSION['utilisateur_id']) || empty($_SESSION['role'])) {
        header('Location: index.php?page=connexion');
        exit;
    }

    if ($_SESSION['role'] !== $roleAutorise) {
        afficherDashboard();
    }
}