@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/alertes.css',
        'resources/js/pages/alertes.js'
    ])
@endpush

@section('content')
<!-- COMPTEURS -->
<div class="stats-grid">

    <div class="stat-card warn">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Stock faible</p>
                <p id="countStockFaible" class="text-3xl font-bold text-yellow-600 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">lot(s) concerné(s)</p>
            </div>

            <div class="text-4xl">⚠️</div>

        </div>

    </div>

    <div class="stat-card soon">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Péremption proche</p>
                <p id="countPeremption" class="text-3xl font-bold text-orange-600 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">lot(s) concerné(s)</p>
            </div>

            <div class="text-4xl">🕐</div>

        </div>

    </div>

    <div class="stat-card danger">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Lots périmés</p>
                <p id="countPerimes" class="text-3xl font-bold text-red-600 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">lot(s) concerné(s)</p>
            </div>

            <div class="text-4xl">❌</div>

        </div>

    </div>

</div>


<div id="messageContainer"></div>


<!-- LISTE -->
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

            <select id="typeFilter" class="search-box">
                <option value="TOUS">Toutes les alertes</option>
                <option value="STOCK_FAIBLE">⚠️ Stock faible</option>
                <option value="PEREMPTION_PROCHE">🕐 Péremption proche</option>
                <option value="PRODUIT_PERIME">❌ Produit périmé</option>
            </select>

            <button type="button" id="refreshButton" class="btn-green">
                🔄 Actualiser
            </button>

        </div>

    </div>

    <div class="table-container">

        <table class="alerts-table">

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
                    <td colspan="7" class="text-center py-8 text-gray-500">
                        Chargement des alertes...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</section>
@endsection

@section('modals')
<div id="detailsModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">👁️ Détails de l'alerte</div>

            <button type="button" id="closeDetailsModal" class="modal-close">&times;</button>

        </div>

        <div id="detailsContent" class="modal-body"></div>

        <div class="modal-footer">

            <button type="button" id="cancelDetailsModal" class="btn-cancel">
                Fermer
            </button>

        </div>

    </div>

</div>
@endsection
