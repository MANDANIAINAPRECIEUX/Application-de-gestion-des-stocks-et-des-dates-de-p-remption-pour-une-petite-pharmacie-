@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/rapports.css',
        'resources/js/pages/rapports.js'
    ])
@endpush

@section('content')
<!-- EN-TETE IMPRESSION (visible uniquement à l'impression) -->
<div class="print-header">

    <div class="print-brand">

        <img src="/images/pharma-logo.png" alt="Pharma Stock" class="print-logo">

        <div>
            <div class="print-pharmacy-name">PHARMA STOCK</div>
            <div class="print-pharmacy-subtitle">Gestion de pharmacie</div>
        </div>

    </div>

    <div class="print-meta">

        <div id="printReportTitle" class="print-report-title">État des stocks</div>
        <div id="printDate" class="print-date"></div>
        <div id="printUser" class="print-date"></div>

    </div>

</div>


<!-- STATISTIQUES -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-label">Total produits</div>
        <div id="totalProducts" class="stat-value">0</div>
        <div class="stat-description">Produits enregistrés</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Valeur du stock</div>
        <div id="stockValue" class="stat-value">0 Ar</div>
        <div class="stat-description">Valeur totale estimée</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Stock faible</div>
        <div id="lowStock" class="stat-value">0</div>
        <div class="stat-description">Produits sous le seuil</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Péremptions proches</div>
        <div id="nearExpiry" class="stat-value">0</div>
        <div class="stat-description">Dans les 90 prochains jours</div>
    </div>

</div>


<!-- RAPPORT -->
<div class="content-card">

    <div class="card-header">

        <div>

            <div class="card-title">État des stocks</div>

            <div class="card-subtitle">
                Consultez la situation actuelle des produits et des lots
            </div>

        </div>

        <div class="header-actions">

            <button type="button" class="btn-secondary" id="refreshButton">
                ↻ Actualiser
            </button>

            <button type="button" class="btn-green" id="printButton">
                🖨 Imprimer
            </button>

        </div>

    </div>


    <!-- FILTRES -->
    <div class="filters">

        <input type="text" id="searchInput" class="search-box"
               placeholder="Rechercher un produit, une catégorie ou un lot...">

        <select id="categoryFilter" class="filter-select">
            <option value="">Toutes les catégories</option>
        </select>

        <select id="statusFilter" class="filter-select">
            <option value="">Tous les statuts</option>
            <option value="NORMAL">Stock normal</option>
            <option value="FAIBLE">Stock faible</option>
            <option value="RUPTURE">Rupture</option>
        </select>

        <select id="reportType" class="filter-select">
            <option value="STOCK">État du stock</option>
            <option value="PEREMPTION">Péremptions</option>
            <option value="MOUVEMENTS">Mouvements</option>
        </select>

    </div>


    <!-- TABLE STOCK -->
    <div id="stockReport" class="table-container">

        <table class="report-table">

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
    <div id="expiryReport" class="table-container" style="display:none;">

        <table class="report-table">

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
    <div id="movementReport" class="table-container" style="display:none;">

        <table class="report-table">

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
    <div id="emptyState" class="empty-state" style="display:none;">

        <div class="empty-icon">📊</div>

        Aucun résultat trouvé.

    </div>

</div>
@endsection

@section('modals')
<!-- CHOIX ORIENTATION IMPRESSION -->
<div id="printModal" class="print-modal">

    <div class="print-modal-box">

        <div class="print-modal-header">

            <span>Imprimer le rapport</span>

            <button type="button" id="printModalClose" class="print-modal-close">×</button>

        </div>

        <div class="print-modal-body">

            <p class="print-modal-text">
                Choisissez l'orientation de la page :
            </p>

            <div class="orientation-options">

                <button type="button" class="orientation-option" data-orientation="portrait">
                    <span class="orientation-icon portrait"></span>
                    <strong>Portrait</strong>
                    <small>Vertical</small>
                </button>

                <button type="button" class="orientation-option" data-orientation="landscape">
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


<!-- MESSAGE -->
<div id="message" class="message">

    <span id="messageIcon" class="message-icon"></span>
    <span id="messageText" class="message-text"></span>

</div>
@endsection
