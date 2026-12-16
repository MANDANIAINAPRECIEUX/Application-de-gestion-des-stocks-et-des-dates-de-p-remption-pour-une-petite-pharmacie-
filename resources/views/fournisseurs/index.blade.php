@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/fournisseurs.css',
        'resources/js/pages/fournisseurs.js'
    ])
@endpush

@section('content')
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>Liste des fournisseurs</strong>
        </div>

        <div class="flex items-center gap-3">

            <input
                type="text"
                id="searchInput"
                class="search-box"
                placeholder="Rechercher un fournisseur...">

            <button
                type="button"
                id="addSupplierButton"
                class="btn-green hidden">

                + Ajouter

            </button>

        </div>

    </div>


    <div class="table-container">

        <table class="supplier-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Adresse</th>
                    <th id="actionsHeader" class="hidden">Actions</th>
                </tr>

            </thead>

            <tbody id="suppliersTableBody">

                <tr>
                    <td colspan="5" class="text-center py-8">
                        Chargement des fournisseurs...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</section>
@endsection

@section('modals')
<!-- MESSAGE -->
<div id="message">

    <span id="messageIcon" class="message-icon"></span>
    <span id="messageText" class="message-text"></span>

</div>


<!-- MODAL AJOUT -->
<div id="addSupplierModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">Ajouter un fournisseur</div>

            <button type="button" id="closeAddModal" class="modal-close">×</button>

        </div>

        <form id="addSupplierForm">

            <div class="modal-body">

                <div class="form-group">
                    <label for="addNom" class="form-label">Nom du fournisseur</label>
                    <input type="text" id="addNom" required class="form-input">
                </div>

                <div class="form-group">
                    <label for="addContact" class="form-label">Contact</label>
                    <input type="text" id="addContact" required
                           placeholder="Téléphone ou email" class="form-input">
                </div>

                <div class="form-group">
                    <label for="addAdresse" class="form-label">Adresse</label>
                    <input type="text" id="addAdresse" required
                           placeholder="Adresse du fournisseur" class="form-input">
                </div>

            </div>

            <div class="modal-footer">

                <button type="button" id="cancelAddModal" class="btn-cancel">Annuler</button>

                <button type="submit" class="btn-green">Ajouter</button>

            </div>

        </form>

    </div>

</div>


<!-- MODAL MODIFICATION -->
<div id="editSupplierModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">Modifier le fournisseur</div>

            <button type="button" id="closeEditModal" class="modal-close">×</button>

        </div>

        <form id="editSupplierForm">

            <div class="modal-body">

                <input type="hidden" id="editSupplierId">

                <div class="form-group">
                    <label for="editNom" class="form-label">Nom du fournisseur</label>
                    <input type="text" id="editNom" required class="form-input">
                </div>

                <div class="form-group">
                    <label for="editContact" class="form-label">Contact</label>
                    <input type="text" id="editContact" required class="form-input">
                </div>

                <div class="form-group">
                    <label for="editAdresse" class="form-label">Adresse</label>
                    <input type="text" id="editAdresse" required class="form-input">
                </div>

            </div>

            <div class="modal-footer">

                <button type="button" id="cancelEditModal" class="btn-cancel">Annuler</button>

                <button type="submit" class="btn-green">Enregistrer</button>

            </div>

        </form>

    </div>

</div>


<!-- MODAL SUPPRESSION -->
<div id="deleteSupplierModal" class="modal hidden">

    <div class="delete-modal-content">

        <div class="modal-header">

            <div class="modal-title">Supprimer le fournisseur</div>

            <button type="button" id="closeDeleteModal" class="modal-close">×</button>

        </div>

        <div class="delete-modal-body">

            <p style="margin:0; color:#444; font-size:14px;">
                Voulez-vous vraiment supprimer le fournisseur :
            </p>

            <p id="deleteSupplierName"
               style="margin:8px 0 0; color:#222; font-size:17px; font-weight:700;">
            </p>

            <div class="delete-warning">
                ⚠️ Cette action est définitive.
            </div>

            <div class="modal-footer" style="padding:15px 0 0; border-top:none;">

                <button type="button" id="cancelDeleteModal" class="btn-cancel">
                    Annuler
                </button>

                <button type="button"
                        id="confirmDeleteButton"
                        class="delete-button action-button"
                        style="margin-left:0; padding:10px 15px;">
                    Supprimer
                </button>

            </div>

        </div>

    </div>

</div>
@endsection
