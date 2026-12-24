<?php
// Interface frontend de connexion — OPEN JOB CMR
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — OPEN JOB CMR</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="oj-body">
    
 <a href="index.php?accueil.php" class="oj-auth-footer-link small">
                          Retour à l'accueil
                            </a>  

    <main class="oj-auth-main">
        <div class="container">
            <div class="oj-auth-shell">
                <div class="oj-auth-card">
                    <span class="oj-auth-badge">
                        <i class="bi bi-shield-lock"></i> Espace sécurisé
                    </span>
                    <h1 class="oj-auth-title">Connexion</h1>
                    <p class="oj-auth-subtitle">
                        Connectez-vous pour accéder à votre espace candidat ou recruteur sur OPEN JOB CMR.
                    </p>

                    <form method="POST" action="index.php?page=traiter_connexion" data-oj-auth-form novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="exemple@domaine.cm"
                                autocomplete="email"
                                required
                            >
                            <div class="invalid-feedback">Veuillez saisir une adresse e-mail valide.</div>
                        </div>

                        <div class="mb-3">
                            <label for="mot_de_passe" class="form-label">Mot de passe</label>
                            <div class="oj-password-wrap">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="mot_de_passe"
                                    name="mot_de_passe"
                                    placeholder="Votre mot de passe"
                                    autocomplete="current-password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="oj-toggle-password"
                                    data-target="mot_de_passe"
                                    aria-label="Afficher le mot de passe"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">Veuillez saisir votre mot de passe.</div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="se_souvenir"
                                    name="se_souvenir"
                                    value="1"
                                >
                                <label class="form-check-label" for="se_souvenir">
                                    Se souvenir de moi
                                </label>
                            </div>
                            <a href="index.php?page=mot_de_passe_oublie" class="oj-auth-footer-link small">
                                Mot de passe oublié ?
                            </a>
                        </div>

                        <button type="submit" class="btn oj-btn-primary w-100">
                            Se connecter
                        </button>

                        <div data-oj-feedback></div>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0 text-secondary">
                        Pas encore de compte ?
                        <a href="index.php?page=inscription" class="oj-auth-footer-link">Créer un compte</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    
    <script src="assets/js/accueil.js" defer></script>
    <script src="assets/js/auth.js" defer></script>
</body>
</html>