<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">

<title>Lots - Pharma Stock</title>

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

    /* =====================================================
       SIDEBAR
    ===================================================== */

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

        background-image:
            url('/images/capsules-sidebar.jpg');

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

        background:
            linear-gradient(
                180deg,
                rgba(35, 123, 8, 0.72),
                rgba(35, 123, 8, 0.82)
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

    /* =====================================================
       BOX LOGO
    ===================================================== */

    .sidebar-brand {
        width: calc(100% - 6px);

        margin-left: 3px;
        margin-right: 3px;
        margin-top: 3px;

        padding: 14px 10px 13px;

        background: white;
        border-radius: 13px;

        text-align: center;

        flex-shrink: 0;

        box-shadow:
            0 4px 12px rgba(0, 0, 0, 0.15);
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

    /* =====================================================
       NAVIGATION
    ===================================================== */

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
        background: rgba(255, 255, 255, 0.35);
        border-radius: 10px;
    }

    /* =====================================================
       LIENS SIDEBAR
    ===================================================== */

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

        transition:
            background-color 0.25s ease,
            color 0.25s ease,
            transform 0.2s ease,
            box-shadow 0.25s ease;

        border: 1px solid transparent;
    }

    .sidebar-link:hover {
        background: white;

        border-color: white;

        color: #237b08;

        transform: translateX(3px);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, 0.18);
    }

    .sidebar-link.active {
        background: white;

        border: 1px solid white;

        color: #237b08;

        font-weight: 700;

        box-shadow:
            0 5px 14px rgba(0, 0, 0, 0.25);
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

    /* =====================================================
       ICONES SIDEBAR
       DESKTOP : CACHEES
       RESPONSIVE : ICONES VISIBLES
    ===================================================== */

    .sidebar-icon,
    .sidebar-icon-copy {
        display: none;

        width: 22px;
        height: 22px;

        object-fit: contain;

        flex-shrink: 0;
    }

    /* =====================================================
       UTILISATEUR
    ===================================================== */

    .sidebar-user {
        margin: 8px 14px 10px;

        padding: 12px;

        background: rgba(255, 255, 255, 0.12);

        border: 1px solid rgba(255, 255, 255, 0.2);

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

    /* =====================================================
       DECONNEXION
       IDENTIQUE AUX AUTRES PAGES
    ===================================================== */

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

        transition: all 0.25s ease;

        flex-shrink: 0;
    }

    .logout-icon {
        width: 17px;
        height: 17px;

        flex-shrink: 0;

        transition: all 0.25s ease;
    }

    .logout-button:hover {
        background: white;

        border-color: #dc2626;

        color: #dc2626;

        font-weight: 700;

        transform: translateY(-2px);

        box-shadow:
            0 4px 10px rgba(220, 38, 38, 0.20);
    }

    /* =====================================================
       CONTENU PRINCIPAL
    ===================================================== */

    .main-content {
        margin-left: 256px;

        min-height: 100vh;

        padding: 25px;
    }

    /* =====================================================
       HEADER
    ===================================================== */

    .page-header {
        background: #237b08;

        border-radius: 14px;

        padding: 18px 22px;

        margin-bottom: 20px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        box-shadow:
            0 2px 10px rgba(0, 0, 0, 0.12);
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

    /* =====================================================
       BOUTONS
    ===================================================== */

    .btn-green {
        background: #237b08;

        color: white;

        border: none;

        border-radius: 10px;

        padding: 10px 16px;

        cursor: pointer;

        font-size: 14px;

        font-weight: 600;

        transition: all 0.2s ease;
    }

    .btn-green:hover {
        background: #1c6507;

        transform: translateY(-1px);

        box-shadow:
            0 4px 10px rgba(35, 123, 8, 0.25);
    }

    /* =====================================================
       CARTE
    ===================================================== */

    .content-card {
        width: 100%;

        background: white;

        border-radius: 14px;

        box-shadow:
            0 2px 10px rgba(0, 0, 0, 0.06);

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

    .search-box {
        width: 280px;

        padding: 10px 13px;

        border: 1px solid #dddddd;

        border-radius: 10px;

        outline: none;

        font-size: 14px;

        transition: all 0.2s ease;
    }

    .search-box:focus {
        border-color: #237b08;

        box-shadow:
            0 0 0 3px rgba(35, 123, 8, 0.12);
    }

    /* =====================================================
       TABLE
    ===================================================== */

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

    th:nth-child(1),
    td:nth-child(1) {
        width: 7%;
    }

    th:nth-child(2),
    td:nth-child(2) {
        width: 18%;
    }

    th:nth-child(3),
    td:nth-child(3) {
        width: 17%;
    }

    th:nth-child(4),
    td:nth-child(4) {
        width: 18%;
    }

    th:nth-child(5),
    td:nth-child(5) {
        width: 10%;
    }

    th:nth-child(6),
    td:nth-child(6) {
        width: 14%;
    }

    th:nth-child(7),
    td:nth-child(7) {
        width: 10%;
    }

    th:nth-child(8),
    td:nth-child(8) {
        width: 16%;
    }

    tbody tr {
        transition: background-color 0.2s ease;
    }

    tbody tr:hover {
        background: #f7faf6;
    }

    /* =====================================================
       ACTIONS
    ===================================================== */

    .action-button {
        padding: 7px 11px;

        border-radius: 8px;

        border: none;

        cursor: pointer;

        font-size: 12px;

        font-weight: 600;

        transition: all 0.2s ease;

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

        margin-left: 5px;
    }

    .delete-button:hover {
        background: #b91c1c;
    }

    /* =====================================================
       MODAL
    ===================================================== */

    .modal {
        position: fixed;

        inset: 0;

        display: none;

        align-items: center;

        justify-content: center;

        padding: 16px;

        background: rgba(0, 0, 0, 0.55);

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

        overflow-x: hidden;

        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.25);

        animation: modalAppear 0.2s ease;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform:
                translateY(-15px)
                scale(0.98);
        }

        to {
            opacity: 1;
            transform:
                translateY(0)
                scale(1);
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

        transition: background 0.2s ease;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.18);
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

        transition: all 0.2s ease;
    }

    .form-input:focus {
        border-color: #237b08;

        box-shadow:
            0 0 0 3px rgba(35, 123, 8, 0.12);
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

    /* =====================================================
       POPUP SUPPRESSION
    ===================================================== */

    .delete-modal-content {
        width: 100%;

        max-width: 430px;

        background: white;

        border-radius: 14px;

        overflow: hidden;

        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.25);

        animation: modalAppear 0.2s ease;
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

        margin-top: 15px;

        font-size: 13px;
    }

    /* =====================================================
       MESSAGE
    ===================================================== */

    .message {
        position: fixed;

        right: 25px;

        top: 25px;

        min-width: 280px;

        max-width: 400px;

        padding: 13px 16px;

        border-radius: 10px;

        color: #237b08;

        background: white;

        border: 1px solid #bbf7d0;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.18);

        z-index: 5000;

        display: none;

        animation: messageIn 0.25s ease;

        font-size: 14px;

        font-weight: 600;

        align-items: center;

        gap: 10px;
    }

    .message.show {
        display: flex;
    }

    .message.success {
        color: #237b08;

        background: white;

        border-color: #bbf7d0;
    }

    .message.error,
    .message.delete {
        color: #dc2626;

        background: white;

        border-color: #fecaca;
    }

    .message-icon {
        font-size: 18px;

        font-weight: 800;

        line-height: 1;
    }

    .message-text {
        flex: 1;
    }

    @keyframes messageIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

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
            width: calc(100% - 6px);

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

        /* =================================================
           ICONES SIDEBAR RESPONSIVE
        ================================================= */

        .sidebar-link .sidebar-icon {
            display: block;

            width: 22px;
            height: 22px;

            margin: 0 auto;

            object-fit: contain;
        }

        .sidebar-link .sidebar-icon-copy {
            display: none;

            width: 22px;
            height: 22px;

            margin: 0 auto;

            object-fit: contain;
        }

        .sidebar-link:hover .sidebar-icon {
            display: none;
        }

        .sidebar-link:hover .sidebar-icon-copy {
            display: block;
        }

        .sidebar-link.active .sidebar-icon {
            display: none;
        }

        .sidebar-link.active .sidebar-icon-copy {
            display: block;
        }

        .sidebar-link.active:hover .sidebar-icon {
            display: none;
        }

        .sidebar-link.active:hover .sidebar-icon-copy {
            display: block;
        }

        /* =================================================
           ACTIONS RESPONSIVE
        ================================================= */

        .action-button {
            width: 30px;

            height: 30px;

            padding: 3px;

            margin: 0 !important;

            border: none !important;

            border-radius: 0 !important;

            background: transparent !important;

            box-shadow: none !important;

            transform: none !important;

            color: transparent !important;

            font-size: 0;

            display: inline-flex;

            align-items: center;

            justify-content: center;
        }

        .action-button:hover {
            background: transparent !important;

            box-shadow: none !important;

            transform: none !important;
        }

        .action-text {
            display: none;
        }

        .action-button .action-icon {
            display: block;

            width: 24px;
            height: 24px;

            object-fit: contain;

            margin: 0;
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

        .search-box {
            width: 100%;
        }

        table {
            min-width: 850px;
        }

        .message {
            left: 15px;
            right: 15px;

            min-width: auto;

            max-width: none;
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
```

</head>

<body>

```
<!-- =====================================================
     SIDEBAR
====================================================== -->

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

            <!-- DASHBOARD -->
            <a
                href="/dashboard"
                id="dashboardMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/dashboard.png"
                    alt="Dashboard"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/dashboard - Copy.png"
                    alt="Dashboard"
                    class="sidebar-icon-copy">

                <span>Dashboard</span>

            </a>


            <!-- PRODUITS -->
            <a
                href="/produits"
                id="productsMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/produits.png"
                    alt="Produits"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/produits - Copy.png"
                    alt="Produits"
                    class="sidebar-icon-copy">

                <span>Produits</span>

            </a>


            <!-- FOURNISSEURS -->
            <a
                href="/fournisseurs"
                id="suppliersMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/fournisseurs.png"
                    alt="Fournisseurs"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/fournisseurs - Copy.png"
                    alt="Fournisseurs"
                    class="sidebar-icon-copy">

                <span>Fournisseurs</span>

            </a>


            <!-- LOTS -->
            <a
                href="/lots"
                id="lotsMenu"
                class="sidebar-link active">

                <img
                    src="/images/sidebar/lots.png"
                    alt="Lots"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/lots - Copy.png"
                    alt="Lots"
                    class="sidebar-icon-copy">

                <span>Lots</span>

            </a>


            <!-- MOUVEMENTS -->
            <a
                href="/mouvements-stocks"
                id="movementsMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/mouvements.png"
                    alt="Mouvements"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/mouvements - Copy.png"
                    alt="Mouvements"
                    class="sidebar-icon-copy">

                <span>Mouvements</span>

            </a>


            <!-- ALERTES -->
            <a
                href="/alertes"
                id="alertsMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/alertes.png"
                    alt="Alertes"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/alertes - Copy.png"
                    alt="Alertes"
                    class="sidebar-icon-copy">

                <span>Alertes</span>

            </a>


            <!-- RAPPORTS -->
            <a
                href="/rapports"
                id="reportsMenu"
                class="sidebar-link">

                <img
                    src="/images/sidebar/rapports.png"
                    alt="Rapports"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/rapports - Copy.png"
                    alt="Rapports"
                    class="sidebar-icon-copy">

                <span>Rapports</span>

            </a>


            <!-- UTILISATEURS -->
            <a
                href="/utilisateurs"
                id="usersMenu"
                class="sidebar-link"
                style="display: none;">

                <img
                    src="/images/sidebar/utilisateurs.png"
                    alt="Utilisateurs"
                    class="sidebar-icon">

                <img
                    src="/images/sidebar/utilisateurs - Copy.png"
                    alt="Utilisateurs"
                    class="sidebar-icon-copy">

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
                Employé
            </div>

        </div>


        <!-- DECONNEXION -->
        <button
            type="button"
            id="logoutButton"
            class="logout-button">

            <svg
                class="logout-icon"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">

                <path
                    d="M10 17L15 12L10 7"
                    stroke="#dc2626"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                </path>

                <path
                    d="M15 12H3"
                    stroke="#dc2626"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                </path>

                <path
                    d="M21 19V5C21 3.89543 20.1046 3 19 3H13"
                    stroke="#dc2626"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                </path>

            </svg>

            <span>
                Déconnexion
            </span>

        </button>

    </div>

</aside>


<!-- =====================================================
     CONTENU PRINCIPAL
====================================================== -->

<main class="main-content">

    <div class="page-header">

        <div>

            <div class="page-title">
                Lots
            </div>

            <div class="page-subtitle">
                Consultez et gérez les lots des produits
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
                    id="headerUserName"
                    class="header-user-name">
                    Utilisateur
                </div>

                <div
                    id="headerUserRole"
                    class="header-user-role">
                    Employé
                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         CARTE LOTS
    ================================================== -->

    <section class="content-card">

        <div class="card-header">

            <div>
                <strong>
                    Liste des lots
                </strong>
            </div>

            <div class="flex items-center gap-3">

                <input
                    type="text"
                    id="searchInput"
                    class="search-box"
                    placeholder="Rechercher par produit, fournisseur ou numéro de lot...">

                <button
                    type="button"
                    id="addLotButton"
                    class="btn-green">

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

                        <th>Quantité</th>

                        <th>Date de péremption</th>

                        <th>Statut</th>

                        <th id="actionsHeader">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody id="lotsTableBody">

                    <tr>

                        <td
                            colspan="8"
                            class="text-center py-8">

                            Chargement...

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</main>


<!-- =====================================================
     MESSAGE
====================================================== -->

<div
    id="message"
    class="message">

    <span
        id="messageIcon"
        class="message-icon">
    </span>

    <span
        id="messageText"
        class="message-text">
    </span>

</div>


<!-- =====================================================
     POPUP AJOUT LOT
====================================================== -->

<div
    id="addLotModal"
    class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">
                Ajouter un lot
            </div>

            <button
                type="button"
                id="closeAddLotModal"
                class="modal-close">
                ×
            </button>

        </div>

        <form id="addLotForm">

            <div class="modal-body">

                <div class="form-group">

                    <label
                        for="addProduitId"
                        class="form-label">
                        Produit
                    </label>

                    <select
                        id="addProduitId"
                        class="form-input"
                        required>

                        <option value="">
                            Sélectionner un produit
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label
                        for="addFournisseurId"
                        class="form-label">
                        Fournisseur
                    </label>

                    <select
                        id="addFournisseurId"
                        class="form-input"
                        required>

                        <option value="">
                            Sélectionner un fournisseur
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label
                        for="addNumeroLot"
                        class="form-label">
                        Numéro de lot
                    </label>

                    <input
                        type="text"
                        id="addNumeroLot"
                        class="form-input"
                        required>

                </div>


                <div class="form-group">

                    <label
                        for="addQuantite"
                        class="form-label">
                        Quantité
                    </label>

                    <input
                        type="number"
                        id="addQuantite"
                        class="form-input"
                        min="0"
                        required>

                </div>


                <div class="form-group">

                    <label
                        for="addDatePeremption"
                        class="form-label">
                        Date de péremption
                    </label>

                    <input
                        type="date"
                        id="addDatePeremption"
                        class="form-input"
                        required>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    id="cancelAddLotModal"
                    class="btn-cancel">
                    Annuler
                </button>

                <button
                    type="submit"
                    class="btn-green">
                    Enregistrer
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     POPUP MODIFICATION LOT
====================================================== -->

<div
    id="editLotModal"
    class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">
                Modifier le lot
            </div>

            <button
                type="button"
                id="closeEditLotModal"
                class="modal-close">
                ×
            </button>

        </div>

        <form id="editLotForm">

            <div class="modal-body">

                <input
                    type="hidden"
                    id="editLotId">


                <div class="form-group">

                    <label
                        for="editProduitId"
                        class="form-label">
                        Produit
                    </label>

                    <select
                        id="editProduitId"
                        class="form-input"
                        required>

                        <option value="">
                            Sélectionner un produit
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label
                        for="editFournisseurId"
                        class="form-label">
                        Fournisseur
                    </label>

                    <select
                        id="editFournisseurId"
                        class="form-input"
                        required>

                        <option value="">
                            Sélectionner un fournisseur
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label
                        for="editNumeroLot"
                        class="form-label">
                        Numéro de lot
                    </label>

                    <input
                        type="text"
                        id="editNumeroLot"
                        class="form-input"
                        required>

                </div>


                <div class="form-group">

                    <label
                        for="editQuantite"
                        class="form-label">
                        Quantité
                    </label>

                    <input
                        type="number"
                        id="editQuantite"
                        class="form-input"
                        min="0"
                        required>

                </div>


                <div class="form-group">

                    <label
                        for="editDatePeremption"
                        class="form-label">
                        Date de péremption
                    </label>

                    <input
                        type="date"
                        id="editDatePeremption"
                        class="form-input"
                        required>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    id="cancelEditLotModal"
                    class="btn-cancel">
                    Annuler
                </button>

                <button
                    type="submit"
                    class="btn-green">
                    Enregistrer
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     POPUP SUPPRESSION
====================================================== -->

<div
    id="deleteLotModal"
    class="modal hidden">

    <div class="delete-modal-content">

        <div class="modal-header">

            <div class="modal-title">
                Supprimer le lot
            </div>

            <button
                type="button"
                id="closeDeleteLotModal"
                class="modal-close">
                ×
            </button>

        </div>


        <div class="delete-modal-body">

            <p class="text-gray-700 text-base">
                Voulez-vous vraiment supprimer le lot :
            </p>

            <p
                id="deleteLotName"
                class="font-bold text-gray-900 text-lg mt-2">
            </p>

            <div class="delete-warning">
                Cette action est irréversible.
            </div>


            <div class="flex justify-end gap-3 mt-6">

                <button
                    type="button"
                    id="cancelDeleteLotModal"
                    class="btn-cancel">
                    Annuler
                </button>

                <button
                    type="button"
                    id="confirmDeleteLotButton"
                    class="action-button delete-button"
                    style="margin-left: 0; padding: 10px 15px;">
                    Supprimer
                </button>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>

    /* =====================================================
       VARIABLES
    ===================================================== */

    let currentUser = null;

    let lots = [];

    let products = [];

    let suppliers = [];


    /* =====================================================
       AUTHENTIFICATION
    ===================================================== */

    function getToken() {
        return localStorage.getItem('pharma_token');
    }


    function forceLogout() {

        localStorage.removeItem('pharma_token');
        localStorage.removeItem('pharma_user');

        currentUser = null;

        window.location.replace('/login');
    }


    function checkAuthentication() {

        const currentToken = getToken();

        if (!currentToken) {

            forceLogout();

            return false;
        }

        return true;
    }


    window.addEventListener(
        'pageshow',
        function () {

            if (!getToken()) {
                forceLogout();
            }

        }
    );


    /* =====================================================
       ROLE
    ===================================================== */

    function isAdmin() {

        return currentUser?.role === 'ADMIN';
    }


    function getRoleLabel() {

        return isAdmin()
            ? 'Administrateur'
            : 'Employé';
    }


    /* =====================================================
       INTERFACE UTILISATEUR
    ===================================================== */

    function updateUserInterface() {

        const userName =
            currentUser?.nom ||
            currentUser?.name ||
            currentUser?.email ||
            'Utilisateur';


        document.getElementById(
            'sidebarUserName'
        ).textContent = userName;


        document.getElementById(
            'sidebarUserRole'
        ).textContent = getRoleLabel();


        document.getElementById(
            'headerUserName'
        ).textContent = userName;


        document.getElementById(
            'headerUserRole'
        ).textContent = getRoleLabel();


        const firstLetter =
            userName
                .trim()
                .charAt(0)
                .toUpperCase() || 'U';


        document.getElementById(
            'headerUserAvatar'
        ).textContent = firstLetter;


        const usersMenu =
            document.getElementById(
                'usersMenu'
            );


        const addButton =
            document.getElementById(
                'addLotButton'
            );


        const actionsHeader =
            document.getElementById(
                'actionsHeader'
            );


        if (isAdmin()) {

            usersMenu.style.display = 'flex';

            addButton.style.display = 'inline-block';

            actionsHeader.style.display = 'table-cell';

        } else {

            usersMenu.style.display = 'none';

            addButton.style.display = 'none';

            actionsHeader.style.display = 'none';

        }


        renderLots(lots);
    }


    /* =====================================================
       MESSAGE
    ===================================================== */

    function showMessage(
        message,
        type = 'success'
    ) {

        const messageBox =
            document.getElementById(
                'message'
            );

        const messageIcon =
            document.getElementById(
                'messageIcon'
            );

        const messageText =
            document.getElementById(
                'messageText'
            );


        messageText.textContent =
            message;


        messageBox.classList.remove(
            'success',
            'error',
            'delete'
        );


        if (
            type === 'error' ||
            type === 'delete'
        ) {

            messageBox.classList.add(
                type
            );

            messageIcon.textContent = '✖';

        } else {

            messageBox.classList.add(
                'success'
            );

            messageIcon.textContent = '✔';

        }


        messageBox.classList.add(
            'show'
        );


        setTimeout(
            function () {

                messageBox.classList.remove(
                    'show'
                );

            },
            3000
        );
    }


    /* =====================================================
       API
    ===================================================== */

    async function apiRequest(
        url,
        options = {}
    ) {

        const currentToken =
            getToken();


        if (!currentToken) {

            forceLogout();

            return null;
        }


        const headers = {

            Accept:
                'application/json',

            Authorization:
                `Bearer ${currentToken}`,

            ...(options.headers || {})

        };


        if (options.body) {

            headers['Content-Type'] =
                'application/json';

        }


        const response =
            await fetch(
                url,
                {
                    ...options,
                    headers
                }
            );


        if (
            response.status === 401
        ) {

            forceLogout();

            return null;
        }


        return response;
    }


    /* =====================================================
       PRODUITS
    ===================================================== */

    async function loadProducts() {

        try {

            const response =
                await apiRequest(
                    '/api/produits'
                );


            if (!response) {
                return;
            }


            if (!response.ok) {

                throw new Error(
                    'Impossible de charger les produits.'
                );

            }


            const data =
                await response.json();


            if (Array.isArray(data)) {

                products = data;

            } else if (
                data &&
                Array.isArray(data.data)
            ) {

                products = data.data;

            } else {

                products = [];

            }


            fillProductSelects();

        } catch (error) {

            console.error(
                'Erreur produits :',
                error
            );

        }
    }


    function fillProductSelects() {

        const selects = [

            document.getElementById(
                'addProduitId'
            ),

            document.getElementById(
                'editProduitId'
            )

        ];


        selects.forEach(
            function (select) {

                if (!select) {
                    return;
                }


                select.innerHTML = `

                    <option value="">
                        Sélectionner un produit
                    </option>

                `;


                products.forEach(
                    function (product) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            product.id;


                        option.textContent =
                            product.nom;


                        select.appendChild(
                            option
                        );

                    }
                );

            }
        );
    }


    /* =====================================================
       FOURNISSEURS
    ===================================================== */

    async function loadSuppliers() {

        try {

            const response =
                await apiRequest(
                    '/api/fournisseurs'
                );


            if (!response) {
                return;
            }


            if (!response.ok) {

                throw new Error(
                    'Impossible de charger les fournisseurs.'
                );

            }


            const data =
                await response.json();


            if (Array.isArray(data)) {

                suppliers = data;

            } else if (
                data &&
                Array.isArray(data.data)
            ) {

                suppliers = data.data;

            } else {

                suppliers = [];

            }


            fillSupplierSelects();

        } catch (error) {

            console.error(
                'Erreur fournisseurs :',
                error
            );

        }
    }


    function fillSupplierSelects() {

        const selects = [

            document.getElementById(
                'addFournisseurId'
            ),

            document.getElementById(
                'editFournisseurId'
            )

        ];


        selects.forEach(
            function (select) {

                if (!select) {
                    return;
                }


                select.innerHTML = `

                    <option value="">
                        Sélectionner un fournisseur
                    </option>

                `;


                suppliers.forEach(
                    function (supplier) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            supplier.id;


                        option.textContent =
                            supplier.nom;


                        select.appendChild(
                            option
                        );

                    }
                );

            }
        );
    }


    /* =====================================================
       CHARGER LOTS
    ===================================================== */

    async function loadLots() {

        try {

            const response =
                await apiRequest(
                    '/api/lots'
                );


            if (!response) {
                return;
            }


            if (!response.ok) {

                throw new Error(
                    'Impossible de charger les lots.'
                );

            }


            const data =
                await response.json();


            if (Array.isArray(data)) {

                lots = data;

            } else if (
                data &&
                Array.isArray(data.data)
            ) {

                lots = data.data;

            } else {

                lots = [];

            }


            renderLots(lots);

        } catch (error) {

            console.error(
                error
            );


            const colspan =
                isAdmin()
                    ? 8
                    : 7;


            document.getElementById(
                'lotsTableBody'
            ).innerHTML = `

                <tr>

                    <td
                        colspan="${colspan}"
                        class="text-center py-8 text-red-600">

                        Impossible de charger les lots.

                    </td>

                </tr>

            `;
        }
    }


    /* =====================================================
       AFFICHER LOTS
    ===================================================== */

    function renderLots(list) {

        const tbody =
            document.getElementById(
                'lotsTableBody'
            );


        const actionsHeader =
            document.getElementById(
                'actionsHeader'
            );


        tbody.innerHTML = '';


        if (isAdmin()) {

            actionsHeader.style.display =
                'table-cell';

        } else {

            actionsHeader.style.display =
                'none';

        }


        if (
            !list ||
            list.length === 0
        ) {

            tbody.innerHTML = `

                <tr>

                    <td
                        colspan="${isAdmin() ? 8 : 7}"
                        class="text-center py-8 text-gray-500">

                        Aucun lot trouvé.

                    </td>

                </tr>

            `;

            return;
        }


        list.forEach(
            function (lot, index) {

                const row =
                    document.createElement(
                        'tr'
                    );


                const productName =
                    lot.produit?.nom ??
                    'N/A';


                const supplierName =
                    lot.fournisseur?.nom ??
                    'N/A';


                const expiryDate =
                    lot.date_peremption
                        ? new Date(
                            lot.date_peremption
                        )
                        : null;


                let statusText =
                    'Valide';


                let statusClass =
                    'text-green-700 bg-green-100';


                if (expiryDate) {

                    const today =
                        new Date();


                    today.setHours(
                        0,
                        0,
                        0,
                        0
                    );


                    const diff =
                        expiryDate.getTime() -
                        today.getTime();


                    const days =
                        Math.ceil(
                            diff /
                            (
                                1000 *
                                60 *
                                60 *
                                24
                            )
                        );


                    if (days < 0) {

                        statusText =
                            'Expiré';

                        statusClass =
                            'text-red-700 bg-red-100';

                    } else if (
                        days <= 30
                    ) {

                        statusText =
                            'Expire bientôt';

                        statusClass =
                            'text-orange-700 bg-orange-100';

                    }

                }


                const formattedDate =
                    expiryDate
                        ? expiryDate.toLocaleDateString(
                            'fr-FR'
                        )
                        : '-';


                if (isAdmin()) {

                    row.innerHTML = `

                        <td>
                            ${index + 1}
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(
                                    productName
                                )}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(
                                supplierName
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                lot.numero_lot ?? ''
                            )}
                        </td>

                        <td>
                            ${Number(
                                lot.quantite ?? 0
                            )}
                        </td>

                        <td>
                            ${formattedDate}
                        </td>

                        <td>

                            <span
                                class="inline-block px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">

                                ${statusText}

                            </span>

                        </td>

                        <td>

                            <button
                                type="button"
                                onclick="editLot(${Number(lot.id)})"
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
                                onclick="deleteLot(${Number(lot.id)}, '${escapeJs(lot.numero_lot ?? '')}')"
                                class="action-button delete-button">

                                <span class="action-text">
                                    Supprimer
                                </span>

                                <img
                                    src="/images/actions/supprimer.png"
                                    alt="Supprimer"
                                    class="action-icon">

                            </button>

                        </td>

                    `;

                } else {

                    row.innerHTML = `

                        <td>
                            ${index + 1}
                        </td>

                        <td>
                            <strong>
                                ${escapeHtml(
                                    productName
                                )}
                            </strong>
                        </td>

                        <td>
                            ${escapeHtml(
                                supplierName
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                lot.numero_lot ?? ''
                            )}
                        </td>

                        <td>
                            ${Number(
                                lot.quantite ?? 0
                            )}
                        </td>

                        <td>
                            ${formattedDate}
                        </td>

                        <td>

                            <span
                                class="inline-block px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">

                                ${statusText}

                            </span>

                        </td>

                    `;
                }


                tbody.appendChild(
                    row
                );

            }
        );
    }


    /* =====================================================
       SECURITE
    ===================================================== */

    function escapeHtml(value) {

        return String(value)
            .replace(
                /&/g,
                '&amp;'
            )
            .replace(
                /</g,
                '&lt;'
            )
            .replace(
                />/g,
                '&gt;'
            )
            .replace(
                /"/g,
                '&quot;'
            )
            .replace(
                /'/g,
                '&#039;'
            );
    }


    function escapeJs(value) {

        return String(value)
            .replace(
                /\\/g,
                '\\\\'
            )
            .replace(
                /'/g,
                "\\'"
            )
            .replace(
                /"/g,
                '\\"'
            )
            .replace(
                /\n/g,
                '\\n'
            )
            .replace(
                /\r/g,
                '\\r'
            );
    }


    /* =====================================================
       MODALS
    ===================================================== */

    function openModal(id) {

        const modal =
            document.getElementById(id);


        modal.classList.remove(
            'hidden'
        );


        modal.classList.add(
            'flex'
        );
    }


    function closeModal(id) {

        const modal =
            document.getElementById(id);


        modal.classList.add(
            'hidden'
        );


        modal.classList.remove(
            'flex'
        );
    }


    /* =====================================================
       MODIFICATION
    ===================================================== */

    function editLot(id) {

        if (!isAdmin()) {

            showMessage(
                'Vous n’avez pas l’autorisation de modifier un lot.',
                'error'
            );

            return;
        }


        const lot =
            lots.find(
                item =>
                    Number(item.id) ===
                    Number(id)
            );


        if (!lot) {

            showMessage(
                'Lot introuvable.',
                'error'
            );

            return;
        }


        document.getElementById(
            'editLotId'
        ).value = lot.id;


        document.getElementById(
            'editProduitId'
        ).value =
            lot.produit_id ??
            lot.produit?.id ??
            '';


        document.getElementById(
            'editFournisseurId'
        ).value =
            lot.fournisseur_id ??
            lot.fournisseur?.id ??
            '';


        document.getElementById(
            'editNumeroLot'
        ).value =
            lot.numero_lot ?? '';


        document.getElementById(
            'editQuantite'
        ).value =
            lot.quantite ?? '';


        document.getElementById(
            'editDatePeremption'
        ).value =
            lot.date_peremption
                ? String(
                    lot.date_peremption
                ).substring(
                    0,
                    10
                )
                : '';


        openModal(
            'editLotModal'
        );
    }


    /* =====================================================
       ENREGISTRER LOT
    ===================================================== */

    async function saveLot(
        url,
        method,
        lotData
    ) {

        if (!isAdmin()) {

            showMessage(
                'Vous n’avez pas l’autorisation d’effectuer cette action.',
                'error'
            );

            return;
        }


        try {

            const response =
                await apiRequest(
                    url,
                    {
                        method: method,

                        body:
                            JSON.stringify(
                                lotData
                            )
                    }
                );


            if (!response) {
                return;
            }


            const data =
                await response
                    .json()
                    .catch(
                        () => ({})
                    );


            if (
                response.status === 403
            ) {

                showMessage(
                    'Accès refusé.',
                    'error'
                );

                return;
            }


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Une erreur est survenue.'
                );
            }


            if (method === 'POST') {

                closeModal(
                    'addLotModal'
                );


                document
                    .getElementById(
                        'addLotForm'
                    )
                    .reset();


                showMessage(
                    'Lot ajouté avec succès.',
                    'success'
                );

            } else {

                closeModal(
                    'editLotModal'
                );


                document
                    .getElementById(
                        'editLotForm'
                    )
                    .reset();


                showMessage(
                    'Lot modifié avec succès.',
                    'success'
                );
            }


            await loadLots();

        } catch (error) {

            console.error(
                error
            );


            showMessage(
                error.message ||
                'Impossible d’enregistrer le lot.',
                'error'
            );
        }
    }


    /* =====================================================
       AJOUT
    ===================================================== */

    document
        .getElementById(
            'addLotButton'
        )
        .addEventListener(
            'click',
            function () {

                if (!isAdmin()) {

                    showMessage(
                        'Vous n’avez pas l’autorisation d’ajouter un lot.',
                        'error'
                    );

                    return;
                }


                document
                    .getElementById(
                        'addLotForm'
                    )
                    .reset();


                openModal(
                    'addLotModal'
                );
            }
        );


    document
        .getElementById(
            'addLotForm'
        )
        .addEventListener(
            'submit',
            async function (event) {

                event.preventDefault();


                const lotData = {

                    produit_id:
                        Number(
                            document
                                .getElementById(
                                    'addProduitId'
                                )
                                .value
                        ),

                    fournisseur_id:
                        Number(
                            document
                                .getElementById(
                                    'addFournisseurId'
                                )
                                .value
                        ),

                    numero_lot:
                        document
                            .getElementById(
                                'addNumeroLot'
                            )
                            .value
                            .trim(),

                    quantite:
                        Number(
                            document
                                .getElementById(
                                    'addQuantite'
                                )
                                .value
                        ),

                    date_peremption:
                        document
                            .getElementById(
                                'addDatePeremption'
                            )
                            .value

                };


                await saveLot(
                    '/api/lots',
                    'POST',
                    lotData
                );
            }
        );


    /* =====================================================
       MODIFICATION
    ===================================================== */

    document
        .getElementById(
            'editLotForm'
        )
        .addEventListener(
            'submit',
            async function (event) {

                event.preventDefault();


                const lotId =
                    Number(
                        document
                            .getElementById(
                                'editLotId'
                            )
                            .value
                    );


                const lotData = {

                    produit_id:
                        Number(
                            document
                                .getElementById(
                                    'editProduitId'
                                )
                                .value
                        ),

                    fournisseur_id:
                        Number(
                            document
                                .getElementById(
                                    'editFournisseurId'
                                )
                                .value
                        ),

                    numero_lot:
                        document
                            .getElementById(
                                'editNumeroLot'
                            )
                            .value
                            .trim(),

                    quantite:
                        Number(
                            document
                                .getElementById(
                                    'editQuantite'
                                )
                                .value
                        ),

                    date_peremption:
                        document
                            .getElementById(
                                'editDatePeremption'
                            )
                            .value

                };


                await saveLot(
                    `/api/lots/${lotId}`,
                    'PUT',
                    lotData
                );
            }
        );


    /* =====================================================
       SUPPRESSION
    ===================================================== */

    function deleteLot(
        id,
        lotName
    ) {

        if (!isAdmin()) {

            showMessage(
                'Vous n’avez pas l’autorisation de supprimer un lot.',
                'error'
            );

            return;
        }


        const deleteName =
            document.getElementById(
                'deleteLotName'
            );


        deleteName.textContent =
            lotName || 'Lot';


        document
            .getElementById(
                'deleteLotModal'
            )
            .dataset
            .lotId = id;


        openModal(
            'deleteLotModal'
        );
    }


    document
        .getElementById(
            'confirmDeleteLotButton'
        )
        .addEventListener(
            'click',
            async function () {

                if (!isAdmin()) {

                    showMessage(
                        'Vous n’avez pas l’autorisation de supprimer un lot.',
                        'error'
                    );

                    return;
                }


                const modal =
                    document.getElementById(
                        'deleteLotModal'
                    );


                const lotId =
                    modal.dataset.lotId;


                if (!lotId) {
                    return;
                }


                try {

                    const response =
                        await apiRequest(
                            `/api/lots/${lotId}`,
                            {
                                method: 'DELETE'
                            }
                        );


                    if (!response) {
                        return;
                    }


                    const data =
                        await response
                            .json()
                            .catch(
                                () => ({})
                            );


                    if (
                        response.status === 403
                    ) {

                        showMessage(
                            'Accès refusé.',
                            'error'
                        );

                        return;
                    }


                    if (!response.ok) {

                        throw new Error(
                            data.message ||
                            'Impossible de supprimer le lot.'
                        );
                    }


                    closeModal(
                        'deleteLotModal'
                    );


                    showMessage(
                        'Lot supprimé avec succès.',
                        'delete'
                    );


                    await loadLots();

                } catch (error) {

                    console.error(
                        error
                    );


                    showMessage(
                        error.message ||
                        'Erreur lors de la suppression.',
                        'error'
                    );
                }
            }
        );


    /* =====================================================
       FERMETURE MODALS
    ===================================================== */

    document
        .getElementById(
            'closeAddLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'addLotModal'
                );

            }
        );


    document
        .getElementById(
            'cancelAddLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'addLotModal'
                );

            }
        );


    document
        .getElementById(
            'closeEditLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'editLotModal'
                );

            }
        );


    document
        .getElementById(
            'cancelEditLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'editLotModal'
                );

            }
        );


    document
        .getElementById(
            'closeDeleteLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'deleteLotModal'
                );

            }
        );


    document
        .getElementById(
            'cancelDeleteLotModal'
        )
        .addEventListener(
            'click',
            function () {

                closeModal(
                    'deleteLotModal'
                );

            }
        );


    /* =====================================================
       CLIC A L'EXTERIEUR
    ===================================================== */

    document.addEventListener(
        'click',
        function (event) {

            const modals =
                [
                    'addLotModal',
                    'editLotModal',
                    'deleteLotModal'
                ];


            modals.forEach(
                function (id) {

                    const modal =
                        document.getElementById(
                            id
                        );


                    if (
                        event.target ===
                        modal
                    ) {

                        closeModal(
                            id
                        );

                    }

                }
            );
        }
    );


    /* =====================================================
       ESCAPE
    ===================================================== */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key !== 'Escape'
            ) {
                return;
            }


            closeModal(
                'addLotModal'
            );

            closeModal(
                'editLotModal'
            );

            closeModal(
                'deleteLotModal'
            );
        }
    );


    /* =====================================================
       RECHERCHE
    ===================================================== */

    document
        .getElementById(
            'searchInput'
        )
        .addEventListener(
            'input',
            function () {

                const search =
                    this.value
                        .toLowerCase()
                        .trim();


                const filtered =
                    lots.filter(
                        function (lot) {

                            const productName =
                                String(
                                    lot.produit?.nom ??
                                    ''
                                )
                                    .toLowerCase();


                            const supplierName =
                                String(
                                    lot.fournisseur?.nom ??
                                    ''
                                )
                                    .toLowerCase();


                            const lotNumber =
                                String(
                                    lot.numero_lot ??
                                    ''
                                )
                                    .toLowerCase();


                            return (
                                productName.includes(
                                    search
                                ) ||
                                supplierName.includes(
                                    search
                                ) ||
                                lotNumber.includes(
                                    search
                                )
                            );
                        }
                    );


                renderLots(
                    filtered
                );
            }
        );


    /* =====================================================
       DECONNEXION
    ===================================================== */

    document
        .getElementById(
            'logoutButton'
        )
        .addEventListener(
            'click',
            async function () {

                const button =
                    this;


                button.disabled =
                    true;


                button.innerHTML = `

                    <svg
                        class="logout-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg">

                        <path
                            d="M10 17L15 12L10 7"
                            stroke="#dc2626"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                        </path>

                        <path
                            d="M15 12H3"
                            stroke="#dc2626"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                        </path>

                        <path
                            d="M21 19V5C21 3.89543 20.1046 3 19 3H13"
                            stroke="#dc2626"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                        </path>

                    </svg>

                    <span>
                        Déconnexion...
                    </span>

                `;


                try {

                    const token =
                        getToken();


                    if (token) {

                        await fetch(
                            '/api/auth/logout',
                            {
                                method:
                                    'POST',

                                headers: {

                                    Accept:
                                        'application/json',

                                    Authorization:
                                        `Bearer ${token}`

                                }
                            }
                        );
                    }

                } catch (error) {

                    console.error(
                        'Erreur logout :',
                        error
                    );

                } finally {

                    localStorage.removeItem(
                        'pharma_token'
                    );

                    localStorage.removeItem(
                        'pharma_user'
                    );

                    currentUser = null;

                    window.location.replace(
                        '/login'
                    );
                }
            }
        );


    /* =====================================================
       CHARGEMENT INITIAL
    ===================================================== */

    if (checkAuthentication()) {

        const storedUser =
            localStorage.getItem(
                'pharma_user'
            );


        try {

            currentUser =
                storedUser
                    ? JSON.parse(
                        storedUser
                    )
                    : null;

        } catch (error) {

            console.error(
                'Erreur lecture utilisateur :',
                error
            );

            forceLogout();
        }


        if (currentUser) {

            updateUserInterface();

            loadProducts();

            loadSuppliers();

            loadLots();

        } else {

            forceLogout();

        }
    }

</script>

</body>

</html>
