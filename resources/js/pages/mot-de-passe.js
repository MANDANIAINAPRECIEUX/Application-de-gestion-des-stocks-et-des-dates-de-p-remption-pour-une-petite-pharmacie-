/* =====================================================
   PAGE MOT DE PASSE OUBLIE / REINITIALISATION
===================================================== */

const isReset = window.location.pathname.indexOf('/reinitialiser') === 0;

const params = new URLSearchParams(window.location.search);
const token = params.get('token');
const email = params.get('email');

const resetSection = document.getElementById('reset-section');
const forgotSection = document.getElementById('forgot-section');

if (isReset) {
    resetSection.classList.remove('hidden');
    document.getElementById('reset-email').value = email || '';
} else {
    forgotSection.classList.remove('hidden');
}

function showMessage(element, message, type) {

    element.textContent = message;
    element.className = 'message ' + type;

}

async function readResponse(response) {

    const text = await response.text();

    try {
        return text ? JSON.parse(text) : {};
    } catch (error) {
        return {
            message: text || 'Une erreur inattendue est survenue.'
        };
    }

}


/* ---------- DEMANDE D'UN LIEN DE REINITIALISATION ---------- */

document.getElementById('forgot-form')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const button = document.getElementById('forgot-button');
        const message = document.getElementById('forgot-message');

        const emailValue = document.getElementById('forgot-email').value.trim();

        button.disabled = true;
        button.textContent = 'Envoi en cours...';
        message.className = 'message';

        try {

            const response = await fetch('/api/auth/forgot-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: emailValue })
            });

            const data = await readResponse(response);

            if (!response.ok) {
                throw new Error(data.message || 'Impossible d’envoyer le lien.');
            }

            showMessage(
                message,
                data.message ||
                    'Si cette adresse est enregistrée, un lien de réinitialisation sera envoyé.',
                'success'
            );

        } catch (error) {

            showMessage(
                message,
                error.message || 'Erreur de connexion. Réessayez.',
                'error'
            );

        } finally {

            button.disabled = false;
            button.textContent = 'Envoyer le lien';

        }

    });


/* ---------- REINITIALISATION AVEC LE TOKEN RECU PAR E-MAIL ---------- */

document.getElementById('reset-form')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const button = document.getElementById('reset-button');
        const message = document.getElementById('reset-message');

        const password = document.getElementById('password').value;

        const passwordConfirmation =
            document.getElementById('password_confirmation').value;

        if (!token || !email) {

            showMessage(
                message,
                'Le lien de réinitialisation est incomplet. Demandez un nouveau lien par e-mail.',
                'error'
            );

            return;

        }

        if (password !== passwordConfirmation) {

            showMessage(
                message,
                'Les deux mots de passe ne correspondent pas.',
                'error'
            );

            return;

        }

        button.disabled = true;
        button.textContent = 'Réinitialisation en cours...';
        message.className = 'message';

        try {

            const response = await fetch('/api/auth/reset-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    token: token,
                    email: email,
                    password: password,
                    password_confirmation: passwordConfirmation
                })
            });

            const data = await readResponse(response);

            if (!response.ok) {

                let errorMessage = data.message || 'La réinitialisation a échoué.';

                if (data.errors) {
                    errorMessage = Object.values(data.errors).flat().join(' ');
                }

                throw new Error(errorMessage);

            }

            showMessage(
                message,
                data.message || 'Votre mot de passe a été modifié avec succès.',
                'success'
            );

            document.getElementById('password').value = '';
            document.getElementById('password_confirmation').value = '';

            setTimeout(function () {
                window.location.href = '/login';
            }, 2500);

        } catch (error) {

            showMessage(
                message,
                error.message || 'Erreur de connexion. Réessayez.',
                'error'
            );

        } finally {

            button.disabled = false;
            button.textContent = 'Réinitialiser mon mot de passe';

        }

    });
