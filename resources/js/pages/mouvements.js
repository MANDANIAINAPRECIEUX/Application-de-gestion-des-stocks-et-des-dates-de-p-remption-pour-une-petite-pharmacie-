/* =====================================================
   PAGE MOUVEMENTS DE STOCK
===================================================== */

/* ---------- AUTH ---------- */

function getToken() {
    return localStorage.getItem('pharma_token');
}

function forceLogout() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.replace('/login');

}

window.addEventListener('pageshow', function () {

    if (!getToken()) {
        forceLogout();
    }

});

let currentUser = null;
let allLots = [];
let allMovements = [];

try {
    currentUser = JSON.parse(localStorage.getItem('pharma_user') || 'null');
} catch (error) {
    console.error(error);
    currentUser = null;
}

if (!getToken() || !currentUser) {
    forceLogout();
}

function isAdmin() {
    return currentUser?.role === 'ADMIN';
}

// 9 colonnes pour l'Administrateur, 8 pour l'Employé (sans Actions)
function getColumnCount() {
    return isAdmin() ? 9 : 8;
}


/* ---------- INTERFACE SELON LE ROLE ----------
   (le nom, le rôle et le menu Utilisateurs sont gérés par
    public/js/layout.js) */

// Tous les utilisateurs peuvent enregistrer une entrée ou une sortie
document.getElementById('openAddModal').style.display = 'inline-block';

// Colonne Actions masquée pour l'Employé
if (!isAdmin()) {
    document.getElementById('actionsHeader').style.display = 'none';
}


/* ---------- ELEMENTS ---------- */

const tableBody = document.getElementById('movementsTableBody');
const searchInput = document.getElementById('searchInput');
const messageContainer = document.getElementById('messageContainer');


/* ---------- HTML ESCAPE ---------- */

function escapeHtml(value) {

    if (value === null || value === undefined) {
        return '';
    }

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}


/* ---------- MESSAGE ---------- */

let messageTimeout = null;

function showMessage(message, type = 'success') {

    const colorClass =
        type === 'error'
            ? 'bg-red-100 text-red-700 border border-red-200'
            : 'bg-green-100 text-green-700 border border-green-200';

    messageContainer.innerHTML = `
        <div class="${colorClass} px-4 py-3 rounded-lg">
            ${escapeHtml(message)}
        </div>
    `;

    if (messageTimeout) {
        clearTimeout(messageTimeout);
    }

    messageTimeout = setTimeout(function () {
        messageContainer.innerHTML = '';
    }, 4000);

}


/* ---------- CHARGER LOTS ---------- */

async function loadLots() {

    const token = getToken();

    if (!token) {
        forceLogout();
        return;
    }

    try {

        const response = await fetch('/api/lots', {
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        if (response.status === 401) {
            forceLogout();
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger les lots.');
        }

        const data = await response.json();

        allLots = Array.isArray(data.lots)
            ? data.lots
            : Array.isArray(data)
                ? data
                : Array.isArray(data.data)
                    ? data.data
                    : [];

        fillLotSelects();

    } catch (error) {

        console.error(error);

        showMessage('Impossible de charger les lots.', 'error');

    }

}


/* ---------- REMPLIR LES SELECTS DE LOTS ---------- */

function fillLotSelects() {

    const selects = [
        document.getElementById('addLot'),
        document.getElementById('editLot')
    ];

    selects.forEach(function (select) {

        if (!select) {
            return;
        }

        select.innerHTML = '<option value="">Sélectionner un lot</option>';

        allLots.forEach(function (lot) {

            const productName =
                lot.produit?.nom ??
                lot.produit?.name ??
                lot.produit_nom ??
                'Produit';

            const supplierName =
                lot.fournisseur?.nom ??
                lot.fournisseur?.name ??
                lot.fournisseur_nom ??
                '';

            const option = document.createElement('option');

            option.value = lot.id;

            option.textContent =
                `${productName} - Lot ${lot.numero_lot}` +
                (supplierName ? ` - ${supplierName}` : '');

            select.appendChild(option);

        });

    });

}


/* ---------- CHARGER MOUVEMENTS ---------- */

async function loadMovements() {

    const token = getToken();

    if (!token) {
        forceLogout();
        return;
    }

    tableBody.innerHTML = `
        <tr>
            <td colspan="${getColumnCount()}" class="text-center py-8 text-gray-500">
                Chargement des mouvements...
            </td>
        </tr>
    `;

    try {

        const response = await fetch('/api/mouvements-stocks', {
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        if (response.status === 401) {
            forceLogout();
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de charger les mouvements.');
        }

        const data = await response.json();

        allMovements = Array.isArray(data.mouvements)
            ? data.mouvements
            : Array.isArray(data)
                ? data
                : Array.isArray(data.data)
                    ? data.data
                    : [];

        filterMovements();

    } catch (error) {

        console.error(error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="${getColumnCount()}" class="text-center py-8 text-red-600">
                    ❌ Impossible de charger les mouvements.
                </td>
            </tr>
        `;

    }

}


/* ---------- RECHERCHE ---------- */

function filterMovements() {

    const search = searchInput.value.toLowerCase().trim();

    const filtered = allMovements.filter(function (movement) {

        const lot = movement.lot ?? {};
        const product = lot.produit ?? {};
        const supplier = lot.fournisseur ?? {};

        const text = [
            product.nom,
            product.name,
            supplier.nom,
            supplier.name,
            lot.numero_lot,
            movement.type,
            movement.date_mouvement
        ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();

        return text.includes(search);

    });

    displayMovements(filtered);

}


/* ---------- AFFICHER MOUVEMENTS ---------- */

function displayMovements(movements) {

    if (movements.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="${getColumnCount()}" class="text-center py-10 text-gray-500">

                    <div class="text-4xl mb-3">📦</div>

                    <p class="font-semibold">Aucun mouvement trouvé</p>

                    <p class="text-sm mt-1">
                        Aucun mouvement ne correspond à votre recherche.
                    </p>

                </td>
            </tr>
        `;

        return;

    }

    const canEdit = isAdmin();

    tableBody.innerHTML = movements.map(function (movement, index) {

        const lot = movement.lot ?? {};
        const product = lot.produit ?? {};
        const supplier = lot.fournisseur ?? {};

        const productName =
            product.nom ?? product.name ?? movement.produit_nom ?? 'N/A';

        const supplierName =
            supplier.nom ?? supplier.name ?? movement.fournisseur_nom ?? 'Non renseigné';

        const lotNumber =
            lot.numero_lot ?? movement.numero_lot ?? 'N/A';

        const type = String(movement.type ?? '').toUpperCase();

        const typeHtml =
            type === 'ENTREE'
                ? '<span class="movement-badge movement-entry">ENTRÉE</span>'
                : '<span class="movement-badge movement-exit">SORTIE</span>';

        const quantity = movement.quantite ?? 0;

        const date =
            movement.date_mouvement ?? movement.created_at ?? 'N/A';

        const stock =
            lot.quantite ?? movement.stock_actuel ?? '0';

        const actionsCell = canEdit
            ? `
                <td class="actions-cell">

                    <button type="button"
                            onclick="openEditModal(${Number(movement.id)})"
                            class="action-button edit-button">
                        <span class="action-text">Modifier</span>
                        <img src="/images/actions/modifier.png" alt="Modifier" class="action-icon">
                    </button>

                    <button type="button"
                            onclick="openDeleteModal(${Number(movement.id)})"
                            class="action-button delete-button">
                        <span class="action-text">Supprimer</span>
                        <img src="/images/actions/supprimer.png" alt="Supprimer" class="action-icon">
                    </button>

                </td>
            `
            : '';

        return `
            <tr>

                <td>${index + 1}</td>

                <td><strong>${escapeHtml(productName)}</strong></td>

                <td>${escapeHtml(supplierName)}</td>

                <td>
                    <span class="font-mono bg-gray-100 px-2 py-1 rounded">
                        ${escapeHtml(lotNumber)}
                    </span>
                </td>

                <td>${typeHtml}</td>

                <td><strong>${escapeHtml(quantity)}</strong></td>

                <td>${escapeHtml(date)}</td>

                <td><strong>${escapeHtml(stock)}</strong></td>

                ${actionsCell}

            </tr>
        `;

    }).join('');

}


/* ---------- AJOUT ---------- */

function openAddModal() {

    document.getElementById('addMovementForm').reset();

    document.getElementById('addDate').value =
        new Date().toISOString().split('T')[0];

    const modal = document.getElementById('addModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeAddModal() {

    const modal = document.getElementById('addModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('addMovementForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }

        const button = document.getElementById('addSubmitButton');

        button.disabled = true;
        button.textContent = 'Ajout en cours...';

        const data = {
            lot_id: document.getElementById('addLot').value,
            type: document.getElementById('addType').value,
            quantite: Number(document.getElementById('addQuantite').value),
            date_mouvement: document.getElementById('addDate').value
        };

        try {

            const response = await fetch('/api/mouvements-stocks', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(data)
            });

            if (response.status === 401) {
                forceLogout();
                return;
            }

            const result = await response.json();

            if (!response.ok) {

                let message = result.message ?? 'Impossible d’ajouter le mouvement.';

                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                }

                throw new Error(message);

            }

            closeAddModal();

            showMessage('Mouvement ajouté avec succès.');

            await loadLots();
            await loadMovements();

        } catch (error) {

            console.error(error);

            showMessage(error.message, 'error');

        } finally {

            button.disabled = false;
            button.textContent = 'Ajouter';

        }

    });


/* ---------- MODIFICATION ---------- */

function openEditModal(id) {

    const movement = allMovements.find(function (item) {
        return Number(item.id) === Number(id);
    });

    if (!movement) {
        showMessage('Mouvement introuvable.', 'error');
        return;
    }

    document.getElementById('editMovementId').value = movement.id;

    document.getElementById('editLot').value =
        movement.lot_id ?? movement.lot?.id ?? '';

    document.getElementById('editType').value =
        movement.type ?? 'ENTREE';

    document.getElementById('editQuantite').value =
        movement.quantite ?? '';

    document.getElementById('editDate').value =
        movement.date_mouvement ?? '';

    const modal = document.getElementById('editModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeEditModal() {

    const modal = document.getElementById('editModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('editMovementForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }

        const id = document.getElementById('editMovementId').value;

        const button = document.getElementById('editSubmitButton');

        button.disabled = true;
        button.textContent = 'Modification...';

        const data = {
            lot_id: document.getElementById('editLot').value,
            type: document.getElementById('editType').value,
            quantite: Number(document.getElementById('editQuantite').value),
            date_mouvement: document.getElementById('editDate').value
        };

        try {

            const response = await fetch(`/api/mouvements-stocks/${id}`, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(data)
            });

            if (response.status === 401) {
                forceLogout();
                return;
            }

            const result = await response.json();

            if (!response.ok) {

                let message = result.message ?? 'Impossible de modifier le mouvement.';

                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                }

                throw new Error(message);

            }

            closeEditModal();

            showMessage('Mouvement modifié avec succès.');

            await loadLots();
            await loadMovements();

        } catch (error) {

            console.error(error);

            showMessage(error.message, 'error');

        } finally {

            button.disabled = false;
            button.textContent = 'Enregistrer';

        }

    });


/* ---------- SUPPRESSION ---------- */

function openDeleteModal(id) {

    const movement = allMovements.find(function (item) {
        return Number(item.id) === Number(id);
    });

    if (!movement) {
        showMessage('Mouvement introuvable.', 'error');
        return;
    }

    const productName =
        movement.lot?.produit?.nom ?? movement.produit_nom ?? 'Produit';

    document.getElementById('deleteMovementId').value = movement.id;

    document.getElementById('deleteMovementName').textContent =
        `${productName} - ${movement.type} - ${movement.quantite}`;

    const modal = document.getElementById('deleteModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeDeleteModal() {

    const modal = document.getElementById('deleteModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('confirmDeleteButton')
    .addEventListener('click', async function () {

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }

        const id = document.getElementById('deleteMovementId').value;

        const button = document.getElementById('confirmDeleteButton');

        button.disabled = true;
        button.textContent = 'Suppression...';

        try {

            const response = await fetch(`/api/mouvements-stocks/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.status === 401) {
                forceLogout();
                return;
            }

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message ?? 'Impossible de supprimer le mouvement.'
                );
            }

            closeDeleteModal();

            showMessage('Mouvement supprimé avec succès.');

            await loadLots();
            await loadMovements();

        } catch (error) {

            console.error(error);

            showMessage(error.message, 'error');

        } finally {

            button.disabled = false;
            button.textContent = 'Supprimer';

        }

    });


/* ---------- OUVERTURE / FERMETURE DES POPUPS ---------- */

document.getElementById('openAddModal').addEventListener('click', openAddModal);
document.getElementById('closeAddModal').addEventListener('click', closeAddModal);
document.getElementById('cancelAddModal').addEventListener('click', closeAddModal);

document.getElementById('closeEditModal').addEventListener('click', closeEditModal);
document.getElementById('cancelEditModal').addEventListener('click', closeEditModal);

document.getElementById('closeDeleteModal').addEventListener('click', closeDeleteModal);
document.getElementById('cancelDeleteModal').addEventListener('click', closeDeleteModal);

// Clic à l'extérieur de la popup
document.getElementById('addModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeAddModal();
    }
});

document.getElementById('editModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeEditModal();
    }
});

document.getElementById('deleteModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeDeleteModal();
    }
});


/* ---------- RECHERCHE ---------- */

searchInput.addEventListener('input', filterMovements);


/* ---------- FONCTIONS APPELEES PAR onclick="..." ----------
   Vite charge ce fichier comme un module : les fonctions doivent
   être rendues globales pour que les boutons du tableau marchent. */

window.openEditModal = openEditModal;
window.openDeleteModal = openDeleteModal;


/* ---------- INITIALISATION ---------- */

if (getToken()) {

    loadLots();
    loadMovements();

}
