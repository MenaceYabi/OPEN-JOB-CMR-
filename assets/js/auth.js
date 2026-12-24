/* ==========================================================================
   OPEN JOB CMR — Validation frontend & interactions du module d'authentification
   ========================================================================== */

(function () {
    'use strict';

    // Affichage / masquage des mots de passe
    document.querySelectorAll('.oj-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-target');
            const input = targetId ? document.getElementById(targetId) : null;
            const icon = btn.querySelector('i');
            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            btn.setAttribute(
                'aria-label',
                isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );

            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });

    // Validation Bootstrap + vérification confirmation mot de passe & fichiers
    document.querySelectorAll('form[data-oj-auth-form]').forEach(function (form) {
        const passwordInput = form.querySelector('input[name="mot_de_passe"]');
        const confirmInput = form.querySelector('input[name="confirmation_mot_de_passe"]');
        const feedback = form.querySelector('[data-oj-feedback]');

        function checkPasswordMatch() {
            if (!passwordInput || !confirmInput) return;
            if (confirmInput.value && confirmInput.value !== passwordInput.value) {
                confirmInput.setCustomValidity('Les mots de passe ne correspondent pas.');
            } else {
                confirmInput.setCustomValidity('');
            }
        }

        if (passwordInput && confirmInput) {
            passwordInput.addEventListener('input', checkPasswordMatch);
            confirmInput.addEventListener('input', checkPasswordMatch);
        }

        // Vérification légère de la taille/extension des fichiers (CV & photo)
        form.querySelectorAll('input[type="file"]').forEach(function (fileInput) {
            fileInput.addEventListener('change', function () {
                fileInput.setCustomValidity('');
                const file = fileInput.files && fileInput.files[0];
                if (!file) return;

                const maxBytes = fileInput.name === 'cv' ? 5 * 1024 * 1024 : 2 * 1024 * 1024;
                if (file.size > maxBytes) {
                    fileInput.setCustomValidity(
                        fileInput.name === 'cv'
                            ? 'Le CV ne doit pas dépasser 5 Mo.'
                            : 'La photo de profil ne doit pas dépasser 2 Mo.'
                    );
                }
            });
        });

        form.addEventListener('submit', function (event) {
            checkPasswordMatch();
            form.classList.add('was-validated');

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                if (feedback) {
                    feedback.className = 'alert alert-danger mt-3 mb-0';
                    feedback.textContent = 'Veuillez vérifier les champs obligatoires avant de continuer.';
                }
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid instanceof HTMLElement) {
                    firstInvalid.focus();
                }
                return;
            }
            
            event.preventDefault();
          
        });
    });
})();