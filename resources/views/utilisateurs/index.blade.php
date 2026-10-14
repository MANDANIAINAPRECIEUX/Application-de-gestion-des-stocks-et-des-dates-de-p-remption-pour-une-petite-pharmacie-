<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Utilisateurs - Pharma Stock</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        :root {
            --pharma-green: #237b08;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* ================= SIDEBAR ================= */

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
            transition:
                background-color .25s ease,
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

        /* ================= CONTENU ================= */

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
            transition: all .2s ease;
        }

        .btn-green:hover {
            background: #1c6507;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(35,123,8,0.25);
        }

        .btn-green:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-danger:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        /* ================= COMPTEURS ================= */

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
            border-left-width: 4px;
            border-left-style: solid;
        }

        /* ================= CARTE ================= */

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

        #messageContainer:empty {
            display: none;
        }

        #messageContainer {
            margin-bottom: 15px;
        }

        /* ================= TABLE ================= */

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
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

        th:nth-child(1), td:nth-child(1) { width: 8%; }
        th:nth-child(2), td:nth-child(2) { width: 20%; }
        th:nth-child(3), td:nth-child(3) { width: 26%; }
        th:nth-child(4), td:nth-child(4) { width: 16%; }
        th:nth-child(5), td:nth-child(5) { width: 14%; }
        th:nth-child(6), td:nth-child(6) { width: 16%; }

        tbody tr:hover {
            background: #f7faf6;
        }

        /* ================= ACTIONS ================= */

        .actions-cell {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-button {
            padding: 7px 11px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all .2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .action-text {
            display: inline;
        }

        .action-icon {
            display: none;
            width: 23px;
            height: 23px;
            object-fit: contain;
        }

        .edit-button {
            background: #237b08;
            color: white;
        }

        .edit-button:hover {
            background: #1c6507;
            transform: translateY(-1px);
        }

        .delete-button {
            background: #dc2626;
            color: white;
        }

        .delete-button:hover {
            background: #b91c1c;
        }

        /* ================= MODAL ================= */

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

        .delete-modal-content {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 14px;
            overflow: hidden;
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

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-size: 13px;
            font-weight: 600;
        }

        .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dddddd;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .form-input:focus {
            border-color: #237b08;
            box-shadow: 0 0 0 3px rgba(35,123,8,0.12);
        }

        .form-hint {
            margin-top: 5px;
            font-size: 12px;
            color: #777;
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

        .delete-modal-body {
            padding: 20px;
        }

        .delete-warning {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 13px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        /* ================= RESPONSIVE ================= */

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

            .search-box {
                width: 100%;
            }

            .action-button {
                width: 30px;
                height: 30px;
                padding: 3px;
                border: none !important;
                border-radius: 0 !important;
                background: transparent !important;
                box-shadow: none !important;
                transform: none !important;
                color: transparent !important;
                font-size: 0;
            }

            .action-text {
                display: none;
            }

            .action-button .action-icon {
                display: block;
                width: 24px;
                height: 24px;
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

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="sidebar-content">

            <div class="sidebar-brand">

                <img
                    src="/images/pharma-logo.png"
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

                <a
                    href="/dashboard"
                    id="dashboardMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/dashboard.png"
                        class="sidebar-icon"
                        alt="Dashboard">

                    <img
                        src="/images/sidebar/dashboard - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Dashboard">

                    <span>Dashboard</span>

                </a>


                <a
                    href="/produits"
                    id="productsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/produits.png"
                        class="sidebar-icon"
                        alt="Produits">

                    <img
                        src="/images/sidebar/produits - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Produits">

                    <span>Produits</span>

                </a>


                <a
                    href="/fournisseurs"
                    id="suppliersMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/fournisseurs.png"
                        class="sidebar-icon"
                        alt="Fournisseurs">

                    <img
                        src="/images/sidebar/fournisseurs - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Fournisseurs">

                    <span>Fournisseurs</span>

                </a>


                <a
                    href="/lots"
                    id="lotsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/lots.png"
                        class="sidebar-icon"
                        alt="Lots">

                    <img
                        src="/images/sidebar/lots - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Lots">

                    <span>Lots</span>

                </a>


                <a
                    href="/mouvements-stocks"
                    id="movementsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/mouvements.png"
                        class="sidebar-icon"
                        alt="Mouvements">

                    <img
                        src="/images/sidebar/mouvements - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Mouvements">

                    <span>Mouvements</span>

                </a>


                <a
                    href="/alertes"
                    id="alertsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/alertes.png"
                        class="sidebar-icon"
                        alt="Alertes">

                    <img
                        src="/images/sidebar/alertes - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Alertes">

                    <span>Alertes</span>

                </a>


                <!-- RAPPORTS -->
                <a
                    href="/rapports"
                    id="reportsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/rapports.png"
                        class="sidebar-icon"
                        alt="Rapports">

                    <img
                        src="/images/sidebar/rapports - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Rapports">

                    <span>Rapports</span>

                </a>


                <!-- UTILISATEURS : ADMIN UNIQUEMENT -->
                <a
                    href="/utilisateurs"
                    id="usersMenu"
                    class="sidebar-link active">

                    <img
                        src="/images/sidebar/utilisateurs.png"
                        class="sidebar-icon"
                        alt="Utilisateurs">

                    <img
                        src="/images/sidebar/utilisateurs - Copy.png"
                        class="sidebar-icon-copy"
                        alt="Utilisateurs">

                    <span>Utilisateurs</span>

                </a>

            </nav>


            <div class="sidebar-user">

                <div
                    id="sidebarUserName"
                    class="sidebar-user-name">
                    Utilisateur
                </div>

                <div
                    id="sidebarUserRole"
                    class="sidebar-user-role">
                    Administrateur
                </div>

            </div>


            <button
                type="button"
                id="logoutButton"
                class="logout-button">

                <svg
                    class="logout-icon"
                    viewBox="0 0 24 24"
                    fill="none">

                    <path
                        d="M10 17L15 12L10 7"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"></path>

                    <path
                        d="M15 12H3"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"></path>

                    <path
                        d="M21 19V5C21 3.89543 20.1046 3 19 3H13"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"></path>

                </svg>

                <span>Déconnexion</span>

            </button>

        </div>

    </aside>


    <!-- ================= CONTENU ================= -->

    <main class="main-content">

        <div class="page-header">

            <div>

                <div class="page-title">
                    Utilisateurs
                </div>

                <div class="page-subtitle">
                    Gérez les comptes et les rôles des utilisateurs
                </div>

            </div>


            <div class="header-user">

                <div
                    id="headerUserAvatar"
                    class="header-user-avatar">
                    U
                </div>

                <div>

                    <div
                        id="userName"
                        class="header-user-name">
                        Utilisateur
                    </div>

                    <div
                        id="userRole"
                        class="header-user-role">
                        Rôle
                    </div>

                </div>

            </div>

        </div>


        <!-- ================= COMPTEURS ================= -->

        <div class="stats-grid">

            <div class="stat-card border-green-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total utilisateurs
                        </p>

                        <p
                            id="countUsers"
                            class="text-3xl font-bold text-green-700 mt-2">
                            0
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            compte(s)
                        </p>

                    </div>

                    <div class="text-4xl">
                        👥
                    </div>

                </div>

            </div>


            <div class="stat-card border-blue-500">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Administrateurs
                        </p>

                        <p
                            id="countAdmins"
                            class="text-3xl font-bold text-blue-600 mt-2">
                            0
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            compte(s) ADMIN
                        </p>

                    </div>

                    <div class="text-4xl">
                        👑
                    </div>

                </div>

            </div>


            <div class="stat-card border-gray-500">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Utilisateurs simples
                        </p>

                        <p
                            id="countUsersSimple"
                            class="text-3xl font-bold text-gray-600 mt-2">
                            0
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            compte(s) USER
                        </p>

                    </div>

                    <div class="text-4xl">
                        👤
                    </div>

                </div>

            </div>

        </div>


        <div id="messageContainer"></div>


        <!-- ================= TABLE ================= -->

        <section class="content-card">

            <div class="card-header">

                <div>
                    <strong>
                        Liste des utilisateurs
                    </strong>
                </div>


                <div class="card-tools">

                    <input
                        type="text"
                        id="searchInput"
                        class="search-box"
                        placeholder="Rechercher par nom ou adresse email...">


                    <button
                        type="button"
                        id="openAddModal"
                        class="btn-green">

                        + Ajouter

                    </button>

                </div>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Date de création</th>
                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody id="usersTableBody">

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-8 text-gray-500">

                                Chargement des utilisateurs...

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>


    <!-- ================= AJOUT ================= -->

    <div id="addModal" class="modal hidden">

        <div class="modal-content">

            <div class="modal-header">

                <div class="modal-title">
                    ➕ Ajouter un utilisateur
                </div>

                <button
                    type="button"
                    id="closeAddModal"
                    class="modal-close">

                    &times;

                </button>

            </div>


            <form id="addUserForm">

                <div class="modal-body">

                    <div class="form-group">

                        <label
                            for="addName"
                            class="form-label">

                            Nom

                        </label>

                        <input
                            type="text"
                            id="addName"
                            class="form-input"
                            required
                            maxlength="255">

                    </div>


                    <div class="form-group">

                        <label
                            for="addEmail"
                            class="form-label">

                            Adresse email

                        </label>

                        <input
                            type="email"
                            id="addEmail"
                            class="form-input"
                            required
                            maxlength="255">

                    </div>


                    <div class="form-group">

                        <label
                            for="addPassword"
                            class="form-label">

                            Mot de passe

                        </label>

                        <input
                            type="password"
                            id="addPassword"
                            class="form-input"
                            required
                            minlength="8">

                        <p class="form-hint">
                            Minimum 8 caractères.
                        </p>

                    </div>


                    <div class="form-group">

                        <label
                            for="addRole"
                            class="form-label">

                            Rôle

                        </label>

                        <select
                            id="addRole"
                            class="form-input"
                            required>

                            <option value="USER">
                                👤 Utilisateur
                            </option>

                            <option value="ADMIN">
                                👑 Administrateur
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        id="cancelAddModal"
                        class="btn-cancel">

                        Annuler

                    </button>

                    <button
                        type="submit"
                        id="addSubmitButton"
                        class="btn-green">

                        Ajouter

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- ================= MODIFICATION ================= -->

    <div id="editModal" class="modal hidden">

        <div class="modal-content">

            <div class="modal-header">

                <div class="modal-title">
                    ✏️ Modifier un utilisateur
                </div>

                <button
                    type="button"
                    id="closeEditModal"
                    class="modal-close">

                    &times;

                </button>

            </div>


            <form id="editUserForm">

                <div class="modal-body">

                    <input
                        type="hidden"
                        id="editUserId">


                    <div class="form-group">

                        <label
                            for="editName"
                            class="form-label">

                            Nom

                        </label>

                        <input
                            type="text"
                            id="editName"
                            class="form-input"
                            required
                            maxlength="255">

                    </div>


                    <div class="form-group">

                        <label
                            for="editEmail"
                            class="form-label">

                            Adresse email

                        </label>

                        <input
                            type="email"
                            id="editEmail"
                            class="form-input"
                            required
                            maxlength="255">

                    </div>


                    <div class="form-group">

                        <label
                            for="editPassword"
                            class="form-label">

                            Nouveau mot de passe

                        </label>

                        <input
                            type="password"
                            id="editPassword"
                            class="form-input"
                            minlength="8"
                            placeholder="Laisser vide pour conserver l'ancien">

                        <p class="form-hint">
                            Laissez vide si vous ne souhaitez pas modifier le mot de passe.
                        </p>

                    </div>


                    <div class="form-group">

                        <label
                            for="editRole"
                            class="form-label">

                            Rôle

                        </label>

                        <select
                            id="editRole"
                            class="form-input"
                            required>

                            <option value="USER">
                                👤 Utilisateur
                            </option>

                            <option value="ADMIN">
                                👑 Administrateur
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        id="cancelEditModal"
                        class="btn-cancel">

                        Annuler

                    </button>

                    <button
                        type="submit"
                        id="editSubmitButton"
                        class="btn-green">

                        Enregistrer

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- ================= SUPPRESSION ================= -->

    <div id="deleteModal" class="modal hidden">

        <div class="delete-modal-content">

            <div class="modal-header">

                <div class="modal-title">
                    🗑️ Supprimer un utilisateur
                </div>

                <button
                    type="button"
                    id="closeDeleteModal"
                    class="modal-close">

                    &times;

                </button>

            </div>


            <div class="delete-modal-body">

                <div class="delete-warning">

                    <strong>
                        ⚠️ Attention
                    </strong>

                    <br>

                    Cette action supprimera définitivement ce compte.

                </div>


                <p class="text-gray-700 text-base">

                    Voulez-vous vraiment supprimer l'utilisateur :

                </p>


                <p
                    id="deleteUserName"
                    class="font-bold text-gray-900 text-lg mt-2">
                </p>


                <input
                    type="hidden"
                    id="deleteUserId">


                <div class="flex justify-end gap-3 mt-6">

                    <button
                        type="button"
                        id="cancelDeleteModal"
                        class="btn-cancel">

                        Annuler

                    </button>


                    <button
                        type="button"
                        id="confirmDeleteButton"
                        class="btn-danger">

                        Supprimer

                    </button>

                </div>

            </div>

        </div>

    </div>


<script>

    /* ============================================================
       AUTHENTIFICATION
    ============================================================ */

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
    let allUsers = [];


    /* ============================================================
       ADMIN
    ============================================================ */

    if (savedUser) {

        try {

            currentUser = JSON.parse(savedUser);


            if (
                !currentUser ||
                currentUser.role !== 'ADMIN'
            ) {

                window.location.replace('/dashboard');
            }


            const displayName =
                currentUser.nom ??
                currentUser.name ??
                currentUser.email ??
                'Utilisateur';


            document.getElementById('userName').textContent =
                displayName;


            document.getElementById('userRole').textContent =
                'Administrateur';


            document.getElementById('sidebarUserName').textContent =
                displayName;


            document.getElementById('sidebarUserRole').textContent =
                'Administrateur';


            document.getElementById('headerUserAvatar').textContent =
                String(displayName)
                    .trim()
                    .charAt(0)
                    .toUpperCase() || 'U';


        } catch (error) {

            console.error(error);
            forceLogout();

        }

    } else {

        forceLogout();

    }


    /* ============================================================
       ELEMENTS
    ============================================================ */

    const tableBody =
        document.getElementById('usersTableBody');

    const searchInput =
        document.getElementById('searchInput');

    const messageContainer =
        document.getElementById('messageContainer');


    /* ============================================================
       ESCAPE HTML
    ============================================================ */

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


    /* ============================================================
       MESSAGE
    ============================================================ */

    function showMessage(
        message,
        type = 'success'
    ) {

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


    /* ============================================================
       CHARGER UTILISATEURS
    ============================================================ */

    async function loadUsers() {

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }


        tableBody.innerHTML = `
            <tr>
                <td colspan="6"
                    class="text-center py-8 text-gray-500">

                    Chargement des utilisateurs...

                </td>
            </tr>
        `;


        try {

            const response =
                await fetch('/api/users', {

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


            if (response.status === 403) {

                window.location.replace('/dashboard');
                return;

            }


            if (!response.ok) {

                throw new Error(
                    'Erreur lors du chargement des utilisateurs'
                );

            }


            const data =
                await response.json();


            allUsers =
                Array.isArray(data.users)
                    ? data.users
                    : [];


            updateCounters();
            filterUsers();


        } catch (error) {

            console.error(error);


            tableBody.innerHTML = `
                <tr>
                    <td colspan="6"
                        class="text-center py-8 text-red-600">

                        ❌ Impossible de charger les utilisateurs.

                    </td>
                </tr>
            `;

        }

    }


    /* ============================================================
       COMPTEURS
    ============================================================ */

    function updateCounters() {

        const total =
            allUsers.length;


        const admins =
            allUsers.filter(
                user => user.role === 'ADMIN'
            ).length;


        const usersSimple =
            allUsers.filter(
                user => user.role === 'USER'
            ).length;


        document.getElementById('countUsers').textContent =
            total;


        document.getElementById('countAdmins').textContent =
            admins;


        document.getElementById('countUsersSimple').textContent =
            usersSimple;

    }


    /* ============================================================
       RECHERCHE
    ============================================================ */

    function filterUsers() {

        const search =
            searchInput.value
                .toLowerCase()
                .trim();


        const filtered =
            allUsers.filter(user => {

                const text = [

                    user.name,
                    user.nom,
                    user.email,
                    user.role

                ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();


                return text.includes(search);

            });


        displayUsers(filtered);

    }


    /* ============================================================
       TABLEAU
    ============================================================ */

    function displayUsers(users) {

        if (users.length === 0) {

            tableBody.innerHTML = `
                <tr>

                    <td
                        colspan="6"
                        class="text-center py-10 text-gray-500">

                        <div class="text-4xl mb-3">
                            👥
                        </div>

                        <p class="font-semibold">
                            Aucun utilisateur trouvé
                        </p>

                        <p class="text-sm mt-1">
                            Aucun utilisateur ne correspond à votre recherche.
                        </p>

                    </td>

                </tr>
            `;

            return;

        }


        tableBody.innerHTML =
            users.map(user => {

                const roleHtml =
                    user.role === 'ADMIN'

                        ? `
                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                                👑 Administrateur
                            </span>
                        `

                        : `
                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                                👤 Employé
                            </span>
                        `;


                let dateCreation = 'N/A';


                if (user.created_at) {

                    const date =
                        new Date(user.created_at);


                    if (!isNaN(date.getTime())) {

                        dateCreation =
                            date.toLocaleDateString('fr-FR');

                    }

                }


                const userName =
                    user.name ??
                    user.nom ??
                    'N/A';


                return `
                    <tr>

                        <td>

                            <span class="font-mono bg-gray-100 px-2 py-1 rounded">

                                ${escapeHtml(user.id)}

                            </span>

                        </td>


                        <td>

                            <strong>
                                ${escapeHtml(userName)}
                            </strong>

                        </td>


                        <td>

                            <span class="text-gray-600">

                                ${escapeHtml(user.email)}

                            </span>

                        </td>


                        <td>
                            ${roleHtml}
                        </td>


                        <td class="text-gray-600">

                            ${escapeHtml(dateCreation)}

                        </td>


                        <td>

                            <div class="actions-cell">


                                <button
                                    type="button"
                                    onclick="openEditModal(${user.id})"
                                    class="action-button edit-button">

                                    <span class="action-text">
                                        Modifier
                                    </span>

                                    <img
                                        src="/images/actions/modifier.png"
                                        alt="Modifier"
                                        class="action-icon">

                                </button>


                                <button
                                    type="button"
                                    onclick="openDeleteModal(${user.id})"
                                    class="action-button delete-button">

                                    <span class="action-text">
                                        Supprimer
                                    </span>

                                    <img
                                        src="/images/actions/supprimer.png"
                                        alt="Supprimer"
                                        class="action-icon">

                                </button>


                            </div>

                        </td>

                    </tr>
                `;

            }).join('');

    }


    /* ============================================================
       AJOUT
    ============================================================ */

    function openAddModal() {

        document
            .getElementById('addUserForm')
            .reset();


        const modal =
            document.getElementById('addModal');


        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }


    function closeAddModal() {

        const modal =
            document.getElementById('addModal');


        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }


    document
        .getElementById('addUserForm')
        .addEventListener(
            'submit',
            async function (event) {

                event.preventDefault();


                const token = getToken();


                if (!token) {

                    forceLogout();
                    return;

                }


                const button =
                    document.getElementById(
                        'addSubmitButton'
                    );


                button.disabled = true;
                button.textContent = 'Ajout en cours...';


                const data = {

                    name:
                        document
                            .getElementById('addName')
                            .value
                            .trim(),

                    email:
                        document
                            .getElementById('addEmail')
                            .value
                            .trim(),

                    password:
                        document
                            .getElementById('addPassword')
                            .value,

                    role:
                        document
                            .getElementById('addRole')
                            .value

                };


                try {

                    const response =
                        await fetch(
                            '/api/users',
                            {

                                method: 'POST',

                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                },

                                body: JSON.stringify(data)

                            }
                        );


                    if (response.status === 401) {

                        forceLogout();
                        return;

                    }


                    const result =
                        await response.json();


                    if (!response.ok) {

                        let message =
                            result.message ??
                            'Impossible de créer l’utilisateur.';


                        if (result.errors) {

                            message =
                                Object.values(result.errors)
                                    .flat()
                                    .join(' ');

                        }


                        throw new Error(message);

                    }


                    closeAddModal();


                    showMessage(
                        'Utilisateur créé avec succès.'
                    );


                    await loadUsers();


                } catch (error) {

                    console.error(error);

                    showMessage(
                        error.message,
                        'error'
                    );

                } finally {

                    button.disabled = false;
                    button.textContent = 'Ajouter';

                }

            }
        );


    /* ============================================================
       MODIFICATION
    ============================================================ */

    function openEditModal(id) {

        const user =
            allUsers.find(
                item => Number(item.id) === Number(id)
            );


        if (!user) {

            showMessage(
                'Utilisateur introuvable.',
                'error'
            );

            return;

        }


        document.getElementById('editUserId').value =
            user.id;


        document.getElementById('editName').value =
            user.name ??
            user.nom ??
            '';


        document.getElementById('editEmail').value =
            user.email ??
            '';


        document.getElementById('editPassword').value =
            '';


        document.getElementById('editRole').value =
            user.role ??
            'USER';


        const modal =
            document.getElementById('editModal');


        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }


    function closeEditModal() {

        const modal =
            document.getElementById('editModal');


        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }


    document
        .getElementById('editUserForm')
        .addEventListener(
            'submit',
            async function (event) {

                event.preventDefault();


                const token = getToken();


                if (!token) {

                    forceLogout();
                    return;

                }


                const id =
                    document.getElementById(
                        'editUserId'
                    ).value;


                const button =
                    document.getElementById(
                        'editSubmitButton'
                    );


                button.disabled = true;
                button.textContent = 'Modification...';


                const data = {

                    name:
                        document
                            .getElementById('editName')
                            .value
                            .trim(),

                    email:
                        document
                            .getElementById('editEmail')
                            .value
                            .trim(),

                    role:
                        document
                            .getElementById('editRole')
                            .value

                };


                const password =
                    document
                        .getElementById('editPassword')
                        .value;


                if (password.trim() !== '') {

                    data.password = password;

                }


                try {

                    const response =
                        await fetch(
                            `/api/users/${id}`,
                            {

                                method: 'PUT',

                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                },

                                body: JSON.stringify(data)

                            }
                        );


                    if (response.status === 401) {

                        forceLogout();
                        return;

                    }


                    const result =
                        await response.json();


                    if (!response.ok) {

                        let message =
                            result.message ??
                            'Impossible de modifier l’utilisateur.';


                        if (result.errors) {

                            message =
                                Object.values(result.errors)
                                    .flat()
                                    .join(' ');

                        }


                        throw new Error(message);

                    }


                    closeEditModal();


                    showMessage(
                        'Utilisateur modifié avec succès.'
                    );


                    await loadUsers();


                } catch (error) {

                    console.error(error);

                    showMessage(
                        error.message,
                        'error'
                    );

                } finally {

                    button.disabled = false;
                    button.textContent = 'Enregistrer';

                }

            }
        );


    /* ============================================================
       SUPPRESSION
    ============================================================ */

    function openDeleteModal(id) {

        const user =
            allUsers.find(
                item => Number(item.id) === Number(id)
            );


        if (!user) {

            showMessage(
                'Utilisateur introuvable.',
                'error'
            );

            return;

        }


        if (
            currentUser &&
            Number(currentUser.id) === Number(user.id)
        ) {

            showMessage(
                'Vous ne pouvez pas supprimer votre propre compte.',
                'error'
            );

            return;

        }


        document.getElementById('deleteUserId').value =
            user.id;


        const userName =
            user.name ??
            user.nom ??
            'Utilisateur';


        document.getElementById('deleteUserName')
            .textContent =
            `${userName} (${user.email})`;


        const modal =
            document.getElementById('deleteModal');


        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }


    function closeDeleteModal() {

        const modal =
            document.getElementById('deleteModal');


        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }


    document
        .getElementById('confirmDeleteButton')
        .addEventListener(
            'click',
            async function () {

                const token = getToken();


                if (!token) {

                    forceLogout();
                    return;

                }


                const id =
                    document
                        .getElementById('deleteUserId')
                        .value;


                const button =
                    document
                        .getElementById(
                            'confirmDeleteButton'
                        );


                button.disabled = true;
                button.textContent = 'Suppression...';


                try {

                    const response =
                        await fetch(
                            `/api/users/${id}`,
                            {

                                method: 'DELETE',

                                headers: {
                                    'Accept': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                }

                            }
                        );


                    if (response.status === 401) {

                        forceLogout();
                        return;

                    }


                    const result =
                        await response.json();


                    if (!response.ok) {

                        throw new Error(
                            result.message ??
                            'Impossible de supprimer l’utilisateur.'
                        );

                    }


                    closeDeleteModal();


                    showMessage(
                        'Utilisateur supprimé avec succès.'
                    );


                    await loadUsers();


                } catch (error) {

                    console.error(error);

                    showMessage(
                        error.message,
                        'error'
                    );

                } finally {

                    button.disabled = false;
                    button.textContent = 'Supprimer';

                }

            }
        );


    /* ============================================================
       FERMETURE POPUPS
    ============================================================ */

    document
        .getElementById('openAddModal')
        .addEventListener(
            'click',
            openAddModal
        );


    document
        .getElementById('closeAddModal')
        .addEventListener(
            'click',
            closeAddModal
        );


    document
        .getElementById('cancelAddModal')
        .addEventListener(
            'click',
            closeAddModal
        );


    document
        .getElementById('closeEditModal')
        .addEventListener(
            'click',
            closeEditModal
        );


    document
        .getElementById('cancelEditModal')
        .addEventListener(
            'click',
            closeEditModal
        );


    document
        .getElementById('closeDeleteModal')
        .addEventListener(
            'click',
            closeDeleteModal
        );


    document
        .getElementById('cancelDeleteModal')
        .addEventListener(
            'click',
            closeDeleteModal
        );


    document
        .getElementById('addModal')
        .addEventListener(
            'click',
            function (event) {

                if (event.target === this) {
                    closeAddModal();
                }

            }
        );


    document
        .getElementById('editModal')
        .addEventListener(
            'click',
            function (event) {

                if (event.target === this) {
                    closeEditModal();
                }

            }
        );


    document
        .getElementById('deleteModal')
        .addEventListener(
            'click',
            function (event) {

                if (event.target === this) {
                    closeDeleteModal();
                }

            }
        );


    /* ============================================================
       RECHERCHE
    ============================================================ */

    searchInput.addEventListener(
        'input',
        filterUsers
    );


    /* ============================================================
       DECONNEXION
    ============================================================ */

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


    /* ============================================================
       CHARGEMENT INITIAL
    ============================================================ */

    if (getToken()) {

        loadUsers();

    } else {

        forceLogout();

    }

</script>

</body>

</html>
