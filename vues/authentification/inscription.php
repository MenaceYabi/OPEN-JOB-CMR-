<?php
// Choix du type d'inscription — OPEN JOB CMR
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — OPEN JOB CMR</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="oj-body">


    <main class="oj-auth-main">
        <div class="container">
            <div class="oj-auth-shell oj-auth-shell--wide">
                <div class="text-center mb-5">
                    <span class="oj-auth-badge">
                        <i class="bi bi-person-plus"></i> Création de compte
                    </span>
                    <h1 class="oj-auth-title">Choisissez votre profil sur OPEN JOB CMR</h1>
                    <p class="oj-auth-subtitle mb-0">
                        Sélectionnez le parcours correspondant à votre objectif professionnel.
                    </p>
                </div>

                <div class="oj-role-grid">
                    <article class="oj-role-card">
                        <div class="oj-role-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2">Candidat</h2>
                        <p class="text-secondary mb-4">
                            Rechercher un emploi, créer son profil et déposer son CV.
                        </p>
                        <ul class="oj-role-list">
                            <li><i class="bi bi-check-circle-fill"></i> Profil professionnel structuré</li>
                            <li><i class="bi bi-check-circle-fill"></i> Dépôt de CV et photo de profil</li>
                            <li><i class="bi bi-check-circle-fill"></i> Suivi des candidatures depuis votre espace</li>
                        </ul>
                        <a href="index.php?page=inscription_candidat" class="btn oj-btn-primary mt-auto w-100">
                            S'inscrire comme candidat
                        </a>
                    </article>

                    <article class="oj-role-card">
                        <div class="oj-role-icon oj-role-icon--teal">
                            <i class="bi bi-building"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2">Recruteur</h2>
                        <p class="text-secondary mb-4">
                            Représenter une entreprise, publier des offres et recruter des talents.
                        </p>
                        <ul class="oj-role-list">
                            <li><i class="bi bi-check-circle-fill"></i> Fiche entreprise vérifiable</li>
                            <li><i class="bi bi-check-circle-fill"></i> Publication d'offres d'emploi</li>
                            <li><i class="bi bi-check-circle-fill"></i> Gestion et sélection des candidatures</li>
                        </ul>
                        <a href="index.php?page=inscription_recruteur" class="btn oj-btn-teal mt-auto w-100">
                            S'inscrire comme recruteur
                        </a>
                    </article>
                </div>

                <p class="text-center mt-5 mb-0 text-secondary">
                    Vous avez déjà un compte ?
                    <a href="index.php?page=connexion" class="oj-auth-footer-link">Se connecter</a>
                </p>
            </div>
        </div>
    </main>

    <script src="assets/js/auth.js" defer></script>
</body>
</html>