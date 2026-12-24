<?php
// Formulaire d'inscription candidat — OPEN JOB CMR
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Candidat — OPEN JOB CMR</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="oj-body">
    <?php require_once __DIR__ . '/../composants/navbar.php'; ?>

    <main class="oj-auth-main">
        <div class="container">
            <div class="oj-auth-shell oj-auth-shell--wide">
                <div class="oj-auth-card">
                    <span class="oj-auth-badge">
                        <i class="bi bi-person-badge"></i> Parcours Candidat
                    </span>
                    <h1 class="oj-auth-title">Créer un compte candidat</h1>
                    <p class="oj-auth-subtitle">
                        Renseignez vos informations de connexion et votre profil professionnel.
                    </p>

                    <form
                        method="POST"
                        action="index.php?page=traiter_inscription_candidat"
                        enctype="multipart/form-data"
                        data-oj-auth-form
                        novalidate
                    >
                        <div class="oj-auth-section-label">Informations de compte</div>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
                                <div class="invalid-feedback">Veuillez saisir une adresse e-mail valide.</div>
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

                        <div class="oj-auth-section-label">Identité &amp; coordonnées</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom" required>
                                <div class="invalid-feedback">Le nom est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" required>
                                <div class="invalid-feedback">Le prénom est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="telephone" name="telephone" placeholder="+237 6XX XX XX XX" required>
                                <div class="invalid-feedback">Le numéro de téléphone est obligatoire.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="ville" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="ville" name="ville" placeholder="Douala, Yaoundé..." required>
                                <div class="invalid-feedback">La ville est obligatoire.</div>
                            </div>
                        </div>

                        <div class="oj-auth-section-label">Profil professionnel</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="titre_professionnel" class="form-label">Titre professionnel</label>
                                <input type="text" class="form-control" id="titre_professionnel" name="titre_professionnel" placeholder="Ex. Développeur Full-Stack" required>
                                <div class="invalid-feedback">Veuillez indiquer votre titre professionnel.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="domaine" class="form-label">Domaine</label>
                                <input type="text" class="form-control" id="domaine" name="domaine" placeholder="Ex. Informatique, Finance, Marketing" required>
                                <div class="invalid-feedback">Veuillez indiquer votre domaine.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="niveau_etude" class="form-label">Niveau d'étude</label>
                                <select class="form-select" id="niveau_etude" name="niveau_etude" required>
                                    <option value="">Sélectionner un niveau</option>
                                    <option value="BEPC / CAP">BEPC / CAP</option>
                                    <option value="Baccalauréat">Baccalauréat</option>
                                    <option value="BTS / DUT">BTS / DUT</option>
                                    <option value="Licence">Licence</option>
                                    <option value="Master">Master</option>
                                    <option value="Doctorat">Doctorat</option>
                                </select>
                                <div class="invalid-feedback">Veuillez sélectionner votre niveau d'étude.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="biographie" class="form-label">Biographie</label>
                                <textarea class="form-control" id="biographie" name="biographie" rows="4" required></textarea>
                                <div class="invalid-feedback">Veuillez rédiger une brève biographie.</div>
                            </div>
                        </div>

                        <div class="oj-auth-section-label">Documents &amp; liens</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="cv" class="form-label">CV</label>
                                <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                                <div class="form-text">PDF, DOC ou DOCX — 5 Mo max.</div>
                                <div class="invalid-feedback">Veuillez joindre votre CV (5 Mo max).</div>
                            </div>
                            <div class="col-md-6">
                                <label for="photo_profil" class="form-label">Photo de profil</label>
                                <input type="file" class="form-control" id="photo_profil" name="photo_profil" accept=".jpg,.jpeg,.png,.webp" required>
                                <div class="form-text">JPG, PNG ou WEBP — 2 Mo max.</div>
                                <div class="invalid-feedback">Veuillez joindre une photo de profil (2 Mo max).</div>
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">Profil LinkedIn <span class="text-secondary fw-normal">(facultatif)</span></label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin" placeholder="https://www.linkedin.com/in/...">
                            </div>
                            <div class="col-md-6">
                                <label for="portfolio" class="form-label">Portfolio <span class="text-secondary fw-normal">(facultatif)</span></label>
                                <input type="url" class="form-control" id="portfolio" name="portfolio" placeholder="https://...">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn oj-btn-primary w-100">
                                Finaliser l'inscription candidat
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
   

    <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger">
        <?= nl2br(htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8')) ?>
    </div>
<?php endif; ?>
    <script src="assets/js/accueil.js" defer></script>
    <script src="assets/js/auth.js" defer></script>
</body>
</html>