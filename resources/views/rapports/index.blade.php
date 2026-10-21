<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Rapports - Pharma Stock</title>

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
           SIDEBAR — IDENTIQUE AU DESIGN LOTS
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
           LOGO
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

        /* Menu Utilisateurs masqué pour les non-admins
           (prioritaire sur display:flex de .sidebar-link) */
        .sidebar-link.hidden {
            display: none !important;
        }

        /* =====================================================
           ICÔNES SIDEBAR
           Desktop : cachées
           Responsive : affichées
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
           CARTES STATISTIQUES
        ===================================================== */

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 15px;

            margin-bottom: 20px;
        }

        .stat-card {
            background: white;

            border-radius: 14px;

            padding: 18px;

            box-shadow:
                0 2px 10px rgba(0, 0, 0, 0.06);

            border-left: 4px solid #237b08;
        }

        .stat-label {
            color: #666;

            font-size: 13px;

            font-weight: 600;
        }

        .stat-value {
            margin-top: 7px;

            color: #237b08;

            font-size: 25px;

            font-weight: 800;
        }

        .stat-description {
            margin-top: 4px;

            color: #888;

            font-size: 11px;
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

        .btn-secondary {
            background: white;

            color: #237b08;

            border: 1px solid #237b08;

            border-radius: 10px;

            padding: 9px 15px;

            cursor: pointer;

            font-size: 14px;

            font-weight: 600;

            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #f0f7ee;
        }

        /* =====================================================
           CARTE PRINCIPALE
        ===================================================== */

        .content-card {
            width: 100%;

            background: white;

            border-radius: 14px;

            box-shadow:
                0 2px 10px rgba(0, 0, 0, 0.06);

            overflow: hidden;

            margin-bottom: 20px;
        }

        .card-header {
            padding: 18px 20px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            border-bottom: 1px solid #eeeeee;
        }

        .card-title {
            color: #333;

            font-size: 17px;

            font-weight: 700;
        }

        .card-subtitle {
            margin-top: 3px;

            color: #888;

            font-size: 12px;
        }

        .header-actions {
            display: flex;

            align-items: center;

            gap: 8px;

            flex-wrap: wrap;
        }

        /* =====================================================
           FILTRES
        ===================================================== */

        .filters {
            padding: 16px 20px;

            display: grid;

            grid-template-columns:
                2fr 1fr 1fr 1fr;

            gap: 12px;

            background: #fafcfa;

            border-bottom: 1px solid #eeeeee;
        }

        .search-box,
        .filter-select {
            width: 100%;

            padding: 10px 13px;

            border: 1px solid #dddddd;

            border-radius: 10px;

            outline: none;

            font-size: 14px;

            background: white;

            transition: all 0.2s ease;
        }

        .search-box:focus,
        .filter-select:focus {
            border-color: #237b08;

            box-shadow:
                0 0 0 3px rgba(35, 123, 8, 0.12);
        }

        /* =====================================================
           TABLEAU
        ===================================================== */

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

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background: #f7faf6;
        }

        /* =====================================================
           BADGES
        ===================================================== */

        .badge {
            display: inline-block;

            padding: 5px 9px;

            border-radius: 8px;

            font-size: 11px;

            font-weight: 700;

            white-space: nowrap;
        }

        .badge-green {
            color: #166534;

            background: #dcfce7;
        }

        .badge-orange {
            color: #c2410c;

            background: #ffedd5;
        }

        .badge-red {
            color: #b91c1c;

            background: #fee2e2;
        }

        .badge-gray {
            color: #555;

            background: #eeeeee;
        }

        /* =====================================================
           MESSAGE
        ===================================================== */

        #message {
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

        #message.show {
            display: flex;
        }

        #message.success {
            color: #237b08;

            background: white;

            border-color: #bbf7d0;
        }

        #message.error {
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
           ETAT VIDE
        ===================================================== */

        .empty-state {
            padding: 45px 20px;

            text-align: center;

            color: #888;

            font-size: 14px;
        }

        .empty-icon {
            font-size: 35px;

            margin-bottom: 10px;
        }

        /* =====================================================
           IMPRESSION
        ===================================================== */

        .print-header,
        .print-footer {
            display: none;
        }

        /* =====================================================
           FENETRE CHOIX ORIENTATION IMPRESSION
        ===================================================== */

        .print-modal {
            position: fixed;
            inset: 0;

            display: none;

            align-items: center;
            justify-content: center;

            padding: 16px;

            background: rgba(0, 0, 0, 0.55);

            z-index: 3000;
        }

        .print-modal.show {
            display: flex;
        }

        .print-modal-box {
            width: 100%;
            max-width: 440px;

            background: white;

            border-radius: 14px;

            overflow: hidden;

            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.25);

            animation: messageIn 0.2s ease;
        }

        .print-modal-header {
            padding: 16px 20px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            background: #237b08;

            color: white;

            font-size: 17px;
            font-weight: 700;
        }

        .print-modal-close {
            width: 32px;
            height: 32px;

            border: none;

            background: transparent;

            color: white;

            font-size: 22px;

            cursor: pointer;

            border-radius: 8px;
        }

        .print-modal-close:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .print-modal-body {
            padding: 20px;
        }

        .print-modal-text {
            margin: 0 0 16px;

            color: #444;

            font-size: 14px;
        }

        .orientation-options {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;
        }

        .orientation-option {
            display: flex;
            flex-direction: column;
            align-items: center;

            gap: 8px;

            padding: 18px 10px;

            background: white;

            border: 2px solid #dddddd;

            border-radius: 12px;

            cursor: pointer;

            color: #333;

            font-size: 14px;

            transition: all 0.2s ease;
        }

        .orientation-option small {
            color: #888;

            font-size: 11px;
        }

        .orientation-option:hover {
            border-color: #237b08;

            background: #f0f7ee;

            transform: translateY(-2px);
        }

        .orientation-icon {
            display: block;

            border: 2px solid #237b08;

            border-radius: 4px;

            background: #f0f7ee;
        }

        .orientation-icon.portrait {
            width: 32px;
            height: 44px;
        }

        .orientation-icon.landscape {
            width: 44px;
            height: 32px;
        }

        @media print {

            @page {
                margin: 12mm 10mm 14mm 10mm;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .sidebar,
            .page-header,
            .card-header,
            .header-actions,
            .filters,
            .print-modal,
            #message {
                display: none !important;
            }

            body {
                background: white;
                font-size: 11px;
            }

            .main-content {
                margin-left: 0;
                padding: 0 0 10mm 0;
                min-height: 0;
            }

            /* ---------- EN-TETE IMPRESSION ---------- */

            .print-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;

                padding-bottom: 10px;
                margin-bottom: 14px;

                border-bottom: 3px solid #237b08;
            }

            .print-brand {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .print-logo {
                width: 62px;
                height: 62px;
                object-fit: contain;
            }

            .print-pharmacy-name {
                color: #237b08;
                font-size: 24px;
                font-weight: 800;
                letter-spacing: 0.5px;
                line-height: 1.1;
            }

            .print-pharmacy-subtitle {
                margin-top: 3px;
                color: #555;
                font-size: 12px;
            }

            .print-meta {
                text-align: right;
            }

            .print-report-title {
                color: #222;
                font-size: 18px;
                font-weight: 700;
            }

            .print-date {
                margin-top: 3px;
                color: #555;
                font-size: 11px;
            }

            /* ---------- STATISTIQUES ---------- */

            .stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 8px;
                margin-bottom: 14px;
            }

            .stat-card {
                padding: 8px 10px;
                box-shadow: none;
                border: 1px solid #ddd;
                border-left: 4px solid #237b08;
                border-radius: 8px;
                break-inside: avoid;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-value {
                margin-top: 3px;
                font-size: 18px;
            }

            .stat-description {
                font-size: 9px;
            }

            /* ---------- TABLEAUX ---------- */

            .content-card {
                box-shadow: none;
                border: none;
                border-radius: 0;
                overflow: visible;
                margin-bottom: 0;
            }

            .table-container {
                overflow: visible;
            }

            table {
                min-width: 0;
                width: 100%;
                table-layout: auto;
                border: 1px solid #237b08;
            }

            thead {
                display: table-header-group;
            }

            th {
                padding: 7px 8px;
                font-size: 10px;
            }

            td {
                padding: 6px 8px;
                font-size: 10px;
                border-bottom: 1px solid #e5e5e5;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            tbody tr:nth-child(even) {
                background: #f6f9f5;
            }

            tbody tr:hover {
                background: inherit;
            }

            .badge {
                padding: 3px 7px;
                font-size: 9px;
            }

            /* ---------- MODE PORTRAIT ---------- */

            body.print-portrait .print-logo {
                width: 50px;
                height: 50px;
            }

            body.print-portrait .print-pharmacy-name {
                font-size: 20px;
            }

            body.print-portrait .print-report-title {
                font-size: 15px;
            }

            body.print-portrait .stat-value {
                font-size: 15px;
            }

            body.print-portrait th {
                padding: 6px 4px;
                font-size: 8.5px;
            }

            body.print-portrait td {
                padding: 5px 4px;
                font-size: 8.5px;
            }

            body.print-portrait .badge {
                padding: 2px 5px;
                font-size: 8px;
            }

            /* ---------- PIED DE PAGE ---------- */

            .print-footer {
                display: block;

                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;

                padding-top: 4px;

                text-align: center;

                color: #777;
                font-size: 9px;

                border-top: 1px solid #ddd;
            }
        }

        /* =====================================================
           RESPONSIVE TABLEAU / FILTRES
        ===================================================== */

        @media (max-width: 1100px) {

            .stats-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .filters {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        /* =====================================================
           RESPONSIVE SIDEBAR
           IDENTIQUE AU DESIGN DES AUTRES PAGES
        ===================================================== */

        @media (max-width: 900px) {

            .sidebar {
                width: 75px;
            }

            .sidebar-brand {
                padding: 10px 5px;
            }

            .sidebar-brand-logo {
                width: 50px;
                height: 50px;

                margin-bottom: 0;
            }

            .sidebar-brand-title,
            .sidebar-brand-subtitle,
            .sidebar-link span,
            .sidebar-user,
            .logout-button span {
                display: none;
            }

            .sidebar-nav {
                padding: 10px 8px;
            }

            .sidebar-link {
                justify-content: center;

                padding: 12px 5px;
            }

            .sidebar-link:hover {
                transform: none;
            }

            .sidebar-link.active::before {
                left: 2px;
            }

            /* =================================================
               ICÔNE NORMALE
            ================================================= */

            .sidebar-link .sidebar-icon {
                display: block;
            }

            .sidebar-link .sidebar-icon-copy {
                display: none;
            }

            /* =================================================
               ICÔNE ACTIVE
               VERSION COPY
            ================================================= */

            .sidebar-link.active .sidebar-icon {
                display: none;
            }

            .sidebar-link.active .sidebar-icon-copy {
                display: block;
            }

            /* =================================================
               ICÔNE AU SURVOL
               VERSION COPY
            ================================================= */

            .sidebar-link:hover .sidebar-icon {
                display: none;
            }

            .sidebar-link:hover .sidebar-icon-copy {
                display: block;
            }

            /* =================================================
               DECONNEXION
            ================================================= */

            .logout-button {
                width: 46px;

                margin: 0 auto 18px;

                padding: 11px 8px;
            }

            .main-content {
                margin-left: 75px;

                padding: 20px;
            }
        }

        /* =====================================================
           TABLETTE / PETIT ECRAN
        ===================================================== */

        @media (max-width: 700px) {

            .page-header {
                padding: 16px;

                align-items: flex-start;
            }

            .page-title {
                font-size: 20px;
            }

            .header-user-name,
            .header-user-role {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .card-header {
                align-items: flex-start;

                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions button {
                flex: 1;
            }

            .main-content {
                padding: 15px;
            }
        }

        /* =====================================================
           TELEPHONE
        ===================================================== */

        @media (max-width: 450px) {

            .main-content {
                padding: 10px;
            }

            .page-header {
                margin-bottom: 12px;
            }

            .page-title {
                font-size: 18px;
            }

            .page-subtitle {
                font-size: 11px;
            }

            .content-card {
                border-radius: 10px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">

        <div class="sidebar-content">

            <!-- LOGO -->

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


            <!-- NAVIGATION -->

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

                    <span>
                        Dashboard
                    </span>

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

                    <span>
                        Produits
                    </span>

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

                    <span>
                        Fournisseurs
                    </span>

                </a>


                <!-- LOTS -->

                <a
                    href="/lots"
                    id="lotsMenu"
                    class="sidebar-link">

                    <img
                        src="/images/sidebar/lots.png"
                        alt="Lots"
                        class="sidebar-icon">

                    <img
                        src="/images/sidebar/lots - Copy.png"
                        alt="Lots"
                        class="sidebar-icon-copy">

                    <span>
                        Lots
                    </span>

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

                    <span>
                        Mouvements
                    </span>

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

                    <span>
                        Alertes
                    </span>

                </a>


                <!-- RAPPORTS -->

                <a
                    href="/rapports"
                    id="reportsMenu"
                    class="sidebar-link active">

                    <img
                        src="/images/sidebar/rapports.png"
                        alt="Rapports"
                        class="sidebar-icon">

                    <img
                        src="/images/sidebar/rapports - Copy.png"
                        alt="Rapports"
                        class="sidebar-icon-copy">

                    <span>
                        Rapports
                    </span>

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

                    <span>
                        Utilisateurs
                    </span>

                </a>

            </nav>


            <!-- UTILISATEUR CONNECTE -->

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

        <!-- EN-TETE IMPRESSION (visible uniquement à l'impression) -->

        <div class="print-header">

            <div class="print-brand">

                <img
                    src="/images/pharma-logo.png"
                    alt="Pharma Stock"
                    class="print-logo">

                <div>

                    <div class="print-pharmacy-name">
                        PHARMA STOCK
                    </div>

                    <div class="print-pharmacy-subtitle">
                        Gestion de pharmacie
                    </div>

                </div>

            </div>

            <div class="print-meta">

                <div
                    id="printReportTitle"
                    class="print-report-title">
                    État des stocks
                </div>

                <div
                    id="printDate"
                    class="print-date">
                </div>

                <div
                    id="printUser"
                    class="print-date">
                </div>

            </div>

        </div>


        <!-- HEADER -->

        <div class="page-header">

            <div>

                <div class="page-title">
                    Rapports
                </div>

                <div class="page-subtitle">
                    Consultez les états et statistiques de votre pharmacie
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
             STATISTIQUES
        ================================================== -->

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-label">
                    Total produits
                </div>

                <div
                    id="totalProducts"
                    class="stat-value">
                    0
                </div>

                <div class="stat-description">
                    Produits enregistrés
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Valeur du stock
                </div>

                <div
                    id="stockValue"
                    class="stat-value">
                    0 Ar
                </div>

                <div class="stat-description">
                    Valeur totale estimée
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Stock faible
                </div>

                <div
                    id="lowStock"
                    class="stat-value">
                    0
                </div>

                <div class="stat-description">
                    Produits sous le seuil
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-label">
                    Péremptions proches
                </div>

                <div
                    id="nearExpiry"
                    class="stat-value">
                    0
                </div>

                <div class="stat-description">
                    Dans les 90 prochains jours
                </div>

            </div>

        </div>


        <!-- =================================================
             RAPPORT
        ================================================== -->

        <div class="content-card">

            <div class="card-header">

                <div>

                    <div class="card-title">
                        État des stocks
                    </div>

                    <div class="card-subtitle">
                        Consultez la situation actuelle des produits et des lots
                    </div>

                </div>


                <div class="header-actions">

                    <button
                        type="button"
                        class="btn-secondary"
                        id="refreshButton">

                        ↻ Actualiser

                    </button>

                    <button
                        type="button"
                        class="btn-green"
                        id="printButton">

                        🖨 Imprimer

                    </button>

                </div>

            </div>


            <!-- FILTRES -->

            <div class="filters">

                <input
                    type="text"
                    id="searchInput"
                    class="search-box"
                    placeholder="Rechercher un produit, une catégorie ou un lot...">


                <select
                    id="categoryFilter"
                    class="filter-select">

                    <option value="">
                        Toutes les catégories
                    </option>

                </select>


                <select
                    id="statusFilter"
                    class="filter-select">

                    <option value="">
                        Tous les statuts
                    </option>

                    <option value="NORMAL">
                        Stock normal
                    </option>

                    <option value="FAIBLE">
                        Stock faible
                    </option>

                    <option value="RUPTURE">
                        Rupture
                    </option>

                </select>


                <select
                    id="reportType"
                    class="filter-select">

                    <option value="STOCK">
                        État du stock
                    </option>

                    <option value="PEREMPTION">
                        Péremptions
                    </option>

                    <option value="MOUVEMENTS">
                        Mouvements
                    </option>

                </select>

            </div>


            <!-- TABLE STOCK -->

            <div
                id="stockReport"
                class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Lot</th>
                            <th>Quantité</th>
                            <th>Seuil</th>
                            <th>Péremption</th>
                            <th>Valeur</th>
                            <th>Statut</th>

                        </tr>

                    </thead>

                    <tbody id="stockTableBody"></tbody>

                </table>

            </div>


            <!-- TABLE PEREMPTION -->

            <div
                id="expiryReport"
                class="table-container"
                style="display:none;">

                <table>

                    <thead>

                        <tr>

                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Lot</th>
                            <th>Fournisseur</th>
                            <th>Quantité</th>
                            <th>Péremption</th>
                            <th>Jours restants</th>
                            <th>Statut</th>

                        </tr>

                    </thead>

                    <tbody id="expiryTableBody"></tbody>

                </table>

            </div>


            <!-- TABLE MOUVEMENTS -->

            <div
                id="movementReport"
                class="table-container"
                style="display:none;">

                <table>

                    <thead>

                        <tr>

                            <th>Date</th>
                            <th>Produit</th>
                            <th>Lot</th>
                            <th>Fournisseur</th>
                            <th>Type</th>
                            <th>Quantité</th>

                        </tr>

                    </thead>

                    <tbody id="movementTableBody"></tbody>

                </table>

            </div>


            <!-- ETAT VIDE -->

            <div
                id="emptyState"
                class="empty-state"
                style="display:none;">

                <div class="empty-icon">
                    📊
                </div>

                Aucun résultat trouvé.

            </div>

        </div>

    </main>


    <!-- =====================================================
         MESSAGE
    ====================================================== -->

    <!-- CHOIX ORIENTATION IMPRESSION -->

    <div id="printModal" class="print-modal">

        <div class="print-modal-box">

            <div class="print-modal-header">

                <span>Imprimer le rapport</span>

                <button
                    type="button"
                    id="printModalClose"
                    class="print-modal-close">
                    ×
                </button>

            </div>

            <div class="print-modal-body">

                <p class="print-modal-text">
                    Choisissez l'orientation de la page :
                </p>

                <div class="orientation-options">

                    <button
                        type="button"
                        class="orientation-option"
                        data-orientation="portrait">

                        <span class="orientation-icon portrait"></span>

                        <strong>Portrait</strong>

                        <small>Vertical</small>

                    </button>

                    <button
                        type="button"
                        class="orientation-option"
                        data-orientation="landscape">

                        <span class="orientation-icon landscape"></span>

                        <strong>Paysage</strong>

                        <small>Horizontal</small>

                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- PIED DE PAGE IMPRESSION -->

    <div class="print-footer">
        Pharma Stock — Gestion de pharmacie
    </div>


    <div id="message">

        <div
            id="messageIcon"
            class="message-icon">
        </div>

        <div
            id="messageText"
            class="message-text">
        </div>

    </div>


    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>

        /* =====================================================
           AUTHENTIFICATION
        ===================================================== */

        const token =
            localStorage.getItem('pharma_token');

        let currentUser = {};

        try {

            currentUser =
                JSON.parse(
                    localStorage.getItem('pharma_user') || '{}'
                );

        } catch (error) {

            currentUser = {};

        }


        function forceLogout() {

            localStorage.removeItem('pharma_token');

            localStorage.removeItem('pharma_user');

            window.location.href = '/login';

        }


        if (!token) {

            forceLogout();

        }


        /* =====================================================
           UTILISATEUR
        ===================================================== */

        const userName =
            currentUser.nom ||
            currentUser.name ||
            currentUser.username ||
            currentUser.email ||
            'Utilisateur';

        const userRole =
            currentUser.role ||
            currentUser.type ||
            'Employé';

        // Texte affiché pour le rôle (ADMIN => Administrateur, USER => Employé)
        const userRoleDisplay =
            String(userRole).toUpperCase() === 'ADMIN'
                ? 'Administrateur'
                : (
                    String(userRole).toUpperCase() === 'USER'
                        ? 'Employé'
                        : userRole
                );


        document.getElementById('sidebarUserName').textContent =
            userName;

        document.getElementById('sidebarUserRole').textContent =
            userRoleDisplay;

        document.getElementById('headerUserName').textContent =
            userName;

        document.getElementById('headerUserRole').textContent =
            userRoleDisplay;


        document.getElementById('headerUserAvatar').textContent =
            userName
                .charAt(0)
                .toUpperCase();


        /* =====================================================
           MENU ADMIN
        ===================================================== */

        const usersMenu =
            document.getElementById('usersMenu');

        if (
            String(userRole).toUpperCase() === 'ADMIN' ||
            String(userRole).toUpperCase() === 'SUPER_ADMIN'
        ) {

            usersMenu.classList.remove('hidden');

        }


        /* =====================================================
           DONNEES
        ===================================================== */

        let products = [];

        let lots = [];

        let movements = [];

        let filteredProducts = [];


        /* =====================================================
           MESSAGE
        ===================================================== */

        let messageTimer = null;


        function showMessage(
            message,
            type = 'success'
        ) {

            const element =
                document.getElementById('message');

            const icon =
                document.getElementById('messageIcon');

            const text =
                document.getElementById('messageText');


            clearTimeout(messageTimer);


            element.className = '';

            element.classList.add('show');

            element.classList.add(type);


            if (type === 'success') {

                icon.textContent = '✔';

            } else {

                icon.textContent = '✖';

            }


            text.textContent = message;


            messageTimer = setTimeout(() => {

                element.classList.remove('show');

            }, 3000);

        }


        /* =====================================================
           REQUETE API
        ===================================================== */

        async function apiRequest(url) {

            const response =
                await fetch(
                    url,
                    {
                        method: 'GET',

                        headers: {
                            'Authorization':
                                'Bearer ' + token,

                            'Accept':
                                'application/json'
                        }
                    }
                );


            if (response.status === 401) {

                forceLogout();

                return null;

            }


            if (!response.ok) {

                throw new Error(
                    'Erreur HTTP ' + response.status
                );

            }


            return await response.json();

        }


        /* =====================================================
           CHARGEMENT PRODUITS
        ===================================================== */

        async function loadProducts() {

            const data =
                await apiRequest('/api/produits');

            if (!data) {
                return;
            }


            products =
                Array.isArray(data)
                    ? data
                    : (
                        data.produits ||
                        data.data ||
                        []
                    );


            filteredProducts =
                [...products];


            loadCategories();

            calculateStatistics();

            generateReport();

        }


        /* =====================================================
           CHARGEMENT LOTS
        ===================================================== */

        async function loadLots() {

            const data =
                await apiRequest('/api/lots');

            if (!data) {
                return;
            }


            lots =
                Array.isArray(data)
                    ? data
                    : (
                        data.lots ||
                        data.data ||
                        []
                    );

        }


        /* =====================================================
           CHARGEMENT MOUVEMENTS
        ===================================================== */

        async function loadMovements() {

            const data =
                await apiRequest(
                    '/api/mouvements-stocks'
                );

            if (!data) {
                return;
            }


            movements =
                Array.isArray(data)
                    ? data
                    : (
                        data.mouvements ||
                        data.data ||
                        []
                    );

        }


        /* =====================================================
           STOCK PRODUIT
        ===================================================== */

        function getProductStock(productId) {

            return lots
                .filter(
                    lot =>
                        Number(lot.produit_id) ===
                        Number(productId)
                )
                .reduce(
                    (total, lot) =>
                        total + Number(lot.quantite || 0),
                    0
                );

        }


        /* =====================================================
           VALEUR STOCK
        ===================================================== */

        function getStockValue(product) {

            const stock =
                getProductStock(product.id);

            return (
                stock *
                Number(product.prix || 0)
            );

        }


        /* =====================================================
           STATUT STOCK
        ===================================================== */

        function getStockStatus(product) {

            const stock =
                getProductStock(product.id);

            const seuil =
                Number(product.seuil_minimal || 0);


            if (stock <= 0) {

                return 'RUPTURE';

            }


            if (stock <= seuil) {

                return 'FAIBLE';

            }


            return 'NORMAL';

        }


        /* =====================================================
           BADGE
        ===================================================== */

        function getStatusBadge(status) {

            if (status === 'NORMAL') {

                return `
                    <span class="badge badge-green">
                        Normal
                    </span>
                `;

            }


            if (status === 'FAIBLE') {

                return `
                    <span class="badge badge-orange">
                        Stock faible
                    </span>
                `;

            }


            return `
                <span class="badge badge-red">
                    Rupture
                </span>
            `;

        }


        /* =====================================================
           CATEGORIES
        ===================================================== */

        function loadCategories() {

            const select =
                document.getElementById(
                    'categoryFilter'
                );


            const categories =
                [
                    ...new Set(
                        products
                            .map(
                                product =>
                                    product.categorie
                            )
                            .filter(Boolean)
                    )
                ]
                .sort();


            select.innerHTML =
                `
                    <option value="">
                        Toutes les catégories
                    </option>
                `;


            categories.forEach(category => {

                const option =
                    document.createElement('option');

                option.value = category;

                option.textContent = category;

                select.appendChild(option);

            });

        }


        /* =====================================================
           STATISTIQUES
        ===================================================== */

        function calculateStatistics() {

            let totalValue = 0;

            let lowStock = 0;

            let nearExpiry = 0;


            products.forEach(product => {

                totalValue +=
                    getStockValue(product);


                const status =
                    getStockStatus(product);


                if (
                    status === 'FAIBLE' ||
                    status === 'RUPTURE'
                ) {

                    lowStock++;

                }

            });


            const today =
                new Date();


            lots.forEach(lot => {

                if (!lot.date_peremption) {
                    return;
                }


                const diff =
                    getDaysUntilExpiry(
                        lot.date_peremption
                    );

                if (diff === null) {
                    return;
                }


                if (
                    diff >= 0 &&
                    diff <= 90
                ) {

                    nearExpiry++;

                }

            });


            document.getElementById(
                'totalProducts'
            ).textContent =
                products.length;


            document.getElementById(
                'stockValue'
            ).textContent =
                formatMoney(totalValue);


            document.getElementById(
                'lowStock'
            ).textContent =
                lowStock;


            document.getElementById(
                'nearExpiry'
            ).textContent =
                nearExpiry;

        }


        /* =====================================================
           FORMAT MONNAIE
        ===================================================== */

        function formatMoney(value) {

            return Number(value || 0)
                .toLocaleString('fr-FR') + ' Ar';

        }


        /* =====================================================
           FORMAT DATE
        ===================================================== */

        function formatDate(date) {

            if (!date) {
                return '-';
            }


            const d =
                new Date(date);


            if (Number.isNaN(d.getTime())) {

                return date;

            }


            return d.toLocaleDateString(
                'fr-FR'
            );

        }


        /* =====================================================
           FILTRAGE
        ===================================================== */

        function applyFilters() {

            const search =
                document.getElementById(
                    'searchInput'
                )
                .value
                .toLowerCase()
                .trim();


            const category =
                document.getElementById(
                    'categoryFilter'
                ).value;


            const status =
                document.getElementById(
                    'statusFilter'
                ).value;


            filteredProducts =
                products.filter(product => {

                    const productLots =
                        lots.filter(
                            lot =>
                                Number(lot.produit_id) ===
                                Number(product.id)
                        );


                    const lotText =
                        productLots
                            .map(
                                lot =>
                                    lot.numero_lot || ''
                            )
                            .join(' ')
                            .toLowerCase();


                    const searchMatch =
                        !search ||
                        String(product.nom || '')
                            .toLowerCase()
                            .includes(search) ||
                        String(product.categorie || '')
                            .toLowerCase()
                            .includes(search) ||
                        lotText.includes(search);


                    const categoryMatch =
                        !category ||
                        product.categorie === category;


                    const productStatus =
                        getStockStatus(product);


                    const statusMatch =
                        !status ||
                        productStatus === status;


                    return (
                        searchMatch &&
                        categoryMatch &&
                        statusMatch
                    );

                });


            generateReport();

        }


        /* =====================================================
           RAPPORT STOCK
        ===================================================== */

        function renderStockReport() {

            const tbody =
                document.getElementById(
                    'stockTableBody'
                );


            tbody.innerHTML = '';


            let rows = [];


            filteredProducts.forEach(product => {

                const productLots =
                    lots.filter(
                        lot =>
                            Number(lot.produit_id) ===
                            Number(product.id)
                    );


                if (productLots.length === 0) {

                    rows.push({
                        product: product,
                        lot: null
                    });

                } else {

                    productLots.forEach(lot => {

                        rows.push({
                            product: product,
                            lot: lot
                        });

                    });

                }

            });


            if (rows.length === 0) {

                showEmptyState();

                return;

            }


            hideEmptyState();


            rows.forEach(row => {

                const product =
                    row.product;

                const lot =
                    row.lot;


                const stock =
                    lot
                        ? Number(lot.quantite || 0)
                        : getProductStock(product);


                const seuil =
                    Number(
                        product.seuil_minimal || 0
                    );


                const status =
                    getStockStatus(product);


                const value =
                    stock *
                    Number(product.prix || 0);


                const tr =
                    document.createElement('tr');


                tr.innerHTML = `

                    <td>
                        ${product.id}
                    </td>

                    <td>
                        <strong>
                            ${escapeHtml(
                                product.nom || '-'
                            )}
                        </strong>
                    </td>

                    <td>
                        ${escapeHtml(
                            product.categorie || '-'
                        )}
                    </td>

                    <td>
                        ${
                            lot
                                ? escapeHtml(
                                    lot.numero_lot || '-'
                                )
                                : '-'
                        }
                    </td>

                    <td>
                        ${stock}
                        ${escapeHtml(
                            product.unite || ''
                        )}
                    </td>

                    <td>
                        ${seuil}
                    </td>

                    <td>
                        ${
                            lot
                                ? formatDate(
                                    lot.date_peremption
                                )
                                : '-'
                        }
                    </td>

                    <td>
                        ${formatMoney(value)}
                    </td>

                    <td>
                        ${getStatusBadge(status)}
                    </td>

                `;


                tbody.appendChild(tr);

            });

        }


        /* =====================================================
           RAPPORT PEREMPTION
        ===================================================== */

        function parseExpiryDate(value) {

            if (!value) return null;

            const dateText = String(value).substring(0, 10);
            const parts = dateText.split('-');

            if (parts.length !== 3) return null;

            const year = Number(parts[0]);
            const month = Number(parts[1]);
            const day = Number(parts[2]);

            if (!year || !month || !day) return null;

            const date = new Date(year, month - 1, day);
            if (Number.isNaN(date.getTime())) return null;

            date.setHours(0, 0, 0, 0);
            return date;
        }


        function getDaysUntilExpiry(value) {

            const expiry = parseExpiryDate(value);
            if (!expiry) return null;

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            return Math.floor(
                (expiry.getTime() - today.getTime()) /
                (1000 * 60 * 60 * 24)
            );
        }


        function renderExpiryReport() {

            const tbody = document.getElementById('expiryTableBody');
            tbody.innerHTML = '';

            const rows = [];

            lots.forEach(lot => {

                if (!lot.date_peremption) return;

                const days = getDaysUntilExpiry(lot.date_peremption);
                if (days === null) return;

                // Tous les lots déjà périmés + ceux qui expirent dans les 90 jours.
                if (days <= 90) {

                    const product =
                        products.find(p => Number(p.id) === Number(lot.produit_id)) ||
                        lot.produit ||
                        null;

                    if (!product) return;

                    rows.push({ lot, product, days });
                }
            });

            if (rows.length === 0) {
                showEmptyState();
                return;
            }

            hideEmptyState();
            rows.sort((a, b) => a.days - b.days);

            rows.forEach(row => {

                const lot = row.lot;
                const product = row.product;
                const days = row.days;

                let badge = '';

                if (days < 0) {
                    badge = `<span class="badge badge-red">Périmé</span>`;
                } else if (days <= 30) {
                    badge = `<span class="badge badge-red">Très proche</span>`;
                } else {
                    badge = `<span class="badge badge-orange">Proche</span>`;
                }

                const supplier =
                    lot.fournisseur && lot.fournisseur.nom
                        ? lot.fournisseur.nom
                        : '-';

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td><strong>${escapeHtml(product.nom || '-')}</strong></td>
                    <td>${escapeHtml(product.categorie || '-')}</td>
                    <td>${escapeHtml(lot.numero_lot || '-')}</td>
                    <td>${escapeHtml(supplier)}</td>
                    <td>${Number(lot.quantite || 0)}</td>
                    <td>${formatDate(lot.date_peremption)}</td>
                    <td>${days < 0 ? Math.abs(days) + ' jours dépassés' : days + ' jours'}</td>
                    <td>${badge}</td>
                `;

                tbody.appendChild(tr);
            });
        }

        /* =====================================================
           RAPPORT MOUVEMENTS
        ===================================================== */

        function renderMovementReport() {

            const tbody =
                document.getElementById(
                    'movementTableBody'
                );


            tbody.innerHTML = '';


            if (movements.length === 0) {

                showEmptyState();

                return;

            }


            hideEmptyState();


            const search =
                document.getElementById(
                    'searchInput'
                )
                .value
                .toLowerCase()
                .trim();


            let filtered =
                [...movements];


            if (search) {

                filtered =
                    filtered.filter(movement => {

                        const lot =
                            movement.lot || {};

                        const product =
                            lot.produit || {};


                        return (

                            String(
                                product.nom || ''
                            )
                            .toLowerCase()
                            .includes(search)

                            ||

                            String(
                                lot.numero_lot || ''
                            )
                            .toLowerCase()
                            .includes(search)

                        );

                    });

            }


            if (filtered.length === 0) {

                showEmptyState();

                return;

            }


            filtered.forEach(movement => {

                const lot =
                    movement.lot || {};

                const product =
                    lot.produit || {};

                const supplier =
                    lot.fournisseur || {};


                const type =
                    String(
                        movement.type || ''
                    ).toUpperCase();


                const typeBadge =
                    type === 'ENTREE'
                        ? `
                            <span class="badge badge-green">
                                Entrée
                            </span>
                        `
                        : `
                            <span class="badge badge-red">
                                Sortie
                            </span>
                        `;


                const tr =
                    document.createElement('tr');


                tr.innerHTML = `

                    <td>
                        ${formatDate(
                            movement.date_mouvement
                        )}
                    </td>

                    <td>
                        <strong>
                            ${escapeHtml(
                                product.nom || '-'
                            )}
                        </strong>
                    </td>

                    <td>
                        ${escapeHtml(
                            lot.numero_lot || '-'
                        )}
                    </td>

                    <td>
                        ${escapeHtml(
                            supplier.nom || '-'
                        )}
                    </td>

                    <td>
                        ${typeBadge}
                    </td>

                    <td>
                        ${Number(
                            movement.quantite || 0
                        )}
                    </td>

                `;


                tbody.appendChild(tr);

            });

        }


        /* =====================================================
           GENERER RAPPORT
        ===================================================== */

        function generateReport() {

            const type =
                document.getElementById(
                    'reportType'
                ).value;


            const stockReport =
                document.getElementById(
                    'stockReport'
                );


            const expiryReport =
                document.getElementById(
                    'expiryReport'
                );


            const movementReport =
                document.getElementById(
                    'movementReport'
                );


            stockReport.style.display = 'none';

            expiryReport.style.display = 'none';

            movementReport.style.display = 'none';


            if (type === 'STOCK') {

                stockReport.style.display =
                    'block';

                renderStockReport();

            }


            if (type === 'PEREMPTION') {

                expiryReport.style.display =
                    'block';

                renderExpiryReport();

            }


            if (type === 'MOUVEMENTS') {

                movementReport.style.display =
                    'block';

                renderMovementReport();

            }

        }


        /* =====================================================
           ETAT VIDE
        ===================================================== */

        function showEmptyState() {

            document.getElementById(
                'emptyState'
            ).style.display = 'block';

        }


        function hideEmptyState() {

            document.getElementById(
                'emptyState'
            ).style.display = 'none';

        }


        /* =====================================================
           PROTECTION HTML
        ===================================================== */

        function escapeHtml(value) {

            return String(value ?? '')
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


        /* =====================================================
           ACTUALISER
        ===================================================== */

        async function refreshData() {

            try {

                showMessage(
                    'Actualisation des rapports...',
                    'success'
                );


                await loadLots();

                await loadProducts();

                await loadMovements();

                calculateStatistics();

                generateReport();


                showMessage(
                    'Rapports actualisés.',
                    'success'
                );

            } catch (error) {

                console.error(error);

                showMessage(
                    'Impossible de charger les données.',
                    'error'
                );

            }

        }


        /* =====================================================
           IMPRESSION
        ===================================================== */

        function preparePrintHeader() {

            const type =
                document.getElementById('reportType').value;

            const titles = {
                STOCK: 'État des stocks',
                PEREMPTION: 'Rapport des péremptions',
                MOUVEMENTS: 'Rapport des mouvements'
            };

            const now = new Date();

            document.getElementById('printReportTitle').textContent =
                titles[type] || 'Rapport';

            document.getElementById('printDate').textContent =
                'Imprimé le ' +
                now.toLocaleDateString('fr-FR') +
                ' à ' +
                now.toLocaleTimeString(
                    'fr-FR',
                    { hour: '2-digit', minute: '2-digit' }
                );

            document.getElementById('printUser').textContent =
                'Par : ' + userName + ' (' + userRoleDisplay + ')';

        }


        window.addEventListener(
            'beforeprint',
            preparePrintHeader
        );


        /* ORIENTATION D'IMPRESSION (portrait / paysage) */

        function setPrintOrientation(orientation) {

            let style =
                document.getElementById('printOrientationStyle');

            if (!style) {

                style = document.createElement('style');

                style.id = 'printOrientationStyle';

                document.head.appendChild(style);

            }

            style.textContent =
                '@page { size: A4 ' + orientation + '; }';

            document.body.classList.remove(
                'print-portrait',
                'print-landscape'
            );

            document.body.classList.add(
                'print-' + orientation
            );

        }


        // Par défaut : paysage (aussi pour Ctrl+P)
        setPrintOrientation('landscape');


        function openPrintModal() {

            document
                .getElementById('printModal')
                .classList
                .add('show');

        }


        function closePrintModal() {

            document
                .getElementById('printModal')
                .classList
                .remove('show');

        }


        document
            .getElementById('printModalClose')
            .addEventListener(
                'click',
                closePrintModal
            );


        document
            .getElementById('printModal')
            .addEventListener(
                'click',
                function (event) {

                    if (event.target === this) {

                        closePrintModal();

                    }

                }
            );


        document
            .querySelectorAll('.orientation-option')
            .forEach(function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        setPrintOrientation(
                            this.dataset.orientation
                        );

                        closePrintModal();

                        setTimeout(function () {

                            window.print();

                        }, 150);

                    }
                );

            });


        document
            .getElementById('printButton')
            .addEventListener(
                'click',
                function () {

                    openPrintModal();

                }
            );


        /* =====================================================
           EVENEMENTS
        ===================================================== */

        document
            .getElementById('searchInput')
            .addEventListener(
                'input',
                applyFilters
            );


        document
            .getElementById('categoryFilter')
            .addEventListener(
                'change',
                applyFilters
            );


        document
            .getElementById('statusFilter')
            .addEventListener(
                'change',
                applyFilters
            );


        document
            .getElementById('reportType')
            .addEventListener(
                'change',
                generateReport
            );


        document
            .getElementById('refreshButton')
            .addEventListener(
                'click',
                refreshData
            );


        /* =====================================================
           DECONNEXION
        ===================================================== */

        document
            .getElementById('logoutButton')
            .addEventListener(
                'click',
                async function () {

                    try {

                        await fetch(
                            '/api/auth/logout',
                            {
                                method: 'POST',

                                headers: {
                                    'Authorization':
                                        'Bearer ' + token,

                                    'Accept':
                                        'application/json'
                                }
                            }
                        );

                    } catch (error) {

                        console.log(
                            'Déconnexion locale.'
                        );

                    }


                    localStorage.removeItem(
                        'pharma_token'
                    );

                    localStorage.removeItem(
                        'pharma_user'
                    );


                    window.location.href =
                        '/login';

                }
            );


        /* =====================================================
           INITIALISATION
        ===================================================== */

        async function initializePage() {

            try {

                await loadLots();

                await loadProducts();

                await loadMovements();

                calculateStatistics();

                generateReport();

            } catch (error) {

                console.error(error);

                showMessage(
                    'Erreur lors du chargement des rapports.',
                    'error'
                );

            }

        }


        initializePage();

    </script>

</body>

</html>
