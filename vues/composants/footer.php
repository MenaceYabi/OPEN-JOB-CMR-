<?php
// Composant pied de page public pour OPEN JOB CMR (fragment HTML/PHP uniquement)
$anneeCourante = date('Y');
?>
<footer class="oj-footer">
    <div class="oj-container">
        <div class="oj-footer__grid">
            <div class="oj-footer__brand">
                <a href="index.php#accueil" class="oj-brand oj-brand--footer">
                    <span class="oj-brand__mark" aria-hidden="true">OJ</span>
                    <span class="oj-brand__text">
                        <strong>OPEN JOB</strong>
                        <small>CMR</small>
                    </span>
                </a>
                <p class="oj-footer__desc">
                    Plateforme camerounaise de mise en relation professionnelle conçue pour connecter
                    les talents locaux aux entreprises qui recrutent, dans un cadre clair et structuré.
                </p>
            </div>

            <div class="oj-footer__col">
                <h3 class="oj-footer__title">Navigation</h3>
                <ul class="oj-footer__links">
                    <li><a href="index.php#accueil">Accueil</a></li>
                    <li><a href="index.php#a-propos">À propos</a></li>
                    <li><a href="index.php#objectifs">Nos objectifs</a></li>
                    <li><a href="index.php#comment-ca-marche">Comment ça marche</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
            </div>

            <div class="oj-footer__col">
                <h3 class="oj-footer__title">Accès &amp; Contact</h3>
                <ul class="oj-footer__contact">
                    <li>Douala &amp; Yaoundé, Cameroun</li>
                    <li><a href="mailto:contact@openjobcmr.cm">contact@openjobcmr.cm</a></li>
                    <li><a href="index.php?page=connexion">Connexion</a></li>
                    <li><a href="index.php?page=inscription">Créer un compte</a></li>
                </ul>
            </div>

            <div class="oj-footer__col">
                <h3 class="oj-footer__title">Réseaux sociaux</h3>
                <div class="oj-socials" aria-label="Réseaux sociaux OPEN JOB CMR">
                    <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="oj-social-link">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                            <path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19ZM8.34 17.34V10.67H6.12V17.34H8.34ZM7.23 9.76C8 9.76 8.5 9.25 8.5 8.62C8.5 7.97 8 7.48 7.25 7.48C6.5 7.48 6 7.97 6 8.62C6 9.25 6.48 9.76 7.21 9.76H7.23ZM17.88 17.34V13.68C17.88 11.72 16.83 10.8 15.44 10.8C14.31 10.8 13.8 11.42 13.52 11.86V10.67H11.3C11.33 11.29 11.3 17.34 11.3 17.34H13.52V13.62C13.52 13.42 13.54 13.22 13.6 13.08C13.76 12.68 14.12 12.27 14.74 12.27C15.54 12.27 15.84 12.88 15.84 13.77V17.34H17.88Z"/>
                        </svg>
                    </a>
                    <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="oj-social-link">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                            <path d="M18.24 3H21L14.98 9.88L22.06 19.24H16.52L12.18 13.56L7.21 19.24H4.45L10.89 11.88L4.09 3H9.77L13.69 8.19L18.24 3ZM17.27 17.59H18.8L8.94 4.56H7.3L17.27 17.59Z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="oj-social-link">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                            <path d="M14 13.5H16.5L17.5 9.5H14V7.5C14 6.47 14 5.5 16 5.5H17.5V2.14C17.17 2.1 15.94 2 14.64 2C11.92 2 10 3.66 10 6.7V9.5H7V13.5H10V22H14V13.5Z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="oj-footer__bottom">
            <p>&copy; <?= htmlspecialchars((string) $anneeCourante, ENT_QUOTES, 'UTF-8') ?> OPEN JOB CMR. Tous droits réservés.</p>
            <p class="oj-footer__notice">Vitrine publique — consultation des offres et candidatures réservée aux membres authentifiés.</p>
        </div>
    </div>
</footer>