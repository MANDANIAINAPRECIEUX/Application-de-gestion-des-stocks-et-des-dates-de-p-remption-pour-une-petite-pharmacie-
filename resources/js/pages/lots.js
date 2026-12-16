/* =====================================================
   PAGE LOTS
===================================================== */

/* ---------- VARIABLES ---------- */

let currentUser = null;
let lots = [];
let products = [];
let suppliers = [];


/* ---------- AUTHENTIFICATION ---------- */

function getToken() {
    return localStorage.getItem('pharma_token');
}

function forceLogout() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    currentUser = null;

    window.location.replace('/login');

}

function checkAuthentication() {

    if (!getToken()) {
        forceLogout();
        return false;
    }

    return true;

}

window.addEventListener('pageshow', function () {

    if (!getToken()) {
        forceLogout();
    }

});


/* ---------- ROLE ---------- */

function isAdmin() {
    return currentUser?.role === 'ADMIN';
}


/* ---------- INTERFACE SELON LE ROLE ----------
   (le nom, le rôle et le menu Utilisateurs sont déjà gérés
    par public/js/layout.js) */

function updateUserInterface() {

    const addButton = document.getElementById('addLotButton');
    const actionsHeader = document.getElementById('actionsHeader');

    if (isAdmin()) {
        addButton.style.display = 'inline-block';
        actionsHeader.style.display = 'table-cell';
    } else {
        addButton.style.display = 'none';
        actionsHeader.style.display = 'none';
    }

    renderLots(lots);

}


/* ---------- MESSAGE ---------- */

let messageTimeout = null;

function showMessage(message, type = 'success') {

    const messageBox = document.getElementById('message');
    const messageIcon = document.getElementById('messageIcon');
    const messageText = document.getElementById('messageText');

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


/* ---------- API ---------- */

async function apiRequest(url, options = {}) {

    const currentToken = getToken();

    if (!currentToken) {
        forceLogout();
        return null;
    }

    const headers = {
        Accept: 'application/json',
        Authorization: `Bearer ${currentToken}`,
        ...(options.headers || {})
    };

    if (options.body) {
        headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, {
        ...options,
        headers
    });

    if (response.status === 401) {
        forceLogout();
        return null;
    }

    return response;

}


/* ---------- SECURITE ---------- */

function escapeHtml(value) {

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}

function escapeJs(value) {

    return String(value)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, '\\n')
        .replace(/\r/g, '\\r');

}


/* ---------- PRODUITS ---------- */

async function loadProducts() {

    try {

        const response = await apiRequest('/api/produits');

        if (!response) {
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger les produits.');
        }

        const data = await response.json();

        if (Array.isArray(data)) {
            products = data;
        } else if (data && Array.isArray(data.data)) {
            products = data.data;
        } else {
            products = [];
        }

        fillProductSelects();

    } catch (error) {

        console.error('Erreur produits :', error);

    }

}

function fillProductSelects() {

    const selects = [
        document.getElementById('addProduitId'),
        document.getElementById('editProduitId')
    ];

    selects.forEach(function (select) {

        if (!select) {
            return;
        }

        select.innerHTML = `
            <option value="">Sélectionner un produit</option>
        `;

        products.forEach(function (product) {

            const option = document.createElement('option');

            option.value = product.id;
            option.textContent = product.nom;

            select.appendChild(option);

        });

    });

}


/* ---------- FOURNISSEURS ---------- */

async function loadSuppliers() {

    try {

        const response = await apiRequest('/api/fournisseurs');

        if (!response) {
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger les fournisseurs.');
        }

        const data = await response.json();

        if (Array.isArray(data)) {
            suppliers = data;
        } else if (data && Array.isArray(data.data)) {
            suppliers = data.data;
        } else {
            suppliers = [];
        }

        fillSupplierSelects();

    } catch (error) {

        console.error('Erreur fournisseurs :', error);

    }

}

function fillSupplierSelects() {

    const selects = [
        document.getElementById('addFournisseurId'),
        document.getElementById('editFournisseurId')
    ];

    selects.forEach(function (select) {

        if (!select) {
            return;
        }

        select.innerHTML = `
            <option value="">Sélectionner un fournisseur</option>
        `;

        suppliers.forEach(function (supplier) {

            const option = document.createElement('option');

            option.value = supplier.id;
            option.textContent = supplier.nom;

            select.appendChild(option);

        });

    });

}


/* ---------- CHARGER LOTS ---------- */

async function loadLots() {

    try {

        const response = await apiRequest('/api/lots');

        if (!response) {
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger les lots.');
        }

        const data = await response.json();

        if (Array.isArray(data)) {
            lots = data;
        } else if (data && Array.isArray(data.data)) {
            lots = data.data;
        } else {
            lots = [];
        }

        renderLots(lots);

    } catch (error) {

        console.error(error);

        const colspan = isAdmin() ? 8 : 7;

        document.getElementById('lotsTableBody').innerHTML = `
            <tr>
                <td colspan="${colspan}" class="text-center py-8 text-red-600">
                    Impossible de charger les lots.
                </td>
            </tr>
        `;

    }

}


/* ---------- AFFICHER LOTS ---------- */

function renderLots(list) {

    const tbody = document.getElementById('lotsTableBody');
    const actionsHeader = document.getElementById('actionsHeader');

    tbody.innerHTML = '';

    actionsHeader.style.display = isAdmin() ? 'table-cell' : 'none';

    if (!list || list.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="${isAdmin() ? 8 : 7}"
                    class="text-center py-8 text-gray-500">
                    Aucun lot trouvé.
                </td>
            </tr>
        `;

        return;

    }

    list.forEach(function (lot, index) {

        const row = document.createElement('tr');

        const productName = lot.produit?.nom ?? 'N/A';
        const supplierName = lot.fournisseur?.nom ?? 'N/A';

        const expiryDate = lot.date_peremption
            ? new Date(lot.date_peremption)
            : null;

        let statusText = 'Valide';
        let statusClass = 'text-green-700 bg-green-100';

        if (expiryDate) {

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const diff = expiryDate.getTime() - today.getTime();

            const days = Math.ceil(diff / (1000 * 60 * 60 * 24));

            if (days < 0) {

                statusText = 'Expiré';
                statusClass = 'text-red-700 bg-red-100';

            } else if (days <= 30) {

                statusText = 'Expire bientôt';
                statusClass = 'text-orange-700 bg-orange-100';

            }

        }

        const formattedDate = expiryDate
            ? expiryDate.toLocaleDateString('fr-FR')
            : '-';

        const commonCells = `
            <td>${index + 1}</td>

            <td>
                <strong>${escapeHtml(productName)}</strong>
            </td>

            <td>${escapeHtml(supplierName)}</td>

            <td>${escapeHtml(lot.numero_lot ?? '')}</td>

            <td>${Number(lot.quantite ?? 0)}</td>

            <td>${formattedDate}</td>

            <td>
                <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">
                    ${statusText}
                </span>
            </td>
        `;

        if (isAdmin()) {

            row.innerHTML = `
                ${commonCells}

                <td>

                    <button
                        type="button"
                        onclick="editLot(${Number(lot.id)})"
                        class="action-button edit-button">

                        <span class="action-text">Modifier</span>

                        <img
                            src="/images/actions/modifier.png"
                            alt="Modifier"
                            class="action-icon">

                    </button>

                    <button
                        type="button"
                        onclick="deleteLot(${Number(lot.id)}, '${escapeHtml(escapeJs(lot.numero_lot ?? ''))}')"
                        class="action-button delete-button">

                        <span class="action-text">Supprimer</span>

                        <img
                            src="/images/actions/supprimer.png"
                            alt="Supprimer"
                            class="action-icon">

                    </button>

                </td>
            `;

        } else {

            row.innerHTML = commonCells;

        }

        tbody.appendChild(row);

    });

}


/* ---------- MODALS ---------- */

function openModal(id) {

    const modal = document.getElementById(id);

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeModal(id) {

    const modal = document.getElementById(id);

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}


/* ---------- MODIFICATION : OUVRIR ---------- */

function editLot(id) {

    if (!isAdmin()) {
        showMessage('Vous n’avez pas l’autorisation de modifier un lot.', 'error');
        return;
    }

    const lot = lots.find(function (item) {
        return Number(item.id) === Number(id);
    });

    if (!lot) {
        showMessage('Lot introuvable.', 'error');
        return;
    }

    document.getElementById('editLotId').value = lot.id;

    document.getElementById('editProduitId').value =
        lot.produit_id ?? lot.produit?.id ?? '';

    document.getElementById('editFournisseurId').value =
        lot.fournisseur_id ?? lot.fournisseur?.id ?? '';

    document.getElementById('editNumeroLot').value =
        lot.numero_lot ?? '';

    document.getElementById('editQuantite').value =
        lot.quantite ?? '';

    document.getElementById('editDatePeremption').value =
        lot.date_peremption
            ? String(lot.date_peremption).substring(0, 10)
            : '';

    openModal('editLotModal');

}


/* ---------- ENREGISTRER UN LOT (ajout / modification) ---------- */

async function saveLot(url, method, lotData) {

    if (!isAdmin()) {
        showMessage('Vous n’avez pas l’autorisation d’effectuer cette action.', 'error');
        return;
    }

    try {

        const response = await apiRequest(url, {
            method: method,
            body: JSON.stringify(lotData)
        });

        if (!response) {
            return;
        }

        const data = await response.json().catch(function () {
            return {};
        });

        if (response.status === 403) {
            showMessage('Accès refusé.', 'error');
            return;
        }

        if (!response.ok) {
            throw new Error(data.message || 'Une erreur est survenue.');
        }

        if (method === 'POST') {

            closeModal('addLotModal');
            document.getElementById('addLotForm').reset();
            showMessage('Lot ajouté avec succès.', 'success');

        } else {

            closeModal('editLotModal');
            document.getElementById('editLotForm').reset();
            showMessage('Lot modifié avec succès.', 'success');

        }

        await loadLots();

    } catch (error) {

        console.error(error);

        showMessage(
            error.message || 'Impossible d’enregistrer le lot.',
            'error'
        );

    }

}


/* ---------- AJOUT ---------- */

document.getElementById('addLotButton')
    .addEventListener('click', function () {

        if (!isAdmin()) {
            showMessage('Vous n’avez pas l’autorisation d’ajouter un lot.', 'error');
            return;
        }

        document.getElementById('addLotForm').reset();

        openModal('addLotModal');

    });

document.getElementById('addLotForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const lotData = {
            produit_id: Number(document.getElementById('addProduitId').value),
            fournisseur_id: Number(document.getElementById('addFournisseurId').value),
            numero_lot: document.getElementById('addNumeroLot').value.trim(),
            quantite: Number(document.getElementById('addQuantite').value),
            date_peremption: document.getElementById('addDatePeremption').value
        };

        await saveLot('/api/lots', 'POST', lotData);

    });


/* ---------- MODIFICATION : ENREGISTRER ---------- */

document.getElementById('editLotForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const lotId = Number(document.getElementById('editLotId').value);

        const lotData = {
            produit_id: Number(document.getElementById('editProduitId').value),
            fournisseur_id: Number(document.getElementById('editFournisseurId').value),
            numero_lot: document.getElementById('editNumeroLot').value.trim(),
            quantite: Number(document.getElementById('editQuantite').value),
            date_peremption: document.getElementById('editDatePeremption').value
        };

        await saveLot(`/api/lots/${lotId}`, 'PUT', lotData);

    });


/* ---------- SUPPRESSION : OUVRIR ---------- */

function deleteLot(id, lotName) {

    if (!isAdmin()) {
        showMessage('Vous n’avez pas l’autorisation de supprimer un lot.', 'error');
        return;
    }

    document.getElementById('deleteLotName').textContent = lotName || 'Lot';

    document.getElementById('deleteLotModal').dataset.lotId = id;

    openModal('deleteLotModal');

}


/* ---------- SUPPRESSION : CONFIRMER ---------- */

document.getElementById('confirmDeleteLotButton')
    .addEventListener('click', async function () {

        if (!isAdmin()) {
            showMessage('Vous n’avez pas l’autorisation de supprimer un lot.', 'error');
            return;
        }

        const modal = document.getElementById('deleteLotModal');
        const lotId = modal.dataset.lotId;

        if (!lotId) {
            return;
        }

        try {

            const response = await apiRequest(`/api/lots/${lotId}`, {
                method: 'DELETE'
            });

            if (!response) {
                return;
            }

            const data = await response.json().catch(function () {
                return {};
            });

            if (response.status === 403) {
                showMessage('Accès refusé.', 'error');
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Impossible de supprimer le lot.');
            }

            closeModal('deleteLotModal');

            showMessage('Lot supprimé avec succès.', 'delete');

            await loadLots();

        } catch (error) {

            console.error(error);

            showMessage(
                error.message || 'Erreur lors de la suppression.',
                'error'
            );

        }

    });


/* ---------- FERMETURE DES MODALS ---------- */

document.getElementById('closeAddLotModal')
    .addEventListener('click', function () { closeModal('addLotModal'); });

document.getElementById('cancelAddLotModal')
    .addEventListener('click', function () { closeModal('addLotModal'); });

document.getElementById('closeEditLotModal')
    .addEventListener('click', function () { closeModal('editLotModal'); });

document.getElementById('cancelEditLotModal')
    .addEventListener('click', function () { closeModal('editLotModal'); });

document.getElementById('closeDeleteLotModal')
    .addEventListener('click', function () { closeModal('deleteLotModal'); });

document.getElementById('cancelDeleteLotModal')
    .addEventListener('click', function () { closeModal('deleteLotModal'); });

document.addEventListener('keydown', function (event) {

    if (event.key !== 'Escape') {
        return;
    }

    closeModal('addLotModal');
    closeModal('editLotModal');
    closeModal('deleteLotModal');

});


/* ---------- RECHERCHE ---------- */

document.getElementById('searchInput')
    .addEventListener('input', function () {

        const search = this.value.toLowerCase().trim();

        const filtered = lots.filter(function (lot) {

            const productName = String(lot.produit?.nom ?? '').toLowerCase();
            const supplierName = String(lot.fournisseur?.nom ?? '').toLowerCase();
            const lotNumber = String(lot.numero_lot ?? '').toLowerCase();

            return (
                productName.includes(search) ||
                supplierName.includes(search) ||
                lotNumber.includes(search)
            );

        });

        renderLots(filtered);

    });


/* ---------- FONCTIONS APPELEES PAR onclick="..." ----------
   Vite charge ce fichier comme un module : les fonctions doivent
   être rendues globales pour que les boutons du tableau marchent. */

window.editLot = editLot;
window.deleteLot = deleteLot;


/* ---------- CHARGEMENT INITIAL ---------- */

if (checkAuthentication()) {

    try {

        const storedUser = localStorage.getItem('pharma_user');

        currentUser = storedUser ? JSON.parse(storedUser) : null;

    } catch (error) {

        console.error('Erreur lecture utilisateur :', error);

        forceLogout();

    }

    if (currentUser) {

        updateUserInterface();

        loadProducts();
        loadSuppliers();
        loadLots();

    } else {

        forceLogout();

    }

}
