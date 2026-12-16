/* =====================================================
   PAGE RAPPORTS
===================================================== */

/* ---------- AUTHENTIFICATION ---------- */

const token = localStorage.getItem('pharma_token');

let currentUser = {};

try {
    currentUser = JSON.parse(localStorage.getItem('pharma_user') || '{}');
} catch (error) {
    currentUser = {};
}

function forceLogout() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.href = '/login';

}

if (!token) {
    forceLogout();
}


/* ---------- UTILISATEUR (pour l'en-tête d'impression) ----------
   Le nom, le rôle et le menu Utilisateurs de l'écran sont gérés
   par public/js/layout.js. */

const userName =
    currentUser.nom ||
    currentUser.name ||
    currentUser.username ||
    currentUser.email ||
    'Utilisateur';

const userRole =
    currentUser.role ||
    currentUser.type ||
    'Employé';

const userRoleDisplay =
    String(userRole).toUpperCase() === 'ADMIN'
        ? 'Administrateur'
        : (
            String(userRole).toUpperCase() === 'USER'
                ? 'Employé'
                : userRole
        );


/* ---------- DONNEES ---------- */

let products = [];
let lots = [];
let movements = [];
let filteredProducts = [];


/* ---------- MESSAGE ---------- */

let messageTimer = null;

function showMessage(message, type = 'success') {

    const element = document.getElementById('message');
    const icon = document.getElementById('messageIcon');
    const text = document.getElementById('messageText');

    clearTimeout(messageTimer);

    element.className = 'message';
    element.classList.add('show');
    element.classList.add(type);

    icon.textContent = (type === 'success') ? '✔' : '✖';
    text.textContent = message;

    messageTimer = setTimeout(function () {
        element.classList.remove('show');
    }, 3000);

}


/* ---------- REQUETE API ---------- */

async function apiRequest(url) {

    const response = await fetch(url, {
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    });

    if (response.status === 401) {
        forceLogout();
        return null;
    }

    if (!response.ok) {
        throw new Error('Erreur HTTP ' + response.status);
    }

    return await response.json();

}


/* ---------- CHARGEMENTS ---------- */

async function loadProducts() {

    const data = await apiRequest('/api/produits');

    if (!data) {
        return;
    }

    products = Array.isArray(data)
        ? data
        : (data.produits || data.data || []);

    filteredProducts = [...products];

    loadCategories();
    calculateStatistics();
    generateReport();

}

async function loadLots() {

    const data = await apiRequest('/api/lots');

    if (!data) {
        return;
    }

    lots = Array.isArray(data)
        ? data
        : (data.lots || data.data || []);

}

async function loadMovements() {

    const data = await apiRequest('/api/mouvements-stocks');

    if (!data) {
        return;
    }

    movements = Array.isArray(data)
        ? data
        : (data.mouvements || data.data || []);

}


/* ---------- STOCK / VALEUR / STATUT ---------- */

function getProductStock(productId) {

    return lots
        .filter(function (lot) {
            return Number(lot.produit_id) === Number(productId);
        })
        .reduce(function (total, lot) {
            return total + Number(lot.quantite || 0);
        }, 0);

}

function getStockValue(product) {

    return getProductStock(product.id) * Number(product.prix || 0);

}

function getStockStatus(product) {

    const stock = getProductStock(product.id);
    const seuil = Number(product.seuil_minimal || 0);

    if (stock <= 0) {
        return 'RUPTURE';
    }

    if (stock <= seuil) {
        return 'FAIBLE';
    }

    return 'NORMAL';

}

function getStatusBadge(status) {

    if (status === 'NORMAL') {
        return '<span class="badge badge-green">Normal</span>';
    }

    if (status === 'FAIBLE') {
        return '<span class="badge badge-orange">Stock faible</span>';
    }

    return '<span class="badge badge-red">Rupture</span>';

}


/* ---------- CATEGORIES ---------- */

function loadCategories() {

    const select = document.getElementById('categoryFilter');

    const categories = [
        ...new Set(
            products
                .map(function (product) { return product.categorie; })
                .filter(Boolean)
        )
    ].sort();

    select.innerHTML = '<option value="">Toutes les catégories</option>';

    categories.forEach(function (category) {

        const option = document.createElement('option');

        option.value = category;
        option.textContent = category;

        select.appendChild(option);

    });

}


/* ---------- STATISTIQUES ---------- */

function calculateStatistics() {

    let totalValue = 0;
    let lowStock = 0;
    let nearExpiry = 0;

    products.forEach(function (product) {

        totalValue += getStockValue(product);

        const status = getStockStatus(product);

        if (status === 'FAIBLE' || status === 'RUPTURE') {
            lowStock++;
        }

    });

    lots.forEach(function (lot) {

        if (!lot.date_peremption) {
            return;
        }

        const diff = getDaysUntilExpiry(lot.date_peremption);

        if (diff === null) {
            return;
        }

        if (diff >= 0 && diff <= 90) {
            nearExpiry++;
        }

    });

    document.getElementById('totalProducts').textContent = products.length;
    document.getElementById('stockValue').textContent = formatMoney(totalValue);
    document.getElementById('lowStock').textContent = lowStock;
    document.getElementById('nearExpiry').textContent = nearExpiry;

}


/* ---------- FORMATS ---------- */

function formatMoney(value) {

    return Number(value || 0).toLocaleString('fr-FR') + ' Ar';

}

function formatDate(date) {

    if (!date) {
        return '-';
    }

    const d = new Date(date);

    if (Number.isNaN(d.getTime())) {
        return date;
    }

    return d.toLocaleDateString('fr-FR');

}

function escapeHtml(value) {

    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}


/* ---------- FILTRAGE ---------- */

function applyFilters() {

    const search = document.getElementById('searchInput')
        .value
        .toLowerCase()
        .trim();

    const category = document.getElementById('categoryFilter').value;
    const status = document.getElementById('statusFilter').value;

    filteredProducts = products.filter(function (product) {

        const productLots = lots.filter(function (lot) {
            return Number(lot.produit_id) === Number(product.id);
        });

        const lotText = productLots
            .map(function (lot) { return lot.numero_lot || ''; })
            .join(' ')
            .toLowerCase();

        const searchMatch =
            !search ||
            String(product.nom || '').toLowerCase().includes(search) ||
            String(product.categorie || '').toLowerCase().includes(search) ||
            lotText.includes(search);

        const categoryMatch = !category || product.categorie === category;

        const statusMatch = !status || getStockStatus(product) === status;

        return searchMatch && categoryMatch && statusMatch;

    });

    generateReport();

}


/* ---------- RAPPORT STOCK ---------- */

function renderStockReport() {

    const tbody = document.getElementById('stockTableBody');

    tbody.innerHTML = '';

    const rows = [];

    filteredProducts.forEach(function (product, productIndex) {

        // Numéro affiché : toujours à partir de 1 (indépendant de l'ID en base)
        const displayNumber = productIndex + 1;

        const productLots = lots.filter(function (lot) {
            return Number(lot.produit_id) === Number(product.id);
        });

        if (productLots.length === 0) {

            rows.push({ product: product, lot: null, number: displayNumber });

        } else {

            productLots.forEach(function (lot) {
                rows.push({ product: product, lot: lot, number: displayNumber });
            });

        }

    });

    if (rows.length === 0) {
        showEmptyState();
        return;
    }

    hideEmptyState();

    rows.forEach(function (row) {

        const product = row.product;
        const lot = row.lot;

        const stock = lot
            ? Number(lot.quantite || 0)
            : getProductStock(product);

        const seuil = Number(product.seuil_minimal || 0);
        const status = getStockStatus(product);
        const value = stock * Number(product.prix || 0);

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>${row.number}</td>
            <td><strong>${escapeHtml(product.nom || '-')}</strong></td>
            <td>${escapeHtml(product.categorie || '-')}</td>
            <td>${lot ? escapeHtml(lot.numero_lot || '-') : '-'}</td>
            <td>${stock} ${escapeHtml(product.unite || '')}</td>
            <td>${seuil}</td>
            <td>${lot ? formatDate(lot.date_peremption) : '-'}</td>
            <td>${formatMoney(value)}</td>
            <td>${getStatusBadge(status)}</td>
        `;

        tbody.appendChild(tr);

    });

}


/* ---------- RAPPORT PEREMPTION ---------- */

function parseExpiryDate(value) {

    if (!value) {
        return null;
    }

    const parts = String(value).substring(0, 10).split('-');

    if (parts.length !== 3) {
        return null;
    }

    const year = Number(parts[0]);
    const month = Number(parts[1]);
    const day = Number(parts[2]);

    if (!year || !month || !day) {
        return null;
    }

    const date = new Date(year, month - 1, day);

    if (Number.isNaN(date.getTime())) {
        return null;
    }

    date.setHours(0, 0, 0, 0);

    return date;

}

function getDaysUntilExpiry(value) {

    const expiry = parseExpiryDate(value);

    if (!expiry) {
        return null;
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    return Math.floor(
        (expiry.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)
    );

}

function renderExpiryReport() {

    const tbody = document.getElementById('expiryTableBody');

    tbody.innerHTML = '';

    const rows = [];

    lots.forEach(function (lot) {

        if (!lot.date_peremption) {
            return;
        }

        const days = getDaysUntilExpiry(lot.date_peremption);

        if (days === null) {
            return;
        }

        // Tous les lots déjà périmés + ceux qui expirent dans les 90 jours
        if (days <= 90) {

            const product =
                products.find(function (p) {
                    return Number(p.id) === Number(lot.produit_id);
                }) ||
                lot.produit ||
                null;

            if (!product) {
                return;
            }

            rows.push({ lot: lot, product: product, days: days });

        }

    });

    if (rows.length === 0) {
        showEmptyState();
        return;
    }

    hideEmptyState();

    rows.sort(function (a, b) {
        return a.days - b.days;
    });

    rows.forEach(function (row) {

        const lot = row.lot;
        const product = row.product;
        const days = row.days;

        let badge = '';

        if (days < 0) {
            badge = '<span class="badge badge-red">Périmé</span>';
        } else if (days <= 30) {
            badge = '<span class="badge badge-red">Très proche</span>';
        } else {
            badge = '<span class="badge badge-orange">Proche</span>';
        }

        const supplier =
            lot.fournisseur && lot.fournisseur.nom
                ? lot.fournisseur.nom
                : '-';

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td><strong>${escapeHtml(product.nom || '-')}</strong></td>
            <td>${escapeHtml(product.categorie || '-')}</td>
            <td>${escapeHtml(lot.numero_lot || '-')}</td>
            <td>${escapeHtml(supplier)}</td>
            <td>${Number(lot.quantite || 0)}</td>
            <td>${formatDate(lot.date_peremption)}</td>
            <td>${days < 0 ? Math.abs(days) + ' jours dépassés' : days + ' jours'}</td>
            <td>${badge}</td>
        `;

        tbody.appendChild(tr);

    });

}


/* ---------- RAPPORT MOUVEMENTS ---------- */

function renderMovementReport() {

    const tbody = document.getElementById('movementTableBody');

    tbody.innerHTML = '';

    if (movements.length === 0) {
        showEmptyState();
        return;
    }

    const search = document.getElementById('searchInput')
        .value
        .toLowerCase()
        .trim();

    let filtered = [...movements];

    if (search) {

        filtered = filtered.filter(function (movement) {

            const lot = movement.lot || {};
            const product = lot.produit || {};

            return (
                String(product.nom || '').toLowerCase().includes(search) ||
                String(lot.numero_lot || '').toLowerCase().includes(search)
            );

        });

    }

    if (filtered.length === 0) {
        showEmptyState();
        return;
    }

    hideEmptyState();

    filtered.forEach(function (movement) {

        const lot = movement.lot || {};
        const product = lot.produit || {};
        const supplier = lot.fournisseur || {};

        const type = String(movement.type || '').toUpperCase();

        const typeBadge =
            type === 'ENTREE'
                ? '<span class="badge badge-green">Entrée</span>'
                : '<span class="badge badge-red">Sortie</span>';

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>${formatDate(movement.date_mouvement)}</td>
            <td><strong>${escapeHtml(product.nom || '-')}</strong></td>
            <td>${escapeHtml(lot.numero_lot || '-')}</td>
            <td>${escapeHtml(supplier.nom || '-')}</td>
            <td>${typeBadge}</td>
            <td>${Number(movement.quantite || 0)}</td>
        `;

        tbody.appendChild(tr);

    });

}


/* ---------- GENERER LE RAPPORT ---------- */

function generateReport() {

    const type = document.getElementById('reportType').value;

    const stockReport = document.getElementById('stockReport');
    const expiryReport = document.getElementById('expiryReport');
    const movementReport = document.getElementById('movementReport');

    stockReport.style.display = 'none';
    expiryReport.style.display = 'none';
    movementReport.style.display = 'none';

    if (type === 'STOCK') {
        stockReport.style.display = 'block';
        renderStockReport();
    }

    if (type === 'PEREMPTION') {
        expiryReport.style.display = 'block';
        renderExpiryReport();
    }

    if (type === 'MOUVEMENTS') {
        movementReport.style.display = 'block';
        renderMovementReport();
    }

}


/* ---------- ETAT VIDE ---------- */

function showEmptyState() {
    document.getElementById('emptyState').style.display = 'block';
}

function hideEmptyState() {
    document.getElementById('emptyState').style.display = 'none';
}


/* ---------- ACTUALISER ---------- */

async function refreshData() {

    try {

        showMessage('Actualisation des rapports...', 'success');

        await loadLots();
        await loadProducts();
        await loadMovements();

        calculateStatistics();
        generateReport();

        showMessage('Rapports actualisés.', 'success');

    } catch (error) {

        console.error(error);

        showMessage('Impossible de charger les données.', 'error');

    }

}


/* ---------- IMPRESSION ---------- */

function preparePrintHeader() {

    const type = document.getElementById('reportType').value;

    const titles = {
        STOCK: 'État des stocks',
        PEREMPTION: 'Rapport des péremptions',
        MOUVEMENTS: 'Rapport des mouvements'
    };

    const now = new Date();

    document.getElementById('printReportTitle').textContent =
        titles[type] || 'Rapport';

    document.getElementById('printDate').textContent =
        'Imprimé le ' +
        now.toLocaleDateString('fr-FR') +
        ' à ' +
        now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });

    document.getElementById('printUser').textContent =
        'Par : ' + userName + ' (' + userRoleDisplay + ')';

}

window.addEventListener('beforeprint', preparePrintHeader);


/* ---------- ORIENTATION D'IMPRESSION ---------- */

function setPrintOrientation(orientation) {

    let style = document.getElementById('printOrientationStyle');

    if (!style) {
        style = document.createElement('style');
        style.id = 'printOrientationStyle';
        document.head.appendChild(style);
    }

    // Ce style est ajouté en dernier : il remplace le "size" du @page CSS
    style.textContent = '@page { size: A4 ' + orientation + '; }';

    document.body.classList.remove('print-portrait', 'print-landscape');
    document.body.classList.add('print-' + orientation);

}

// Par défaut : paysage (aussi pour Ctrl+P)
setPrintOrientation('landscape');

function openPrintModal() {
    document.getElementById('printModal').classList.add('show');
}

function closePrintModal() {
    document.getElementById('printModal').classList.remove('show');
}

document.getElementById('printModalClose')
    .addEventListener('click', closePrintModal);

document.getElementById('printModal')
    .addEventListener('click', function (event) {

        if (event.target === this) {
            closePrintModal();
        }

    });

document.querySelectorAll('.orientation-option')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            setPrintOrientation(this.dataset.orientation);

            closePrintModal();

            setTimeout(function () {
                window.print();
            }, 150);

        });

    });

document.getElementById('printButton')
    .addEventListener('click', openPrintModal);


/* ---------- EVENEMENTS ---------- */

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('categoryFilter').addEventListener('change', applyFilters);
document.getElementById('statusFilter').addEventListener('change', applyFilters);
document.getElementById('reportType').addEventListener('change', generateReport);
document.getElementById('refreshButton').addEventListener('click', refreshData);


/* ---------- INITIALISATION ---------- */

async function initializePage() {

    try {

        await loadLots();
        await loadProducts();
        await loadMovements();

        calculateStatistics();
        generateReport();

    } catch (error) {

        console.error(error);

        showMessage('Erreur lors du chargement des rapports.', 'error');

    }

}

if (token) {
    initializePage();
}
