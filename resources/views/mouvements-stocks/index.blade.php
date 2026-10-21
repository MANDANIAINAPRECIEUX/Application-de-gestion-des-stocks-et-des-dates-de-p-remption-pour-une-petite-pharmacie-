<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Mouvements de stock - Pharma Stock</title>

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
            flex-shrink: 0;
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
            white-space: nowrap;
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
            box-shadow: none;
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
            width: 320px;
            padding: 10px 13px;
            border: 1px solid #dddddd;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: white;
            transition: all .2s ease;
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
            min-width: 1050px;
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

        th:nth-child(1), td:nth-child(1) { width: 7%; }
        th:nth-child(2), td:nth-child(2) { width: 15%; }
        th:nth-child(3), td:nth-child(3) { width: 14%; }
        th:nth-child(4), td:nth-child(4) { width: 14%; }
        th:nth-child(5), td:nth-child(5) { width: 12%; }
        th:nth-child(6), td:nth-child(6) { width: 10%; }
        th:nth-child(7), td:nth-child(7) { width: 12%; }
        th:nth-child(8), td:nth-child(8) { width: 9%; }
        th:nth-child(9), td:nth-child(9) { width: 12%; }

        tbody tr {
            transition: background-color .2s ease;
        }

        tbody tr:hover {
            background: #f7faf6;
        }

        /* ================= BADGES ================= */

        .movement-badge {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .movement-entry {
            background: #dcfce7;
            color: #15803d;
        }

        .movement-exit {
            background: #fee2e2;
            color: #dc2626;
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
            overflow-x: hidden;
            background: white;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            animation: modalAppear .2s ease;
        }

        .delete-modal-content {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            animation: modalAppear .2s ease;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(-15px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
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
                <img src="/images/pharma-logo.png" alt="Pharma Stock" class="sidebar-brand-logo">
                <div class="sidebar-brand-title">PHARMA STOCK</div>
                <div class="sidebar-brand-subtitle">Gestion de pharmacie</div>
            </div>

            <nav class="sidebar-nav">

                <a href="/dashboard" id="dashboardMenu" class="sidebar-link">
                    <img src="/images/sidebar/dashboard.png" class="sidebar-icon" alt="Dashboard">
                    <img src="/images/sidebar/dashboard - Copy.png" class="sidebar-icon-copy" alt="Dashboard">
                    <span>Dashboard</span>
                </a>

                <a href="/produits" id="productsMenu" class="sidebar-link">
                    <img src="/images/sidebar/produits.png" class="sidebar-icon" alt="Produits">
                    <img src="/images/sidebar/produits - Copy.png" class="sidebar-icon-copy" alt="Produits">
                    <span>Produits</span>
                </a>

                <a href="/fournisseurs" id="suppliersMenu" class="sidebar-link">
                    <img src="/images/sidebar/fournisseurs.png" class="sidebar-icon" alt="Fournisseurs">
                    <img src="/images/sidebar/fournisseurs - Copy.png" class="sidebar-icon-copy" alt="Fournisseurs">
                    <span>Fournisseurs</span>
                </a>

                <a href="/lots" id="lotsMenu" class="sidebar-link">
                    <img src="/images/sidebar/lots.png" class="sidebar-icon" alt="Lots">
                    <img src="/images/sidebar/lots - Copy.png" class="sidebar-icon-copy" alt="Lots">
                    <span>Lots</span>
                </a>

                <a href="/mouvements-stocks" id="movementsMenu" class="sidebar-link active">
                    <img src="/images/sidebar/mouvements.png" class="sidebar-icon" alt="Mouvements">
                    <img src="/images/sidebar/mouvements - Copy.png" class="sidebar-icon-copy" alt="Mouvements">
                    <span>Mouvements</span>
                </a>

                <a href="/alertes" id="alertsMenu" class="sidebar-link">
                    <img src="/images/sidebar/alertes.png" class="sidebar-icon" alt="Alertes">
                    <img src="/images/sidebar/alertes - Copy.png" class="sidebar-icon-copy" alt="Alertes">
                    <span>Alertes</span>
                </a>

                <!-- RAPPORTS -->
                <a href="/rapports" id="reportsMenu" class="sidebar-link">
                    <img src="/images/sidebar/rapports.png" class="sidebar-icon" alt="Rapports">
                    <img src="/images/sidebar/rapports - Copy.png" class="sidebar-icon-copy" alt="Rapports">
                    <span>Rapports</span>
                </a>

                <!-- UTILISATEURS : ADMIN UNIQUEMENT -->
                <a href="/utilisateurs" id="usersMenu" class="sidebar-link hidden">
                    <img src="/images/sidebar/utilisateurs.png" class="sidebar-icon" alt="Utilisateurs">
                    <img src="/images/sidebar/utilisateurs - Copy.png" class="sidebar-icon-copy" alt="Utilisateurs">
                    <span>Utilisateurs</span>
                </a>

            </nav>

            <div class="sidebar-user">
                <div id="sidebarUserName" class="sidebar-user-name">Utilisateur</div>
                <div id="sidebarUserRole" class="sidebar-user-role">Employé</div>
            </div>

            <button type="button" id="logoutButton" class="logout-button">
                <svg class="logout-icon" viewBox="0 0 24 24" fill="none">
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


    <!-- ================= CONTENU ================= -->

    <main class="main-content">

        <div class="page-header">

            <div>
                <div class="page-title">Mouvements de stock</div>
                <div class="page-subtitle">
                    Consultez et gérez les entrées et sorties de stock
                </div>
            </div>

            <div class="header-user">
                <div id="headerUserAvatar" class="header-user-avatar">U</div>

                <div>
                    <div id="userName" class="header-user-name">Utilisateur</div>
                    <div id="userRole" class="header-user-role">Rôle</div>
                </div>
            </div>

        </div>


        <div id="messageContainer"></div>


        <section class="content-card">

            <div class="card-header">

                <div>
                    <strong>Liste des mouvements</strong>
                </div>

                <div class="card-tools">

                    <input
                        type="text"
                        id="searchInput"
                        class="search-box"
                        placeholder="Rechercher par produit, fournisseur, lot ou type...">

                    <button
                        type="button"
                        id="openAddModal"
                        class="btn-green"
                        style="display:none;">
                        + Ajouter
                    </button>

                </div>

            </div>


            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Fournisseur</th>
                            <th>Numéro de lot</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Date</th>
                            <th>Stock actuel</th>
                            <th id="actionsHeader">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="movementsTableBody">

                        <tr>
                            <td colspan="9" class="text-center py-8 text-gray-500">
                                Chargement des mouvements...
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
                <div class="modal-title">➕ Ajouter un mouvement</div>

                <button
                    type="button"
                    id="closeAddModal"
                    class="modal-close">
                    &times;
                </button>
            </div>

            <form id="addMovementForm">

                <div class="modal-body">

                    <div class="form-group">

                        <label class="form-label" for="addLot">
                            Lot
                        </label>

                        <select
                            id="addLot"
                            class="form-input"
                            required>
                        </select>

                    </div>


                    <div class="form-group">

                        <label class="form-label" for="addType">
                            Type
                        </label>

                        <select
                            id="addType"
                            class="form-input"
                            required>

                            <option value="ENTREE">
                                Entrée
                            </option>

                            <option value="SORTIE">
                                Sortie
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label class="form-label" for="addQuantite">
                            Quantité
                        </label>

                        <input
                            type="number"
                            id="addQuantite"
                            class="form-input"
                            min="1"
                            required>

                    </div>


                    <div class="form-group">

                        <label class="form-label" for="addDate">
                            Date du mouvement
                        </label>

                        <input
                            type="date"
                            id="addDate"
                            class="form-input"
                            required>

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


    <!-- ================= MODIFIER ================= -->

    <div id="editModal" class="modal hidden">

        <div class="modal-content">

            <div class="modal-header">

                <div class="modal-title">
                    ✏️ Modifier un mouvement
                </div>

                <button
                    type="button"
                    id="closeEditModal"
                    class="modal-close">
                    &times;
                </button>

            </div>


            <form id="editMovementForm">

                <div class="modal-body">

                    <input
                        type="hidden"
                        id="editMovementId">


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="editLot">
                            Lot
                        </label>

                        <select
                            id="editLot"
                            class="form-input"
                            required>
                        </select>

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="editType">
                            Type
                        </label>

                        <select
                            id="editType"
                            class="form-input"
                            required>

                            <option value="ENTREE">
                                Entrée
                            </option>

                            <option value="SORTIE">
                                Sortie
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="editQuantite">
                            Quantité
                        </label>

                        <input
                            type="number"
                            id="editQuantite"
                            class="form-input"
                            min="1"
                            required>

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="editDate">
                            Date du mouvement
                        </label>

                        <input
                            type="date"
                            id="editDate"
                            class="form-input"
                            required>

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
                    🗑️ Supprimer un mouvement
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

                    <strong>⚠️ Attention</strong>
                    <br>

                    Le stock sera automatiquement rétabli après la suppression de ce mouvement.

                </div>


                <p class="text-gray-700">
                    Voulez-vous vraiment supprimer ce mouvement ?
                </p>


                <p
                    id="deleteMovementName"
                    class="font-bold text-gray-900 text-lg mt-2">
                </p>


                <input
                    type="hidden"
                    id="deleteMovementId">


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
       AUTH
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
    let allLots = [];
    let allMovements = [];

    // 9 colonnes pour l'Administrateur, 8 pour l'Employé (sans Actions)
    function getColumnCount() {
        return currentUser?.role === 'ADMIN' ? 9 : 8;
    }


    /* ============================================================
       UTILISATEUR
    ============================================================ */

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


            document.getElementById('userName').textContent = displayName;
            document.getElementById('userRole').textContent = displayRole;

            document.getElementById('sidebarUserName').textContent = displayName;
            document.getElementById('sidebarUserRole').textContent = displayRole;

            document.getElementById('headerUserAvatar').textContent =
                String(displayName).trim().charAt(0).toUpperCase() || 'U';


            // Tous les utilisateurs connectés (Administrateur et Employé)
            // peuvent enregistrer une entrée ou une sortie de stock.
            document.getElementById('openAddModal')
                .style.display = 'inline-block';


            // Menu Utilisateurs : ADMIN uniquement
            if (currentUser.role === 'ADMIN') {

                document.getElementById('usersMenu')
                    .classList.remove('hidden');

            } else {

                // Colonne Actions masquée pour l'Employé
                document.getElementById('actionsHeader')
                    .style.display = 'none';

            }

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
        document.getElementById('movementsTableBody');

    const searchInput =
        document.getElementById('searchInput');

    const messageContainer =
        document.getElementById('messageContainer');


    /* ============================================================
       HTML ESCAPE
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


    /* ============================================================
       CHARGER LOTS
    ============================================================ */

    async function loadLots() {

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }


        try {

            const response = await fetch('/api/lots', {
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
                throw new Error('Impossible de charger les lots.');
            }


            const data = await response.json();

            allLots = Array.isArray(data.lots)
                ? data.lots
                : Array.isArray(data)
                    ? data
                    : [];


            fillLotSelects();

        } catch (error) {

            console.error(error);

            showMessage(
                'Impossible de charger les lots.',
                'error'
            );

        }

    }


    /* ============================================================
       REMPLIR SELECTS
    ============================================================ */

    function fillLotSelects() {

        const selects = [
            document.getElementById('addLot'),
            document.getElementById('editLot')
        ];


        selects.forEach(select => {

            if (!select) return;


            select.innerHTML =
                '<option value="">Sélectionner un lot</option>';


            allLots.forEach(lot => {

                const productName =
                    lot.produit?.nom ??
                    lot.produit?.name ??
                    lot.produit_nom ??
                    'Produit';


                const supplierName =
                    lot.fournisseur?.nom ??
                    lot.fournisseur?.name ??
                    lot.fournisseur_nom ??
                    '';


                const option =
                    document.createElement('option');


                option.value = lot.id;


                option.textContent =
                    `${productName} - Lot ${lot.numero_lot}` +
                    (supplierName ? ` - ${supplierName}` : '');


                select.appendChild(option);

            });

        });

    }


    /* ============================================================
       CHARGER MOUVEMENTS
    ============================================================ */

    async function loadMovements() {

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }


        tableBody.innerHTML = `
            <tr>
                <td colspan="${getColumnCount()}"
                    class="text-center py-8 text-gray-500">
                    Chargement des mouvements...
                </td>
            </tr>
        `;


        try {

            const response = await fetch(
                '/api/mouvements-stocks',
                {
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


            if (!response.ok) {
                throw new Error(
                    'Impossible de charger les mouvements.'
                );
            }


            const data = await response.json();


            allMovements =
                Array.isArray(data.mouvements)
                    ? data.mouvements
                    : Array.isArray(data)
                        ? data
                        : [];


            filterMovements();

        } catch (error) {

            console.error(error);


            tableBody.innerHTML = `
                <tr>
                    <td colspan="${getColumnCount()}"
                        class="text-center py-8 text-red-600">
                        ❌ Impossible de charger les mouvements.
                    </td>
                </tr>
            `;

        }

    }


    /* ============================================================
       RECHERCHE
    ============================================================ */

    function filterMovements() {

        const search =
            searchInput.value.toLowerCase().trim();


        const filtered =
            allMovements.filter(movement => {

                const lot = movement.lot ?? {};
                const product = lot.produit ?? {};
                const supplier = lot.fournisseur ?? {};


                const text = [

                    product.nom,
                    product.name,

                    supplier.nom,
                    supplier.name,

                    lot.numero_lot,
                    movement.type,

                    movement.date_mouvement

                ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();


                return text.includes(search);

            });


        displayMovements(filtered);

    }


    /* ============================================================
       AFFICHER MOUVEMENTS
    ============================================================ */

    function displayMovements(movements) {

        if (movements.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="${getColumnCount()}"
                        class="text-center py-10 text-gray-500">

                        <div class="text-4xl mb-3">📦</div>

                        <p class="font-semibold">
                            Aucun mouvement trouvé
                        </p>

                        <p class="text-sm mt-1">
                            Aucun mouvement ne correspond à votre recherche.
                        </p>

                    </td>
                </tr>
            `;

            return;

        }


        tableBody.innerHTML =
            movements.map((movement, index) => {

                const lot = movement.lot ?? {};
                const product = lot.produit ?? {};
                const supplier = lot.fournisseur ?? {};


                const productName =
                    product.nom ??
                    product.name ??
                    movement.produit_nom ??
                    'N/A';


                const supplierName =
                    supplier.nom ??
                    supplier.name ??
                    movement.fournisseur_nom ??
                    'Non renseigné';


                const lotNumber =
                    lot.numero_lot ??
                    movement.numero_lot ??
                    'N/A';


                const type =
                    String(movement.type ?? '').toUpperCase();


                const typeHtml =
                    type === 'ENTREE'
                        ? `
                            <span class="movement-badge movement-entry">
                                ENTRÉE
                            </span>
                        `
                        : `
                            <span class="movement-badge movement-exit">
                                SORTIE
                            </span>
                        `;


                const quantity =
                    movement.quantite ?? 0;


                const date =
                    movement.date_mouvement ??
                    movement.created_at ??
                    'N/A';


                const stock =
                    lot.quantite ??
                    movement.stock_actuel ??
                    '0';


                const canEdit =
                    currentUser?.role === 'ADMIN';


                const actions = canEdit
                    ? `
                        <div class="actions-cell">

                            <button
                                type="button"
                                onclick="openEditModal(${movement.id})"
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
                                onclick="openDeleteModal(${movement.id})"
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
                    `
                    : '<span class="text-gray-400">-</span>';


                return `
                    <tr>

                        <td>${index + 1}</td>

                        <td>
                            <strong>
                                ${escapeHtml(productName)}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(supplierName)}
                        </td>

                        <td>
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded">
                                ${escapeHtml(lotNumber)}
                            </span>
                        </td>

                        <td>
                            ${typeHtml}
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(quantity)}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(date)}
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(stock)}
                            </strong>
                        </td>

                        ${canEdit ? `
                        <td>
                            ${actions}
                        </td>
                        ` : ''}

                    </tr>
                `;

            }).join('');

    }


    /* ============================================================
       AJOUT
    ============================================================ */

    function openAddModal() {

        document.getElementById('addMovementForm').reset();

        const today =
            new Date().toISOString().split('T')[0];

        document.getElementById('addDate').value = today;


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
        .getElementById('addMovementForm')
        .addEventListener('submit', async function (event) {

            event.preventDefault();


            const token = getToken();

            if (!token) {
                forceLogout();
                return;
            }


            const button =
                document.getElementById('addSubmitButton');


            button.disabled = true;
            button.textContent = 'Ajout en cours...';


            const data = {

                lot_id:
                    document.getElementById('addLot').value,

                type:
                    document.getElementById('addType').value,

                quantite:
                    Number(
                        document.getElementById('addQuantite').value
                    ),

                date_mouvement:
                    document.getElementById('addDate').value

            };


            try {

                const response =
                    await fetch('/api/mouvements-stocks', {

                        method: 'POST',

                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`
                        },

                        body: JSON.stringify(data)

                    });


                if (response.status === 401) {
                    forceLogout();
                    return;
                }


                const result =
                    await response.json();


                if (!response.ok) {

                    let message =
                        result.message ??
                        'Impossible d’ajouter le mouvement.';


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
                    'Mouvement ajouté avec succès.'
                );


                await loadLots();
                await loadMovements();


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

        });


    /* ============================================================
       MODIFICATION
    ============================================================ */

    function openEditModal(id) {

        const movement =
            allMovements.find(
                item => Number(item.id) === Number(id)
            );


        if (!movement) {

            showMessage(
                'Mouvement introuvable.',
                'error'
            );

            return;

        }


        const lotId =
            movement.lot_id ??
            movement.lot?.id ??
            '';


        document.getElementById('editMovementId').value =
            movement.id;


        document.getElementById('editLot').value =
            lotId;


        document.getElementById('editType').value =
            movement.type ?? 'ENTREE';


        document.getElementById('editQuantite').value =
            movement.quantite ?? '';


        document.getElementById('editDate').value =
            movement.date_mouvement ?? '';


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
        .getElementById('editMovementForm')
        .addEventListener('submit', async function (event) {

            event.preventDefault();


            const token = getToken();

            if (!token) {
                forceLogout();
                return;
            }


            const id =
                document.getElementById('editMovementId').value;


            const button =
                document.getElementById('editSubmitButton');


            button.disabled = true;
            button.textContent = 'Modification...';


            const data = {

                lot_id:
                    document.getElementById('editLot').value,

                type:
                    document.getElementById('editType').value,

                quantite:
                    Number(
                        document.getElementById('editQuantite').value
                    ),

                date_mouvement:
                    document.getElementById('editDate').value

            };


            try {

                const response =
                    await fetch(
                        `/api/mouvements-stocks/${id}`,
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
                        'Impossible de modifier le mouvement.';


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
                    'Mouvement modifié avec succès.'
                );


                await loadLots();
                await loadMovements();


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

        });


    /* ============================================================
       SUPPRESSION
    ============================================================ */

    function openDeleteModal(id) {

        const movement =
            allMovements.find(
                item => Number(item.id) === Number(id)
            );


        if (!movement) {

            showMessage(
                'Mouvement introuvable.',
                'error'
            );

            return;

        }


        const productName =
            movement.lot?.produit?.nom ??
            movement.produit_nom ??
            'Produit';


        document.getElementById('deleteMovementId').value =
            movement.id;


        document.getElementById('deleteMovementName').textContent =
            `${productName} - ${movement.type} - ${movement.quantite}`;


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
        .addEventListener('click', async function () {

            const token = getToken();

            if (!token) {
                forceLogout();
                return;
            }


            const id =
                document.getElementById('deleteMovementId').value;


            const button =
                document.getElementById('confirmDeleteButton');


            button.disabled = true;
            button.textContent = 'Suppression...';


            try {

                const response =
                    await fetch(
                        `/api/mouvements-stocks/${id}`,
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
                        'Impossible de supprimer le mouvement.'
                    );

                }


                closeDeleteModal();

                showMessage(
                    'Mouvement supprimé avec succès.'
                );


                await loadLots();
                await loadMovements();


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

        });


    /* ============================================================
       POPUPS
    ============================================================ */

    document
        .getElementById('openAddModal')
        .addEventListener('click', openAddModal);


    document
        .getElementById('closeAddModal')
        .addEventListener('click', closeAddModal);


    document
        .getElementById('cancelAddModal')
        .addEventListener('click', closeAddModal);


    document
        .getElementById('closeEditModal')
        .addEventListener('click', closeEditModal);


    document
        .getElementById('cancelEditModal')
        .addEventListener('click', closeEditModal);


    document
        .getElementById('closeDeleteModal')
        .addEventListener('click', closeDeleteModal);


    document
        .getElementById('cancelDeleteModal')
        .addEventListener('click', closeDeleteModal);


    document
        .getElementById('addModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {
                closeAddModal();
            }

        });


    document
        .getElementById('editModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {
                closeEditModal();
            }

        });


    document
        .getElementById('deleteModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {
                closeDeleteModal();
            }

        });


    /* ============================================================
       RECHERCHE
    ============================================================ */

    searchInput.addEventListener(
        'input',
        filterMovements
    );


    /* ============================================================
       DECONNEXION
    ============================================================ */

    document
        .getElementById('logoutButton')
        .addEventListener('click', async function () {

            const token = getToken();

            try {

                if (token) {

                    await fetch('/api/auth/logout', {

                        method: 'POST',

                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }

                    });

                }

            } catch (error) {

                console.error(error);

            } finally {

                localStorage.removeItem('pharma_token');
                localStorage.removeItem('pharma_user');

                window.location.replace('/login');

            }

        });


    /* ============================================================
       INITIALISATION
    ============================================================ */

    if (getToken()) {

        loadLots();
        loadMovements();

    } else {

        forceLogout();

    }

</script>

</body>
</html>
