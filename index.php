
<?php

// ======================================================
// INITIALISATION
// ======================================================

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controleur/AuthController.php';

$page = $_GET['page'] ?? 'accueil';


// ======================================================
// ROUTES
// ======================================================

switch ($page) {

    // ACCUEIL
    case 'accueil':

        require_once __DIR__ . '/controleur/AccueilController.php';
        afficherAccueil();

        break;


    // PAGES D'AUTHENTIFICATION
    case 'connexion':
        afficherConnexion();
        break;

    case 'inscription':
        afficherInscription();
        break;

    case 'inscription_candidat':
        afficherInscriptionCandidat();
        break;

    case 'inscription_recruteur':
        afficherInscriptionRecruteur();
        break;


    // TRAITEMENT INSCRIPTION CANDIDAT
    case 'traiter_inscription_candidat':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=inscription_candidat');
            exit;
        }

        try {
            inscrireUtilisateur($connexion, $_POST, 'CANDIDAT' , $_FILES);

        } catch (Throwable $e) {

            $erreur = $e->getMessage();

            require __DIR__ . '/vues/authentification/inscription_candidat.php';
        }

        break;


    // TRAITEMENT INSCRIPTION RECRUTEUR
    case 'traiter_inscription_recruteur':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=inscription_recruteur');
            exit;
        }

        try {
            inscrireUtilisateur($connexion, $_POST, 'RECRUTEUR', $_FILES);

        } catch (Throwable $e) {

            $erreur = $e->getMessage();

            require __DIR__ . '/vues/authentification/inscription_recruteur.php';
        }

        break;


    // TRAITEMENT CONNEXION
    case 'traiter_connexion':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=connexion');
            exit;
        }

        try {

            connecterUtilisateur(
                $connexion,
                $_POST['email'] ?? '',
                $_POST['mot_de_passe'] ?? ''
            );

        } catch (Throwable $e) {

            $erreur = $e->getMessage();

            require __DIR__ . '/vues/authentification/connexion.php';
        }

        break;


    // DASHBOARD CANDIDAT
    case 'dashboard_candidat':

        require_once __DIR__ . '/controleur/CandidatController.php';
        afficherDashboardCandidat();

        break;


    // DASHBOARD RECRUTEUR
    case 'dashboard_recruteur':

        require_once __DIR__ . '/controleur/RecruteurController.php';
        
        afficherDashboardRecruteur();

        break;


    // DASHBOARD ADMINISTRATEUR
    case 'dashboard_admin':

        require_once __DIR__ . '/controleur/AdminController.php';
        afficherDashboardAdmin();

        break;


    // DECONNEXION
    case 'deconnexion':

        session_unset();
        session_destroy();

        header('Location: index.php?page=accueil');
        exit;


    // PAGE INTROUVABLE
    default:

        http_response_code(404);
        echo "Page introuvable.";

        break;
}

