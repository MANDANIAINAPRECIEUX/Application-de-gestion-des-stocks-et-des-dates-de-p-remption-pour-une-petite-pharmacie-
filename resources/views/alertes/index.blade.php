<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Alertes - Pharma Stock</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root { --pharma-green: #237b08; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f7f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 256px;
            height: 100vh;
            overflow: hidden;
            background: #237b08;
            z-index: 1000;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            background-image: url('/images/capsules-sidebar.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(4px);
            transform: scale(1.06);
            z-index: -3;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(35,123,8,0.72),
                rgba(35,123,8,0.82)
            );
            z-index: -2;
        }

        .sidebar-content {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            z-index: 2;
        }

        .sidebar-brand {
            width: calc(100% - 6px);
            margin: 3px 3px 0 3px;
            padding: 14px 10px 13px;
            background: white;
            border-radius: 13px;
            text-align: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .sidebar-brand-logo {
            display: block;
            width: 78px;
            height: 78px;
            object-fit: contain;
            margin: 0 auto 7px auto;
        }

        .sidebar-brand-title {
            font-size: 19px;
            font-weight: 800;
            color: #237b08;
            letter-spacing: 0.4px;
            line-height: 1.2;
        }

        .sidebar-brand-subtitle {
            margin-top: 4px;
            color: #555;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.2;
        }

        .sidebar-nav {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            padding: 10px 14px;
            overflow-y: auto;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.35);
            border-radius: 10px;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 14px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: background-color .25s ease,
                        color .25s ease,
                        transform .2s ease,
                        box-shadow .25s ease;
        }

        .sidebar-link.hidden {
            display: none;
        }

        .sidebar-link:hover {
            background: white;
            border-color: white;
            color: #237b08;
            transform: translateX(3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.18);
        }

        .sidebar-link.active {
            background: white;
            border: 1px solid white;
            color: #237b08;
            font-weight: 700;
            box-shadow: 0 5px 14px rgba(0,0,0,0.25);
        }

        .sidebar-link.active::before {
            content: "";
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 55%;
            border-radius: 10px;
            background: #237b08;
        }

        .sidebar-link span {
            position: relative;
            z-index: 2;
        }

        .sidebar-icon,
        .sidebar-icon-copy {
            display: none;
            width: 22px;
            height: 22px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .sidebar-user {
            margin: 8px 14px 10px;
            padding: 12px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            color: white;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-role {
            margin-top: 3px;
            color: white;
            font-size: 11px;
            opacity: 0.9;
        }

        .logout-button {
            width: calc(100% - 28px);
            margin: 0 14px 18px;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #dc2626;
            background: white;
            border: 1px solid #dc2626;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all .25s ease;
            flex-shrink: 0;
        }

        .logout-icon {
            width: 17px;
            height: 17px;
        }

        .logout-button:hover {
            font-weight: 700;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(220,38,38,0.20);
        }

        .main-content {
            margin-left: 256px;
            min-height: 100vh;
            padding: 25px;
        }

        .page-header {
            background: #237b08;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            color: white;
        }

        .page-subtitle {
            margin-top: 4px;
            color: white;
            font-size: 13px;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #237b08;
            font-weight: 700;
        }

        .header-user-name {
            font-size: 14px;
            font-weight: 700;
            color: white;
        }

        .header-user-role {
            font-size: 11px;
            color: white;
        }

        .btn-green {
            background: #237b08;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #1c6507;
            transform: translateY(-1px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border-left: 4px solid;
        }

        .stat-card.warn {
            border-left-color: #facc15;
        }

        .stat-card.soon {
            border-left-color: #fb923c;
        }

        .stat-card.danger {
            border-left-color: #ef4444;
        }

        .content-card {
            width: 100%;
            background: white;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid #eeeeee;
        }

        .card-tools {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box {
            width: 280px;
            padding: 10px 13px;
            border: 1px solid #dddddd;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .search-box:focus {
            border-color: #237b08;
            box-shadow: 0 0 0 3px rgba(35,123,8,0.12);
        }

        select.search-box {
            width: 210px;
        }

        #messageContainer:empty {
            display: none;
        }

        #messageContainer {
            margin-bottom: 15px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            background: #237b08;
            color: white;
        }

        th {
            padding: 13px 15px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 13px 15px;
            border-bottom: 1px solid #eeeeee;
            font-size: 13px;
            color: #444;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        th:nth-child(1), td:nth-child(1) { width: 13%; }
        th:nth-child(2), td:nth-child(2) { width: 13%; }
        th:nth-child(3), td:nth-child(3) { width: 16%; }
        th:nth-child(4), td:nth-child(4) { width: 15%; }
        th:nth-child(5), td:nth-child(5) { width: 13%; }
        th:nth-child(6), td:nth-child(6) { width: 18%; }
        th:nth-child(7), td:nth-child(7) { width: 12%; }

        tbody tr:hover {
            background: #f7faf6;
        }

        .details-button {
            padding: 7px 11px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            background: #237b08;
            color: white;
        }

        .details-button:hover {
            background: #1c6507;
        }

        .modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(0,0,0,0.55);
            z-index: 3000;
        }

        .modal.flex {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }

        .modal-header {
            padding: 16px 20px;
            background: #237b08;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 17px;
            font-weight: 700;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: white;
            font-size: 22px;
            cursor: pointer;
            border-radius: 8px;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.18);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #eeeeee;
        }

        .btn-cancel {
            padding: 10px 15px;
            border: 1px solid #dddddd;
            background: white;
            color: #555;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background: #f5f5f5;
        }

        @media (max-width: 900px) {

            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
            }

            .search-box {
                width: 220px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                width: 75px;
            }

            .sidebar-brand {
                margin-left: 3px;
                margin-right: 3px;
                padding: 10px 4px;
            }

            .sidebar-brand-logo {
                width: 48px;
                height: 48px;
                margin-bottom: 0;
            }

            .sidebar-brand-title,
            .sidebar-brand-subtitle,
            .sidebar-link span,
            .sidebar-user,
            .logout-button span {
                display: none;
            }

            .sidebar-link .sidebar-icon {
                display: block;
                margin: 0 auto;
            }

            .sidebar-link .sidebar-icon-copy {
                display: none;
                margin: 0 auto;
            }

            .sidebar-link:hover .sidebar-icon,
            .sidebar-link.active .sidebar-icon {
                display: none;
            }

            .sidebar-link:hover .sidebar-icon-copy,
            .sidebar-link.active .sidebar-icon-copy {
                display: block;
            }

            .sidebar-nav {
                padding: 8px;
            }

            .sidebar-link {
                justify-content: center;
                padding: 13px 8px;
                gap: 0;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-user {
                align-self: flex-end;
            }

            .card-header {
                flex-direction: column;
                align-items: stretch;
            }

            .card-tools {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box,
            select.search-box {
                width: 100%;
            }
        }

        @media (max-width: 450px) {

            .main-content {
                padding: 10px;
            }

            .page-title {
                font-size: 20px;
            }

            .header-user-name,
            .header-user-role {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="sidebar-content">

        <div class="sidebar-brand">
            <img src="/images/pharma-logo.png"
                 alt="Pharma Stock"
                 class="sidebar-brand-logo">

            <div class="sidebar-brand-title">
                PHARMA STOCK
            </div>

            <div class="sidebar-brand-subtitle">
                Gestion de pharmacie
            </div>
        </div>


        <nav class="sidebar-nav">

            <a href="/dashboard"
               id="dashboardMenu"
               class="sidebar-link">

                <img src="/images/sidebar/dashboard.png"
                     class="sidebar-icon"
                     alt="Dashboard">

                <img src="/images/sidebar/dashboard - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Dashboard">

                <span>Dashboard</span>

            </a>


            <a href="/produits"
               id="productsMenu"
               class="sidebar-link">

                <img src="/images/sidebar/produits.png"
                     class="sidebar-icon"
                     alt="Produits">

                <img src="/images/sidebar/produits - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Produits">

                <span>Produits</span>

            </a>


            <a href="/fournisseurs"
               id="suppliersMenu"
               class="sidebar-link">

                <img src="/images/sidebar/fournisseurs.png"
                     class="sidebar-icon"
                     alt="Fournisseurs">

                <img src="/images/sidebar/fournisseurs - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Fournisseurs">

                <span>Fournisseurs</span>

            </a>


            <a href="/lots"
               id="lotsMenu"
               class="sidebar-link">

                <img src="/images/sidebar/lots.png"
                     class="sidebar-icon"
                     alt="Lots">

                <img src="/images/sidebar/lots - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Lots">

                <span>Lots</span>

            </a>


            <a href="/mouvements-stocks"
               id="movementsMenu"
               class="sidebar-link">

                <img src="/images/sidebar/mouvements.png"
                     class="sidebar-icon"
                     alt="Mouvements">

                <img src="/images/sidebar/mouvements - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Mouvements">

                <span>Mouvements</span>

            </a>


            <a href="/alertes"
               id="alertsMenu"
               class="sidebar-link active">

                <img src="/images/sidebar/alertes.png"
                     class="sidebar-icon"
                     alt="Alertes">

                <img src="/images/sidebar/alertes - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Alertes">

                <span>Alertes</span>

            </a>


            <!-- RAPPORTS -->
            <a href="/rapports"
               id="reportsMenu"
               class="sidebar-link">

                <img src="/images/sidebar/rapports.png"
                     class="sidebar-icon"
                     alt="Rapports">

                <img src="/images/sidebar/rapports - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Rapports">

                <span>Rapports</span>

            </a>


            <!-- ADMIN UNIQUEMENT -->
            <a href="/utilisateurs"
               id="usersMenu"
               class="sidebar-link hidden">

                <img src="/images/sidebar/utilisateurs.png"
                     class="sidebar-icon"
                     alt="Utilisateurs">

                <img src="/images/sidebar/utilisateurs - Copy.png"
                     class="sidebar-icon-copy"
                     alt="Utilisateurs">

                <span>Utilisateurs</span>

            </a>

        </nav>


        <div class="sidebar-user">

            <div id="sidebarUserName"
                 class="sidebar-user-name">
                Utilisateur
            </div>

            <div id="sidebarUserRole"
                 class="sidebar-user-role">
                Employé
            </div>

        </div>


        <button
            type="button"
            id="logoutButton"
            class="logout-button">

            <svg class="logout-icon"
                 viewBox="0 0 24 24"
                 fill="none">

                <path d="M10 17L15 12L10 7"
                      stroke="#dc2626"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"></path>

                <path d="M15 12H3"
                      stroke="#dc2626"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"></path>

                <path d="M21 19V5C21 3.89543 20.1046 3 19 3H13"
                      stroke="#dc2626"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"></path>

            </svg>

            <span>Déconnexion</span>

        </button>

    </div>

</aside>


<main class="main-content">

    <div class="page-header">

        <div>

            <div class="page-title">
                Alertes
            </div>

            <div class="page-subtitle">
                Surveillez les stocks et les dates de péremption
            </div>

        </div>


        <div class="header-user">

            <div id="headerUserAvatar"
                 class="header-user-avatar">
                U
            </div>

            <div>

                <div id="userName"
                     class="header-user-name">
                    Utilisateur
                </div>

                <div id="userRole"
                     class="header-user-role">
                    Rôle
                </div>

            </div>

        </div>

    </div>


    <div class="stats-grid">

        <div class="stat-card warn">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm">
                        Stock faible
                    </p>

                    <p id="countStockFaible"
                       class="text-3xl font-bold text-yellow-600 mt-2">
                        0
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        lot(s) concerné(s)
                    </p>

                </div>

                <div class="text-4xl">
                    ⚠️
                </div>

            </div>

        </div>


        <div class="stat-card soon">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm">
                        Péremption proche
                    </p>

                    <p id="countPeremption"
                       class="text-3xl font-bold text-orange-600 mt-2">
                        0
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        lot(s) concerné(s)
                    </p>

                </div>

                <div class="text-4xl">
                    🕐
                </div>

            </div>

        </div>


        <div class="stat-card danger">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm">
                        Lots périmés
                    </p>

                    <p id="countPerimes"
                       class="text-3xl font-bold text-red-600 mt-2">
                        0
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        lot(s) concerné(s)
                    </p>

                </div>

                <div class="text-4xl">
                    ❌
                </div>

            </div>

        </div>

    </div>


    <div id="messageContainer"></div>


    <section class="content-card">

        <div class="card-header">

            <div>
                <strong>Liste des alertes</strong>
            </div>


            <div class="card-tools">

                <input
                    type="text"
                    id="searchInput"
                    class="search-box"
                    placeholder="Rechercher par produit, fournisseur ou numéro de lot...">


                <select
                    id="typeFilter"
                    class="search-box">

                    <option value="TOUS">
                        Toutes les alertes
                    </option>

                    <option value="STOCK_FAIBLE">
                        ⚠️ Stock faible
                    </option>

                    <option value="PEREMPTION_PROCHE">
                        🕐 Péremption proche
                    </option>

                    <option value="PRODUIT_PERIME">
                        ❌ Produit périmé
                    </option>

                </select>


                <button
                    type="button"
                    id="refreshButton"
                    class="btn-green">

                    🔄 Actualiser

                </button>

            </div>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Niveau</th>
                        <th>Type</th>
                        <th>Produit</th>
                        <th>Fournisseur</th>
                        <th>Numéro de lot</th>
                        <th>Informations</th>
                        <th>Actions</th>
                    </tr>

                </thead>


                <tbody id="alertsTableBody">

                    <tr>

                        <td colspan="7"
                            class="text-center py-8 text-gray-500">

                            Chargement des alertes...

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</main>


<div id="detailsModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">
                👁️ Détails de l'alerte
            </div>

            <button
                type="button"
                id="closeDetailsModal"
                class="modal-close">

                &times;

            </button>

        </div>


        <div id="detailsContent"
             class="modal-body">
        </div>


        <div class="modal-footer">

            <button
                type="button"
                id="cancelDetailsModal"
                class="btn-cancel">

                Fermer

            </button>

        </div>

    </div>

</div>


<script>

    function getToken() {
        return localStorage.getItem('pharma_token');
    }


    function forceLogout() {

        localStorage.removeItem('pharma_token');
        localStorage.removeItem('pharma_user');

        window.location.replace('/login');

    }


    window.addEventListener('pageshow', function () {

        if (!getToken()) {
            forceLogout();
        }

    });


    const initialToken = getToken();
    const savedUser = localStorage.getItem('pharma_user');

    if (!initialToken) {
        forceLogout();
    }


    let currentUser = null;
    let allAlerts = [];


    if (savedUser) {

        try {

            currentUser = JSON.parse(savedUser);


            const displayName =
                currentUser.nom ??
                currentUser.name ??
                currentUser.email ??
                'Utilisateur';


            const displayRole =
                currentUser.role === 'ADMIN'
                    ? 'Administrateur'
                    : 'Employé';


            document.getElementById('userName').textContent =
                displayName;

            document.getElementById('userRole').textContent =
                displayRole;

            document.getElementById('sidebarUserName').textContent =
                displayName;

            document.getElementById('sidebarUserRole').textContent =
                displayRole;

            document.getElementById('headerUserAvatar').textContent =
                String(displayName)
                    .trim()
                    .charAt(0)
                    .toUpperCase() || 'U';


            if (currentUser.role === 'ADMIN') {

                document
                    .getElementById('usersMenu')
                    .classList.remove('hidden');

            }

        } catch (error) {

            console.error(error);
            forceLogout();

        }

    } else {

        forceLogout();

    }


    const tableBody =
        document.getElementById('alertsTableBody');

    const searchInput =
        document.getElementById('searchInput');

    const typeFilter =
        document.getElementById('typeFilter');

    const messageContainer =
        document.getElementById('messageContainer');


    function showMessage(message, type = 'success') {

        const colorClass =
            type === 'error'
                ? 'bg-red-100 text-red-700 border border-red-200'
                : 'bg-green-100 text-green-700 border border-green-200';


        messageContainer.innerHTML = `
            <div class="${colorClass} px-4 py-3 rounded-lg">
                ${escapeHtml(message)}
            </div>
        `;


        setTimeout(function () {

            messageContainer.innerHTML = '';

        }, 4000);

    }


    function escapeHtml(value) {

        if (value === null || value === undefined) {
            return '';
        }

        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }


    async function loadAlerts() {

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }


        tableBody.innerHTML = `
            <tr>
                <td colspan="7"
                    class="text-center py-8 text-gray-500">
                    Chargement des alertes...
                </td>
            </tr>
        `;


        try {

            const response =
                await fetch('/api/alertes', {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }

                });


            if (response.status === 401) {
                forceLogout();
                return;
            }


            if (!response.ok) {
                throw new Error(
                    'Erreur lors du chargement des alertes'
                );
            }


            const data = await response.json();


            allAlerts =
                Array.isArray(data.alertes)
                    ? data.alertes
                    : [];


            updateCounters();
            filterAlerts();


        } catch (error) {

            console.error(error);


            tableBody.innerHTML = `
                <tr>
                    <td colspan="7"
                        class="text-center py-8 text-red-600">
                        ❌ Impossible de charger les alertes.
                    </td>
                </tr>
            `;

        }

    }


    function updateCounters() {

        document.getElementById('countStockFaible').textContent =
            allAlerts.filter(
                alert => alert.type === 'STOCK_FAIBLE'
            ).length;


        document.getElementById('countPeremption').textContent =
            allAlerts.filter(
                alert => alert.type === 'PEREMPTION_PROCHE'
            ).length;


        document.getElementById('countPerimes').textContent =
            allAlerts.filter(
                alert => alert.type === 'PRODUIT_PERIME'
            ).length;

    }


    function filterAlerts() {

        const search =
            searchInput.value.toLowerCase().trim();

        const selectedType =
            typeFilter.value;


        const filtered =
            allAlerts.filter(alert => {

                const text = [

                    alert.produit,
                    alert.fournisseur,
                    alert.numero_lot,
                    alert.message

                ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();


                const matchesSearch =
                    text.includes(search);


                const matchesType =
                    selectedType === 'TOUS' ||
                    alert.type === selectedType;


                return matchesSearch && matchesType;

            });


        displayAlerts(filtered);

    }


    function displayAlerts(alerts) {

        if (alerts.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7"
                        class="text-center py-10 text-gray-500">

                        <div class="text-4xl mb-3">
                            ✅
                        </div>

                        <p class="font-semibold">
                            Aucune alerte trouvée
                        </p>

                        <p class="text-sm mt-1">
                            Aucun élément ne correspond à votre recherche.
                        </p>

                    </td>
                </tr>
            `;

            return;

        }


        tableBody.innerHTML =
            alerts.map(alert => {

                let levelHtml = '';
                let typeLabel = '';
                let information = '';


                if (alert.type === 'STOCK_FAIBLE') {

                    levelHtml = `
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                            ⚠️ Attention
                        </span>
                    `;

                    typeLabel = 'Stock faible';


                    information = `
                        <span class="text-gray-500">
                            Stock actuel :
                        </span>

                        <strong class="text-yellow-600">
                            ${escapeHtml(alert.quantite_actuelle)}
                        </strong>

                        <br>

                        <span class="text-gray-500">
                            Seuil minimal :
                        </span>

                        <strong>
                            ${escapeHtml(alert.seuil_minimal)}
                        </strong>
                    `;

                }


                else if (alert.type === 'PEREMPTION_PROCHE') {

                    levelHtml = `
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-700">
                            🕐 Attention
                        </span>
                    `;

                    typeLabel = 'Péremption proche';


                    information = `
                        <span class="text-gray-500">
                            Péremption :
                        </span>

                        <strong class="text-orange-600">
                            ${escapeHtml(alert.date_peremption)}
                        </strong>

                        <br>

                        <span class="text-gray-500">
                            Jours restants :
                        </span>

                        <strong>
                            ${escapeHtml(alert.jours_restants)}
                        </strong>
                    `;

                }


                else if (alert.type === 'PRODUIT_PERIME') {

                    levelHtml = `
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                            ❌ Danger
                        </span>
                    `;

                    typeLabel = 'Produit périmé';


                    information = `
                        <span class="text-gray-500">
                            Péremption :
                        </span>

                        <strong class="text-red-600">
                            ${escapeHtml(alert.date_peremption)}
                        </strong>

                        <br>

                        <span class="text-gray-500">
                            Périmé depuis :
                        </span>

                        <strong class="text-red-600">
                            ${escapeHtml(alert.jours_depuis_peremption)}
                        </strong>

                        jour(s)
                    `;

                }


                const index =
                    allAlerts.indexOf(alert);


                return `
                    <tr>

                        <td>
                            ${levelHtml}
                        </td>

                        <td>
                            <span class="font-semibold text-gray-700">
                                ${typeLabel}
                            </span>
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(alert.produit ?? 'N/A')}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(
                                alert.fournisseur ??
                                'Non renseigné'
                            )}
                        </td>

                        <td>

                            <span class="font-mono bg-gray-100 px-2 py-1 rounded">
                                ${escapeHtml(
                                    alert.numero_lot ?? 'N/A'
                                )}
                            </span>

                        </td>

                        <td>
                            ${information}
                        </td>

                        <td>

                            <button
                                type="button"
                                onclick="showDetails(${index})"
                                class="details-button">

                                👁️ Détails

                            </button>

                        </td>

                    </tr>
                `;

            }).join('');

    }


    function showDetails(index) {

        const alert =
            allAlerts[index];


        if (!alert) {
            return;
        }


        let content = '';


        if (alert.type === 'STOCK_FAIBLE') {

            content = `
                <div class="space-y-5">

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">

                        <p class="font-semibold text-yellow-700">
                            ⚠️ Stock faible
                        </p>

                        <p class="text-sm text-yellow-600 mt-1">
                            Le stock actuel est inférieur ou égal au seuil minimal.
                        </p>

                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Produit
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.produit)}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Fournisseur
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(
                                alert.fournisseur ??
                                'Non renseigné'
                            )}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Numéro de lot
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.numero_lot)}
                        </p>
                    </div>


                    <div class="grid grid-cols-2 gap-4">

                        <div class="bg-yellow-50 rounded-lg p-4">

                            <p class="text-sm text-gray-500">
                                Stock actuel
                            </p>

                            <p class="text-2xl font-bold text-yellow-600">
                                ${escapeHtml(alert.quantite_actuelle)}
                            </p>

                        </div>


                        <div class="bg-gray-100 rounded-lg p-4">

                            <p class="text-sm text-gray-500">
                                Seuil minimal
                            </p>

                            <p class="text-2xl font-bold text-gray-700">
                                ${escapeHtml(alert.seuil_minimal)}
                            </p>

                        </div>

                    </div>

                </div>
            `;

        }


        else if (alert.type === 'PEREMPTION_PROCHE') {

            content = `
                <div class="space-y-5">

                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">

                        <p class="font-semibold text-orange-700">
                            🕐 Péremption proche
                        </p>

                        <p class="text-sm text-orange-600 mt-1">
                            Ce lot arrive prochainement à sa date de péremption.
                        </p>

                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Produit
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.produit)}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Fournisseur
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(
                                alert.fournisseur ??
                                'Non renseigné'
                            )}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Numéro de lot
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.numero_lot)}
                        </p>
                    </div>


                    <div class="grid grid-cols-2 gap-4">

                        <div class="bg-orange-50 rounded-lg p-4">

                            <p class="text-sm text-gray-500">
                                Date de péremption
                            </p>

                            <p class="font-bold text-orange-600">
                                ${escapeHtml(alert.date_peremption)}
                            </p>

                        </div>


                        <div class="bg-gray-100 rounded-lg p-4">

                            <p class="text-sm text-gray-500">
                                Jours restants
                            </p>

                            <p class="text-2xl font-bold text-gray-700">
                                ${escapeHtml(alert.jours_restants)}
                            </p>

                        </div>

                    </div>

                </div>
            `;

        }


        else if (alert.type === 'PRODUIT_PERIME') {

            content = `
                <div class="space-y-5">

                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                        <p class="font-semibold text-red-700">
                            ❌ Produit périmé
                        </p>

                        <p class="text-sm text-red-600 mt-1">
                            Ce lot a dépassé sa date de péremption.
                        </p>

                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Produit
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.produit)}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Fournisseur
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(
                                alert.fournisseur ??
                                'Non renseigné'
                            )}
                        </p>
                    </div>


                    <div>
                        <p class="text-sm text-gray-500">
                            Numéro de lot
                        </p>

                        <p class="font-semibold text-gray-800">
                            ${escapeHtml(alert.numero_lot)}
                        </p>
                    </div>


                    <div class="bg-red-50 rounded-lg p-4">

                        <p class="text-sm text-gray-500">
                            Date de péremption
                        </p>

                        <p class="font-bold text-red-600">
                            ${escapeHtml(alert.date_peremption)}
                        </p>

                        <p class="text-red-700 mt-2">
                            Périmé depuis
                            <strong>
                                ${escapeHtml(
                                    alert.jours_depuis_peremption
                                )}
                            </strong>
                            jour(s).
                        </p>

                    </div>

                </div>
            `;

        }


        document.getElementById('detailsContent').innerHTML =
            content;


        const modal =
            document.getElementById('detailsModal');


        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }


    function closeDetailsModal() {

        const modal =
            document.getElementById('detailsModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }


    document
        .getElementById('closeDetailsModal')
        .addEventListener(
            'click',
            closeDetailsModal
        );


    document
        .getElementById('cancelDetailsModal')
        .addEventListener(
            'click',
            closeDetailsModal
        );


    document
        .getElementById('detailsModal')
        .addEventListener(
            'click',
            function (event) {

                if (event.target === this) {
                    closeDetailsModal();
                }

            }
        );


    searchInput.addEventListener(
        'input',
        filterAlerts
    );


    typeFilter.addEventListener(
        'change',
        filterAlerts
    );


    document
        .getElementById('refreshButton')
        .addEventListener(
            'click',
            loadAlerts
        );


    document
        .getElementById('logoutButton')
        .addEventListener(
            'click',
            async function () {

                const token = getToken();

                try {

                    if (token) {

                        await fetch(
                            '/api/auth/logout',
                            {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                }
                            }
                        );

                    }

                } catch (error) {

                    console.error(error);

                } finally {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.replace('/login');

                }

            }
        );


    if (getToken()) {

        loadAlerts();

    } else {

        forceLogout();

    }

</script>

</body>
</html>
