/* =====================================================
   PAGE LOGIN
===================================================== */

document.getElementById('loginForm')
    .addEventListener('submit', async function (event) {

        /* Empêcher le rechargement de la page */
        event.preventDefault();

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        const errorMessage = document.getElementById('errorMessage');
        const loginButton = document.getElementById('loginButton');

        /* Reset erreur */
        errorMessage.textContent = '';
        errorMessage.classList.add('hidden');

        /* Désactiver le bouton */
        loginButton.disabled = true;
        loginButton.textContent = 'Connexion...';

        try {

            const response = await fetch('/api/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Email ou mot de passe incorrect.'
                );
            }

            /* Sauvegarder token et utilisateur */
            localStorage.setItem('pharma_token', data.token);
            localStorage.setItem('pharma_user', JSON.stringify(data.user));

            /* Redirection */
            window.location.replace('/dashboard');

        } catch (error) {

            console.error('Erreur de connexion :', error);

            errorMessage.textContent =
                error.message ||
                'Une erreur est survenue lors de la connexion.';

            errorMessage.classList.remove('hidden');

        } finally {

            loginButton.disabled = false;
            loginButton.textContent = 'Se connecter';

        }

    });
