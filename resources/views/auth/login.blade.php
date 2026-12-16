<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Protection contre le cache après déconnexion -->
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Connexion - Pharma Stock</title>

    {{-- Appliquer le thème (clair / sombre) AVANT l'affichage pour éviter le flash --}}
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('pharma_theme') || 'light';
                document.documentElement.setAttribute('data-theme', theme === 'dark' ? 'dark' : 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
        {{-- Chemins des images de fond (résolus par Laravel, pas par Vite) --}}
    <style>
        :root {
            --login-bg: url('{{ asset('images/pharma-background.jpg') }}');
            --login-bg-dark: url('{{ asset('images/pharma-background-copy.jpg') }}');
        }
    </style>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/pages/login.css',
        'resources/js/pages/login.js'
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

                    <h2 class="welcome-title">Bonjour</h2>

                    <p class="welcome-subtitle">
                        Connectez-vous à votre compte
                    </p>

                    {{-- Erreur Laravel --}}
                    @if ($errors->any())
                        <div class="error-message">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="loginForm">

                        @csrf

                        <div class="form-group">
                            <label for="email" class="form-label">Adresse e-mail</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="email"
                                class="form-input"
                                placeholder="admin@pharmacie.com">
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Mot de passe</label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="form-input"
                                placeholder="Votre mot de passe">
                        </div>

                        <div class="form-options">
                            <a href="/mot-de-passe-oublie" class="forgot-password">
                                Mot de passe oublié ?
                            </a>
                        </div>

                        {{-- Erreur JavaScript --}}
                        <div id="errorMessage" class="error-message hidden"></div>

                        <button type="submit" id="loginButton" class="login-button">
                            Se connecter
                        </button>

                    </form>

                    <p class="copyright">
                        © {{ date('Y') }} Pharma Stock
                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
