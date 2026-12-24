/* ==========================================================================
   OPEN JOB CMR — Navigation fluide fiable, menu mobile & révélation
   ========================================================================== */

(function () {
    'use strict';

    const header = document.querySelector('.oj-header');
    const burgerBtn = document.getElementById('ojBurgerBtn');
    const navMenu = document.getElementById('ojNavMenu');
    const anchorLinks = Array.from(document.querySelectorAll('a[href*="#"]'));
    const navLinks = Array.from(document.querySelectorAll('.oj-nav__link[data-nav]'));
    const contactForm = document.getElementById('ojContactForm');
    const contactFeedback = document.getElementById('ojContactFeedback');

    let scrollLockUntil = 0;

    function getHeaderOffset() {
        const h = header ? header.getBoundingClientRect().height : 84;
        return Math.round(h + 14);
    }

    function setMenuState(isOpen) {
        if (!burgerBtn || !navMenu) return;
        navMenu.classList.toggle('is-open', isOpen);
        burgerBtn.setAttribute('aria-expanded', String(isOpen));
        burgerBtn.setAttribute(
            'aria-label',
            isOpen ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation'
        );
    }

    function setActiveNav(navKey) {
        navLinks.forEach(function (link) {
            const matches = link.getAttribute('data-nav') === navKey;
            link.classList.toggle('is-active', matches);
            if (matches) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    function extractHashTarget(href) {
        if (!href || !href.includes('#')) return null;
        try {
            const url = new URL(href, window.location.href);
            const currentPath = window.location.pathname.replace(/\/+$/, '');
            const targetPath = url.pathname.replace(/\/+$/, '');
            const samePage =
                currentPath === targetPath ||
                targetPath === '' ||
                targetPath.endsWith('/index.php') && (currentPath === '' || currentPath.endsWith('/index.php'));

            if (!samePage) return null;
            const id = url.hash.replace(/^#/, '');
            return id ? document.getElementById(id) : null;
        } catch (_err) {
            return null;
        }
    }

    /* Menu burger */
    if (burgerBtn && navMenu) {
        burgerBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            const isOpen = navMenu.classList.contains('is-open');
            setMenuState(!isOpen);
        });

        document.addEventListener('click', function (event) {
            const target = event.target;
            if (!(target instanceof Element)) return;
            if (!navMenu.contains(target) && !burgerBtn.contains(target)) {
                setMenuState(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenuState(false);
            }
        });
    }

    /* Navigation fluide au clic sur n'importe quel onglet / ancre */
    anchorLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            const targetEl = extractHashTarget(link.getAttribute('href'));
            if (!targetEl) return;

            event.preventDefault();
            setMenuState(false);

            const navKey = link.getAttribute('data-nav') || targetEl.id;
            if (navKey) {
                setActiveNav(navKey);
            }

            const y = Math.max(
                0,
                window.scrollY + targetEl.getBoundingClientRect().top - getHeaderOffset()
            );

            scrollLockUntil = Date.now() + 850;

            window.scrollTo({
                top: y,
                behavior: 'smooth'
            });

            if (history.replaceState) {
                history.replaceState(null, '', '#' + targetEl.id);
            }
        });
    });

    /* Synchronisation de l'onglet actif pendant le scroll */
    const sections = [
        { id: 'accueil', nav: 'accueil' },
        { id: 'a-propos', nav: 'a-propos' },
        { id: 'contact', nav: 'contact' }
    ]
        .map(function (item) {
            const el = document.getElementById(item.id);
            return el ? { el: el, nav: item.nav } : null;
        })
        .filter(Boolean);

    function syncHeaderAndActiveTab() {
        if (header) {
            header.classList.toggle('oj-header--scrolled', window.scrollY > 10);
        }

        if (Date.now() < scrollLockUntil || sections.length === 0) return;

        const threshold = getHeaderOffset() + 120;
        let currentNav = sections[0].nav;

        for (let i = 0; i < sections.length; i += 1) {
            const rect = sections[i].el.getBoundingClientRect();
            if (rect.top <= threshold) {
                currentNav = sections[i].nav;
            }
        }

        const nearBottom =
            window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 40;
        if (nearBottom) {
            currentNav = 'contact';
        }

        setActiveNav(currentNav);
    }

    let rafId = null;
    window.addEventListener(
        'scroll',
        function () {
            if (rafId !== null) return;
            rafId = window.requestAnimationFrame(function () {
                syncHeaderAndActiveTab();
                rafId = null;
            });
        },
        { passive: true }
    );

    window.addEventListener('resize', function () {
        setMenuState(false);
        syncHeaderAndActiveTab();
    });

    syncHeaderAndActiveTab();

    /* Révélation progressive des cartes et blocs */
    const revealTargets = document.querySelectorAll(
        '.oj-section__header, .oj-about__grid, .oj-card, .oj-track-card, .oj-cta__box, .oj-contact__grid'
    );

    const prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealTargets.forEach(function (el) {
            el.classList.add('is-visible');
        });
    } else {
        revealTargets.forEach(function (el, index) {
            el.classList.add('oj-reveal');
            el.style.transitionDelay = String((index % 4) * 60) + 'ms';
        });

        const revealObserver = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            {
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.08
            }
        );

        revealTargets.forEach(function (el) {
            revealObserver.observe(el);
        });
    }

    /* Validation du formulaire de contact public */
    
/* Validation et envoi du formulaire de contact vers WhatsApp */
if (contactForm && contactFeedback) {
    contactForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const nomInput = document.getElementById('contactNom');
        const emailInput = document.getElementById('contactEmail');
        const messageInput = document.getElementById('contactMessage');

        const nom = nomInput ? nomInput.value.trim() : '';
        const email = emailInput ? emailInput.value.trim() : '';
        const message = messageInput ? messageInput.value.trim() : '';

        const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!nom || !emailValid || message.length < 10) {
            contactFeedback.textContent =
                'Veuillez renseigner votre nom, une adresse e-mail valide et un message (10 caractères minimum).';

            contactFeedback.classList.add('is-error');
            return;
        }

        // Numéro WhatsApp officiel à remplacer
        const numeroWhatsApp = '237688764489';

        // Construction du message
        const texteWhatsApp =
            `Bonjour OPEN JOB CMR !\n\n` +
            `Nom : ${nom}\n` +
            `E-mail : ${email}\n\n` +
            `Message :\n${message}`;

        // Encodage du message pour l'URL
        const urlWhatsApp =
            `https://wa.me/${numeroWhatsApp}?text=${encodeURIComponent(texteWhatsApp)}`;

        contactFeedback.classList.remove('is-error');
        contactFeedback.textContent =
            'Redirection vers WhatsApp...';

        // Ouverture de WhatsApp
        window.open(urlWhatsApp, '_blank');

        contactForm.reset();
    });
}

})();