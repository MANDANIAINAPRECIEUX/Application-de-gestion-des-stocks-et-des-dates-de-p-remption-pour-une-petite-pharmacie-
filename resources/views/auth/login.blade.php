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

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* =========================================
           RESET
        ========================================= */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
        }


        /* =========================================
           PAGE PRINCIPALE
        ========================================= */

        .login-page {

            min-height: 100vh;

            display: flex;

            align-items: center;
            justify-content: center;

            padding: 40px 20px;

            background-image:
                linear-gradient(
                    rgba(239, 255, 239, 0.78),
                    rgba(239, 255, 239, 0.78)
                ),
                url('{{ asset('images/pharma-background.jpg') }}');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;
        }


        /* =========================================
           CADRE PRINCIPAL
        ========================================= */

        .login-card {

            width: 100%;

            max-width: 1000px;

            min-height: 570px;

            display: flex;

            background: white;

            border-radius: 10px;

            overflow: hidden;

            box-shadow:
                0 25px 60px rgba(0, 80, 30, 0.20),
                0 8px 25px rgba(0, 0, 0, 0.10);
        }


        /* =========================================
           PARTIE GAUCHE
        ========================================= */

        .login-brand {

            width: 55%;

            position: relative;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 50px;

            background: #176b08;

            overflow: hidden;
        }


        /* =========================================
           CONTENU GAUCHE
        ========================================= */

        .brand-content {

            position: relative;

            z-index: 2;

            width: 100%;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            text-align: center;
        }


        /* =========================================
           CERCLE DU LOGO
        ========================================= */

        .logo-container {

            width: 330px;

            height: 330px;

            border-radius: 50%;

            background: #e8f8e5;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.12);

            overflow: hidden;

            perspective: 1000px;
        }


        /* =========================================
           LOGO QUI TOURNE EN 3D
        ========================================= */

        .logo-container img {

            width: 100%;

            height: 100%;

            object-fit: contain;

            border-radius: 50%;

            /*
             * Animation complète :
             *
             * 0 à 2 secondes  = 2 rotations
             * 2 à 7 secondes  = pause
             *
             * Puis recommence.
             */
            animation: rotation3D 13s linear infinite;

            transform-style: preserve-3d;

            backface-visibility: visible;
        }


        /* =========================================
           ANIMATION ROTATION 3D

           0%   = début
           14.285% = 1 seconde
           28.571% = 2 secondes

           Ensuite pause jusqu'à 100%.
        ========================================= */

        @keyframes rotation3D {

            /* 0 à 5 secondes : 1 rotation complète */
            0% {
                transform:
                    rotateY(0deg)
                    rotateX(0deg);
            }

            38.461% {
                transform:
                    rotateY(360deg)
                    rotateX(0deg);
            }

            /* 5 à 13 secondes : pause */
            100% {
                transform:
                    rotateY(360deg)
                    rotateX(0deg);
            }

        }

        /* =========================================
           NOM PHARMA STOCK
        ========================================= */

        .brand-title {

            margin-top: 25px;

            font-size: 30px;

            font-weight: 700;

            color: white;
        }


        .brand-subtitle {

            margin-top: 8px;

            font-size: 16px;

            color: #e5f8e1;
        }


        /* =========================================
           DECORATIONS GAUCHE
        ========================================= */

        .decor-circle-one {

            position: absolute;

            width: 230px;

            height: 230px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.06);

            top: -80px;

            left: -80px;
        }


        .decor-circle-two {

            position: absolute;

            width: 280px;

            height: 280px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.05);

            bottom: -130px;

            right: -100px;
        }


        /* =========================================
           PARTIE DROITE
        ========================================= */

        .login-form-section {

            width: 45%;

            background: #ffffff;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 50px 60px;
        }


        /* =========================================
           CONTENEUR FORMULAIRE
        ========================================= */

        .login-form-container {

            width: 100%;

            max-width: 360px;

            margin: 0 auto;
        }


        /* =========================================
           TITRE BONJOUR
        ========================================= */

        .welcome-title {

            margin: 0;

            font-size: 52px;

            line-height: 1.1;

            font-weight: 500;

            color: #237b08;

            text-align: center;
        }


        /* =========================================
           SOUS-TITRE
        ========================================= */

        .welcome-subtitle {

            margin-top: 20px;

            margin-bottom: 35px;

            font-size: 18px;

            color: #222222;

            text-align: center;
        }


        /* =========================================
           GROUPE FORMULAIRE
        ========================================= */

        .form-group {

            margin-bottom: 22px;
        }


        /* =========================================
           LABEL
        ========================================= */

        .form-label {

            display: block;

            margin-bottom: 8px;

            font-size: 14px;

            color: #555555;
        }


        /* =========================================
           CHAMPS EMAIL / MOT DE PASSE
        ========================================= */

        .form-input {

            width: 100%;

            height: 48px;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            background: #ffffff;

            padding: 8px 14px;

            font-size: 16px;

            color: #222222;

            outline: none;

            transition: all 0.25s ease;
        }


        .form-input:focus {

            border-color: #237b08;

            box-shadow:
                0 0 0 3px rgba(35, 123, 8, 0.12);
        }


        .form-input::placeholder {

            color: #aaa;
        }


        /* =========================================
           MOT DE PASSE OUBLIE
        ========================================= */

        .form-options {

            display: flex;

            justify-content: flex-end;

            margin-top: -5px;

            margin-bottom: 25px;
        }


        .forgot-password {

            font-size: 14px;

            color: #333333;

            text-decoration: none;

            transition: color 0.2s ease;
        }


        .forgot-password:hover {

            color: #237b08;
        }


        /* =========================================
           MESSAGE ERREUR
        ========================================= */

        .error-message {

            margin-bottom: 20px;

            padding: 12px 15px;

            border-radius: 10px;

            background: #fff1f1;

            border: 1px solid #ffcaca;

            color: #c62828;

            font-size: 14px;

            line-height: 1.5;
        }


        /* =========================================
           BOUTON CONNEXION
        ========================================= */

        .login-button {

            width: 100%;

            height: 48px;

            border: none;

            border-radius: 10px;

            background: #237b08;

            color: white;

            font-size: 17px;

            font-weight: 500;

            cursor: pointer;

            box-shadow:
                0 5px 12px rgba(35, 123, 8, 0.20);

            transition: all 0.25s ease;
        }


        .login-button:hover {

            background: #1b6106;

            transform: translateY(-1px);

            box-shadow:
                0 7px 16px rgba(35, 123, 8, 0.25);
        }


        .login-button:active {

            transform: translateY(0);
        }


        .login-button:disabled {

            opacity: 0.65;

            cursor: not-allowed;

            transform: none;
        }


        /* =========================================
           COPYRIGHT
        ========================================= */

        .copyright {

            margin-top: 30px;

            text-align: center;

            font-size: 12px;

            color: #aaa;
        }


        /* =========================================
           RESPONSIVE TABLETTE
        ========================================= */

        @media (max-width: 900px) {

            .login-card {

                max-width: 750px;
            }


            .login-brand {

                width: 50%;

                padding: 30px;
            }


            .login-form-section {

                width: 50%;

                padding: 40px;
            }


            .logo-container {

                width: 240px;

                height: 240px;
            }


            .brand-title {

                font-size: 25px;
            }


            .welcome-title {

                font-size: 42px;
            }
        }


        /* =========================================
           RESPONSIVE MOBILE
        ========================================= */

        @media (max-width: 700px) {

            .login-page {

                padding: 20px 15px;
            }


            .login-card {

                max-width: 500px;

                min-height: auto;

                flex-direction: column;

                border-radius: 10px;
            }


            .login-brand {

                width: 100%;

                min-height: 300px;

                padding: 30px;
            }


            .logo-container {

                width: 190px;

                height: 190px;

                padding: 15px;
            }


            .brand-title {

                margin-top: 15px;

                font-size: 23px;
            }


            .brand-subtitle {

                font-size: 14px;
            }


            .login-form-section {

                width: 100%;

                padding: 40px 30px;
            }


            .welcome-title {

                font-size: 38px;
            }


            .welcome-subtitle {

                margin-top: 15px;

                margin-bottom: 30px;

                font-size: 16px;
            }
        }


        /* =========================================
           PETIT MOBILE
        ========================================= */

        @media (max-width: 400px) {

            .login-page {

                padding: 10px;
            }


            .login-brand {

                min-height: 250px;

                padding: 20px;
            }


            .logo-container {

                width: 150px;

                height: 150px;
            }


            .brand-title {

                font-size: 20px;
            }


            .login-form-section {

                padding: 30px 22px;
            }


            .welcome-title {

                font-size: 34px;
            }
        }


        /* =========================================
           ACCESSIBILITE
        ========================================= */

        @media (prefers-reduced-motion: reduce) {

            .logo-container img {

                animation: none;
            }

        }

    </style>

</head>


<body>

    <!-- =========================================
         PAGE LOGIN
    ========================================== -->

    <div class="login-page">


        <!-- =====================================
             CADRE PRINCIPAL
        ====================================== -->

        <div class="login-card">


            <!-- =================================
                 PARTIE GAUCHE
            ================================== -->

            <div class="login-brand">


                <!-- Décorations -->

                <div class="decor-circle-one"></div>

                <div class="decor-circle-two"></div>


                <!-- Contenu -->

                <div class="brand-content">


                    <!-- Cercle du logo -->

                    <div class="logo-container">

                        <img
                            src="{{ asset('images/pharma-logo.png') }}"
                            alt="Logo Pharma Stock"
                        >

                    </div>


                    <!-- Nom -->

                    <h1 class="brand-title">

                        Pharma Stock

                    </h1>


                    <!-- Description -->

                    <p class="brand-subtitle">

                        Gestion intelligente de votre pharmacie

                    </p>


                </div>

            </div>


            <!-- =================================
                 PARTIE DROITE
            ================================== -->

            <div class="login-form-section">


                <div class="login-form-container">


                    <!-- =================================
                         TITRE
                    ================================== -->

                    <h2 class="welcome-title">

                        Bonjour

                    </h2>


                    <!-- =================================
                         SOUS-TITRE
                    ================================== -->

                    <p class="welcome-subtitle">

                        Connectez-vous à votre compte

                    </p>


                    <!-- =================================
                         ERREUR LARAVEL
                    ================================== -->

                    @if ($errors->any())

                        <div class="error-message">

                            {{ $errors->first() }}

                        </div>

                    @endif


                    <!-- =================================
                         FORMULAIRE
                    ================================== -->

                    <form id="loginForm">

                        @csrf


                        <!-- EMAIL -->

                        <div class="form-group">

                            <label
                                for="email"
                                class="form-label"
                            >

                                Adresse e-mail

                            </label>


                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="email"
                                class="form-input"
                                placeholder="admin@pharmacie.com"
                            >

                        </div>


                        <!-- MOT DE PASSE -->

                        <div class="form-group">

                            <label
                                for="password"
                                class="form-label"
                            >

                                Mot de passe

                            </label>


                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="form-input"
                                placeholder="Votre mot de passe"
                            >

                        </div>


                        <!-- =================================
                             MOT DE PASSE OUBLIE
                        ================================== -->

                        <div class="form-options">

                            <a
                                href="#"
                                class="forgot-password"
                                onclick="return false;"
                            >

                                Mot de passe oublié ?

                            </a>

                        </div>


                        <!-- =================================
                             ERREUR JAVASCRIPT
                        ================================== -->

                        <div
                            id="errorMessage"
                            class="error-message hidden"
                        ></div>


                        <!-- =================================
                             BOUTON
                        ================================== -->

                        <button
                            type="submit"
                            id="loginButton"
                            class="login-button"
                        >

                            Se connecter

                        </button>


                    </form>


                    <!-- =================================
                         COPYRIGHT
                    ================================== -->

                    <p class="copyright">

                        © {{ date('Y') }} Pharma Stock

                    </p>


                </div>

            </div>


        </div>

    </div>


    <!-- =========================================
         JAVASCRIPT CONNEXION
    ========================================== -->

    <script>

        document
            .getElementById('loginForm')
            .addEventListener('submit', async function (event) {


                /* Empêcher le rechargement de la page */

                event.preventDefault();


                /* =================================
                   RÉCUPÉRATION DES DONNÉES
                ================================== */

                const email =
                    document
                        .getElementById('email')
                        .value
                        .trim();


                const password =
                    document
                        .getElementById('password')
                        .value;


                /* =================================
                   ÉLÉMENTS INTERFACE
                ================================== */

                const errorMessage =
                    document.getElementById(
                        'errorMessage'
                    );


                const loginButton =
                    document.getElementById(
                        'loginButton'
                    );


                /* =================================
                   RESET ERREUR
                ================================== */

                errorMessage.textContent = '';

                errorMessage.classList.add(
                    'hidden'
                );


                /* =================================
                   DÉSACTIVER BOUTON
                ================================== */

                loginButton.disabled = true;

                loginButton.textContent =
                    'Connexion...';


                try {


                    /* =================================
                       APPEL API
                    ================================== */

                    const response = await fetch(
                        '/api/auth/login',
                        {
                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json'
                            },

                            body: JSON.stringify({

                                email: email,

                                password: password

                            })
                        }
                    );


                    /* =================================
                       RÉCUPÉRER RÉPONSE
                    ================================== */

                    const data =
                        await response.json();


                    /* =================================
                       VÉRIFIER RÉPONSE
                    ================================== */

                    if (!response.ok) {

                        throw new Error(
                            data.message ||
                            'Email ou mot de passe incorrect.'
                        );

                    }


                    /* =================================
                       SAUVEGARDER TOKEN
                    ================================== */

                    localStorage.setItem(
                        'pharma_token',
                        data.token
                    );


                    /* =================================
                       SAUVEGARDER UTILISATEUR
                    ================================== */

                    localStorage.setItem(
                        'pharma_user',
                        JSON.stringify(
                            data.user
                        )
                    );


                    /* =================================
                       REDIRECTION
                    ================================== */

                    window.location.replace(
                        '/dashboard'
                    );


                } catch (error) {


                    /* =================================
                       AFFICHER ERREUR
                    ================================== */

                    console.error(
                        'Erreur de connexion :',
                        error
                    );


                    errorMessage.textContent =
                        error.message ||
                        'Une erreur est survenue lors de la connexion.';


                    errorMessage.classList.remove(
                        'hidden'
                    );


                } finally {


                    /* =================================
                       RÉACTIVER BOUTON
                    ================================== */

                    loginButton.disabled = false;

                    loginButton.textContent =
                        'Se connecter';

                }

            });

    </script>

</body>

</html>
