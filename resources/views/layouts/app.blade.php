<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>@yield('title', 'Pharma Stock') - Pharma Stock</title>

    {{-- Appliquer le thème AVANT l'affichage pour éviter le flash blanc --}}
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('pharma_theme') || 'light';
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- CSS commun : sidebar, header, cartes, tableaux, modals, mode sombre --}}
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ filemtime(public_path('css/layout.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}?v={{ filemtime(public_path('css/dark.css')) }}">

    {{-- CSS propre à chaque page (ancienne méthode, encore utilisée par les autres pages) --}}
    @stack('styles')

    {{-- CSS + JS de page chargés avec Vite (nouvelle méthode) --}}
    @stack('vite')
</head>

<body>

    @include('partials.sidebar')

    <main class="main-content">

        <div class="page-header">
            <div>
                <div class="page-title">@yield('page_title', 'Pharma Stock')</div>
                <div class="page-subtitle">@yield('page_subtitle')</div>
            </div>

            <div class="header-actions">
                {{-- Boutons spécifiques à une page (ex : bouton IA du dashboard) --}}
                @yield('header_actions')

                {{-- Bouton Paramètres --}}
                <button type="button" id="openSettingsButton" class="settings-header-button"
                        title="Paramètres" aria-label="Ouvrir les paramètres">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#237b08"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                </button>

                <div class="header-user">
                    <div id="headerUserAvatar" class="header-user-avatar">U</div>
                    <div>
                        <div id="headerUserName" class="header-user-name"><span id="userName">Utilisateur</span></div>
                        <div id="headerUserRole" class="header-user-role"><span id="userRole">Employé</span></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenu propre à chaque page --}}
        @yield('content')

    </main>

    {{-- Popups / messages propres à chaque page --}}
    @yield('modals')

    {{-- Popup Paramètres --}}
    <div id="settingsModal" class="modal hidden">
        <div class="settings-box">

            <div class="settings-header">
                <div class="settings-title">⚙️ Paramètres</div>
                <button type="button" id="closeSettingsModal" class="settings-close" aria-label="Fermer">×</button>
            </div>

            <div class="settings-body">

                <div class="settings-section-title">
                    {{ __('messages.language') }}
                </div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row-label">🌐 Langue / Language</div>
                        <div class="settings-row-help">
                            Choisissez votre langue préférée.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('language.switch') }}">
                        @csrf

                        <select name="locale"
                                onchange="this.form.submit()"
                                aria-label="Choisir la langue"
                                style="padding: 8px; border-radius: 8px; border: 1px solid #ccc;">

                            <option value="fr" {{ app()->getLocale() === 'fr' ? 'selected' : '' }}>
                                🇫🇷 Français
                            </option>

                            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>
                                🇬🇧 English
                            </option>

                        </select>
                    </form>
                </div>


                <div class="settings-section-title">Apparence</div>

                <div class="settings-row">
                    <div>
                        <div class="settings-row-label">🌙 Mode sombre</div>
                        <div class="settings-row-help">Réduit la luminosité de l'écran.</div>
                    </div>

                    <button type="button" id="themeSwitch" class="switch" role="switch"
                            aria-checked="false" aria-label="Activer le mode sombre">
                        <span class="switch-knob"></span>
                    </button>
                </div>

            </div>

        </div>
    </div>

    {{-- Traduction automatique FR -> EN (actif seulement si <html lang="en">) --}}
    <script src="{{ asset('js/i18n.js') }}?v={{ filemtime(public_path('js/i18n.js')) }}"></script>

    {{-- JS commun : thème, authentification, utilisateur, déconnexion --}}
    <script src="{{ asset('js/layout.js') }}?v={{ filemtime(public_path('js/layout.js')) }}"></script>

    {{-- JS propre à chaque page (ancienne méthode, encore utilisée par les autres pages) --}}
    @stack('scripts')

</body>
</html>
