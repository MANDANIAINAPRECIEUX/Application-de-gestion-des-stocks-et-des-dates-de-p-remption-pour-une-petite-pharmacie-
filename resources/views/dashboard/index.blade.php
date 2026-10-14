<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        http-equiv="Cache-Control"
        content="no-store, no-cache, must-revalidate, max-age=0"
    >

    <meta
        http-equiv="Pragma"
        content="no-cache"
    >

    <meta
        http-equiv="Expires"
        content="0"
    >

    <title>
        Dashboard - Pharma Stock
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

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

            font-family:
                Arial,
                Helvetica,
                sans-serif;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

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

            padding:
                14px 10px 13px;

            background: white;

            border-radius: 13px;

            text-align: center;

            flex-shrink: 0;

            box-shadow:
                0 4px 12px rgba(0,0,0,0.15);
        }

        .sidebar-brand-logo {

            display: block;

            width: 78px;
            height: 78px;

            object-fit: contain;

            margin:
                0 auto 7px auto;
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

            background:
                rgba(255,255,255,0.35);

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

            transform:
                translateX(3px);

            box-shadow:
                0 4px 12px rgba(0,0,0,0.18);
        }

        .sidebar-link.active {

            background: white;

            border: 1px solid white;

            color: #237b08;

            font-weight: 700;

            box-shadow:
                0 5px 14px rgba(0,0,0,0.25);
        }

        .sidebar-link.active::before {

            content: "";

            position: absolute;

            left: 5px;

            top: 50%;

            transform:
                translateY(-50%);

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

            margin:
                8px 14px 10px;

            padding: 12px;

            background:
                rgba(255,255,255,0.12);

            border:
                1px solid rgba(255,255,255,0.2);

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

            width:
                calc(100% - 28px);

            margin:
                0 14px 18px;

            padding: 11px 14px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            color: #dc2626;

            background: white;

            border:
                1px solid #dc2626;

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

            transform:
                translateY(-2px);

            box-shadow:
                0 4px 10px
                rgba(220,38,38,0.20);
        }


        /* =========================================================
           CONTENU
        ========================================================= */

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

            box-shadow:
                0 2px 10px rgba(0,0,0,0.12);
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


        /* =========================================================
           HEADER UTILISATEUR + BOUTON IA
        ========================================================= */

        .header-actions {

            display: flex;

            align-items: center;

            gap: 12px;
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


        /* =========================================================
           BOUTON IA
        ========================================================= */

        .ai-header-button {

            display: flex;

            align-items: center;

            gap: 7px;

            padding: 8px 13px;

            border: 1px solid
                rgba(255,255,255,0.45);

            border-radius: 11px;

            background:
                rgba(255,255,255,0.15);

            color: white;

            cursor: pointer;

            font-size: 13px;

            font-weight: 700;

            transition: all .25s ease;

            box-shadow:
                0 2px 8px rgba(0,0,0,0.10);
        }

        .ai-header-button:hover {

            background: white;

            color: #237b08;

            transform:
                translateY(-2px);

            box-shadow:
                0 5px 12px rgba(0,0,0,0.18);
        }

        .ai-header-icon {

            width: 27px;
            height: 27px;

            border-radius: 8px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: white;

            color: #237b08;

            font-size: 16px;
        }

        .ai-header-button:hover .ai-header-icon {

            background: #237b08;

            color: white;
        }


        /* =========================================================
           BOUTON VERT
        ========================================================= */

        .btn-green {

            background: #237b08;

            color: white;

            border: none;

            border-radius: 10px;

            padding:
                10px 16px;

            cursor: pointer;

            font-size: 14px;

            font-weight: 600;

            transition: all .2s ease;

            white-space: nowrap;
        }

        .btn-green:hover {

            background: #1c6507;

            transform:
                translateY(-1px);

            box-shadow:
                0 4px 10px
                rgba(35,123,8,0.25);
        }


        /* =========================================================
           STATISTIQUES
        ========================================================= */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 20px;
        }

        .stat-card {

            background: white;

            border-radius: 14px;

            padding:
                18px 20px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,0.06);

            border-left-width: 4px;

            border-left-style: solid;

            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }

        .stat-card:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 6px 16px
                rgba(0,0,0,0.10);
        }


        /* =========================================================
           CARTES
        ========================================================= */

        .content-card {

            width: 100%;

            background: white;

            border-radius: 14px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,0.06);

            overflow: hidden;

            margin-bottom: 20px;
        }

        .card-header {

            padding:
                18px 20px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            border-bottom:
                1px solid #eeeeee;
        }

        .card-body {

            padding: 20px;
        }


        /* =========================================================
           TABLE
        ========================================================= */

        .table-container {

            width: 100%;

            overflow-x: auto;
        }

        #movementsContainer table {

            width: 100%;

            min-width: 700px;

            border-collapse: collapse;
        }

        #movementsContainer thead {

            background: #237b08;

            color: white;
        }

        #movementsContainer th {

            padding:
                13px 15px;

            text-align: left;

            font-size: 13px;

            font-weight: 700;

            white-space: nowrap;
        }

        #movementsContainer td {

            padding:
                13px 15px;

            border-bottom:
                1px solid #eeeeee;

            font-size: 13px;

            color: #444;
        }

        #movementsContainer td:first-child {

            font-weight: 700;
        }

        #movementsContainer tbody tr {

            transition:
                background-color .2s ease;
        }

        #movementsContainer tbody tr:hover {

            background: #f7faf6;
        }


        /* =========================================================
           MODALS
        ========================================================= */

        .modal {

            position: fixed;

            inset: 0;

            display: none;

            align-items: center;

            justify-content: center;

            padding: 16px;

            background:
                rgba(0,0,0,0.55);

            z-index: 3000;
        }

        .modal.flex {
            display: flex;
        }

        .modal-content {

            width: 100%;

            max-width: 760px;

            max-height: 88vh;

            overflow-y: auto;

            overflow-x: hidden;

            background: white;

            border-radius: 14px;

            box-shadow:
                0 20px 50px
                rgba(0,0,0,0.25);

            animation:
                modalAppear .2s ease;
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

            padding:
                16px 20px;

            background: #237b08;

            color: white;

            display: flex;

            align-items: center;

            justify-content: space-between;

            position: sticky;

            top: 0;

            z-index: 2;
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

            transition:
                background .2s ease;
        }

        .modal-close:hover {

            background:
                rgba(255,255,255,0.18);
        }

        .modal-body {

            padding: 20px;
        }


        /* =========================================================
           POPUP IA
        ========================================================= */

        .ai-modal-content {

            width: 100%;

            max-width: 900px;

            height: 700px;

            max-height: calc(100vh - 32px);

            display: flex;

            flex-direction: column;

            overflow: hidden;
        }

        .ai-modal-content .modal-header {

            flex-shrink: 0;
        }

        .ai-modal-content .modal-body {

            flex: 1;

            min-height: 0;

            overflow-y: auto;

            overflow-x: hidden;
        }

        .ai-modal-content .modal-body::-webkit-scrollbar {

            width: 7px;
        }

        .ai-modal-content .modal-body::-webkit-scrollbar-track {

            background: #f3f4f6;

            border-radius: 10px;
        }

        .ai-modal-content .modal-body::-webkit-scrollbar-thumb {

            background: #b7d4af;

            border-radius: 10px;
        }

        .ai-modal-content .modal-body::-webkit-scrollbar-thumb:hover {

            background: #237b08;
        }

        .ai-modal-header {

            background:
                linear-gradient(
                    135deg,
                    #237b08,
                    #2f940f
                );
        }

        .ai-title-wrapper {

            display: flex;

            align-items: center;

            gap: 10px;
        }

        .ai-title-icon {

            width: 38px;
            height: 38px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: white;

            border-radius: 10px;

            font-size: 21px;
        }

        .ai-subtitle {

            font-size: 11px;

            font-weight: 400;

            opacity: 0.9;

            margin-top: 2px;
        }

        .ai-summary-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 12px;

            margin-bottom: 20px;
        }

        .ai-summary-card {

            border-radius: 12px;

            padding: 14px;

            border: 1px solid #e5e7eb;

            background: #f9fafb;
        }

        .ai-summary-number {

            font-size: 24px;

            font-weight: 800;

            margin-top: 4px;
        }

        .ai-summary-label {

            font-size: 12px;

            color: #6b7280;
        }

        .ai-question-box {

            margin-top: 22px;

            padding: 18px;

            background: #f8faf8;

            border: 1px solid #dce8d9;

            border-radius: 14px;
        }

        .ai-question-title {

            font-weight: 700;

            color: #237b08;

            margin-bottom: 5px;
        }

        .ai-question-help {

            font-size: 12px;

            color: #6b7280;

            margin-bottom: 12px;
        }

        .ai-question-row {

            display: flex;

            gap: 10px;
        }

        .ai-quick-questions {

            display: flex;

            flex-wrap: wrap;

            gap: 8px;

            margin-top: 12px;
        }

        .ai-quick-button {

            border: 1px solid #dce8d9;

            background: white;

            color: #237b08;

            border-radius: 999px;

            padding: 7px 11px;

            font-size: 12px;

            font-weight: 600;

            cursor: pointer;

            transition: all .2s ease;
        }

        .ai-quick-button:hover {

            background: #237b08;

            color: white;

            border-color: #237b08;

            transform: translateY(-1px);
        }

        .ai-loading {

            color: #6b7280;

            font-size: 13px;

            margin-top: 10px;
        }

        .ai-question-input {

            flex: 1;

            width: 100%;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            padding: 12px 14px;

            outline: none;

            font-size: 14px;

            background: white;

            transition:
                border-color .2s ease,
                box-shadow .2s ease;
        }

        .ai-question-input:focus {

            border-color: #237b08;

            box-shadow:
                0 0 0 3px
                rgba(35,123,8,0.10);
        }

        .ai-send-button {

            border: none;

            border-radius: 10px;

            background: #237b08;

            color: white;

            padding: 0 18px;

            cursor: pointer;

            font-weight: 700;

            transition: all .2s ease;
        }

        .ai-send-button:hover {

            background: #1c6507;

            transform:
                translateY(-1px);
        }

        .ai-answer {

            margin-top: 14px;

            display: none;

            padding: 15px;

            border-radius: 10px;

            background: white;

            border: 1px solid #dce8d9;

            line-height: 1.6;

            font-size: 14px;

            color: #374151;
        }

        .ai-answer.visible {
            display: block;
        }

        .ai-answer-title {

            color: #237b08;

            font-weight: 700;

            margin-bottom: 5px;
        }

        .ai-empty {

            background: #f0fdf4;

            border: 1px solid #bbf7d0;

            border-radius: 12px;

            padding: 18px;
        }

        .ai-prediction {

            border-radius: 12px;

            padding: 16px;

            margin-bottom: 12px;
        }

        .ai-prediction:last-child {
            margin-bottom: 0;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 700px) {

            .ai-modal-content {

                height: 700px;

                max-height: calc(100vh - 20px);

                border-radius: 12px;
            }
        }


        @media (max-width: 1100px) {

            .stats-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {

            .sidebar {

                width: 220px;
            }

            .main-content {

                margin-left: 220px;
            }
        }

        @media (max-width: 700px) {

            .sidebar {

                width: 75px;
            }

            .sidebar-brand {

                margin-left: 3px;

                margin-right: 3px;

                padding:
                    10px 4px;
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

            .sidebar-nav {

                padding: 8px;
            }

            .sidebar-link {

                justify-content: center;

                padding:
                    13px 8px;

                gap: 0;
            }

            .main-content {

                margin-left: 75px;

                padding: 15px;
            }

            .page-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;
            }

            .header-actions {

                width: 100%;

                justify-content: flex-end;
            }

            .stats-grid {

                grid-template-columns: 1fr;
            }

            .card-header {

                flex-wrap: wrap;
            }

            .ai-summary-grid {

                grid-template-columns: 1fr;
            }

            .ai-question-row {

                flex-direction: column;
            }

            .ai-quick-questions {

                gap: 6px;
            }

            .ai-quick-button {

                font-size: 11px;

                padding: 6px 9px;
            }

            .ai-send-button {

                padding: 12px;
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

            .ai-header-button span.ai-button-text {

                display: none;
            }

            .ai-header-button {

                padding: 8px;
            }
        }

    </style>

</head>


<body>


    <!-- =========================================================
         SIDEBAR
    ========================================================= -->

    <aside class="sidebar">

        <div class="sidebar-content">

            <div class="sidebar-brand">

                <img
                    src="/images/pharma-logo.png"
                    alt="Pharma Stock"
                    class="sidebar-brand-logo"
                >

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
                    class="sidebar-link active"
                >

                    <img
                        src="/images/sidebar/dashboard.png"
                        alt="Dashboard"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/dashboard - Copy.png"
                        alt="Dashboard"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Dashboard
                    </span>

                </a>


                <a
                    href="/produits"
                    id="productsMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/produits.png"
                        alt="Produits"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/produits - Copy.png"
                        alt="Produits"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Produits
                    </span>

                </a>


                <a
                    href="/fournisseurs"
                    id="suppliersMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/fournisseurs.png"
                        alt="Fournisseurs"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/fournisseurs - Copy.png"
                        alt="Fournisseurs"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Fournisseurs
                    </span>

                </a>


                <a
                    href="/lots"
                    id="lotsMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/lots.png"
                        alt="Lots"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/lots - Copy.png"
                        alt="Lots"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Lots
                    </span>

                </a>


                <a
                    href="/mouvements-stocks"
                    id="movementsMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/mouvements.png"
                        alt="Mouvements"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/mouvements - Copy.png"
                        alt="Mouvements"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Mouvements
                    </span>

                </a>


                <a
                    href="/alertes"
                    id="alertsMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/alertes.png"
                        alt="Alertes"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/alertes - Copy.png"
                        alt="Alertes"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Alertes
                    </span>

                </a>


                <a
                    href="/rapports"
                    id="reportsMenu"
                    class="sidebar-link"
                >

                    <img
                        src="/images/sidebar/rapports.png"
                        alt="Rapports"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/rapports - Copy.png"
                        alt="Rapports"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Rapports
                    </span>

                </a>


                <a
                    href="/utilisateurs"
                    id="usersMenu"
                    class="sidebar-link hidden"
                >

                    <img
                        src="/images/sidebar/utilisateurs.png"
                        alt="Utilisateurs"
                        class="sidebar-icon"
                    >

                    <img
                        src="/images/sidebar/utilisateurs - Copy.png"
                        alt="Utilisateurs"
                        class="sidebar-icon-copy"
                    >

                    <span>
                        Utilisateurs
                    </span>

                </a>

            </nav>


            <div class="sidebar-user">

                <div
                    id="sidebarUserName"
                    class="sidebar-user-name"
                >
                    Utilisateur
                </div>

                <div
                    id="sidebarUserRole"
                    class="sidebar-user-role"
                >
                    Employé
                </div>

            </div>


            <button
                id="logoutButton"
                type="button"
                class="logout-button"
            >

                <svg
                    class="logout-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M10 17L15 12L10 7"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    ></path>

                    <path
                        d="M15 12H3"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    ></path>

                    <path
                        d="M21 19V5C21 3.89543 20.1046 3 19 3H13"
                        stroke="#dc2626"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    ></path>

                </svg>

                <span>
                    Déconnexion
                </span>

            </button>

        </div>

    </aside>


    <!-- =========================================================
         CONTENU PRINCIPAL
    ========================================================= -->

    <main class="main-content">


        <!-- =====================================================
             HEADER
        ===================================================== -->

        <div class="page-header">

            <div>

                <div class="page-title">
                    Tableau de bord
                </div>

                <div class="page-subtitle">
                    Vue générale de votre pharmacie
                </div>

            </div>


            <!-- ACTIONS HEADER -->

            <div class="header-actions">


                <!-- =================================================
                     BOUTON IA
                ================================================= -->

                <button
                    id="openAiButton"
                    type="button"
                    class="ai-header-button"
                    title="Ouvrir l'assistant IA"
                >

                    <div class="ai-header-icon">
                        🤖
                    </div>

                    <span class="ai-button-text">
                        IA
                    </span>

                </button>


                <!-- =================================================
                     PROFIL
                ================================================= -->

                <div class="header-user">

                    <div
                        id="headerUserAvatar"
                        class="header-user-avatar"
                    >
                        U
                    </div>

                    <div>

                        <div
                            id="userName"
                            class="header-user-name"
                        >
                            Utilisateur
                        </div>

                        <div
                            id="userRole"
                            class="header-user-role"
                        >
                            Rôle
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =========================================================
             CARTES STATISTIQUES
        ========================================================= -->

        <div class="stats-grid">


            <div class="stat-card border-green-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total produits
                        </p>

                        <h3
                            id="totalProducts"
                            class="text-3xl font-bold text-gray-800 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-green-100 p-4 rounded-full text-2xl"
                    >
                        💊
                    </div>

                </div>

            </div>


            <div class="stat-card border-blue-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Stock total
                        </p>

                        <h3
                            id="totalStock"
                            class="text-3xl font-bold text-gray-800 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-blue-100 p-4 rounded-full text-2xl"
                    >
                        📦
                    </div>

                </div>

            </div>


            <div class="stat-card border-purple-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Fournisseurs
                        </p>

                        <h3
                            id="totalSuppliers"
                            class="text-3xl font-bold text-gray-800 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-purple-100 p-4 rounded-full text-2xl"
                    >
                        🚚
                    </div>

                </div>

            </div>


            <div class="stat-card border-indigo-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total lots
                        </p>

                        <h3
                            id="totalLots"
                            class="text-3xl font-bold text-gray-800 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-indigo-100 p-4 rounded-full text-2xl"
                    >
                        🧾
                    </div>

                </div>

            </div>


            <div class="stat-card border-red-600">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Stock faible
                        </p>

                        <h3
                            id="lowStock"
                            class="text-3xl font-bold text-red-600 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-red-100 p-4 rounded-full text-2xl"
                    >
                        ⚠️
                    </div>

                </div>

            </div>


            <div class="stat-card border-yellow-500">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Péremption proche
                        </p>

                        <h3
                            id="nearExpiry"
                            class="text-3xl font-bold text-yellow-600 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-yellow-100 p-4 rounded-full text-2xl"
                    >
                        ⏳
                    </div>

                </div>

            </div>


            <div class="stat-card border-red-700">

                <div class="flex justify-between items-center">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Produits périmés
                        </p>

                        <h3
                            id="expiredProducts"
                            class="text-3xl font-bold text-red-700 mt-2"
                        >
                            0
                        </h3>

                    </div>

                    <div
                        class="bg-red-100 p-4 rounded-full text-2xl"
                    >
                        ❌
                    </div>

                </div>

            </div>

        </div>


        <!-- =========================================================
             ALERTES
        ========================================================= -->

        <section class="content-card">

            <div class="card-header">

                <div>

                    <strong>
                        ⚠️ Alertes importantes
                    </strong>

                </div>

                <button
                    id="viewAlertsButton"
                    type="button"
                    class="btn-green"
                >
                    Voir les alertes
                </button>

            </div>

            <div class="card-body">

                <div id="alertsContainer">

                    <p class="text-gray-500">
                        Chargement des alertes...
                    </p>

                </div>

            </div>

        </section>


        <!-- =========================================================
             DERNIERS MOUVEMENTS
        ========================================================= -->

        <section class="content-card">

            <div class="card-header">

                <div>

                    <strong>
                        🔄 Derniers mouvements de stock
                    </strong>

                </div>

            </div>

            <div class="table-container">

                <div
                    id="movementsContainer"
                    class="card-body"
                    style="padding: 0;"
                >

                    <p
                        class="text-gray-500"
                        style="padding: 20px;"
                    >
                        Chargement des mouvements...
                    </p>

                </div>

            </div>

        </section>

    </main>


    <!-- =========================================================
         MODAL ALERTES
    ========================================================= -->

    <div
        id="alertsModal"
        class="modal hidden"
    >

        <div class="modal-content">

            <div class="modal-header">

                <div class="modal-title">
                    ⚠️ Liste des alertes
                </div>

                <button
                    id="closeAlertsButton"
                    type="button"
                    class="modal-close"
                >
                    ×
                </button>

            </div>

            <div
                id="alertsModalContent"
                class="modal-body"
            >

                <p class="text-gray-500">
                    Chargement...
                </p>

            </div>

        </div>

    </div>


    <!-- =========================================================
         MODAL IA
    ========================================================= -->

    <div
        id="aiModal"
        class="modal hidden"
    >

        <div class="modal-content ai-modal-content">


            <!-- HEADER IA -->

            <div class="modal-header ai-modal-header">

                <div class="ai-title-wrapper">

                    <div class="ai-title-icon">
                        🤖
                    </div>

                    <div>

                        <div class="modal-title">
                            Assistant IA Pharma Stock
                        </div>

                        <div class="ai-subtitle">
                            Analyse intelligente de votre stock
                        </div>

                    </div>

                </div>


                <button
                    id="closeAiButton"
                    type="button"
                    class="modal-close"
                >
                    ×
                </button>

            </div>


            <!-- CORPS IA -->

            <div class="modal-body">


                <!-- RESUME -->

                <div class="ai-summary-grid">


                    <div class="ai-summary-card">

                        <div class="ai-summary-label">
                            🚨 Risques critiques
                        </div>

                        <div
                            id="aiCriticalCount"
                            class="ai-summary-number text-red-600"
                        >
                            0
                        </div>

                    </div>


                    <div class="ai-summary-card">

                        <div class="ai-summary-label">
                            ⚠️ Risques élevés
                        </div>

                        <div
                            id="aiHighCount"
                            class="ai-summary-number text-orange-600"
                        >
                            0
                        </div>

                    </div>


                    <div class="ai-summary-card">

                        <div class="ai-summary-label">
                            🟡 Risques moyens
                        </div>

                        <div
                            id="aiMediumCount"
                            class="ai-summary-number text-yellow-600"
                        >
                            0
                        </div>

                    </div>

                </div>


                <!-- ANALYSE -->

                <div>

                    <div class="flex items-center justify-between mb-3">

                        <div>

                            <h3 class="font-bold text-gray-800">
                                📊 Analyse du stock
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                Prévision basée sur les sorties des
                                30 derniers jours.
                            </p>

                        </div>

                        <span
                            class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-xs font-semibold"
                        >
                            IA Stock
                        </span>

                    </div>


                    <div id="aiStockContainer">

                        <p class="text-gray-500">
                            🤖 Analyse du stock en cours...
                        </p>

                    </div>

                </div>


                <!-- QUESTION -->

                <div class="ai-question-box">

                    <div class="ai-question-title">
                        💬 Posez votre question à l'IA
                    </div>

                    <div class="ai-question-help">
                        Vous pouvez demander des informations sur
                        les stocks, les ruptures, les produits ou
                        les mouvements.
                    </div>


                    <div class="ai-question-row">

                        <input
                            type="text"
                            id="aiQuestionInput"
                            class="ai-question-input"
                            placeholder="Ex : Quels produits vont bientôt être en rupture ?"
                            autocomplete="off"
                        >


                        <button
                            type="button"
                            id="aiSendButton"
                            class="ai-send-button"
                        >
                            Envoyer
                        </button>

                    </div>


                    <div class="ai-quick-questions">

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Quels produits vont bientôt être en rupture ?"
                        >
                            🚨 Ruptures
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Pourquoi le Paracétamol est-il critique ?"
                        >
                            🔎 Pourquoi critique ?
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Quel produit dois-je commander en priorité ?"
                        >
                            📦 Commande prioritaire
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Quels produits sont bientôt périmés ?"
                        >
                            ⏳ Péremptions
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Donne-moi un résumé de l'état du stock."
                        >
                            📊 Résumé du stock
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Combien de jours de stock reste-t-il ?"
                        >
                            ⏳ Jours de stock
                        </button>

                        <button
                            type="button"
                            class="ai-quick-button"
                            data-ai-question="Quels produits ont le plus de sorties ?"
                        >
                            📈 Plus de sorties
                        </button>

                    </div>


                    <div
                        id="aiAnswer"
                        class="ai-answer"
                    >

                        <div class="ai-answer-title">
                            🤖 Réponse
                        </div>

                        <div id="aiAnswerText"></div>

                    </div>

                </div>


                <!-- INFORMATION -->

                <div
                    class="mt-4 text-xs text-gray-400"
                >
                    💡 L'analyse affichée utilise actuellement
                    les données disponibles dans votre système
                    Pharma Stock.
                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         JAVASCRIPT
    ========================================================= -->

    <script>


        /* =========================================================
           PROTECTION CONNEXION
        ========================================================= */

        (function () {

            const currentToken =
                localStorage.getItem('pharma_token');


            if (!currentToken) {

                window.location.replace('/login');

                return;
            }


            window.addEventListener(
                'pageshow',
                function () {

                    const tokenAfterNavigation =
                        localStorage.getItem('pharma_token');


                    if (!tokenAfterNavigation) {

                        window.location.replace('/login');

                    }

                }
            );


            document.addEventListener(
                'visibilitychange',
                function () {

                    if (
                        document.visibilityState ===
                        'visible'
                    ) {

                        const tokenAfterVisibility =
                            localStorage.getItem('pharma_token');


                        if (!tokenAfterVisibility) {

                            window.location.replace('/login');

                        }

                    }

                }
            );

        })();


        /* =========================================================
           AUTHENTIFICATION
        ========================================================= */

        const token =
            localStorage.getItem('pharma_token');


        const savedUser =
            localStorage.getItem('pharma_user');


        /* =========================================================
           VARIABLES IA
        ========================================================= */

        let currentPredictions = [];

        let currentDashboardData = null;

        let currentAlerts = [];


        /* =========================================================
           UTILISATEUR
        ========================================================= */

        if (savedUser) {

            try {

                const user =
                    JSON.parse(savedUser);


                document.getElementById(
                    'userName'
                ).textContent =

                    user.nom ??
                    user.name ??
                    user.email ??
                    'Utilisateur';


                if (user.role === 'ADMIN') {

                    document.getElementById(
                        'userRole'
                    ).textContent =
                        'Administrateur';


                    document
                        .getElementById('usersMenu')
                        .classList
                        .remove('hidden');

                } else {

                    document.getElementById(
                        'userRole'
                    ).textContent =
                        'Employé';

                }


                const shownName =
                    document.getElementById(
                        'userName'
                    ).textContent;


                document.getElementById(
                    'sidebarUserName'
                ).textContent =
                    shownName;


                document.getElementById(
                    'sidebarUserRole'
                ).textContent =

                    document.getElementById(
                        'userRole'
                    ).textContent;


                document.getElementById(
                    'headerUserAvatar'
                ).textContent =

                    String(shownName)
                        .trim()
                        .charAt(0)
                        .toUpperCase() || 'U';


            } catch (error) {

                console.error(
                    'Erreur lors de la lecture de pharma_user :',
                    error
                );


                localStorage.removeItem(
                    'pharma_user'
                );

            }

        }


        /* =========================================================
           REDIRECTION LOGIN
        ========================================================= */

        function redirectToLogin() {

            localStorage.removeItem(
                'pharma_token'
            );


            localStorage.removeItem(
                'pharma_user'
            );


            window.location.replace(
                '/login'
            );

        }


        /* =========================================================
           PROTECTION HTML
        ========================================================= */

        function escapeHtml(value) {

            const div =
                document.createElement('div');


            div.textContent =
                value ?? '';


            return div.innerHTML;

        }


        /* =========================================================
           RENDRE L'ANALYSE IA
        ========================================================= */

        function renderAiAnalysis(predictions) {

            currentPredictions =
                predictions ?? [];


            const aiStockContainer =
                document.getElementById(
                    'aiStockContainer'
                );


            let critical = 0;
            let high = 0;
            let medium = 0;


            currentPredictions.forEach(
                function (prediction) {

                    if (
                        prediction.niveau_risque ===
                        'CRITIQUE'
                    ) {

                        critical++;

                    } else if (
                        prediction.niveau_risque ===
                        'ELEVE'
                    ) {

                        high++;

                    } else if (
                        prediction.niveau_risque ===
                        'MOYEN'
                    ) {

                        medium++;

                    }

                }
            );


            document.getElementById(
                'aiCriticalCount'
            ).textContent = critical;


            document.getElementById(
                'aiHighCount'
            ).textContent = high;


            document.getElementById(
                'aiMediumCount'
            ).textContent = medium;


            if (
                currentPredictions.length === 0
            ) {

                aiStockContainer.innerHTML = `

                    <div class="ai-empty">

                        <div class="flex items-start gap-3">

                            <div class="text-2xl">
                                🤖
                            </div>

                            <div>

                                <p class="text-green-700 font-semibold">
                                    Aucune prévision de rupture détectée.
                                </p>

                                <p class="text-green-600 text-sm mt-1">
                                    Aucun produit ne présente actuellement
                                    un risque de rupture selon les données
                                    disponibles.
                                </p>

                            </div>

                        </div>

                    </div>

                `;

                return;
            }


            aiStockContainer.innerHTML =

                currentPredictions
                    .map(
                        function (prediction) {

                            let background =
                                'bg-green-50';

                            let border =
                                'border-green-200';

                            let titleColor =
                                'text-green-700';

                            let badge =
                                'bg-green-100 text-green-700';

                            let icon =
                                '✅';


                            if (
                                prediction.niveau_risque ===
                                'CRITIQUE'
                            ) {

                                background =
                                    'bg-red-50';

                                border =
                                    'border-red-300';

                                titleColor =
                                    'text-red-800';

                                badge =
                                    'bg-red-100 text-red-700';

                                icon =
                                    '🚨';

                            } else if (
                                prediction.niveau_risque ===
                                'ELEVE'
                            ) {

                                background =
                                    'bg-orange-50';

                                border =
                                    'border-orange-200';

                                titleColor =
                                    'text-orange-700';

                                badge =
                                    'bg-orange-100 text-orange-700';

                                icon =
                                    '⚠️';

                            } else if (
                                prediction.niveau_risque ===
                                'MOYEN'
                            ) {

                                background =
                                    'bg-yellow-50';

                                border =
                                    'border-yellow-200';

                                titleColor =
                                    'text-yellow-700';

                                badge =
                                    'bg-yellow-100 text-yellow-700';

                                icon =
                                    '🟡';

                            }


                            let joursTexte =
                                'Données insuffisantes';


                            if (
                                prediction.jours_restants !== null &&
                                prediction.jours_restants !== undefined
                            ) {

                                joursTexte =
                                    `${prediction.jours_restants} jour(s)`;

                            }


                            let recommandation = '';


                            if (
                                Number(
                                    prediction.quantite_commande
                                ) > 0
                            ) {

                                recommandation = `

                                    <div
                                        class="mt-4 bg-white border border-gray-200 rounded-lg p-3"
                                    >

                                        <p class="text-sm text-gray-700">

                                            🤖

                                            <strong>
                                                Recommandation :
                                            </strong>

                                            prévoir une commande
                                            d'environ

                                            <strong>
                                                ${escapeHtml(
                                                    prediction.quantite_commande
                                                )}
                                            </strong>

                                            unité(s) pour maintenir
                                            environ 30 jours de stock.

                                        </p>

                                    </div>

                                `;

                            }


                            return `

                                <div
                                    class="${background} border ${border} ai-prediction"
                                >

                                    <div
                                        class="flex items-start gap-4"
                                    >

                                        <div class="text-2xl">
                                            ${icon}
                                        </div>


                                        <div class="flex-1">

                                            <div
                                                class="flex flex-wrap items-center justify-between gap-2"
                                            >

                                                <h4
                                                    class="font-bold ${titleColor}"
                                                >
                                                    ${escapeHtml(
                                                        prediction.produit
                                                    )}
                                                </h4>


                                                <span
                                                    class="${badge} px-3 py-1 rounded-full text-xs font-bold"
                                                >
                                                    ${escapeHtml(
                                                        prediction.niveau_risque
                                                    )}
                                                </span>

                                            </div>


                                            <div
                                                class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-4"
                                            >

                                                <div
                                                    class="bg-white rounded-lg p-3 border border-gray-100"
                                                >

                                                    <p
                                                        class="text-gray-500 text-xs"
                                                    >
                                                        Stock actuel
                                                    </p>

                                                    <p
                                                        class="font-bold text-gray-800 mt-1"
                                                    >
                                                        ${escapeHtml(
                                                            prediction.stock_actuel
                                                        )}
                                                    </p>

                                                </div>


                                                <div
                                                    class="bg-white rounded-lg p-3 border border-gray-100"
                                                >

                                                    <p
                                                        class="text-gray-500 text-xs"
                                                    >
                                                        Sorties / 30 jours
                                                    </p>

                                                    <p
                                                        class="font-bold text-gray-800 mt-1"
                                                    >
                                                        ${escapeHtml(
                                                            prediction.sorties_30_jours
                                                        )}
                                                    </p>

                                                </div>


                                                <div
                                                    class="bg-white rounded-lg p-3 border border-gray-100"
                                                >

                                                    <p
                                                        class="text-gray-500 text-xs"
                                                    >
                                                        Consommation / jour
                                                    </p>

                                                    <p
                                                        class="font-bold text-gray-800 mt-1"
                                                    >
                                                        ${escapeHtml(
                                                            prediction.consommation_moyenne
                                                        )}
                                                    </p>

                                                </div>


                                                <div
                                                    class="bg-white rounded-lg p-3 border border-gray-100"
                                                >

                                                    <p
                                                        class="text-gray-500 text-xs"
                                                    >
                                                        Stock estimé
                                                    </p>

                                                    <p
                                                        class="font-bold text-gray-800 mt-1"
                                                    >
                                                        ${escapeHtml(
                                                            joursTexte
                                                        )}
                                                    </p>

                                                </div>

                                            </div>


                                            <div
                                                class="mt-4 flex flex-wrap gap-4"
                                            >

                                                <div
                                                    class="text-sm text-gray-700"
                                                >

                                                    📊 Seuil minimal :

                                                    <strong>
                                                        ${escapeHtml(
                                                            prediction.seuil_minimal
                                                        )}
                                                    </strong>

                                                </div>


                                                <div
                                                    class="text-sm text-gray-700"
                                                >

                                                    📦 Quantité recommandée :

                                                    <strong>
                                                        ${escapeHtml(
                                                            prediction.quantite_commande
                                                        )}
                                                    </strong>

                                                </div>

                                            </div>


                                            ${recommandation}

                                        </div>

                                    </div>

                                </div>

                            `;

                        }
                    )
                    .join('');

        }


        /* =========================================================
           REPONSE AUX QUESTIONS IA
        ========================================================= */

        async function answerAiQuestion(question) {

            const answerBox =
                document.getElementById(
                    'aiAnswer'
                );

            const answerText =
                document.getElementById(
                    'aiAnswerText'
                );

            answerText.innerHTML = `
                <div class="flex items-center gap-3 text-gray-500">
                    <span class="text-xl">🤖</span>
                    <span>Analyse des données de Pharma Stock...</span>
                </div>
            `;

            answerBox.classList.add('visible');

            try {

                const response =
                    await fetch(
                        '/api/ai/analyser',
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'Authorization': `Bearer ${token}`
                            },
                            body: JSON.stringify({
                                question: question
                            })
                        }
                    );

                if (response.status === 401) {
                    redirectToLogin();
                    return;
                }

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(
                        data.message ||
                        'Impossible d\'analyser les données.'
                    );
                }

                answerText.innerHTML =
                    data.answer ||
                    'Aucune réponse disponible.';

            } catch (error) {

                console.error(
                    'Erreur IA :',
                    error
                );

                answerText.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-red-700 font-semibold">
                            ❌ Impossible d'analyser les données.
                        </p>
                        <p class="text-red-600 text-sm mt-1">
                            Vérifiez que l'API Laravel est démarrée et que la route IA est disponible.
                        </p>
                    </div>
                `;

            }

        }

        /* =========================================================
           CHARGER DASHBOARD
        ========================================================= */

        async function loadDashboard() {

            try {

                const response =
                    await fetch(
                        '/api/dashboard',
                        {

                            method: 'GET',

                            headers: {

                                'Accept':
                                    'application/json',

                                'Authorization':
                                    `Bearer ${token}`

                            }

                        }
                    );


                if (response.status === 401) {

                    redirectToLogin();

                    return;
                }


                if (!response.ok) {

                    throw new Error(
                        'Erreur lors du chargement du dashboard'
                    );

                }


                const data =
                    await response.json();


                currentDashboardData =
                    data;


                console.log(
                    'Dashboard API :',
                    data
                );


                const statistiques =
                    data.statistiques ?? {};


                /* =================================================
                   STATISTIQUES
                ================================================= */

                document.getElementById(
                    'totalProducts'
                ).textContent =

                    statistiques.total_produits ?? 0;


                document.getElementById(
                    'totalStock'
                ).textContent =

                    statistiques.stock_total ?? 0;


                document.getElementById(
                    'totalSuppliers'
                ).textContent =

                    statistiques.total_fournisseurs ?? 0;


                document.getElementById(
                    'totalLots'
                ).textContent =

                    statistiques.total_lots ?? 0;


                document.getElementById(
                    'lowStock'
                ).textContent =

                    statistiques.stock_faible ?? 0;


                document.getElementById(
                    'nearExpiry'
                ).textContent =

                    statistiques.peremption_proche ?? 0;


                document.getElementById(
                    'expiredProducts'
                ).textContent =

                    statistiques.produits_perimes ?? 0;


                /* =================================================
                   PREVISIONS IA
                ================================================= */

                const previsionsRupture =
                    data.previsions_rupture ?? [];


                renderAiAnalysis(
                    previsionsRupture
                );


                /* =================================================
                   ALERTES
                ================================================= */

                const alertsContainer =
                    document.getElementById(
                        'alertsContainer'
                    );


                const stockFaible =
                    statistiques.stock_faible ?? 0;


                const peremptionProche =
                    statistiques.peremption_proche ?? 0;


                const produitsPerimes =
                    statistiques.produits_perimes ?? 0;


                if (
                    stockFaible === 0 &&
                    peremptionProche === 0 &&
                    produitsPerimes === 0
                ) {

                    alertsContainer.innerHTML = `

                        <div
                            class="bg-green-50 border border-green-200 rounded-lg p-4"
                        >

                            <p
                                class="text-green-700 font-semibold"
                            >
                                ✅ Aucune alerte importante.
                            </p>

                            <p
                                class="text-green-600 text-sm mt-1"
                            >
                                Tous les stocks et les dates de
                                péremption sont corrects.
                            </p>

                        </div>

                    `;

                } else {

                    alertsContainer.innerHTML = `

                        <div
                            class="grid grid-cols-1 md:grid-cols-3 gap-4"
                        >

                            <div
                                class="bg-red-50 border border-red-200 rounded-lg p-4"
                            >

                                <p class="text-red-600 text-sm">
                                    📦 Stock faible
                                </p>

                                <p
                                    class="text-2xl font-bold text-red-700 mt-1"
                                >
                                    ${stockFaible}
                                </p>

                                <p class="text-red-500 text-sm">
                                    lot(s) concerné(s)
                                </p>

                            </div>


                            <div
                                class="bg-yellow-50 border border-yellow-200 rounded-lg p-4"
                            >

                                <p class="text-yellow-700 text-sm">
                                    ⏳ Péremption proche
                                </p>

                                <p
                                    class="text-2xl font-bold text-yellow-700 mt-1"
                                >
                                    ${peremptionProche}
                                </p>

                                <p class="text-yellow-600 text-sm">
                                    lot(s) concerné(s)
                                </p>

                            </div>


                            <div
                                class="bg-red-50 border border-red-300 rounded-lg p-4"
                            >

                                <p class="text-red-700 text-sm">
                                    ❌ Produits périmés
                                </p>

                                <p
                                    class="text-2xl font-bold text-red-800 mt-1"
                                >
                                    ${produitsPerimes}
                                </p>

                                <p class="text-red-600 text-sm">
                                    lot(s) concerné(s)
                                </p>

                            </div>

                        </div>

                    `;

                }


                /* =================================================
                   DERNIERS MOUVEMENTS
                ================================================= */

                const movements =
                    data.derniers_mouvements ?? [];


                const movementsContainer =
                    document.getElementById(
                        'movementsContainer'
                    );


                if (movements.length === 0) {

                    movementsContainer.innerHTML = `

                        <p
                            class="text-gray-500"
                            style="padding: 20px;"
                        >
                            Aucun mouvement enregistré.
                        </p>

                    `;

                } else {

                    movementsContainer.innerHTML = `

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Produit
                                    </th>

                                    <th>
                                        Fournisseur
                                    </th>

                                    <th>
                                        Type
                                    </th>

                                    <th>
                                        Quantité
                                    </th>

                                    <th>
                                        Date
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                ${movements
                                    .map(
                                        function (movement) {

                                            const produit =
                                                movement.lot?.produit?.nom ??
                                                'N/A';


                                            const fournisseur =
                                                movement.lot?.fournisseur?.nom ??
                                                'N/A';


                                            return `

                                                <tr>

                                                    <td>
                                                        ${escapeHtml(
                                                            produit
                                                        )}
                                                    </td>

                                                    <td>
                                                        ${escapeHtml(
                                                            fournisseur
                                                        )}
                                                    </td>

                                                    <td>

                                                        <span
                                                            class="${
                                                                movement.type ===
                                                                'ENTREE'
                                                                    ? 'text-green-600'
                                                                    : 'text-red-600'
                                                            } font-semibold"
                                                        >

                                                            ${escapeHtml(
                                                                movement.type ??
                                                                'N/A'
                                                            )}

                                                        </span>

                                                    </td>

                                                    <td>
                                                        ${escapeHtml(
                                                            movement.quantite ??
                                                            0
                                                        )}
                                                    </td>

                                                    <td>
                                                        ${escapeHtml(
                                                            movement.date_mouvement ??
                                                            'N/A'
                                                        )}
                                                    </td>

                                                </tr>

                                            `;

                                        }
                                    )
                                    .join('')}

                            </tbody>

                        </table>

                    `;

                }


            } catch (error) {

                console.error(
                    'Erreur :',
                    error
                );


                document.getElementById(
                    'alertsContainer'
                ).innerHTML = `

                    <div
                        class="bg-red-50 border border-red-200 rounded-lg p-4"
                    >

                        <p class="text-red-600">
                            ❌ Impossible de charger les données
                            du dashboard.
                        </p>

                    </div>

                `;


                document.getElementById(
                    'aiStockContainer'
                ).innerHTML = `

                    <div
                        class="bg-red-50 border border-red-200 rounded-lg p-4"
                    >

                        <p class="text-red-600">
                            ❌ Impossible d'effectuer l'analyse
                            intelligente du stock.
                        </p>

                        <p
                            class="text-red-500 text-sm mt-1"
                        >
                            Vérifiez que l'API du dashboard
                            est accessible.
                        </p>

                    </div>

                `;

            }

        }


        /* =========================================================
           CHARGER ALERTES DETAILLEES
        ========================================================= */

        async function loadAlerts() {

            const alertsModalContent =
                document.getElementById(
                    'alertsModalContent'
                );


            alertsModalContent.innerHTML = `

                <p class="text-gray-500">
                    Chargement des alertes...
                </p>

            `;


            try {

                const response =
                    await fetch(
                        '/api/alertes',
                        {

                            method: 'GET',

                            headers: {

                                'Accept':
                                    'application/json',

                                'Authorization':
                                    `Bearer ${token}`

                            }

                        }
                    );


                if (response.status === 401) {

                    redirectToLogin();

                    return;
                }


                if (!response.ok) {

                    throw new Error(
                        'Erreur lors du chargement des alertes'
                    );

                }


                const data =
                    await response.json();


                const alertes =
                    data.alertes ?? [];


                if (alertes.length === 0) {

                    alertsModalContent.innerHTML = `

                        <div
                            class="bg-green-50 border border-green-200 rounded-lg p-5"
                        >

                            <p
                                class="text-green-700 font-semibold"
                            >
                                ✅ Aucune alerte.
                            </p>

                            <p
                                class="text-green-600 text-sm mt-1"
                            >
                                Aucun stock faible ou problème
                                de péremption détecté.
                            </p>

                        </div>

                    `;

                    return;
                }


                alertsModalContent.innerHTML = `

                    <div class="space-y-4">

                        ${alertes
                            .map(
                                function (alerte) {

                                    if (
                                        alerte.type ===
                                        'STOCK_FAIBLE'
                                    ) {

                                        return `

                                            <div
                                                class="bg-red-50 border border-red-200 rounded-lg p-5"
                                            >

                                                <div
                                                    class="flex items-start gap-3"
                                                >

                                                    <div class="text-2xl">
                                                        📦
                                                    </div>

                                                    <div class="flex-1">

                                                        <h4
                                                            class="font-bold text-red-700"
                                                        >
                                                            Stock faible
                                                        </h4>

                                                        <p
                                                            class="text-gray-700 mt-1"
                                                        >
                                                            ${escapeHtml(
                                                                alerte.produit ??
                                                                'N/A'
                                                            )}
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600 mt-2"
                                                        >
                                                            Fournisseur :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.fournisseur ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600"
                                                        >
                                                            Lot :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.numero_lot ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-red-600 mt-2"
                                                        >
                                                            Stock actuel :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.quantite_actuelle ??
                                                                    0
                                                                )}
                                                            </strong>

                                                            — Seuil minimal :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.seuil_minimal ??
                                                                    0
                                                                )}
                                                            </strong>
                                                        </p>

                                                    </div>

                                                </div>

                                            </div>

                                        `;

                                    }


                                    if (
                                        alerte.type ===
                                        'PEREMPTION_PROCHE'
                                    ) {

                                        return `

                                            <div
                                                class="bg-yellow-50 border border-yellow-200 rounded-lg p-5"
                                            >

                                                <div
                                                    class="flex items-start gap-3"
                                                >

                                                    <div class="text-2xl">
                                                        ⏳
                                                    </div>

                                                    <div class="flex-1">

                                                        <h4
                                                            class="font-bold text-yellow-700"
                                                        >
                                                            Péremption proche
                                                        </h4>

                                                        <p
                                                            class="text-gray-700 mt-1"
                                                        >
                                                            ${escapeHtml(
                                                                alerte.produit ??
                                                                'N/A'
                                                            )}
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600 mt-2"
                                                        >
                                                            Fournisseur :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.fournisseur ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600"
                                                        >
                                                            Lot :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.numero_lot ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-yellow-700 mt-2"
                                                        >
                                                            Date de péremption :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.date_peremption ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-yellow-700"
                                                        >
                                                            Jours restants :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.jours_restants ??
                                                                    0
                                                                )}
                                                            </strong>
                                                        </p>

                                                    </div>

                                                </div>

                                            </div>

                                        `;

                                    }


                                    if (
                                        alerte.type ===
                                        'PRODUIT_PERIME'
                                    ) {

                                        return `

                                            <div
                                                class="bg-red-50 border border-red-300 rounded-lg p-5"
                                            >

                                                <div
                                                    class="flex items-start gap-3"
                                                >

                                                    <div class="text-2xl">
                                                        ❌
                                                    </div>

                                                    <div class="flex-1">

                                                        <h4
                                                            class="font-bold text-red-800"
                                                        >
                                                            Produit périmé
                                                        </h4>

                                                        <p
                                                            class="text-gray-700 mt-1"
                                                        >
                                                            ${escapeHtml(
                                                                alerte.produit ??
                                                                'N/A'
                                                            )}
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600 mt-2"
                                                        >
                                                            Fournisseur :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.fournisseur ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-gray-600"
                                                        >
                                                            Lot :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.numero_lot ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-red-700 mt-2"
                                                        >
                                                            Date de péremption :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.date_peremption ??
                                                                    'N/A'
                                                                )}
                                                            </strong>
                                                        </p>

                                                        <p
                                                            class="text-sm text-red-700"
                                                        >
                                                            Périmé depuis :
                                                            <strong>
                                                                ${escapeHtml(
                                                                    alerte.jours_depuis_peremption ??
                                                                    0
                                                                )}
                                                            </strong>
                                                            jour(s)
                                                        </p>

                                                    </div>

                                                </div>

                                            </div>

                                        `;

                                    }


                                    return '';

                                }
                            )
                            .join('')}

                    </div>

                `;


            } catch (error) {

                console.error(
                    'Erreur alertes :',
                    error
                );


                alertsModalContent.innerHTML = `

                    <div
                        class="bg-red-50 border border-red-200 rounded-lg p-4"
                    >

                        <p class="text-red-600">
                            ❌ Impossible de charger les alertes.
                        </p>

                    </div>

                `;

            }

        }


        /* =========================================================
           OUVRIR ALERTES
        ========================================================= */

        document
            .getElementById('viewAlertsButton')
            .addEventListener(
                'click',
                async function () {

                    const modal =
                        document.getElementById(
                            'alertsModal'
                        );


                    modal.classList.remove(
                        'hidden'
                    );


                    modal.classList.add(
                        'flex'
                    );


                    await loadAlerts();

                }
            );


        /* =========================================================
           FERMER ALERTES
        ========================================================= */

        document
            .getElementById('closeAlertsButton')
            .addEventListener(
                'click',
                function () {

                    const modal =
                        document.getElementById(
                            'alertsModal'
                        );


                    modal.classList.add(
                        'hidden'
                    );


                    modal.classList.remove(
                        'flex'
                    );

                }
            );


        document
            .getElementById('alertsModal')
            .addEventListener(
                'click',
                function (event) {

                    if (
                        event.target === this
                    ) {

                        this.classList.add(
                            'hidden'
                        );


                        this.classList.remove(
                            'flex'
                        );

                    }

                }
            );


        /* =========================================================
           OUVRIR IA
        ========================================================= */

        document
            .getElementById('openAiButton')
            .addEventListener(
                'click',
                function () {

                    const modal =
                        document.getElementById(
                            'aiModal'
                        );


                    modal.classList.remove(
                        'hidden'
                    );


                    modal.classList.add(
                        'flex'
                    );


                    document
                        .getElementById(
                            'aiQuestionInput'
                        )
                        .focus();

                }
            );


        /* =========================================================
           FERMER IA
        ========================================================= */

        document
            .getElementById('closeAiButton')
            .addEventListener(
                'click',
                function () {

                    const modal =
                        document.getElementById(
                            'aiModal'
                        );


                    modal.classList.add(
                        'hidden'
                    );


                    modal.classList.remove(
                        'flex'
                    );

                }
            );


        /* =========================================================
           FERMER IA EN CLIQUANT A L'EXTERIEUR
        ========================================================= */

        document
            .getElementById('aiModal')
            .addEventListener(
                'click',
                function (event) {

                    if (
                        event.target === this
                    ) {

                        this.classList.add(
                            'hidden'
                        );


                        this.classList.remove(
                            'flex'
                        );

                    }

                }
            );


        /* =========================================================
           QUESTION IA
        ========================================================= */

        document
            .getElementById('aiSendButton')
            .addEventListener(
                'click',
                function () {

                    const input =
                        document.getElementById(
                            'aiQuestionInput'
                        );


                    const question =
                        input.value.trim();


                    if (!question) {

                        input.focus();

                        return;
                    }


                    answerAiQuestion(
                        question
                    );

                }
            );


        /* =========================================================
           QUESTION IA AVEC ENTREE
        ========================================================= */

        document
            .getElementById('aiQuestionInput')
            .addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key ===
                        'Enter'
                    ) {

                        event.preventDefault();


                        document
                            .getElementById(
                                'aiSendButton'
                            )
                            .click();

                    }

                }
            );


        /* =========================================================
           QUESTIONS RAPIDES IA
        ========================================================= */

        document
            .querySelectorAll('[data-ai-question]')
            .forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            const question =
                                this.getAttribute(
                                    'data-ai-question'
                                );

                            const input =
                                document.getElementById(
                                    'aiQuestionInput'
                                );

                            input.value =
                                question;

                            answerAiQuestion(
                                question
                            );

                        }
                    );

                }
            );


        /* =========================================================
           ECHAP POUR FERMER LES POPUPS
        ========================================================= */

        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key !== 'Escape'
                ) {

                    return;
                }


                const aiModal =
                    document.getElementById(
                        'aiModal'
                    );


                const alertsModal =
                    document.getElementById(
                        'alertsModal'
                    );


                if (
                    !aiModal.classList.contains(
                        'hidden'
                    )
                ) {

                    aiModal.classList.add(
                        'hidden'
                    );

                    aiModal.classList.remove(
                        'flex'
                    );

                }


                if (
                    !alertsModal.classList.contains(
                        'hidden'
                    )
                ) {

                    alertsModal.classList.add(
                        'hidden'
                    );

                    alertsModal.classList.remove(
                        'flex'
                    );

                }

            }
        );


        /* =========================================================
           DECONNEXION
        ========================================================= */

        document
            .getElementById('logoutButton')
            .addEventListener(
                'click',
                async function () {

                    this.disabled = true;


                    this.textContent =
                        '⏳ Déconnexion...';


                    try {

                        await fetch(
                            '/api/auth/logout',
                            {

                                method: 'POST',

                                headers: {

                                    'Accept':
                                        'application/json',

                                    'Authorization':
                                        `Bearer ${token}`

                                }

                            }
                        );

                    } catch (error) {

                        console.error(
                            'Erreur déconnexion :',
                            error
                        );

                    } finally {

                        localStorage.removeItem(
                            'pharma_token'
                        );


                        localStorage.removeItem(
                            'pharma_user'
                        );


                        window.location.replace(
                            '/login'
                        );

                    }

                }
            );


        /* =========================================================
           LANCEMENT
        ========================================================= */

        loadDashboard();

        loadAlerts().catch(
            function (error) {
                console.warn(
                    'Préchargement des alertes impossible :',
                    error
                );
            }
        );

    </script>

</body>

</html>
