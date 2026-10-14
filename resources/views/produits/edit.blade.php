
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier un produit - Pharma Stock</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .sidebar-link {
            transition: 0.3s;
        }

        .sidebar-link:hover,
        .active-link {
            background-color: #166534;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-green-800 text-white fixed left-0 top-0 bottom-0">

            <div class="p-6 border-b border-green-700">
                <h1 class="text-2xl font-bold">
                    💊 Pharma Stock
                </h1>

                <p class="text-green-200 text-sm mt-1">
                    Gestion de pharmacie
                </p>
            </div>

            <nav class="mt-6 px-3">

                <a href="/dashboard"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    🏠
                    <span>Dashboard</span>
                </a>

                <a href="/produits"
                   class="sidebar-link active-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    💊
                    <span>Produits</span>
                </a>

                <a href="/fournisseurs"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    🚚
                    <span>Fournisseurs</span>
                </a>

                <a href="/lots"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    📦
                    <span>Lots</span>
                </a>

                <a href="/mouvements-stocks"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    🔄
                    <span>Mouvements de stock</span>
                </a>

                <a href="/alertes"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2">
                    ⚠️
                    <span>Alertes</span>
                </a>

                <a href="/utilisateurs"
                   id="usersMenu"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg mb-2 hidden">
                    👥
                    <span>Utilisateurs</span>
                </a>

            </nav>

            <div class="absolute bottom-6 left-3 right-3">

                <button id="logoutButton"
                        class="w-full bg-red-600 hover:bg-red-700 px-4 py-3 rounded-lg transition">
                    🚪 Déconnexion
                </button>

            </div>

        </aside>


        <!-- CONTENU PRINCIPAL -->
        <main class="ml-64 flex-1">

            <!-- HEADER -->
            <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">

                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Modifier un produit
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Mettre à jour les informations du produit
                    </p>
                </div>

                <div class="text-right">
                    <p id="userName" class="font-semibold text-gray-800">
                        Utilisateur
                    </p>

                    <p id="userRole" class="text-sm text-green-600">
                        Rôle
                    </p>
                </div>

            </header>


            <!-- FORMULAIRE -->
            <section class="p-8">

                <div class="max-w-4xl mx-auto">

                    <a href="/produits"
                       class="inline-flex items-center text-green-700 hover:text-green-900 font-semibold mb-6">
                        ← Retour aux produits
                    </a>

                    <div class="bg-white rounded-xl shadow p-8">

                        <h3 class="text-xl font-bold text-gray-800 mb-6">
                            Informations du produit
                        </h3>

                        <div id="messageContainer" class="mb-5"></div>

                        <div id="loadingMessage"
                             class="text-gray-500 mb-5">
                            Chargement du produit...
                        </div>

                        <form id="productForm" class="hidden">

                            <!-- NOM -->
                            <div class="mb-5">
                                <label for="nom"
                                       class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nom du produit *
                                </label>

                                <input type="text"
                                       id="nom"
                                       required
                                       maxlength="255"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                            </div>


                            <!-- CATEGORIE -->
                            <div class="mb-5">
                                <label for="categorie"
                                       class="block text-sm font-semibold text-gray-700 mb-2">
                                    Catégorie *
                                </label>

                                <input type="text"
                                       id="categorie"
                                       required
                                       maxlength="255"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                            </div>


                            <!-- UNITE -->
                            <div class="mb-5">
                                <label for="unite"
                                       class="block text-sm font-semibold text-gray-700 mb-2">
                                    Unité *
                                </label>

                                <select id="unite"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">

                                    <option value="">Sélectionner une unité</option>
                                    <option value="boite">Boîte</option>
                                    <option value="flacon">Flacon</option>
                                    <option value="comprime">Comprimé</option>
                                    <option value="ampoule">Ampoule</option>
                                    <option value="sachet">Sachet</option>
                                    <option value="unite">Unité</option>
                                    <option value="piece">Pièce</option>

                                </select>
                            </div>


                            <!-- PRIX -->
                            <div class="mb-5">
                                <label for="prix"
                                       class="block text-sm font-semibold text-gray-700 mb-2">
                                    Prix unitaire (Ar) *
                                </label>

                                <input type="number"
                                       id="prix"
                                       required
                                       min="0"
                                       step="0.01"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                            </div>


                            <!-- SEUIL -->
                            <div class="mb-6">
                                <label for="seuil_minimal"
                                       class="block text-sm font-semibold text-gray-700 mb-2">
                                    Seuil minimal de stock *
                                </label>

                                <input type="number"
                                       id="seuil_minimal"
                                       required
                                       min="0"
                                       step="1"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                            </div>


                            <!-- BOUTONS -->
                            <div class="flex flex-col sm:flex-row gap-3">

                                <button type="submit"
                                        id="submitButton"
                                        class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold transition">
                                    💾 Enregistrer les modifications
                                </button>

                                <a href="/produits"
                                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold text-center">
                                    Annuler
                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </section>

        </main>

    </div>


    <!-- JAVASCRIPT -->
    <script>

        const token = localStorage.getItem('pharma_token');
        const savedUser = localStorage.getItem('pharma_user');

        const productId = @json($id);

        if (!token) {
            window.location.href = '/login';
        }

        let currentUser = null;

        if (savedUser) {

            currentUser = JSON.parse(savedUser);

            document.getElementById('userName').textContent =
                currentUser.nom ??
                currentUser.name ??
                currentUser.email ??
                'Utilisateur';

            document.getElementById('userRole').textContent =
                currentUser.role ?? 'Utilisateur';

            if (currentUser.role === 'ADMIN') {

                document.getElementById('usersMenu')
                    .classList.remove('hidden');

            } else {

                document.body.innerHTML = `
                    <div class="min-h-screen flex items-center justify-center bg-gray-100">
                        <div class="bg-white rounded-xl shadow p-8 text-center max-w-md">
                            <h2 class="text-2xl font-bold text-red-600 mb-3">
                                Accès refusé
                            </h2>

                            <p class="text-gray-600 mb-5">
                                Seul un administrateur peut modifier un produit.
                            </p>

                            <a href="/produits"
                               class="inline-block bg-green-700 text-white px-5 py-3 rounded-lg">
                                Retour aux produits
                            </a>
                        </div>
                    </div>
                `;

                throw new Error('Accès réservé à ADMIN');

            }

        }


        const productForm =
            document.getElementById('productForm');

        const loadingMessage =
            document.getElementById('loadingMessage');

        const messageContainer =
            document.getElementById('messageContainer');

        const submitButton =
            document.getElementById('submitButton');


        function showMessage(message, type = 'success') {

            const colorClass =
                type === 'error'
                ? 'bg-red-100 text-red-700'
                : 'bg-green-100 text-green-700';

            messageContainer.innerHTML = `
                <div class="${colorClass} px-4 py-3 rounded-lg">
                    ${message}
                </div>
            `;

        }


        // CHARGER LE PRODUIT
        async function loadProduct() {

            try {

                const response = await fetch(`/api/produits/${productId}`, {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }

                });

                if (response.status === 401) {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                    return;

                }

                if (!response.ok) {
                    throw new Error('Produit introuvable');
                }

                const product = await response.json();

                document.getElementById('nom').value =
                    product.nom ?? '';

                document.getElementById('categorie').value =
                    product.categorie ?? '';

                document.getElementById('unite').value =
                    product.unite ?? '';

                document.getElementById('prix').value =
                    product.prix ?? '';

                document.getElementById('seuil_minimal').value =
                    product.seuil_minimal ?? '';

                loadingMessage.classList.add('hidden');
                productForm.classList.remove('hidden');

            } catch (error) {

                console.error(error);

                loadingMessage.textContent =
                    'Impossible de charger le produit.';

                showMessage(
                    'Produit introuvable ou erreur du serveur.',
                    'error'
                );

            }

        }


        // MODIFIER LE PRODUIT
        productForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            submitButton.disabled = true;
            submitButton.textContent = 'Modification en cours...';

            messageContainer.innerHTML = '';

            const productData = {

                nom: document.getElementById('nom').value.trim(),

                categorie: document.getElementById('categorie').value.trim(),

                unite: document.getElementById('unite').value,

                prix: Number(document.getElementById('prix').value),

                seuil_minimal: Number(
                    document.getElementById('seuil_minimal').value
                )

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

                const data = await response.json();

                if (response.status === 401) {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                    return;

                }

                if (response.status === 403) {

                    showMessage(
                        'Accès refusé : seuls les administrateurs peuvent modifier un produit.',
                        'error'
                    );

                    return;

                }

                if (!response.ok) {

                    let errorMessage =
                        data.message ?? 'Erreur lors de la modification.';

                    if (data.errors) {

                        errorMessage = Object.values(data.errors)
                            .flat()
                            .join('<br>');

                    }

                    showMessage(errorMessage, 'error');

                    return;

                }

                showMessage(
                    data.message ?? 'Produit modifié avec succès.',
                    'success'
                );

                setTimeout(function () {

                    window.location.href = '/produits';

                }, 1200);

            } catch (error) {

                console.error(error);

                showMessage(
                    'Impossible de contacter le serveur Laravel.',
                    'error'
                );

            } finally {

                submitButton.disabled = false;
                submitButton.textContent = '💾 Enregistrer les modifications';

            }

        });


        // DECONNEXION
        document.getElementById('logoutButton')
            .addEventListener('click', async function () {

                try {

                    await fetch('/api/auth/logout', {

                        method: 'POST',

                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }

                    });

                } catch (error) {

                    console.error(error);

                } finally {

                    localStorage.removeItem('pharma_token');
                    localStorage.removeItem('pharma_user');

                    window.location.href = '/login';

                }

            });


        loadProduct();

    </script>

</body>

</html>
