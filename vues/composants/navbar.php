<?php
// Composant de navigation publique pour OPEN JOB CMR (fragment HTML/PHP uniquement)
$currentSection = $currentSection ?? 'accueil';
?>
<header class="oj-header" id="top">
    <div class="oj-container oj-header__inner">
        <a href="index.php#accueil" class="oj-brand" aria-label="OPEN JOB CMR - Accueil">
            <span class="oj-brand__mark" aria-hidden="true">OJ</span>
            <span class="oj-brand__text">
                <strong>OPEN JOB</strong>
                <small>CMR</small>
            </span>
        </a>

        <button
            type="button"
            class="oj-burger"
            id="ojBurgerBtn"
            aria-label="Ouvrir le menu de navigation"
            aria-expanded="false"
            aria-controls="ojNavMenu"
        >
            <span class="oj-burger__line"></span>
            <span class="oj-burger__line"></span>
            <span class="oj-burger__line"></span>
        </button>

        <nav class="oj-nav" id="ojNavMenu" aria-label="Navigation principale">
            <ul class="oj-nav__list">
                <li class="oj-nav__item">
                    <a href="index.php#accueil" class="oj-nav__link" data-nav="accueil">Accueil</a>
                </li>
                <li class="oj-nav__item">
                    <a href="index.php#a-propos" class="oj-nav__link" data-nav="a-propos">À propos</a>
                </li>
                <li class="oj-nav__item">
                    <a href="index.php#contact" class="oj-nav__link" data-nav="contact">Contact</a>
                </li>
            </ul>

            <div class="oj-nav__actions">
                <a href="index.php?page=connexion" class="oj-btn oj-btn--ghost">Connexion</a>
                <a href="index.php?page=inscription" class="oj-btn oj-btn--primary">Inscription</a>
            </div>
        </nav>
    </div>
</header>