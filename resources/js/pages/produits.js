/* =====================================================
   PAGE PRODUITS
===================================================== */

/* ---------- VERIFICATION AUTHENTIFICATION ---------- */

(function () {

    if (!localStorage.getItem('pharma_token')) {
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
let products = [];

if (!token) {
    window.location.href = '/login';
}

/* Le nom, le rôle et le menu Utilisateurs sont gérés par public/js/layout.js.
   Ici on ne gère que ce qui est propre à la page : boutons réservés à l'admin. */

if (savedUser) {

    try {
        currentUser = JSON.parse(savedUser);
    } catch (error) {
        currentUser = null;
    }

    if (currentUser && String(currentUser.role ?? '').toUpperCase() === 'ADMIN') {

        isAdmin = true;

        document.getElementById('addProductButton').classList.remove('hidden');
        document.getElementById('actionsHeader').classList.remove('hidden');

    }

}


/* ---------- ELEMENTS ---------- */

const tableBody = document.getElementById('productsTableBody');
const searchInput = document.getElementById('searchInput');


/* ---------- SESSION EXPIREE ---------- */

function redirectToLogin() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.href = '/login';

}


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


/* ---------- SECURITE ---------- */

function escapeHtml(value) {

    const div = document.createElement('div');
    div.textContent = value ?? '';

    return div.innerHTML;

}

function escapeJs(value) {

    return String(value)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, '\\n')
        .replace(/\r/g, '\\r');

}


/* ---------- CALCUL DU STOCK ---------- */

function calculateStock(product) {

    if (!product.lots || !Array.isArray(product.lots)) {
        return 0;
    }

    return product.lots.reduce(function (total, lot) {
        return total + Number(lot.quantite ?? 0);
    }, 0);

}


/* ---------- AFFICHER LES PRODUITS ---------- */

function displayProducts(productsToDisplay) {

    const columnCount = isAdmin ? 9 : 8;

    if (productsToDisplay.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="${columnCount}" class="text-center py-8">
                    Aucun produit trouvé.
                </td>
            </tr>
        `;

        return;

    }

    tableBody.innerHTML = productsToDisplay.map(function (product, index) {

        const stock = calculateStock(product);
        const seuilMinimal = Number(product.seuil_minimal ?? 0);
        const stockFaible = stock <= seuilMinimal;

        let actionsColumn = '';

        if (isAdmin) {

            actionsColumn = `
                <td>

                    <button
                        type="button"
                        onclick="editProduct(${Number(product.id)})"
                        class="action-button edit-button">

                        <span class="action-text">Modifier</span>

                        <img
                            src="/images/actions/modifier.png"
                            alt="Modifier"
                            class="action-icon">

                    </button>

                    <button
                        type="button"
                        onclick="deleteProduct(${Number(product.id)}, '${escapeHtml(escapeJs(product.nom ?? ''))}')"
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
                    ${escapeHtml(product.nom ?? 'N/A')}
                </td>

                <td>${escapeHtml(product.categorie ?? 'N/A')}</td>

                <td>${escapeHtml(product.unite ?? 'N/A')}</td>

                <td>${Number(product.prix ?? 0).toLocaleString('fr-FR')} Ar</td>

                <td style="font-weight:700;">${stock}</td>

                <td>${seuilMinimal}</td>

                <td>
                    <span class="stock-status ${stockFaible ? 'stock-faible' : 'stock-normal'}">
                        ${stockFaible ? 'Stock faible' : 'Stock normal'}
                    </span>
                </td>

                ${actionsColumn}

            </tr>
        `;

    }).join('');

}


/* ---------- MODIFIER UN PRODUIT : OUVRIR ---------- */

async function editProduct(productId) {

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent modifier un produit.',
            'error'
        );
        return;
    }

    try {

        const response = await fetch(`/api/produits/${productId}`, {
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
            throw new Error('Impossible de charger le produit');
        }

        const data = await response.json();
        const product = data.data ?? data;

        document.getElementById('editProductId').value = product.id;
        document.getElementById('editNom').value = product.nom ?? '';
        document.getElementById('editCategorie').value = product.categorie ?? '';
        document.getElementById('editUnite').value = product.unite ?? '';
        document.getElementById('editPrix').value = product.prix ?? 0;
        document.getElementById('editSeuilMinimal').value = product.seuil_minimal ?? 0;

        const modal = document.getElementById('editProductModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

    } catch (error) {

        console.error('Erreur de chargement du produit :', error);

        showMessage(
            'Impossible de charger les informations du produit.',
            'error'
        );

    }

}


/* ---------- MODIFIER UN PRODUIT : FERMER ---------- */

function closeEditModal() {

    const modal = document.getElementById('editProductModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('closeEditModal')
    .addEventListener('click', closeEditModal);

document.getElementById('cancelEditModal')
    .addEventListener('click', closeEditModal);


/* ---------- MODIFIER UN PRODUIT : ENREGISTRER ---------- */

document.getElementById('editProductForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        if (!isAdmin) {
            showMessage(
                'Accès refusé : seuls les administrateurs peuvent modifier un produit.',
                'error'
            );
            return;
        }

        const productId = document.getElementById('editProductId').value;

        const productData = {
            nom: document.getElementById('editNom').value.trim(),
            categorie: document.getElementById('editCategorie').value.trim(),
            unite: document.getElementById('editUnite').value.trim(),
            prix: Number(document.getElementById('editPrix').value),
            seuil_minimal: Number(document.getElementById('editSeuilMinimal').value)
        };

        try {

            const response = await fetch(`/api/produits/${productId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(productData)
            });

            if (response.status === 401) {
                redirectToLogin();
                return;
            }

            const data = await response.json();

            if (response.status === 403) {
                showMessage(
                    'Accès refusé : seuls les administrateurs peuvent modifier un produit.',
                    'error'
                );
                return;
            }

            if (!response.ok) {
                showMessage(
                    data.message ?? 'Impossible de modifier le produit.',
                    'error'
                );
                return;
            }

            closeEditModal();

            showMessage(
                data.message ?? 'Produit modifié avec succès.',
                'success'
            );

            await loadProducts();

        } catch (error) {

            console.error('Erreur de modification :', error);

            showMessage(
                'Impossible de contacter le serveur Laravel.',
                'error'
            );

        }

    });


/* ---------- SUPPRIMER UN PRODUIT : OUVRIR ---------- */

function deleteProduct(productId, productName) {

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent supprimer un produit.',
            'error'
        );
        return;
    }

    const deleteModal = document.getElementById('deleteProductModal');

    document.getElementById('deleteProductName').textContent = productName;

    deleteModal.dataset.productId = productId;

    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');

}


/* ---------- SUPPRIMER UN PRODUIT : FERMER ---------- */

function closeDeleteModal() {

    const deleteModal = document.getElementById('deleteProductModal');

    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');

}

document.getElementById('closeDeleteModal')
    .addEventListener('click', closeDeleteModal);

document.getElementById('cancelDeleteModal')
    .addEventListener('click', closeDeleteModal);


/* ---------- SUPPRIMER UN PRODUIT : CONFIRMER ---------- */

document.getElementById('confirmDeleteButton')
    .addEventListener('click', async function () {

        const deleteModal = document.getElementById('deleteProductModal');
        const productId = deleteModal.dataset.productId;

        if (!productId) {
            closeDeleteModal();
            showMessage('Produit introuvable.', 'error');
            return;
        }

        try {

            const response = await fetch(`/api/produits/${productId}`, {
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
                    'Accès refusé : seuls les administrateurs peuvent supprimer un produit.',
                    'error'
                );
                return;
            }

            if (!response.ok) {
                closeDeleteModal();
                showMessage(
                    data.message ?? 'Impossible de supprimer le produit.',
                    'error'
                );
                return;
            }

            closeDeleteModal();

            deleteModal.dataset.productId = '';

            showMessage(
                data.message ?? 'Produit supprimé avec succès.',
                'delete'
            );

            await loadProducts();

        } catch (error) {

            console.error('Erreur de suppression :', error);

            closeDeleteModal();

            showMessage(
                'Impossible de contacter le serveur Laravel.',
                'error'
            );

        }

    });


/* ---------- CHARGER LES PRODUITS ---------- */

async function loadProducts() {

    try {

        const response = await fetch('/api/produits', {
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
            throw new Error('Erreur lors du chargement des produits');
        }

        const data = await response.json();

        products = Array.isArray(data) ? data : (data.data ?? []);

        displayProducts(products);

    } catch (error) {

        console.error('Erreur :', error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="${isAdmin ? 9 : 8}"
                    class="text-center px-6 py-8 text-red-600">
                    Impossible de charger les produits.
                </td>
            </tr>
        `;

    }

}


/* ---------- RECHERCHE ---------- */

searchInput.addEventListener('input', function () {

    const searchTerm = this.value.toLowerCase().trim();

    const filteredProducts = products.filter(function (product) {

        const nom = String(product.nom ?? '').toLowerCase();
        const categorie = String(product.categorie ?? '').toLowerCase();

        return nom.includes(searchTerm) || categorie.includes(searchTerm);

    });

    displayProducts(filteredProducts);

});


/* ---------- AJOUTER UN PRODUIT : POPUP ---------- */

const addProductModal = document.getElementById('addProductModal');
const addProductForm = document.getElementById('addProductForm');

function closeAddModal() {

    addProductModal.classList.add('hidden');
    addProductModal.classList.remove('flex');

}

document.getElementById('addProductButton')
    .addEventListener('click', function () {

        addProductForm.reset();

        addProductModal.classList.remove('hidden');
        addProductModal.classList.add('flex');

    });

document.getElementById('closeAddModal')
    .addEventListener('click', closeAddModal);

document.getElementById('cancelAddModal')
    .addEventListener('click', closeAddModal);


/* ---------- AJOUTER UN PRODUIT : ENREGISTRER ---------- */

addProductForm.addEventListener('submit', async function (event) {

    event.preventDefault();

    if (!isAdmin) {
        showMessage(
            'Accès refusé : seuls les administrateurs peuvent ajouter un produit.',
            'error'
        );
        return;
    }

    const productData = {
        nom: document.getElementById('addNom').value.trim(),
        categorie: document.getElementById('addCategorie').value.trim(),
        unite: document.getElementById('addUnite').value.trim(),
        prix: Number(document.getElementById('addPrix').value),
        seuil_minimal: Number(document.getElementById('addSeuilMinimal').value)
    };

    try {

        const response = await fetch('/api/produits', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(productData)
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        const data = await response.json();

        if (response.status === 403) {
            showMessage(
                'Accès refusé : seuls les administrateurs peuvent ajouter un produit.',
                'error'
            );
            return;
        }

        if (!response.ok) {
            showMessage(
                data.message ?? 'Impossible d’ajouter le produit.',
                'error'
            );
            return;
        }

        closeAddModal();
        addProductForm.reset();

        showMessage(
            data.message ?? 'Produit ajouté avec succès.',
            'success'
        );

        await loadProducts();

    } catch (error) {

        console.error('Erreur lors de l’ajout du produit :', error);

        showMessage(
            'Impossible de contacter le serveur Laravel.',
            'error'
        );

    }

});


/* ---------- FONCTIONS APPELEES PAR onclick="..." ----------
   Vite charge ce fichier comme un module : les fonctions doivent
   être rendues globales pour que les boutons du tableau marchent. */

window.editProduct = editProduct;
window.deleteProduct = deleteProduct;


/* ---------- CHARGEMENT INITIAL ---------- */

loadProducts();
