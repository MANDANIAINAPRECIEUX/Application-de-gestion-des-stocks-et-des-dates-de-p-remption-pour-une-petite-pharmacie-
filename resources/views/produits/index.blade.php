@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/produits.css',
        'resources/js/pages/produits.js'
    ])
@endpush

@section('content')
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>Liste des produits</strong>
        </div>

        <div class="flex items-center gap-3">

            <input
                type="text"
                id="searchInput"
                class="search-box"
                placeholder="Rechercher par nom ou catégorie...">

            <button
                type="button"
                id="addProductButton"
                class="btn-green hidden">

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
                    <td colspan="9" class="text-center py-8">
                        Chargement des produits...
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


<!-- MODAL MODIFICATION -->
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


<!-- MODAL AJOUT -->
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
                    <input type="text" id="addUnite" required
                           placeholder="Ex : boîte, flacon..." class="form-input">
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


<!-- MODAL SUPPRESSION -->
<div id="deleteProductModal" class="modal hidden">

    <div class="delete-modal-content">

        <div class="modal-header">

            <div class="modal-title">Supprimer le produit</div>

            <button type="button" id="closeDeleteModal" class="modal-close">×</button>

        </div>

        <div class="delete-modal-body">

            <p style="margin:0; color:#444; font-size:14px;">
                Voulez-vous vraiment supprimer le produit :
            </p>

            <p id="deleteProductName"
               style="margin:8px 0 0; color:#222; font-size:17px; font-weight:700;">
            </p>

            <div class="delete-warning">
                ⚠️ Cette action peut également supprimer les lots associés.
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
