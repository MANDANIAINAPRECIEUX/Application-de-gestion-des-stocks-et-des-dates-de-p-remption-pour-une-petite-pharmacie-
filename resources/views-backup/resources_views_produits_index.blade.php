<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Produits - Pharma Stock</title>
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
           CACHEES SUR DESKTOP
        ===================================================== */

        .sidebar-icon,
        .sidebar-icon-copy {
            display: none;

            width: 22px;
            height: 22px;

            object-fit: contain;

            flex-shrink: 0;
        }

        .sidebar-link .sidebar-icon,
        .sidebar-link .sidebar-icon-copy {
            display: none;
        }

        .sidebar-link:hover .sidebar-icon,
        .sidebar-link:hover .sidebar-icon-copy,
        .sidebar-link.active .sidebar-icon,
        .sidebar-link.active .sidebar-icon-copy {
            display: none;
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
           IDENTIQUE A FOURNISSEURS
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
           IDENTIQUE A FOURNISSEURS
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

            /* ICONES SIDEBAR VISIBLES UNIQUEMENT EN RESPONSIVE */

            .sidebar-icon {
                display: block;

                width: 22px;
                height: 22px;

                margin: 0 auto;

                object-fit: contain;
            }

            .sidebar-icon-copy {
                display: none;

                width: 22px;
                height: 22px;

                margin: 0 auto;

                object-fit: contain;
            }

            .sidebar-link .sidebar-icon {
                display: block;
            }

            .sidebar-link .sidebar-icon-copy {
                display: none;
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

            /* ACTIONS RESPONSIVE */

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

        /* =====================================================
           TABLE PRODUITS : 9 COLONNES
           Même design que LOTS
        ===================================================== */
        .product-table {
            min-width: 1050px;
        }

        .product-table th:nth-child(1), .product-table td:nth-child(1) { width: 6%; }
        .product-table th:nth-child(2), .product-table td:nth-child(2) { width: 16%; }
        .product-table th:nth-child(3), .product-table td:nth-child(3) { width: 14%; }
        .product-table th:nth-child(4), .product-table td:nth-child(4) { width: 10%; }
        .product-table th:nth-child(5), .product-table td:nth-child(5) { width: 11%; }
        .product-table th:nth-child(6), .product-table td:nth-child(6) { width: 9%; }
        .product-table th:nth-child(7), .product-table td:nth-child(7) { width: 11%; }
        .product-table th:nth-child(8), .product-table td:nth-child(8) { width: 13%; }
        .product-table th:nth-child(9), .product-table td:nth-child(9) { width: 15%; }

        .stock-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .stock-normal {
            background: #dcfce7;
            color: #15803d;
        }

        .stock-faible {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media (max-width: 700px) {
            .product-table {
                min-width: 1050px;
            }
        }
    </style>
</head>
<body>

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
                <a href="/dashboard" class="sidebar-link">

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
                <a href="/produits" class="sidebar-link active">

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
                <a href="/fournisseurs" class="sidebar-link">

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
                <a href="/lots" class="sidebar-link">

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
                <a href="/mouvements-stocks" class="sidebar-link">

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
                <a href="/alertes" class="sidebar-link">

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
                <a href="/rapports" class="sidebar-link">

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
                    class="sidebar-link hidden">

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

            <!-- DECONNEXION IDENTIQUE FOURNISSEURS -->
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

    <main class="main-content">

        <div class="page-header">

            <div>
                <div class="page-title">Gestion des produits</div>
                <div class="page-subtitle">Consultez et gérez les produits de votre pharmacie</div>
            </div>

            <div class="header-user">
                <div id="headerUserAvatar" class="header-user-avatar">U</div>
                <div>
                    <div id="userName" class="header-user-name">Utilisateur</div>
                    <div id="userRole" class="header-user-role">Employé</div>
                </div>
            </div>

        </div>

        <section class="content-card">

            <div class="card-header">

                <div>
                    <strong>Liste des produits</strong>
                </div>

                <div class="flex items-center gap-3">
                    <input type="text" id="searchInput" class="search-box" placeholder="Rechercher par nom ou catégorie...">

                    <button type="button" id="addProductButton" class="btn-green hidden">
                        + Ajouter
                    </button>
                </div>

            </div>

            <div class="table-container">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Unité</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Seuil minimal</th>
                            <th>Statut</th>
                            <th id="actionsHeader" class="hidden">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        <tr>
                            <td colspan="9" class="text-center py-8">Chargement des produits...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </main>


    <!-- =====================================================
         MESSAGE / POPUP
         Même design que la page Lots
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


    <div id="editProductModal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Modifier le produit</div>
                <button type="button" id="closeEditModal" class="modal-close">×</button>
            </div>
            <form id="editProductForm">
                <div class="modal-body">
                    <input type="hidden" id="editProductId">
                    <div class="form-group">
                        <label for="editNom" class="form-label">Nom du produit</label>
                        <input type="text" id="editNom" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="editCategorie" class="form-label">Catégorie</label>
                        <input type="text" id="editCategorie" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="editUnite" class="form-label">Unité</label>
                        <input type="text" id="editUnite" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="editPrix" class="form-label">Prix (Ar)</label>
                        <input type="number" id="editPrix" min="0" step="0.01" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="editSeuilMinimal" class="form-label">Seuil minimal</label>
                        <input type="number" id="editSeuilMinimal" min="0" required class="form-input">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="cancelEditModal" class="btn-cancel">Annuler</button>
                    <button type="submit" class="btn-green">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="addProductModal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Ajouter un produit</div>
                <button type="button" id="closeAddModal" class="modal-close">×</button>
            </div>
            <form id="addProductForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="addNom" class="form-label">Nom du produit</label>
                        <input type="text" id="addNom" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="addCategorie" class="form-label">Catégorie</label>
                        <input type="text" id="addCategorie" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="addUnite" class="form-label">Unité</label>
                        <input type="text" id="addUnite" required placeholder="Ex : boîte, flacon..." class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="addPrix" class="form-label">Prix (Ar)</label>
                        <input type="number" id="addPrix" min="0" step="0.01" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="addSeuilMinimal" class="form-label">Seuil minimal</label>
                        <input type="number" id="addSeuilMinimal" min="0" required class="form-input">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="cancelAddModal" class="btn-cancel">Annuler</button>
                    <button type="submit" class="btn-green">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteProductModal" class="modal hidden">
        <div class="delete-modal-content">
            <div class="modal-header">
                <div class="modal-title">Supprimer le produit</div>
                <button type="button" id="closeDeleteModal" class="modal-close">×</button>
            </div>
            <div class="delete-modal-body">
                <p style="margin:0; color:#444; font-size:14px;">Voulez-vous vraiment supprimer le produit :</p>
                <p id="deleteProductName" style="margin:8px 0 0; color:#222; font-size:17px; font-weight:700;"></p>
                <div class="delete-warning">⚠️ Cette action peut également supprimer les lots associés.</div>
                <div class="modal-footer" style="padding:15px 0 0; border-top:none;">
                    <button type="button" id="cancelDeleteModal" class="btn-cancel">Annuler</button>
                    <button type="button" id="confirmDeleteButton" class="delete-button action-button" style="margin-left:0; padding:10px 15px;">Supprimer</button>
                </div>
            </div>
        </div>
    </div>


<script>

        (function () {
            const currentToken = localStorage.getItem('pharma_token');
            if (!currentToken) {
                window.location.replace('/login');
                return;
            }
            window.addEventListener('pageshow', function (event) {
                if (!localStorage.getItem('pharma_token')) {
                    window.location.replace('/login');
                    return;
                }
                if (event.persisted) window.location.reload();
            });
        })();

        // AUTHENTIFICATION
        const token = localStorage.getItem('pharma_token');
        const savedUser = localStorage.getItem('pharma_user');

        let isAdmin = false;

        if (!token) {
            window.location.href = '/login';
        }

        let currentUser = null;
        let products = [];

        if (savedUser) {

            try {
                currentUser = JSON.parse(savedUser);
            } catch (error) {
                currentUser = null;
            }

            document.getElementById('userName').textContent =
                currentUser.nom ??
                currentUser.name ??
                currentUser.email ??
                'Utilisateur';

            document.getElementById('userRole').textContent =
                currentUser.role === 'ADMIN' ? 'Administrateur' : 'Employé';

            document.getElementById('sidebarUserName').textContent =
                currentUser.nom ?? currentUser.name ?? currentUser.email ?? 'Utilisateur';
            document.getElementById('sidebarUserRole').textContent =
                String(currentUser.role ?? '').toUpperCase() === 'ADMIN' ? 'Administrateur' : 'Employé';

            document.getElementById('headerUserAvatar').textContent =
                String(currentUser.nom ?? currentUser.name ?? currentUser.email ?? 'U').charAt(0).toUpperCase();

            // Affichage des menus réservés à l'administrateur
            if (String(currentUser.role ?? '').toUpperCase() === 'ADMIN') {

                isAdmin = true;

                document.getElementById('usersMenu')
                    .classList.remove('hidden');

                document.getElementById('addProductButton')
                    .classList.remove('hidden');

                document.getElementById('actionsHeader')
                    .classList.remove('hidden');

            }

        }


        // ELEMENTS HTML
        const tableBody =
            document.getElementById('productsTableBody');

        const searchInput =
            document.getElementById('searchInput');

        // AFFICHER UN MESSAGE EN POPUP
        // Même comportement et même design que la page Lots
        let messageTimeout = null;

        function showMessage(message, type = 'success') {

            const messageBox =
                document.getElementById('message');

            const messageIcon =
                document.getElementById('messageIcon');

            const messageText =
                document.getElementById('messageText');

            if (!messageBox || !messageIcon || !messageText) {
                return;
            }

            messageText.textContent = message;

            messageBox.classList.remove(
                'success',
                'error',
                'delete'
            );

            if (type === 'error' || type === 'delete') {

                messageBox.classList.add(type);
                messageIcon.textContent = '✖';

            } else {

                messageBox.classList.add('success');
                messageIcon.textContent = '✔';

            }

            messageBox.classList.add('show');

            if (messageTimeout) {
                clearTimeout(messageTimeout);
            }

            messageTimeout = setTimeout(function () {

                messageBox.classList.remove('show');

            }, 3000);
        }


        // CALCUL DU STOCK
        function calculateStock(product) {

            if (!product.lots || !Array.isArray(product.lots)) {
                return 0;
            }

            return product.lots.reduce((total, lot) => {

                return total + Number(lot.quantite ?? 0);

            }, 0);

        }


        // AFFICHER LES PRODUITS
        function displayProducts(productsToDisplay) {

            const columnCount = isAdmin ? 9 : 8;

            if (productsToDisplay.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="${columnCount}" class="text-center py-8">
                            Aucun produit trouvé.
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = productsToDisplay.map((product, index) => {

                const stock = calculateStock(product);
                const seuilMinimal = Number(product.seuil_minimal ?? 0);
                const stockFaible = stock <= seuilMinimal;

                let actionsColumn = '';

                if (isAdmin) {
                    actionsColumn = `
                        <td>
                            <button type="button"
                                    onclick="editProduct(${Number(product.id)})"
                                    class="action-button edit-button">
                                <span class="action-text">Modifier</span>
                                <img src="/images/actions/modifier.png" alt="Modifier" class="action-icon">
                            </button>
                            <button type="button"
                                    onclick="deleteProduct(${Number(product.id)}, '${String(product.nom ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'")}')"
                                    class="action-button delete-button">
                                <span class="action-text">Supprimer</span>
                                <img src="/images/actions/supprimer.png" alt="Supprimer" class="action-icon">
                            </button>
                        </td>
                    `;
                }

                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td style="font-weight:700; color:#333;">${escapeHtml(product.nom ?? 'N/A')}</td>
                        <td>${escapeHtml(product.categorie ?? 'N/A')}</td>
                        <td>${escapeHtml(product.unite ?? 'N/A')}</td>
                        <td>${Number(product.prix ?? 0).toLocaleString('fr-FR')} Ar</td>
                        <td style="font-weight:700;">${stock}</td>
                        <td>${seuilMinimal}</td>
                        <td>
                            <span class="stock-status ${stockFaible ? 'stock-faible' : 'stock-normal'}">
                                ${stockFaible ? 'Stock faible' : 'Stock normal'}
                            </span>
                        </td>
                        ${actionsColumn}
                    </tr>
                `;
            }).join('');
        }

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        // MODIFIER UN PRODUIT - OUVRIR LA POPUP
        async function editProduct(productId) {

            if (!isAdmin) {
                showMessage('Accès refusé : seuls les administrateurs peuvent modifier un produit.', 'error');
                return;
            }

            try {

                const response = await fetch(`/api/produits/${productId}`, {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }

                });

                if (response.status === 401) {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                    return;

                }

                if (!response.ok) {

                    throw new Error('Impossible de charger le produit');

                }

                const data = await response.json();

                const product = data.data ?? data;

                // Remplir les champs de la popup
                document.getElementById('editProductId').value = product.id;

                document.getElementById('editNom').value =
                    product.nom ?? '';

                document.getElementById('editCategorie').value =
                    product.categorie ?? '';

                document.getElementById('editUnite').value =
                    product.unite ?? '';

                document.getElementById('editPrix').value =
                    product.prix ?? 0;

                document.getElementById('editSeuilMinimal').value =
                    product.seuil_minimal ?? 0;

                // Afficher la popup
                const modal = document.getElementById('editProductModal');

                modal.classList.remove('hidden');
                modal.classList.add('flex');

            } catch (error) {

                console.error('Erreur de chargement du produit :', error);

                showMessage(
                    'Impossible de charger les informations du produit.',
                    'error'
                );

            }

        }


        // FERMER LA POPUP DE MODIFICATION

        function closeEditModal() {

            const modal = document.getElementById('editProductModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

        }

        // Bouton croix
        document.getElementById('closeEditModal')
            .addEventListener('click', closeEditModal);

        // Bouton Annuler
        document.getElementById('cancelEditModal')
            .addEventListener('click', closeEditModal);


        // ENREGISTRER LES MODIFICATIONS DU PRODUIT

        document.getElementById('editProductForm')
            .addEventListener('submit', async function (event) {

                event.preventDefault();

                if (!isAdmin) {
                    showMessage('Accès refusé : seuls les administrateurs peuvent modifier un produit.', 'error');
                    return;
                }

                const productId =
                    document.getElementById('editProductId').value;

                const productData = {

                    nom: document.getElementById('editNom').value.trim(),

                    categorie: document.getElementById('editCategorie').value.trim(),

                    unite: document.getElementById('editUnite').value.trim(),

                    prix: Number(document.getElementById('editPrix').value),

                    seuil_minimal: Number(
                        document.getElementById('editSeuilMinimal').value
                    )

                };

                try {

                    const response = await fetch(`/api/produits/${productId}`, {

                        method: 'PUT',

                        headers: {

                            'Content-Type': 'application/json',

                            'Accept': 'application/json',

                            'Authorization': `Bearer ${token}`

                        },

                        body: JSON.stringify(productData)

                    });

                    if (response.status === 401) {

                        localStorage.removeItem('pharma_token');
                        localStorage.removeItem('pharma_user');

                        window.location.href = '/login';

                        return;

                    }

                    const data = await response.json();

                    if (response.status === 403) {

                        showMessage(
                            'Accès refusé : seuls les administrateurs peuvent modifier un produit.',
                            'error'
                        );

                        return;

                    }

                    if (!response.ok) {

                        showMessage(
                            data.message ?? 'Impossible de modifier le produit.',
                            'error'
                        );

                        return;

                    }

                    // Fermer la popup
                    closeEditModal();

                    // Afficher le message de réussite
                    showMessage(
                        data.message ?? 'Produit modifié avec succès.',
                        'success'
                    );

                    // Actualiser la liste des produits
                    await loadProducts();

                } catch (error) {

                    console.error('Erreur de modification :', error);

                    showMessage(
                        'Impossible de contacter le serveur Laravel.',
                        'error'
                    );

                }

            });


        // ===============================
// SUPPRIMER UN PRODUIT
// OUVRIR LA POPUP DE CONFIRMATION
// ===============================

function deleteProduct(productId, productName) {

    if (!isAdmin) {
        showMessage('Accès refusé : seuls les administrateurs peuvent supprimer un produit.', 'error');
        return;
    }

    const deleteModal =
        document.getElementById('deleteProductModal');

    // Afficher le nom du produit
    document.getElementById('deleteProductName').textContent =
        productName;

    // Stocker l'ID du produit dans la popup
    deleteModal.dataset.productId = productId;

    // Afficher la popup
    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');

}


// ===============================
// FERMER LA POPUP DE SUPPRESSION
// ===============================

// Bouton X
document.getElementById('closeDeleteModal')
    .addEventListener('click', function () {

        const deleteModal =
            document.getElementById('deleteProductModal');

        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');

    });


// Bouton Annuler
document.getElementById('cancelDeleteModal')
    .addEventListener('click', function () {

        const deleteModal =
            document.getElementById('deleteProductModal');

        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');

    });


// ===============================
// CONFIRMER LA SUPPRESSION
// ===============================

document.getElementById('confirmDeleteButton')
    .addEventListener('click', async function () {

        const deleteModal =
            document.getElementById('deleteProductModal');

        const productId =
            deleteModal.dataset.productId;


        // Vérification de sécurité
        if (!productId) {

            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');

            showMessage(
                'Produit introuvable.',
                'error'
            );

            return;
        }


        try {

            const response = await fetch(
                `/api/produits/${productId}`,
                {

                    method: 'DELETE',

                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }

                }
            );


            // ===============================
            // SESSION EXPIRÉE
            // ===============================

            if (response.status === 401) {

                localStorage.removeItem('pharma_token');
                localStorage.removeItem('pharma_user');

                window.location.href = '/login';

                return;
            }


            // Récupérer la réponse du serveur
            const data = await response.json();


            // ===============================
            // ACCÈS REFUSÉ
            // ===============================

            if (response.status === 403) {

                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');

                showMessage(
                    'Accès refusé : seuls les administrateurs peuvent supprimer un produit.',
                    'error'
                );

                return;
            }


            // ===============================
            // AUTRE ERREUR
            // ===============================

            if (!response.ok) {

                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');

                showMessage(
                    data.message ??
                    'Impossible de supprimer le produit.',
                    'error'
                );

                return;
            }


            // ===============================
            // SUPPRESSION RÉUSSIE
            // ===============================

            // Fermer la popup
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');

            // Supprimer l'ancien ID
            deleteModal.dataset.productId = '';


            // Afficher le message
            showMessage(
                data.message ??
                'Produit supprimé avec succès.',
                'delete'
            );


            // Actualiser le tableau
            await loadProducts();


        } catch (error) {

            console.error(
                'Erreur de suppression :',
                error
            );


            // Fermer la popup
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');


            // Afficher l'erreur
            showMessage(
                'Impossible de contacter le serveur Laravel.',
                'error'
            );

        }

    });


        // CHARGER LES PRODUITS DEPUIS L'API
        async function loadProducts() {

            try {

                const response = await fetch('/api/produits', {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }

                });


                if (response.status === 401) {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                    return;
                }


                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des produits');
                }


                const data = await response.json();

                console.log('Produits API :', data);

                products = Array.isArray(data)
                    ? data
                    : (data.data ?? []);

                displayProducts(products);

            } catch (error) {

                console.error('Erreur :', error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="9"
                            class="text-center px-6 py-8 text-red-600">
                            Impossible de charger les produits.
                        </td>
                    </tr>
                `;

            }

        }


        // RECHERCHE
        searchInput.addEventListener('input', function () {

            const searchTerm =
                this.value.toLowerCase().trim();

            const filteredProducts = products.filter(product => {

                const nom =
                    String(product.nom ?? '').toLowerCase();

                const categorie =
                    String(product.categorie ?? '').toLowerCase();

                return nom.includes(searchTerm) ||
                       categorie.includes(searchTerm);

            });

            displayProducts(filteredProducts);

        });


        // ===============================
// POPUP AJOUTER UN PRODUIT
// ===============================

const addProductModal =
    document.getElementById('addProductModal');

const addProductForm =
    document.getElementById('addProductForm');


// OUVRIR LA POPUP
document.getElementById('addProductButton')
    .addEventListener('click', function () {

        // Réinitialiser le formulaire
        addProductForm.reset();

        // Afficher la popup
        addProductModal.classList.remove('hidden');
        addProductModal.classList.add('flex');

    });


// FERMER LA POPUP AVEC LA CROIX
document.getElementById('closeAddModal')
    .addEventListener('click', function () {

        addProductModal.classList.add('hidden');
        addProductModal.classList.remove('flex');

    });


// FERMER AVEC ANNULER
document.getElementById('cancelAddModal')
    .addEventListener('click', function () {

        addProductModal.classList.add('hidden');
        addProductModal.classList.remove('flex');

    });

    // ===============================
// ENREGISTRER UN NOUVEAU PRODUIT
// ===============================

addProductForm.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (!isAdmin) {
        showMessage('Accès refusé : seuls les administrateurs peuvent ajouter un produit.', 'error');
        return;
    }


    const productData = {

        nom: document.getElementById('addNom').value.trim(),

        categorie: document.getElementById('addCategorie').value.trim(),

        unite: document.getElementById('addUnite').value.trim(),

        prix: Number(
            document.getElementById('addPrix').value
        ),

        seuil_minimal: Number(
            document.getElementById('addSeuilMinimal').value
        )

    };


    try {

        const response = await fetch('/api/produits', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'Accept': 'application/json',

                'Authorization': `Bearer ${token}`

            },

            body: JSON.stringify(productData)

        });


        // SESSION EXPIRÉE
        if (response.status === 401) {

            localStorage.removeItem('pharma_token');
            localStorage.removeItem('pharma_user');

            window.location.href = '/login';

            return;

        }


        const data = await response.json();


        // ACCÈS REFUSÉ
        if (response.status === 403) {

            showMessage(
                'Accès refusé : seuls les administrateurs peuvent ajouter un produit.',
                'error'
            );

            return;

        }


        // ERREUR
        if (!response.ok) {

            showMessage(
                data.message ?? 'Impossible d’ajouter le produit.',
                'error'
            );

            return;

        }


        // FERMER LA POPUP
        addProductModal.classList.add('hidden');
        addProductModal.classList.remove('flex');


        // VIDER LE FORMULAIRE
        addProductForm.reset();


        // MESSAGE DE SUCCÈS
        showMessage(
            data.message ?? 'Produit ajouté avec succès.',
            'success'
        );


        // ACTUALISER LE TABLEAU
        await loadProducts();


    } catch (error) {

        console.error(
            'Erreur lors de l’ajout du produit :',
            error
        );

        showMessage(
            'Impossible de contacter le serveur Laravel.',
            'error'
        );

    }

});

        // DECONNEXION
        document.getElementById('logoutButton')
            .addEventListener('click', async function () {

                try {

                    await fetch('/api/auth/logout', {

                        method: 'POST',

                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }

                    });

                } catch (error) {

                    console.error('Erreur déconnexion :', error);

                } finally {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                }

            });


        // CHARGEMENT INITIAL
        loadProducts();

    </script>

</body>
</html>
