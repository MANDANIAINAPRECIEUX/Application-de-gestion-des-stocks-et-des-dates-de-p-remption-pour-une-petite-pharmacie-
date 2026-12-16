@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/lots.css',
        'resources/js/pages/lots.js'
    ])
@endpush

@section('content')
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>Liste des lots</strong>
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

        <table class="lots-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Produit</th>
                    <th>Fournisseur</th>
                    <th>Numéro de lot</th>
                    <th>Quantité</th>
                    <th>Date de péremption</th>
                    <th>Statut</th>
                    <th id="actionsHeader">Actions</th>
                </tr>

            </thead>

            <tbody id="lotsTableBody">

                <tr>
                    <td colspan="8" class="text-center py-8">
                        Chargement...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</section>
@endsection

@section('modals')
<!-- MESSAGE -->
<div id="message" class="message">

    <span id="messageIcon" class="message-icon"></span>
    <span id="messageText" class="message-text"></span>

</div>


<!-- POPUP AJOUT LOT -->
<div id="addLotModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">Ajouter un lot</div>

            <button type="button" id="closeAddLotModal" class="modal-close">×</button>

        </div>

        <form id="addLotForm">

            <div class="modal-body">

                <div class="form-group">
                    <label for="addProduitId" class="form-label">Produit</label>
                    <select id="addProduitId" class="form-input" required>
                        <option value="">Sélectionner un produit</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="addFournisseurId" class="form-label">Fournisseur</label>
                    <select id="addFournisseurId" class="form-input" required>
                        <option value="">Sélectionner un fournisseur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="addNumeroLot" class="form-label">Numéro de lot</label>
                    <input type="text" id="addNumeroLot" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="addQuantite" class="form-label">Quantité</label>
                    <input type="number" id="addQuantite" class="form-input" min="0" required>
                </div>

                <div class="form-group">
                    <label for="addDatePeremption" class="form-label">Date de péremption</label>
                    <input type="date" id="addDatePeremption" class="form-input" required>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button" id="cancelAddLotModal" class="btn-cancel">Annuler</button>

                <button type="submit" class="btn-green">Enregistrer</button>

            </div>

        </form>

    </div>

</div>


<!-- POPUP MODIFICATION LOT -->
<div id="editLotModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">Modifier le lot</div>

            <button type="button" id="closeEditLotModal" class="modal-close">×</button>

        </div>

        <form id="editLotForm">

            <div class="modal-body">

                <input type="hidden" id="editLotId">

                <div class="form-group">
                    <label for="editProduitId" class="form-label">Produit</label>
                    <select id="editProduitId" class="form-input" required>
                        <option value="">Sélectionner un produit</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editFournisseurId" class="form-label">Fournisseur</label>
                    <select id="editFournisseurId" class="form-input" required>
                        <option value="">Sélectionner un fournisseur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editNumeroLot" class="form-label">Numéro de lot</label>
                    <input type="text" id="editNumeroLot" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="editQuantite" class="form-label">Quantité</label>
                    <input type="number" id="editQuantite" class="form-input" min="0" required>
                </div>

                <div class="form-group">
                    <label for="editDatePeremption" class="form-label">Date de péremption</label>
                    <input type="date" id="editDatePeremption" class="form-input" required>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button" id="cancelEditLotModal" class="btn-cancel">Annuler</button>

                <button type="submit" class="btn-green">Enregistrer</button>

            </div>

        </form>

    </div>

</div>


<!-- POPUP SUPPRESSION -->
<div id="deleteLotModal" class="modal hidden">

    <div class="delete-modal-content">

        <div class="modal-header">

            <div class="modal-title">Supprimer le lot</div>

            <button type="button" id="closeDeleteLotModal" class="modal-close">×</button>

        </div>

        <div class="delete-modal-body">

            <p class="text-gray-700 text-base">
                Voulez-vous vraiment supprimer le lot :
            </p>

            <p id="deleteLotName" class="font-bold text-gray-900 text-lg mt-2"></p>

            <div class="delete-warning">
                Cette action est irréversible.
            </div>

            <div class="flex justify-end gap-3 mt-6">

                <button type="button" id="cancelDeleteLotModal" class="btn-cancel">
                    Annuler
                </button>

                <button type="button"
                        id="confirmDeleteLotButton"
                        class="action-button delete-button"
                        style="margin-left: 0; padding: 10px 15px;">
                    Supprimer
                </button>

            </div>

        </div>

    </div>

</div>
@endsection
