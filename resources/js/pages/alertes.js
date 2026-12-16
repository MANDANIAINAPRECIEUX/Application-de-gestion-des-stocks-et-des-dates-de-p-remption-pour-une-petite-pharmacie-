/* =====================================================
   PAGE ALERTES
===================================================== */

/* ---------- AUTHENTIFICATION ---------- */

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

if (!getToken()) {
    forceLogout();
}

let allAlerts = [];


/* ---------- ELEMENTS ---------- */

const tableBody = document.getElementById('alertsTableBody');
const searchInput = document.getElementById('searchInput');
const typeFilter = document.getElementById('typeFilter');
const messageContainer = document.getElementById('messageContainer');


/* ---------- ESCAPE HTML ---------- */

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


/* ---------- CHARGER LES ALERTES ---------- */

async function loadAlerts() {

    const token = getToken();

    if (!token) {
        forceLogout();
        return;
    }

    tableBody.innerHTML = `
        <tr>
            <td colspan="7" class="text-center py-8 text-gray-500">
                Chargement des alertes...
            </td>
        </tr>
    `;

    try {

        const response = await fetch('/api/alertes', {
            method: 'GET',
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
            throw new Error('Erreur lors du chargement des alertes');
        }

        const data = await response.json();

        allAlerts = Array.isArray(data.alertes) ? data.alertes : [];

        updateCounters();
        filterAlerts();

    } catch (error) {

        console.error(error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-8 text-red-600">
                    ❌ Impossible de charger les alertes.
                </td>
            </tr>
        `;

    }

}


/* ---------- COMPTEURS ---------- */

function updateCounters() {

    document.getElementById('countStockFaible').textContent =
        allAlerts.filter(function (alert) {
            return alert.type === 'STOCK_FAIBLE';
        }).length;

    document.getElementById('countPeremption').textContent =
        allAlerts.filter(function (alert) {
            return alert.type === 'PEREMPTION_PROCHE';
        }).length;

    document.getElementById('countPerimes').textContent =
        allAlerts.filter(function (alert) {
            return alert.type === 'PRODUIT_PERIME';
        }).length;

}


/* ---------- RECHERCHE + FILTRE ---------- */

function filterAlerts() {

    const search = searchInput.value.toLowerCase().trim();
    const selectedType = typeFilter.value;

    const filtered = allAlerts.filter(function (alert) {

        const text = [
            alert.produit,
            alert.fournisseur,
            alert.numero_lot,
            alert.message
        ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();

        const matchesSearch = text.includes(search);

        const matchesType =
            selectedType === 'TOUS' || alert.type === selectedType;

        return matchesSearch && matchesType;

    });

    displayAlerts(filtered);

}


/* ---------- TABLEAU ---------- */

function displayAlerts(alerts) {

    if (alerts.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-10 text-gray-500">

                    <div class="text-4xl mb-3">✅</div>

                    <p class="font-semibold">Aucune alerte trouvée</p>

                    <p class="text-sm mt-1">
                        Aucun élément ne correspond à votre recherche.
                    </p>

                </td>
            </tr>
        `;

        return;

    }

    tableBody.innerHTML = alerts.map(function (alert) {

        let levelHtml = '';
        let typeLabel = '';
        let information = '';

        if (alert.type === 'STOCK_FAIBLE') {

            levelHtml = `
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                    ⚠️ Attention
                </span>
            `;

            typeLabel = 'Stock faible';

            information = `
                <span class="text-gray-500">Stock actuel :</span>
                <strong class="text-yellow-600">${escapeHtml(alert.quantite_actuelle)}</strong>
                <br>
                <span class="text-gray-500">Seuil minimal :</span>
                <strong>${escapeHtml(alert.seuil_minimal)}</strong>
            `;

        } else if (alert.type === 'PEREMPTION_PROCHE') {

            levelHtml = `
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-700">
                    🕐 Attention
                </span>
            `;

            typeLabel = 'Péremption proche';

            information = `
                <span class="text-gray-500">Péremption :</span>
                <strong class="text-orange-600">${escapeHtml(alert.date_peremption)}</strong>
                <br>
                <span class="text-gray-500">Jours restants :</span>
                <strong>${escapeHtml(alert.jours_restants)}</strong>
            `;

        } else if (alert.type === 'PRODUIT_PERIME') {

            levelHtml = `
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                    ❌ Danger
                </span>
            `;

            typeLabel = 'Produit périmé';

            information = `
                <span class="text-gray-500">Péremption :</span>
                <strong class="text-red-600">${escapeHtml(alert.date_peremption)}</strong>
                <br>
                <span class="text-gray-500">Périmé depuis :</span>
                <strong class="text-red-600">${escapeHtml(alert.jours_depuis_peremption)}</strong>
                jour(s)
            `;

        }

        const index = allAlerts.indexOf(alert);

        return `
            <tr>

                <td>${levelHtml}</td>

                <td>
                    <span class="font-semibold text-gray-700">${typeLabel}</span>
                </td>

                <td>
                    <strong>${escapeHtml(alert.produit ?? 'N/A')}</strong>
                </td>

                <td>${escapeHtml(alert.fournisseur ?? 'Non renseigné')}</td>

                <td>
                    <span class="font-mono bg-gray-100 px-2 py-1 rounded">
                        ${escapeHtml(alert.numero_lot ?? 'N/A')}
                    </span>
                </td>

                <td>${information}</td>

                <td>

                    <button
                        type="button"
                        onclick="showDetails(${index})"
                        class="details-button">

                        👁️ Détails

                    </button>

                </td>

            </tr>
        `;

    }).join('');

}


/* ---------- POPUP DETAILS ---------- */

function detailRow(label, value) {

    return `
        <div>
            <p class="text-sm text-gray-500">${label}</p>
            <p class="font-semibold text-gray-800">${escapeHtml(value)}</p>
        </div>
    `;

}

function showDetails(index) {

    const alert = allAlerts[index];

    if (!alert) {
        return;
    }

    const common = `
        ${detailRow('Produit', alert.produit)}
        ${detailRow('Fournisseur', alert.fournisseur ?? 'Non renseigné')}
        ${detailRow('Numéro de lot', alert.numero_lot)}
    `;

    let content = '';

    if (alert.type === 'STOCK_FAIBLE') {

        content = `
            <div class="space-y-5">

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="font-semibold text-yellow-700">⚠️ Stock faible</p>
                    <p class="text-sm text-yellow-600 mt-1">
                        Le stock actuel est inférieur ou égal au seuil minimal.
                    </p>
                </div>

                ${common}

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-yellow-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Stock actuel</p>
                        <p class="text-2xl font-bold text-yellow-600">
                            ${escapeHtml(alert.quantite_actuelle)}
                        </p>
                    </div>

                    <div class="bg-gray-100 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Seuil minimal</p>
                        <p class="text-2xl font-bold text-gray-700">
                            ${escapeHtml(alert.seuil_minimal)}
                        </p>
                    </div>

                </div>

            </div>
        `;

    } else if (alert.type === 'PEREMPTION_PROCHE') {

        content = `
            <div class="space-y-5">

                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <p class="font-semibold text-orange-700">🕐 Péremption proche</p>
                    <p class="text-sm text-orange-600 mt-1">
                        Ce lot arrive prochainement à sa date de péremption.
                    </p>
                </div>

                ${common}

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-orange-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Date de péremption</p>
                        <p class="font-bold text-orange-600">
                            ${escapeHtml(alert.date_peremption)}
                        </p>
                    </div>

                    <div class="bg-gray-100 rounded-lg p-4">
                        <p class="text-sm text-gray-500">Jours restants</p>
                        <p class="text-2xl font-bold text-gray-700">
                            ${escapeHtml(alert.jours_restants)}
                        </p>
                    </div>

                </div>

            </div>
        `;

    } else if (alert.type === 'PRODUIT_PERIME') {

        content = `
            <div class="space-y-5">

                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="font-semibold text-red-700">❌ Produit périmé</p>
                    <p class="text-sm text-red-600 mt-1">
                        Ce lot a dépassé sa date de péremption.
                    </p>
                </div>

                ${common}

                <div class="bg-red-50 rounded-lg p-4">

                    <p class="text-sm text-gray-500">Date de péremption</p>

                    <p class="font-bold text-red-600">
                        ${escapeHtml(alert.date_peremption)}
                    </p>

                    <p class="text-red-700 mt-2">
                        Périmé depuis
                        <strong>${escapeHtml(alert.jours_depuis_peremption)}</strong>
                        jour(s).
                    </p>

                </div>

            </div>
        `;

    }

    document.getElementById('detailsContent').innerHTML = content;

    const modal = document.getElementById('detailsModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeDetailsModal() {

    const modal = document.getElementById('detailsModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('closeDetailsModal')
    .addEventListener('click', closeDetailsModal);

document.getElementById('cancelDetailsModal')
    .addEventListener('click', closeDetailsModal);

document.getElementById('detailsModal')
    .addEventListener('click', function (event) {

        if (event.target === this) {
            closeDetailsModal();
        }

    });

document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {
        closeDetailsModal();
    }

});


/* ---------- EVENEMENTS ---------- */

searchInput.addEventListener('input', filterAlerts);
typeFilter.addEventListener('change', filterAlerts);
document.getElementById('refreshButton').addEventListener('click', loadAlerts);


/* ---------- FONCTION APPELEE PAR onclick="..." ----------
   Vite charge ce fichier comme un module : la fonction doit
   être rendue globale pour que le bouton du tableau marche. */

window.showDetails = showDetails;


/* ---------- CHARGEMENT INITIAL ---------- */

if (getToken()) {
    loadAlerts();
}
