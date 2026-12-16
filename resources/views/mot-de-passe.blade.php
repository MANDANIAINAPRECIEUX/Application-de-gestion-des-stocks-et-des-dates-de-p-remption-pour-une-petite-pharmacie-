<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">

    <title>Réinitialisation du mot de passe - Pharma Stock</title>

    {{-- Chemin de l'image de fond (résolu par Laravel, pas par Vite) --}}
    <style>
        :root {
            --login-bg: url('{{ asset('images/pharma-background.jpg') }}');
        }
    </style>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/pages/mot-de-passe.css',
        'resources/js/pages/mot-de-passe.js'
    ])
</head>

<body>
    <div class="login-page">
        <div class="login-card">

            <!-- PARTIE GAUCHE -->
            <div class="login-brand">

                <div class="decor-circle-one"></div>
                <div class="decor-circle-two"></div>

                <div class="brand-content">

                    <div class="logo-container">
                        <img src="{{ asset('images/pharma-logo.png') }}" alt="Logo Pharma Stock">
                    </div>

                    <h1 class="brand-title">Pharma Stock</h1>

                    <p class="brand-subtitle">
                        Gestion intelligente de votre pharmacie
                    </p>

                </div>

            </div>

            <!-- PARTIE DROITE -->
            <div class="login-form-section">

                <div class="login-form-container">

                    <!-- Réinitialisation du mot de passe -->
                    <div id="reset-section" class="hidden">

                        <h1 class="welcome-title">Réinitialisation</h1>

                        <div id="reset-message" class="message"></div>

                        <form id="reset-form">

                            <div class="form-group">
                                <label for="reset-email">Adresse e-mail</label>
                                <input type="email" id="reset-email" name="email" readonly required>
                            </div>

                            <div class="form-group">
                                <label for="password">Nouveau mot de passe</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Saisissez votre nouveau mot de passe"
                                    autocomplete="new-password"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Confirmer le mot de passe</label>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Confirmez votre nouveau mot de passe"
                                    autocomplete="new-password"
                                    required>
                            </div>

                            <button type="submit" id="reset-button" class="submit-button">
                                Réinitialiser mon mot de passe
                            </button>

                        </form>

                    </div>

                    <!-- Demande de lien par e-mail -->
                    <div id="forgot-section" class="hidden">

                        <h1 class="welcome-title">Mot de passe oublié ?</h1>

                        <p class="form-description">
                            Entrez votre adresse e-mail pour recevoir un lien
                            de réinitialisation de votre mot de passe.
                        </p>

                        <div id="forgot-message" class="message"></div>

                        <form id="forgot-form">

                            <div class="form-group">
                                <label for="forgot-email">Adresse e-mail</label>
                                <input
                                    type="email"
                                    id="forgot-email"
                                    name="email"
                                    placeholder="exemple@email.com"
                                    autocomplete="email"
                                    required>
                            </div>

                            <button type="submit" id="forgot-button" class="submit-button">
                                Envoyer le lien
                            </button>

                        </form>

                    </div>

                    <a href="{{ url('/login') }}" class="back-link">
                        ← Retour à la connexion
                    </a>

                </div>

            </div>

        </div>
    </div>
</body>

</html>
