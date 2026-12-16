@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/mouvements.css',
        'resources/js/pages/mouvements.js'
    ])
@endpush

@section('content')
<div id="messageContainer"></div>

<section class="content-card">

    <div class="card-header">

        <div>
            <strong>Liste des mouvements</strong>
        </div>

        <div class="flex items-center gap-3">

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

        <table class="movements-table">

            <thead>
                <tr>
                    <th>ID</th>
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
@endsection

@section('modals')
<!-- AJOUT -->
<div id="addModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">
            <div class="modal-title">➕ Ajouter un mouvement</div>
            <button type="button" id="closeAddModal" class="modal-close">&times;</button>
        </div>

        <form id="addMovementForm">

            <div class="modal-body">

                <div class="form-group">
                    <label class="form-label" for="addLot">Lot</label>
                    <select id="addLot" class="form-input" required></select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="addType">Type</label>
                    <select id="addType" class="form-input" required>
                        <option value="ENTREE">Entrée</option>
                        <option value="SORTIE">Sortie</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="addQuantite">Quantité</label>
                    <input type="number" id="addQuantite" class="form-input" min="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="addDate">Date du mouvement</label>
                    <input type="date" id="addDate" class="form-input" required>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" id="cancelAddModal" class="btn-cancel">Annuler</button>
                <button type="submit" id="addSubmitButton" class="btn-green">Ajouter</button>
            </div>

        </form>

    </div>

</div>


<!-- MODIFICATION -->
<div id="editModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">
            <div class="modal-title">✏️ Modifier un mouvement</div>
            <button type="button" id="closeEditModal" class="modal-close">&times;</button>
        </div>

        <form id="editMovementForm">

            <div class="modal-body">

                <input type="hidden" id="editMovementId">

                <div class="form-group">
                    <label class="form-label" for="editLot">Lot</label>
                    <select id="editLot" class="form-input" required></select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editType">Type</label>
                    <select id="editType" class="form-input" required>
                        <option value="ENTREE">Entrée</option>
                        <option value="SORTIE">Sortie</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editQuantite">Quantité</label>
                    <input type="number" id="editQuantite" class="form-input" min="1" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="editDate">Date du mouvement</label>
                    <input type="date" id="editDate" class="form-input" required>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" id="cancelEditModal" class="btn-cancel">Annuler</button>
                <button type="submit" id="editSubmitButton" class="btn-green">Enregistrer</button>
            </div>

        </form>

    </div>

</div>


<!-- SUPPRESSION -->
<div id="deleteModal" class="modal hidden">

    <div class="delete-modal-content">

        <div class="modal-header">
            <div class="modal-title">🗑️ Supprimer un mouvement</div>
            <button type="button" id="closeDeleteModal" class="modal-close">&times;</button>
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

            <p id="deleteMovementName" class="font-bold text-gray-900 text-lg mt-2"></p>

            <input type="hidden" id="deleteMovementId">

            <div class="flex justify-end gap-3 mt-6">

                <button type="button" id="cancelDeleteModal" class="btn-cancel">
                    Annuler
                </button>

                <button type="button" id="confirmDeleteButton" class="btn-danger">
                    Supprimer
                </button>

            </div>

        </div>

    </div>

</div>
@endsection
