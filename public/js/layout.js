/* =====================================================
   LAYOUT COMMUN - Pharma Stock
   Thème, protection de connexion, infos utilisateur,
   déconnexion et prise en charge multilingue.
   Tout est dans une fonction isolée pour ne PAS entrer
   en conflit avec les scripts des pages.
===================================================== */

(function () {

    'use strict';

    /* ---------- LANGUE ---------- */

    var translations = {
        fr: {
            administrator: 'Administrateur',
            employee: 'Employé',
            logout: 'Déconnexion',
            loggingOut: 'Déconnexion...',
            user: 'Utilisateur'
        },
        en: {
            administrator: 'Administrator',
            employee: 'Employee',
            logout: 'Logout',
            loggingOut: 'Logging out...',
            user: 'User'
        }
    };

    // La langue est relue à chaque appel (et non une seule fois au chargement)
    function getLanguage() {
        var lang = (document.documentElement.lang || 'fr').toLowerCase();
        return lang.indexOf('en') === 0 ? 'en' : 'fr';
    }

    function translate(key) {
        var lang = getLanguage();
        return translations[lang][key] || translations.fr[key] || key;
    }


    /* ---------- AUTHENTIFICATION ---------- */

    function getToken() {
        return localStorage.getItem('pharma_token');
    }

    function clearSession() {
        localStorage.removeItem('pharma_token');
        localStorage.removeItem('pharma_user');
    }

    function goToLogin() {
        clearSession();
        window.location.replace('/login');
    }

    if (!getToken()) {
        goToLogin();
        return;
    }

    window.addEventListener('pageshow', function () {
        if (!getToken()) goToLogin();
    });

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible' && !getToken()) goToLogin();
    });


    /* ---------- THEME CLAIR / SOMBRE ---------- */

    function getTheme() {
        return document.documentElement.getAttribute('data-theme') === 'dark'
            ? 'dark'
            : 'light';
    }

    function updateThemeSwitch() {
        var themeSwitch = document.getElementById('themeSwitch');
        if (!themeSwitch) return;

        themeSwitch.setAttribute(
            'aria-checked',
            getTheme() === 'dark' ? 'true' : 'false'
        );
    }

    function setTheme(theme) {
        theme = (theme === 'dark') ? 'dark' : 'light';

        document.documentElement.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('pharma_theme', theme);
        } catch (e) {
            /* stockage indisponible */
        }

        updateThemeSwitch();

        // Permet aux pages (ex : graphiques) de réagir au changement
        document.dispatchEvent(
            new CustomEvent('themechange', { detail: { theme: theme } })
        );
    }

    var themeSwitchButton = document.getElementById('themeSwitch');

    if (themeSwitchButton) {
        themeSwitchButton.addEventListener('click', function () {
            setTheme(getTheme() === 'dark' ? 'light' : 'dark');
        });
    }

    updateThemeSwitch();


    /* ---------- POPUP PARAMETRES (menu sous l'engrenage) ---------- */

    var settingsModal = document.getElementById('settingsModal');
    var openSettingsButton = document.getElementById('openSettingsButton');
    var closeSettingsButton = document.getElementById('closeSettingsModal');

    function positionSettings() {
        if (!settingsModal) return;

        var panel = settingsModal.firstElementChild;
        if (!panel) return;

        var margin = 8;

        // Référence : le bandeau vert du haut (.page-header).
        // Le panneau se place juste en dessous, aligné sur son bord droit.
        var header = document.querySelector('.page-header');
        var ref = header || openSettingsButton;
        if (!ref) return;

        var rect = ref.getBoundingClientRect();

        // Fond transparent : il sert seulement à détecter le clic extérieur
        settingsModal.style.background = 'transparent';
        settingsModal.style.backdropFilter = 'none';

        panel.style.position = 'fixed';
        panel.style.margin = '0';
        panel.style.transform = 'none';
        panel.style.top = (rect.bottom + margin) + 'px';
        panel.style.left = 'auto';
        panel.style.right = Math.max(margin, window.innerWidth - rect.right) + 'px';
        panel.style.width = 'min(420px, calc(100vw - 16px))';
        panel.style.maxHeight = 'calc(100vh - ' + (rect.bottom + margin * 2) + 'px)';
        panel.style.overflowY = 'auto';
    }

    function openSettings() {
        if (!settingsModal) return;
        settingsModal.classList.remove('hidden');
        settingsModal.classList.add('flex');
        positionSettings();
    }

    function closeSettings() {
        if (!settingsModal) return;
        settingsModal.classList.add('hidden');
        settingsModal.classList.remove('flex');
    }

    if (openSettingsButton) {
        openSettingsButton.addEventListener('click', openSettings);
    }

    if (closeSettingsButton) {
        closeSettingsButton.addEventListener('click', closeSettings);
    }

    if (settingsModal) {
        settingsModal.addEventListener('click', function (event) {
            if (event.target === settingsModal) closeSettings();
        });
    }

    window.addEventListener('resize', function () {
        if (settingsModal && !settingsModal.classList.contains('hidden')) {
            positionSettings();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSettings();
    });


    /* ---------- UTILISATEUR (sidebar + header) ---------- */

    function setText(id, value) {
        var el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    var user = null;

    try {
        var stored = localStorage.getItem('pharma_user');
        user = stored ? JSON.parse(stored) : null;
    } catch (e) {
        console.error('Erreur lecture utilisateur :', e);
        goToLogin();
        return;
    }

    if (!user) {
        goToLogin();
        return;
    }

    var userRoleValue = String(user.role || user.role_utilisateur || '').toUpperCase();

    var isAdmin = userRoleValue === 'ADMIN' || userRoleValue === 'SUPER_ADMIN';

    // Affiche (ou réaffiche) toutes les infos dépendantes de la langue
    function applyUserInfo() {
        var userName = user.nom || user.name || user.email || translate('user');

        var roleLabel = isAdmin
            ? translate('administrator')
            : translate('employee');

        setText('sidebarUserName', userName);
        setText('sidebarUserRole', roleLabel);
        setText('userName', userName);
        setText('userRole', roleLabel);
        setText(
            'headerUserAvatar',
            String(userName).trim().charAt(0).toUpperCase() || 'U'
        );

        var usersMenu = document.getElementById('usersMenu');

        if (usersMenu) {
            if (isAdmin) {
                usersMenu.classList.remove('hidden');
                usersMenu.style.display = 'flex';
            } else {
                usersMenu.style.display = 'none';
            }
        }
    }

    // Immédiatement, puis quand le DOM / la page est complètement chargé
    applyUserInfo();
    document.addEventListener('DOMContentLoaded', applyUserInfo);
    window.addEventListener('load', applyUserInfo);

    // Et à chaque changement de l'attribut lang de <html>
    new MutationObserver(applyUserInfo).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['lang']
    });


    /* ---------- IMPRESSION : toujours en thème clair ---------- */

    var themeBeforePrint = null;

    window.addEventListener('beforeprint', function () {
        themeBeforePrint = getTheme();
        document.documentElement.setAttribute('data-theme', 'light');
    });

    window.addEventListener('afterprint', function () {
        if (themeBeforePrint) {
            document.documentElement.setAttribute('data-theme', themeBeforePrint);
            themeBeforePrint = null;
        }
    });


    /* ---------- DECONNEXION ---------- */

    var logoutButton = document.getElementById('logoutButton');

    if (logoutButton) {
        logoutButton.addEventListener('click', async function () {

            logoutButton.disabled = true;

            var label = logoutButton.querySelector('span');

            if (label) {
                label.textContent = translate('loggingOut');
            }

            try {
                var token = getToken();

                if (token) {
                    await fetch('/api/auth/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + token
                        }
                    });
                }
            } catch (e) {
                console.error('Erreur logout :', e);
            } finally {
                goToLogin();
            }
        });
    }

})();
