/* =====================================================
   PAGE FOURNISSEURS
===================================================== */

/* ---------- VERIFICATION AUTHENTIFICATION ---------- */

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

        if (event.persisted) {
            window.location.reload();
        }

    });

})();


/* ---------- AUTH ---------- */

const token = localStorage.getItem('pharma_token');
const savedUser = localStorage.getItem('pharma_user');

let isAdmin = false;
let currentUser = null;
let suppliers = [];

if (!token) {
    window.location.href = '/login';
}


/* ---------- UTILISATEUR CONNECTE ---------- */

if (savedUser) {

    try {
        currentUser = JSON.parse(savedUser);
    } catch (error) {
        currentUser = null;
    }

    if (currentUser) {

        const userDisplayName =
            currentUser.nom ??
            currentUser.name ??
            currentUser.email ??
            'Utilisateur';

        const roleLabel =
            String(currentUser.role ?? '').toUpperCase() === 'ADMIN'
                ? 'Administrateur'
                : 'Employé';

        document.getElementById('userName').textContent = userDisplayName;
        document.getElementById('userRole').textContent = roleLabel;
        document.getElementById('sidebarUserName').textContent = userDisplayName;
        document.getElementById('sidebarUserRole').textContent = roleLabel;

        document.getElementById('headerUserAvatar').textContent =
            String(userDisplayName).charAt(0).toUpperCase();

        if (String(currentUser.role ?? '').toUpperCase() === 'ADMIN') {

            isAdmin = true;

            document.getElementById('usersMenu').classList.remove('hidden');
            document.getElementById('addSupplierButton').classList.remove('hidden');
            document.getElementById('actionsHeader').classList.remove('hidden');

        }

    }

}


/* ---------- ELEMENTS ---------- */

const tableBody = document.getElementById('suppliersTableBody');
const searchInput = document.getElementById('searchInput');


/* ---------- MESSAGE POPUP ---------- */

let messageTimeout = null;

function showMessage(message, type = 'success') {

    const messageBox = document.getElementById('message');
    const messageIcon = document.getElementById('messageIcon');
    const messageText = document.getElementById('messageText');

    if (!messageBox || !messageIcon || !messageText) {
        return;
    }

    messageText.textContent = message;

    messageBox.classList.remove('success', 'error', 'delete');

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


/* ---------- ESCAPE HTML ---------- */

function escapeHtml(value) {

    const div = document.createElement('div');
    div.textContent = value ?? '';

    return div.innerHTML;

}


/* ---------- SESSION EXPIREE ---------- */

function redirectToLogin() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.href = '/login';

}


/* ---------- AFFICHAGE FOURNISSEURS ---------- */

function displaySuppliers(suppliersToDisplay) {

    const columnCount = isAdmin ? 5 : 4;

    if (suppliersToDisplay.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="${columnCount}" class="text-center py-8">
                    Aucun fournisseur trouvé.
                </td>
            </tr>
        `;

        return;

    }

    tableBody.innerHTML = suppliersToDisplay
        .map(function (supplier, index) {

            let actionsColumn = '';

            if (isAdmin) {

                const safeName = String(supplier.nom ?? '')
                    .replace(/\\/g, '\\\\')
                    .replace(/'/g, "\\'")
                    .replace(/"/g, '&quot;');

                actionsColumn = `
                    <td>

                        <button
                            type="button"
                            onclick="editSupplier(${Number(supplier.id)})"
                            class="action-button edit-button">

                            <span class="action-text">Modifier</span>

                            <img
                                src="/images/actions/modifier.png"
                                alt="Modifier"
                                class="action-icon">

                        </button>

                        <button
                            type="button"
                            onclick="deleteSupplier(${Number(supplier.id)}, '${safeName}')"
                            class="action-button delete-button">

                            <span class="action-text">Supprimer</span>

                            <img
                                src="/images/actions/supprimer.png"
                                alt="Supprimer"
                                class="action-icon">

                        </button>

                    </td>
                `;

            }

            return `
                <tr>

                    <td>${index + 1}</td>

                    <td style="font-weight:700; color:#333;">
                        ${escapeHtml(supplier.nom ?? 'N/A')}
                    </td>

                    <td>${escapeHtml(supplier.contact ?? 'N/A')}</td>

                    <td>${escapeHtml(supplier.adresse ?? 'N/A')}</td>

                    ${actionsColumn}

                </tr>
            `;

        })
        .join('');

}


/* ---------- MODIFIER FOURNISSEUR : OUVRIR ---------- */

async function editSupplier(supplierId) {

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent modifier un fournisseur.',
            'error'
        );
        return;
    }

    try {

        const response = await fetch(`/api/fournisseurs/${supplierId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger le fournisseur');
        }

        const data = await response.json();
        const supplier = data.data ?? data;

        document.getElementById('editSupplierId').value = supplier.id;
        document.getElementById('editNom').value = supplier.nom ?? '';
        document.getElementById('editContact').value = supplier.contact ?? '';
        document.getElementById('editAdresse').value = supplier.adresse ?? '';

        const modal = document.getElementById('editSupplierModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

    } catch (error) {

        console.error('Erreur de chargement :', error);

        showMessage(
            'Impossible de charger les informations du fournisseur.',
            'error'
        );

    }

}


/* ---------- MODIFIER FOURNISSEUR : FERMER ---------- */

function closeEditModal() {

    const modal = document.getElementById('editSupplierModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('closeEditModal')
    .addEventListener('click', closeEditModal);

document.getElementById('cancelEditModal')
    .addEventListener('click', closeEditModal);


/* ---------- MODIFIER FOURNISSEUR : ENREGISTRER ---------- */

document.getElementById('editSupplierForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        if (!isAdmin) {
            showMessage(
                'Accès refusé : seuls les administrateurs peuvent modifier un fournisseur.',
                'error'
            );
            return;
        }

        const supplierId = document.getElementById('editSupplierId').value;

        const supplierData = {
            nom: document.getElementById('editNom').value.trim(),
            contact: document.getElementById('editContact').value.trim(),
            adresse: document.getElementById('editAdresse').value.trim()
        };

        try {

            const response = await fetch(`/api/fournisseurs/${supplierId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(supplierData)
            });

            if (response.status === 401) {
                redirectToLogin();
                return;
            }

            const data = await response.json();

            if (response.status === 403) {
                showMessage(
                    'Accès refusé : seuls les administrateurs peuvent modifier un fournisseur.',
                    'error'
                );
                return;
            }

            if (!response.ok) {
                showMessage(
                    data.message ?? 'Impossible de modifier le fournisseur.',
                    'error'
                );
                return;
            }

            closeEditModal();

            showMessage(
                data.message ?? 'Fournisseur modifié avec succès.',
                'success'
            );

            await loadSuppliers();

        } catch (error) {

            console.error('Erreur de modification :', error);

            showMessage(
                'Impossible de contacter le serveur Laravel.',
                'error'
            );

        }

    });


/* ---------- SUPPRIMER FOURNISSEUR : OUVRIR ---------- */

function deleteSupplier(supplierId, supplierName) {

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent supprimer un fournisseur.',
            'error'
        );
        return;
    }

    const modal = document.getElementById('deleteSupplierModal');

    document.getElementById('deleteSupplierName').textContent = supplierName;

    modal.dataset.supplierId = supplierId;

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}


/* ---------- SUPPRIMER FOURNISSEUR : FERMER ---------- */

function closeDeleteModal() {

    const modal = document.getElementById('deleteSupplierModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('closeDeleteModal')
    .addEventListener('click', closeDeleteModal);

document.getElementById('cancelDeleteModal')
    .addEventListener('click', closeDeleteModal);


/* ---------- SUPPRIMER FOURNISSEUR : CONFIRMER ---------- */

document.getElementById('confirmDeleteButton')
    .addEventListener('click', async function () {

        const modal = document.getElementById('deleteSupplierModal');
        const supplierId = modal.dataset.supplierId;

        if (!supplierId) {
            closeDeleteModal();
            showMessage('Fournisseur introuvable.', 'error');
            return;
        }

        try {

            const response = await fetch(`/api/fournisseurs/${supplierId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.status === 401) {
                redirectToLogin();
                return;
            }

            const data = await response.json();

            if (response.status === 403) {
                closeDeleteModal();
                showMessage(
                    'Accès refusé : seuls les administrateurs peuvent supprimer un fournisseur.',
                    'error'
                );
                return;
            }

            if (!response.ok) {
                closeDeleteModal();
                showMessage(
                    data.message ?? 'Impossible de supprimer le fournisseur.',
                    'error'
                );
                return;
            }

            closeDeleteModal();

            modal.dataset.supplierId = '';

            showMessage(
                data.message ?? 'Fournisseur supprimé avec succès.',
                'delete'
            );

            await loadSuppliers();

        } catch (error) {

            console.error('Erreur de suppression :', error);

            closeDeleteModal();

            showMessage(
                'Impossible de contacter le serveur Laravel.',
                'error'
            );

        }

    });


/* ---------- AJOUTER FOURNISSEUR ---------- */

const addSupplierModal = document.getElementById('addSupplierModal');
const addSupplierForm = document.getElementById('addSupplierForm');

function closeAddModal() {

    addSupplierModal.classList.add('hidden');
    addSupplierModal.classList.remove('flex');

}

document.getElementById('addSupplierButton')
    .addEventListener('click', function () {

        addSupplierForm.reset();

        addSupplierModal.classList.remove('hidden');
        addSupplierModal.classList.add('flex');

    });

document.getElementById('closeAddModal')
    .addEventListener('click', closeAddModal);

document.getElementById('cancelAddModal')
    .addEventListener('click', closeAddModal);


/* ---------- ENREGISTRER NOUVEAU FOURNISSEUR ---------- */

addSupplierForm.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent ajouter un fournisseur.',
            'error'
        );
        return;
    }

    const supplierData = {
        nom: document.getElementById('addNom').value.trim(),
        contact: document.getElementById('addContact').value.trim(),
        adresse: document.getElementById('addAdresse').value.trim()
    };

    try {

        const response = await fetch('/api/fournisseurs', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(supplierData)
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        const data = await response.json();

        if (response.status === 403) {
            showMessage(
                'Accès refusé : seuls les administrateurs peuvent ajouter un fournisseur.',
                'error'
            );
            return;
        }

        if (!response.ok) {
            showMessage(
                data.message ?? 'Impossible d’ajouter le fournisseur.',
                'error'
            );
            return;
        }

        closeAddModal();
        addSupplierForm.reset();

        showMessage(
            data.message ?? 'Fournisseur ajouté avec succès.',
            'success'
        );

        await loadSuppliers();

    } catch (error) {

        console.error('Erreur lors de l’ajout :', error);

        showMessage(
            'Impossible de contacter le serveur Laravel.',
            'error'
        );

    }

});


/* ---------- CHARGER FOURNISSEURS ---------- */

async function loadSuppliers() {

    try {

        const response = await fetch('/api/fournisseurs', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        if (!response.ok) {
            throw new Error('Erreur lors du chargement des fournisseurs');
        }

        const data = await response.json();

        suppliers = Array.isArray(data) ? data : (data.data ?? []);

        displaySuppliers(suppliers);

    } catch (error) {

        console.error('Erreur :', error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center px-6 py-8 text-red-600">
                    Impossible de charger les fournisseurs.
                </td>
            </tr>
        `;

    }

}


/* ---------- RECHERCHE ---------- */

searchInput.addEventListener('input', function () {

    const searchTerm = this.value.toLowerCase().trim();

    const filteredSuppliers = suppliers.filter(function (supplier) {

        const nom = String(supplier.nom ?? '').toLowerCase();
        const contact = String(supplier.contact ?? '').toLowerCase();
        const adresse = String(supplier.adresse ?? '').toLowerCase();

        return (
            nom.includes(searchTerm) ||
            contact.includes(searchTerm) ||
            adresse.includes(searchTerm)
        );

    });

    displaySuppliers(filteredSuppliers);

});


/* ---------- FONCTIONS APPELEES PAR onclick="..." ----------
   Vite charge ce fichier comme un module : les fonctions doivent
   être rendues globales pour que les boutons du tableau marchent. */

window.editSupplier = editSupplier;
window.deleteSupplier = deleteSupplier;


/* ---------- CHARGEMENT INITIAL ---------- */

loadSuppliers();
