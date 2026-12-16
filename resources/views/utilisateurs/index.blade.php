@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/utilisateurs.css',
        'resources/js/pages/utilisateurs.js'
    ])
@endpush

@section('content')
<!-- COMPTEURS -->
<div class="stats-grid">

    <div class="stat-card border-green-600">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Total utilisateurs</p>
                <p id="countUsers" class="text-3xl font-bold text-green-700 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">compte(s)</p>
            </div>

            <div class="text-4xl">👥</div>

        </div>

    </div>

    <div class="stat-card border-blue-500">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Administrateurs</p>
                <p id="countAdmins" class="text-3xl font-bold text-blue-600 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">compte(s) ADMIN</p>
            </div>

            <div class="text-4xl">👑</div>

        </div>

    </div>

    <div class="stat-card border-gray-500">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm">Utilisateurs simples</p>
                <p id="countUsersSimple" class="text-3xl font-bold text-gray-600 mt-2">0</p>
                <p class="text-xs text-gray-400 mt-1">compte(s) USER</p>
            </div>

            <div class="text-4xl">👤</div>

        </div>

    </div>

</div>


<div id="messageContainer"></div>


<!-- TABLE -->
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>Liste des utilisateurs</strong>
        </div>

        <div class="card-tools">

            <input
                type="text"
                id="searchInput"
                class="search-box"
                placeholder="Rechercher par nom ou adresse email...">

            <button type="button" id="openAddModal" class="btn-green">
                + Ajouter
            </button>

        </div>

    </div>

    <div class="table-container">

        <table class="users-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="usersTableBody">

                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        Chargement des utilisateurs...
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
            <div class="modal-title">➕ Ajouter un utilisateur</div>
            <button type="button" id="closeAddModal" class="modal-close">&times;</button>
        </div>

        <form id="addUserForm">

            <div class="modal-body">

                <div class="form-group">
                    <label for="addName" class="form-label">Nom</label>
                    <input type="text" id="addName" class="form-input" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="addEmail" class="form-label">Adresse email</label>
                    <input type="email" id="addEmail" class="form-input" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="addPassword" class="form-label">Mot de passe</label>
                    <input type="password" id="addPassword" class="form-input" required minlength="8">
                    <p class="form-hint">Minimum 8 caractères.</p>
                </div>

                <div class="form-group">
                    <label for="addRole" class="form-label">Rôle</label>
                    <select id="addRole" class="form-input" required>
                        <option value="USER">👤 Utilisateur</option>
                        <option value="ADMIN">👑 Administrateur</option>
                    </select>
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
            <div class="modal-title">✏️ Modifier un utilisateur</div>
            <button type="button" id="closeEditModal" class="modal-close">&times;</button>
        </div>

        <form id="editUserForm">

            <div class="modal-body">

                <input type="hidden" id="editUserId">

                <div class="form-group">
                    <label for="editName" class="form-label">Nom</label>
                    <input type="text" id="editName" class="form-input" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="editEmail" class="form-label">Adresse email</label>
                    <input type="email" id="editEmail" class="form-input" required maxlength="255">
                </div>

                <div class="form-group">
                    <label for="editPassword" class="form-label">Nouveau mot de passe</label>
                    <input type="password" id="editPassword" class="form-input" minlength="8"
                           placeholder="Laisser vide pour conserver l'ancien">
                    <p class="form-hint">
                        Laissez vide si vous ne souhaitez pas modifier le mot de passe.
                    </p>
                </div>

                <div class="form-group">
                    <label for="editRole" class="form-label">Rôle</label>
                    <select id="editRole" class="form-input" required>
                        <option value="USER">👤 Utilisateur</option>
                        <option value="ADMIN">👑 Administrateur</option>
                    </select>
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
            <div class="modal-title">🗑️ Supprimer un utilisateur</div>
            <button type="button" id="closeDeleteModal" class="modal-close">&times;</button>
        </div>

        <div class="delete-modal-body">

            <div class="delete-warning">

                <strong>⚠️ Attention</strong>
                <br>

                Cette action supprimera définitivement ce compte.

            </div>

            <p class="text-gray-700 text-base">
                Voulez-vous vraiment supprimer l'utilisateur :
            </p>

            <p id="deleteUserName" class="font-bold text-gray-900 text-lg mt-2"></p>

            <input type="hidden" id="deleteUserId">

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
