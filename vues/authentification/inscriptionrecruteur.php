<?php
// Formulaire d'inscription recruteur — OPEN JOB CMR
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Recruteur — OPEN JOB CMR</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="oj-body">


    <main class="oj-auth-main">
        <div class="container">
            <div class="oj-auth-shell oj-auth-shell--wide">
                <div class="oj-auth-card oj-auth-card--teal">
                    <span class="oj-auth-badge oj-auth-badge--teal">
                        <i class="bi bi-building-check"></i> Parcours Recruteur
                    </span>
                    <h1 class="oj-auth-title">Créer un compte recruteur</h1>
                    <p class="oj-auth-subtitle">
                        Enregistrez votre compte entreprise pour publier des offres et gérer vos candidatures.
                    </p>

                    <form method="POST" action="index.php?page=traiter_inscription_recruteur" data-oj-auth-form novalidate>
                        <div class="oj-auth-section-label">Informations de compte</div>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
                                <div class="invalid-feedback">Veuillez saisir une adresse e-mail professionnelle valide.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                                <div class="oj-password-wrap">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="mot_de_passe"
                                        name="mot_de_passe"
                                        minlength="8"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button type="button" class="oj-toggle-password" data-target="mot_de_passe" aria-label="Afficher le mot de passe">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">8 caractères minimum.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirmation_mot_de_passe" class="form-label">Confirmation du mot de passe</label>
                                <div class="oj-password-wrap">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="confirmation_mot_de_passe"
                                        name="confirmation_mot_de_passe"
                                        minlength="8"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button type="button" class="oj-toggle-password" data-target="confirmation_mot_de_passe" aria-label="Afficher la confirmation">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Les mots de passe doivent correspondre.</div>
                            </div>
                        </div>

                        <div class="oj-auth-section-label">Informations de l'entreprise</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom_entreprise" class="form-label">Nom de l'entreprise</label>
                                <input type="text" class="form-control" id="nom_entreprise" name="nom_entreprise" required>
                                <div class="invalid-feedback">Le nom de l'entreprise est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="secteur_activite" class="form-label">Secteur d'activité</label>
                                <input type="text" class="form-control" id="secteur_activite" name="secteur_activite" required>
                                <div class="invalid-feedback">Le secteur d'activité est obligatoire.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                <div class="invalid-feedback">Veuillez décrire l'entreprise.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="telephone" name="telephone" placeholder="+237 2XX XX XX XX" required>
                                <div class="invalid-feedback">Le téléphone est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="ville" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="ville" name="ville" required>
                                <div class="invalid-feedback">La ville est obligatoire.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="adresse" class="form-label">Adresse</label>
                                <input type="text" class="form-control" id="adresse" name="adresse" required>
                                <div class="invalid-feedback">L'adresse est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="site_web" class="form-label">Site web</label>
                                <input type="url" class="form-control" id="site_web" name="site_web" placeholder="https://www.entreprise.cm">
                            </div>
                            <div class="col-md-6">
                                <label for="numero_contribuable" class="form-label">Numéro de contribuable</label>
                                <input type="text" class="form-control" id="numero_contribuable" name="numero_contribuable" required>
                                <div class="invalid-feedback">Le numéro de contribuable est obligatoire.</div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn oj-btn-teal w-100">
                                Finaliser l'inscription recruteur
                            </button>
                            <div data-oj-feedback></div>
                        </div>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0 text-secondary">
                        Vous avez déjà un compte ?
                        <a href="index.php?page=connexion" class="oj-auth-footer-link">Se connecter</a>
                        ·
                        <a href="index.php?page=inscription" class="oj-auth-footer-link">Changer de profil</a>
                    </p>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/accueil.js" defer></script>
    <script src="assets/js/auth.js" defer></script>
</body>
</html>