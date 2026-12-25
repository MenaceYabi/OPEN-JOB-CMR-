/* ==========================================================================
   OPEN JOB CMR — Validation du module d'authentification
   ========================================================================== */

(function () {
    'use strict';

    // =====================================================
    // AFFICHAGE / MASQUAGE DES MOTS DE PASSE
    // =====================================================

    document.querySelectorAll('.oj-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.dataset.target;
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');

            if (!input) return;

            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            btn.setAttribute(
                'aria-label',
                visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );

            if (icon) {
                icon.className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });


    // =====================================================
    // VALIDATION DES FORMULAIRES
    // =====================================================

    document.querySelectorAll('form[data-oj-auth-form]').forEach(function (form) {

        const password = form.querySelector('[name="mot_de_passe"]');
        const confirmation = form.querySelector('[name="confirmation_mot_de_passe"]');

        const cv = form.querySelector('[name="cv"]');
        const photo = form.querySelector('[name="photo_profil"]');

        const feedback = form.querySelector('[data-oj-feedback]');


        // Afficher un message d'erreur
        function afficherErreur(message) {
            if (!feedback) return;

            feedback.className = 'alert alert-danger mt-3 mb-0';
            feedback.textContent = message;
        }


        // Effacer le message d'erreur
        function effacerErreur() {
            if (!feedback) return;

            feedback.className = '';
            feedback.textContent = '';
        }


        // Vérification des mots de passe
        function verifierMotDePasse() {
            if (!password || !confirmation) return;

            if (confirmation.value !== password.value) {
                confirmation.setCustomValidity(
                    'Les mots de passe ne correspondent pas.'
                );
            } else {
                confirmation.setCustomValidity('');
            }
        }


        if (password && confirmation) {
            password.addEventListener('input', verifierMotDePasse);
            confirmation.addEventListener('input', verifierMotDePasse);
        }


        // Vérification du CV
        if (cv) {
            cv.addEventListener('change', function () {

                cv.setCustomValidity('');

                const fichier = cv.files[0];

                if (!fichier) return;

                const extension = fichier.name.split('.').pop().toLowerCase();
                const extensionsAutorisees = ['pdf', 'doc', 'docx'];

                if (!extensionsAutorisees.includes(extension)) {
                    cv.setCustomValidity('Format de CV non autorisé.');
                } else if (fichier.size > 5 * 1024 * 1024) {
                    cv.setCustomValidity('Le CV ne doit pas dépasser 5 Mo.');
                }

            });
        }


        // Vérification de la photo
        if (photo) {
            photo.addEventListener('change', function () {

                photo.setCustomValidity('');

                const fichier = photo.files[0];

                if (!fichier) return;

                const extension = fichier.name.split('.').pop().toLowerCase();
                const extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];

                if (!extensionsAutorisees.includes(extension)) {
                    photo.setCustomValidity('Format de photo non autorisé.');
                } else if (fichier.size > 2 * 1024 * 1024) {
                    photo.setCustomValidity(
                        'La photo ne doit pas dépasser 2 Mo.'
                    );
                }

            });
        }


        // Validation avant envoi
        form.addEventListener('submit', function (event) {

            verifierMotDePasse();

            if (cv) cv.dispatchEvent(new Event('change'));
            if (photo) photo.dispatchEvent(new Event('change'));

            form.classList.add('was-validated');

            if (!form.checkValidity()) {

                event.preventDefault();
                event.stopPropagation();

                const premierChampInvalide = form.querySelector(':invalid');

                afficherErreur(
                    'Certains champs sont incorrects. Vérifiez les champs signalés.'
                );

                if (premierChampInvalide) {
                    premierChampInvalide.focus();
                    premierChampInvalide.reportValidity();
                }

                return;
            }

            // Si le formulaire est valide, on laisse PHP recevoir les données.
            effacerErreur();

        });

    });

})();