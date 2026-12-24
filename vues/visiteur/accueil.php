<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="OPEN JOB CMR : plateforme camerounaise de mise en relation entre chercheurs d'emploi et entreprises qui recrutent.">
    <title>OPEN JOB CMR — Rapprocher les talents et les entreprises au Cameroun</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
</head>


<body class="oj-body">
    <?php require_once __DIR__ . '/../composants/navbar.php'; ?>

    <main id="accueil">
  
        <section class="oj-hero" aria-labelledby="hero-title">
            <div class="oj-container oj-hero__grid">
                <div class="oj-hero__content">

                    <span class="oj-badge">Plateforme camerounaise de recrutement</span>
                    <h1 id="hero-title" class="oj-hero__title">
                        Connecter les talents du Cameroun aux entreprises qui recrutent.
                    </h1>
                    <p class="oj-hero__lead">
                        OPEN JOB CMR structure la rencontre entre candidats qualifiés et recruteurs
                        dans un espace fiable, sobre et accessible. L'accès aux offres d'emploi,
                        aux candidatures et aux outils de gestion s'effectue après création de compte.
                    </p>
                    <div class="oj-hero__actions">
                        <a href="#a-propos" class="oj-btn oj-btn--primary oj-btn--lg">Découvrir la plateforme</a>
                        <a href="index.php?page=inscription" class="oj-btn oj-btn--secondary oj-btn--lg">Créer un compte</a>
                    </div>
                </div>

                <div class="oj-hero__visual">
                    <div class="oj-photo-frame">
                        <img
                            src="assets/images/hero-cameroun-equipe.jpg"
                            alt="Professionnels camerounais échangeant autour d'un ordinateur portable dans un bureau moderne"
                            class="oj-photo-frame__img"
                        >
                        <div class="oj-photo-card">
                            <span class="oj-photo-card__dot" aria-hidden="true"></span>
                            <div>
                                <strong>Parcours dédiés</strong>
                                <p>Espaces distincts pour candidats et recruteurs</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3 : À PROPOS -->
        <section id="a-propos" class="oj-section oj-section--muted" aria-labelledby="about-title">
            <div class="oj-container oj-about__grid">
                <div>
                    <span class="oj-eyebrow">À propos</span>
                    <h2 id="about-title" class="oj-section__title">
                        Répondre à la fragmentation du marché de l'emploi au Cameroun.
                    </h2>
                </div>
                <div class="oj-about__copy">
                    <p>
                        Sur le marché de l'emploi camerounais, les chercheurs d'emploi font souvent face
                        à des annonces dispersées, peu vérifiées ou sans suivi clair, tandis que les
                        entreprises peinent à centraliser des candidatures structurées.
                    </p>
                    <p>
                        <strong>OPEN JOB CMR</strong> a pour mission d'offrir un cadre professionnel
                        unique où chaque profil est valorisé et où chaque recrutement suit un circuit
                        lisible. Afin de protéger la confidentialité des échanges et la qualité des
                        données, les catalogues d'offres et les dossiers de candidature restent réservés
                        aux utilisateurs authentifiés.
                    </p>
                </div>
            </div>
        </section>


        <section id="objectifs" class="oj-section" aria-labelledby="goals-title">
            <div class="oj-container">
                <div class="oj-section__header">
                    <span class="oj-eyebrow">Nos objectifs</span>
                    <h2 id="goals-title" class="oj-section__title">Une vision claire au service de l'emploi</h2>
                    <p class="oj-section__subtitle">
                        Quatre piliers guident la conception de la plateforme pour les acteurs économiques camerounais.
                    </p>
                </div>

                <div class="oj-grid oj-grid--4">
                    <article class="oj-card">
                        <div class="oj-card__icon" aria-hidden="true">01</div>
                        <h3 class="oj-card__title">Faciliter l'accès aux opportunités professionnelles</h3>
                        <p class="oj-card__text">
                            Centraliser l'orientation vers des débouchés pertinents au sein d'un environnement structuré.
                        </p>
                    </article>

                    <article class="oj-card">
                        <div class="oj-card__icon" aria-hidden="true">02</div>
                        <h3 class="oj-card__title">Simplifier le recrutement</h3>
                        <p class="oj-card__text">
                            Offrir aux organisations un cheminement clair de la publication à la sélection des profils.
                        </p>
                    </article>

                    <article class="oj-card">
                        <div class="oj-card__icon" aria-hidden="true">03</div>
                        <h3 class="oj-card__title">Valoriser les compétences</h3>
                        <p class="oj-card__text">
                            Mettre en avant les parcours, formations et expériences réelles des candidats.
                        </p>
                    </article>

                    <article class="oj-card">
                        <div class="oj-card__icon" aria-hidden="true">04</div>
                        <h3 class="oj-card__title">Rapprocher candidats et entreprises</h3>
                        <p class="oj-card__text">
                            Réduire la distance entre les besoins opérationnels des sociétés et les talents locaux.
                        </p>
                    </article>
                </div>
            </div>
        </section>


        <section id="comment-ca-marche" class="oj-section oj-section--muted" aria-labelledby="how-title">
            <div class="oj-container">
                <div class="oj-section__header">
                    <span class="oj-eyebrow">Comment ça marche ?</span>
                    <h2 id="how-title" class="oj-section__title">Deux parcours distincts, un même niveau d'exigence</h2>
                    <p class="oj-section__subtitle">
                        Chaque profil dispose d'un espace privé après inscription pour agir en toute sécurité.
                    </p>
                </div>

                <div class="oj-tracks">
                    <article class="oj-track-card">
                        <div class="oj-track-card__head">
                            <span class="oj-pill oj-pill--blue">Candidat</span>
                            <h3>Construire et suivre son parcours</h3>
                        </div>
                        <ol class="oj-steps">
                            <li class="oj-step">
                                <span class="oj-step__num">1</span>
                                <div>
                                    <strong>Créer un compte</strong>
                                    <p>Ouvrez votre accès personnel sur la plateforme.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num">2</span>
                                <div>
                                    <strong>Compléter son profil professionnel</strong>
                                    <p>Renseignez votre formation, vos compétences et vos expériences.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num">3</span>
                                <div>
                                    <strong>Consulter les offres depuis son espace personnel</strong>
                                    <p>Accédez aux opportunités actives une fois connecté.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num">4</span>
                                <div>
                                    <strong>Postuler et suivre ses candidatures</strong>
                                    <p>Transmettez vos dossiers et suivez l'avancement de vos démarches.</p>
                                </div>
                            </li>
                        </ol>
                    </article>

                    <article class="oj-track-card">
                        <div class="oj-track-card__head">
                            <span class="oj-pill oj-pill--teal">Recruteur</span>
                            <h3>Structurer et piloter ses recrutements</h3>
                        </div>
                        <ol class="oj-steps">
                            <li class="oj-step">
                                <span class="oj-step__num oj-step__num--teal">1</span>
                                <div>
                                    <strong>Créer un compte recruteur</strong>
                                    <p>Activez un accès dédié à la gestion des talents.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num oj-step__num--teal">2</span>
                                <div>
                                    <strong>Renseigner les informations de son entreprise</strong>
                                    <p>Présentez votre organisation, votre secteur et votre implantation.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num oj-step__num--teal">3</span>
                                <div>
                                    <strong>Publier des offres d'emploi depuis son espace</strong>
                                    <p>Diffusez vos besoins de recrutement auprès d'utilisateurs vérifiés.</p>
                                </div>
                            </li>
                            <li class="oj-step">
                                <span class="oj-step__num oj-step__num--teal">4</span>
                                <div>
                                    <strong>Examiner les candidatures et recruter</strong>
                                    <p>Évaluez les profils reçus et finalisez vos embauches.</p>
                                </div>
                            </li>
                        </ol>
                    </article>
                </div>
            </div>
        </section>

  
        <section id="avantages" class="oj-section" aria-labelledby="why-title">
            <div class="oj-container">
                <div class="oj-section__header">
                    <span class="oj-eyebrow">Pourquoi choisir OPEN JOB CMR ?</span>
                    <h2 id="why-title" class="oj-section__title">Des fondations pensées pour la confiance</h2>
                </div>

                <div class="oj-grid oj-grid--3">
                    <article class="oj-card">
                        <h3 class="oj-card__title">Clarté et lisibilité</h3>
                        <p class="oj-card__text">
                            Une interface épurée sans surcharge visuelle, permettant de se concentrer sur l'essentiel.
                        </p>
                    </article>

                    <article class="oj-card">
                        <h3 class="oj-card__title">Confidentialité maîtrisée</h3>
                        <p class="oj-card__text">
                            Les espaces de consultation, de candidature et de gestion restent protégés par authentification.
                        </p>
                    </article>

                    <article class="oj-card">
                        <h3 class="oj-card__title">Ancrage local</h3>
                        <p class="oj-card__text">
                            Une approche adaptée aux réalités professionnelles et organisationnelles du Cameroun.
                        </p>
                    </article>
                </div>
            </div>
        </section>


        <section class="oj-cta" aria-labelledby="cta-title">
            <div class="oj-container oj-cta__box">
                <div>
                    <span class="oj-eyebrow oj-eyebrow--light">Prêt à démarrer ?</span>
                    <h2 id="cta-title" class="oj-cta__title">
                        Rejoignez OPEN JOB CMR dès aujourd'hui.
                    </h2>
                    <p class="oj-cta__text">
                        Créez votre compte candidat ou recruteur pour accéder aux espaces dédiés de la plateforme.
                    </p>
                </div>
                <div class="oj-cta__actions">
                    <a href="index.php?page=inscription" class="oj-btn oj-btn--primary oj-btn--lg">Créer un compte</a>
                    <a href="index.php?page=connexion" class="oj-btn oj-btn--outline-light oj-btn--lg">Se connecter</a>
                </div>
            </div>
        </section>


        <section id="contact" class="oj-section oj-section--muted" aria-labelledby="contact-title">
            <div class="oj-container oj-contact__grid">
                <div>
                    <span class="oj-eyebrow">Contact</span>
                    <h2 id="contact-title" class="oj-section__title">Échanger avec l'équipe OPEN JOB CMR</h2>
                    <p class="oj-section__subtitle">
                        Une question sur la plateforme, l'inscription d'une entreprise ou un partenariat ?
                        Envoyez-nous un message public.
                    </p>
                    <ul class="oj-contact__meta">
                        <li><strong>Email :</strong> contact@openjobcmr.cm</li>
                        <li><strong>Zone :</strong> Douala &amp; Yaoundé, Cameroun</li>
                    </ul>
                </div>

                <form class="oj-form" id="ojContactForm" novalidate>
                    <div class="oj-form__row">
                        <div class="oj-form__group">
                            <label for="contactNom">Nom complet</label>
                            <input type="text" id="contactNom" name="nom" placeholder="Ex. Nadia Mbarga" required>
                        </div>
                        <div class="oj-form__group">
                            <label for="contactEmail">Adresse e-mail</label>
                            <input type="email" id="contactEmail" name="email" placeholder="nom@exemple.cm" required>
                        </div>
                    </div>

                    <div class="oj-form__group">
                        <label for="contactProfil">Vous êtes</label>
                        <select id="contactProfil" name="profil">
                            <option value="candidat">Candidat / Chercheur d'emploi</option>
                            <option value="recruteur">Recruteur / Entreprise</option>
                            <option value="partenaire">Partenaire / Information générale</option>
                        </select>
                    </div>

                    <div class="oj-form__group">
                        <label for="contactMessage">Message</label>
                        <textarea id="contactMessage" name="message" rows="4" placeholder="Précisez votre demande..." required></textarea>
                    </div>

                    <button type="submit" class="oj-btn oj-btn--primary">Envoyer le message</button>
                    <p class="oj-form__feedback" id="ojContactFeedback" role="status" aria-live="polite"></p>
                </form>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../composants/footer.php'; ?>
    <script src="assets/js/accueil.js" defer></script>
</body>
</html>