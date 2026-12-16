<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>Prévision IA - Pharma Stock</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --pharma-green: #237b08;
        --pharma-green-dark: #195d06;
        --pharma-light: #f4faf2;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f7f5;
        color: #1f2937;
    }

    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 256px;
        height: 100vh;
        background:
            linear-gradient(
                rgba(35, 123, 8, 0.94),
                rgba(35, 123, 8, 0.94)
            ),
            url('/images/capsules-sidebar.jpg');

        background-size: cover;
        background-position: center;

        color: white;
        z-index: 100;
        overflow-y: auto;
    }

    .sidebar-logo {
        padding: 22px 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }

    .sidebar-logo img {
        width: 75px;
        height: 75px;
        object-fit: contain;
        margin: auto;
    }

    .sidebar-logo h1 {
        margin-top: 8px;
        font-size: 20px;
        font-weight: 800;
    }

    .sidebar-logo p {
        font-size: 12px;
        opacity: 0.85;
        margin-top: 3px;
    }

    .menu {
        padding: 18px 12px;
    }

    .menu-title {
        font-size: 11px;
        text-transform: uppercase;
        opacity: 0.65;
        margin: 14px 12px 8px;
        font-weight: 700;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 13px;
        border-radius: 9px;
        margin-bottom: 5px;
        color: white;
        text-decoration: none;
        transition: 0.2s;
        font-size: 14px;
    }

    .menu-link:hover {
        background: rgba(255,255,255,0.14);
    }

    .menu-link.active {
        background: white;
        color: var(--pharma-green);
        font-weight: 700;
    }

    .menu-link img {
        width: 21px;
        height: 21px;
        object-fit: contain;
    }

    .main {
        margin-left: 256px;
        min-height: 100vh;
    }

    .header {
        background: var(--pharma-green);
        color: white;
        padding: 22px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header h2 {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
    }

    .header p {
        margin: 5px 0 0;
        font-size: 13px;
        opacity: 0.9;
    }

    .user-box {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        color: var(--pharma-green);
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 800;
    }

    .content {
        padding: 28px 30px;
    }

    .intro {
        background: white;
        border-radius: 14px;
        padding: 22px;
        border: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }

    .intro h3 {
        margin: 0;
        font-size: 20px;
        color: #166534;
        font-weight: 800;
    }

    .intro p {
        margin: 8px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .refresh-button {
        margin-top: 16px;
        border: none;
        background: var(--pharma-green);
        color: white;
        padding: 10px 17px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .refresh-button:hover {
        background: var(--pharma-green-dark);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        margin-bottom: 24px;
    }

    .summary-card {
        background: white;
        border-radius: 13px;
        padding: 18px;
        border: 1px solid #e5e7eb;
    }

    .summary-title {
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .summary-number {
        margin-top: 8px;
        font-size: 27px;
        font-weight: 800;
    }

    .critical {
        color: #dc2626;
    }

    .high {
        color: #ea580c;
    }

    .medium {
        color: #ca8a04;
    }

    .low {
        color: #16a34a;
    }

    .total {
        color: #166534;
    }

    .analysis-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 22px;
        color: #166534;
    }

    .table-card {
        background: white;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .table-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-header h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f8faf8;
        padding: 13px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        color: #6b7280;
        white-space: nowrap;
    }

    td {
        padding: 14px 13px;
        border-top: 1px solid #edf0ed;
        font-size: 13px;
        white-space: nowrap;
    }

    tr:hover td {
        background: #fafdf9;
    }

    .risk-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .risk-critical {
        background: #fee2e2;
        color: #b91c1c;
    }

    .risk-high {
        background: #ffedd5;
        color: #c2410c;
    }

    .risk-medium {
        background: #fef9c3;
        color: #a16207;
    }

    .risk-low {
        background: #dcfce7;
        color: #15803d;
    }

    .days-danger {
        color: #dc2626;
        font-weight: 800;
    }

    .days-warning {
        color: #ea580c;
        font-weight: 800;
    }

    .order-quantity {
        font-weight: 800;
        color: var(--pharma-green);
    }

    .loading {
        padding: 45px;
        text-align: center;
        color: #6b7280;
    }

    .empty {
        padding: 45px;
        text-align: center;
        color: #6b7280;
    }

    .error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 16px;
        border-radius: 10px;
    }

    @media (max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 800px) {
        .sidebar {
            width: 210px;
        }

        .main {
            margin-left: 210px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .sidebar {
            display: none;
        }

        .main {
            margin-left: 0;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .header,
        .content {
            padding-left: 16px;
            padding-right: 16px;
        }
    }
</style>
```

</head>

<body>

```
<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="sidebar-logo">

        <img
            src="/images/pharma-logo.png"
            alt="Pharma Stock"
        >

        <h1>Pharma Stock</h1>

        <p>Gestion de pharmacie</p>

    </div>

    <nav class="menu">

        <div class="menu-title">
            Navigation
        </div>

        <a href="/dashboard" class="menu-link">
            <img src="/images/sidebar/dashboard.png" alt="">
            Tableau de bord
        </a>

        <a href="/produits" class="menu-link">
            <img src="/images/sidebar/produits.png" alt="">
            Produits
        </a>

        <a href="/fournisseurs" class="menu-link">
            <img src="/images/sidebar/fournisseurs.png" alt="">
            Fournisseurs
        </a>

        <a href="/lots" class="menu-link">
            <img src="/images/sidebar/lots.png" alt="">
            Lots
        </a>

        <a href="/mouvements-stocks" class="menu-link">
            <img src="/images/sidebar/mouvements.png" alt="">
            Mouvements
        </a>

        <a href="/alertes" class="menu-link">
            <img src="/images/sidebar/alertes.png" alt="">
            Alertes
        </a>

        <a href="/rapports" class="menu-link">
            <img src="/images/sidebar/rapports.png" alt="">
            Rapports
        </a>

        <a
            href="/previsions-ruptures"
            class="menu-link active"
        >
            <span style="font-size:20px;">🤖</span>
            Prévision IA
        </a>

        <a
            href="/utilisateurs"
            class="menu-link"
            id="usersMenu"
            style="display:none;"
        >
            <img src="/images/sidebar/utilisateurs.png" alt="">
            Utilisateurs
        </a>

    </nav>

</aside>


<!-- MAIN -->
<main class="main">

    <!-- HEADER -->
    <header class="header">

        <div>
            <h2>Prévision intelligente du stock</h2>

            <p>
                Analyse des consommations et prévision des risques de rupture
            </p>
        </div>

        <div class="user-box">

            <div>
                <div
                    id="userName"
                    style="font-weight:700;"
                >
                    Utilisateur
                </div>

                <div
                    id="userRole"
                    style="font-size:12px; opacity:0.8;"
                >
                    -
                </div>
            </div>

            <div class="user-avatar">
                👤
            </div>

        </div>

    </header>


    <!-- CONTENT -->
    <section class="content">

        <div class="intro">

            <h3>
                🤖 Analyse intelligente du stock
            </h3>

            <p>
                L'analyse utilise les sorties des 30 derniers jours
                afin d'estimer la consommation quotidienne et le nombre
                de jours avant une éventuelle rupture.
            </p>

            <button
                class="refresh-button"
                onclick="chargerPrevisions()"
            >
                🔄 Actualiser l'analyse
            </button>

        </div>


        <!-- RESUME -->
        <div
            id="summaryGrid"
            class="summary-grid"
        >

            <div class="summary-card">

                <div class="summary-title">
                    Produits analysés
                </div>

                <div
                    id="total"
                    class="summary-number total"
                >
                    -
                </div>

            </div>


            <div class="summary-card">

                <div class="summary-title">
                    Risque critique
                </div>

                <div
                    id="critique"
                    class="summary-number critical"
                >
                    -
                </div>

            </div>


            <div class="summary-card">

                <div class="summary-title">
                    Risque élevé
                </div>

                <div
                    id="eleve"
                    class="summary-number high"
                >
                    -
                </div>

            </div>


            <div class="summary-card">

                <div class="summary-title">
                    Risque moyen
                </div>

                <div
                    id="moyen"
                    class="summary-number medium"
                >
                    -
                </div>

            </div>


            <div class="summary-card">

                <div class="summary-title">
                    Quantité à commander
                </div>

                <div
                    id="quantiteCommande"
                    class="summary-number low"
                >
                    -
                </div>

            </div>

        </div>


        <!-- EXPLICATION -->
        <div class="analysis-box">

            <strong>
                💡 Comment fonctionne cette prévision ?
            </strong>

            <div style="margin-top:7px;font-size:13px;line-height:1.6;">

                Le système analyse les quantités sorties pendant
                les 30 derniers jours. Il calcule ensuite la consommation
                moyenne quotidienne et estime le nombre de jours pendant
                lesquels le stock actuel peut encore couvrir la demande.

            </div>

        </div>


        <!-- TABLE -->
        <div class="table-card">

            <div class="table-header">

                <h3>
                    📊 Prévisions de rupture
                </h3>

                <span
                    id="lastUpdate"
                    style="font-size:12px;color:#6b7280;"
                >
                    -
                </span>

            </div>


            <div class="table-wrapper">

                <div
                    id="loading"
                    class="loading"
                >
                    🤖 Analyse du stock en cours...
                </div>

                <div
                    id="error"
                    class="error"
                    style="display:none;margin:20px;"
                ></div>

                <table
                    id="predictionTable"
                    style="display:none;"
                >

                    <thead>

                        <tr>

                            <th>Produit</th>

                            <th>Stock actuel</th>

                            <th>Seuil minimal</th>

                            <th>Sorties 30 jours</th>

                            <th>Consommation / jour</th>

                            <th>Jours restants</th>

                            <th>Risque</th>

                            <th>À commander</th>

                        </tr>

                    </thead>

                    <tbody id="predictionBody">
                    </tbody>

                </table>


                <div
                    id="empty"
                    class="empty"
                    style="display:none;"
                >
                    ✅ Aucun risque de rupture détecté.
                </div>

            </div>

        </div>

    </section>

</main>
```

<script>

    /*
    |--------------------------------------------------------------------------
    | AUTHENTIFICATION
    |--------------------------------------------------------------------------
    */

    const token =
        localStorage.getItem('pharma_token');

    const userStorage =
        localStorage.getItem('pharma_user');


    /*
    |--------------------------------------------------------------------------
    | VERIFICATION CONNEXION
    |--------------------------------------------------------------------------
    */

    if (!token) {

        window.location.href = '/login';

    }


    /*
    |--------------------------------------------------------------------------
    | AFFICHAGE UTILISATEUR
    |--------------------------------------------------------------------------
    */

    try {

        if (userStorage) {

            const user =
                JSON.parse(userStorage);

            document.getElementById('userName').textContent =
                user.name ||
                user.nom ||
                user.email ||
                'Utilisateur';

            document.getElementById('userRole').textContent =
                user.role ||
                user.role_utilisateur ||
                '-';


            /*
            |--------------------------------------------------------------------------
            | MENU UTILISATEURS POUR ADMIN
            |--------------------------------------------------------------------------
            */

            const role =
                String(
                    user.role ||
                    user.role_utilisateur ||
                    ''
                ).toUpperCase();

            if (role === 'ADMIN') {

                document.getElementById(
                    'usersMenu'
                ).style.display = 'flex';

            }
        }

    } catch (error) {

        console.error(
            'Erreur utilisateur:',
            error
        );

    }


    /*
    |--------------------------------------------------------------------------
    | ECHAPPEMENT HTML
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | CLASSE DU RISQUE
    |--------------------------------------------------------------------------
    */

    function getRiskClass(risque) {

        switch (risque) {

            case 'CRITIQUE':
                return 'risk-badge risk-critical';

            case 'ELEVE':
                return 'risk-badge risk-high';

            case 'MOYEN':
                return 'risk-badge risk-medium';

            default:
                return 'risk-badge risk-low';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | TEXTE DU RISQUE
    |--------------------------------------------------------------------------
    */

    function getRiskText(risque) {

        switch (risque) {

            case 'CRITIQUE':
                return '🔴 CRITIQUE';

            case 'ELEVE':
                return '🟠 ÉLEVÉ';

            case 'MOYEN':
                return '🟡 MOYEN';

            default:
                return '🟢 FAIBLE';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CLASSE DES JOURS
    |--------------------------------------------------------------------------
    */

    function getDaysClass(jours) {

        if (
            jours !== null &&
            jours !== undefined &&
            jours <= 3
        ) {

            return 'days-danger';

        }

        if (
            jours !== null &&
            jours !== undefined &&
            jours <= 7
        ) {

            return 'days-warning';

        }

        return '';
    }


    /*
    |--------------------------------------------------------------------------
    | CHARGEMENT DES PREVISIONS
    |--------------------------------------------------------------------------
    */

    async function chargerPrevisions() {

        const loading =
            document.getElementById('loading');

        const table =
            document.getElementById('predictionTable');

        const empty =
            document.getElementById('empty');

        const errorBox =
            document.getElementById('error');

        const body =
            document.getElementById('predictionBody');


        loading.style.display = 'block';

        table.style.display = 'none';

        empty.style.display = 'none';

        errorBox.style.display = 'none';

        body.innerHTML = '';


        try {

            const response =
                await fetch(
                    '/api/previsions-ruptures',
                    {
                        method: 'GET',

                        headers: {

                            'Accept':
                                'application/json',

                            'Authorization':
                                'Bearer ' + token
                        }
                    }
                );


            /*
            |--------------------------------------------------------------------------
            | TOKEN EXPIRE
            |--------------------------------------------------------------------------
            */

            if (response.status === 401) {

                localStorage.removeItem(
                    'pharma_token'
                );

                localStorage.removeItem(
                    'pharma_user'
                );

                window.location.href =
                    '/login';

                return;
            }


            if (!response.ok) {

                throw new Error(
                    'Impossible de récupérer les prévisions.'
                );
            }


            const data =
                await response.json();


            /*
            |--------------------------------------------------------------------------
            | RESUME
            |--------------------------------------------------------------------------
            */

            const resume =
                data.resume || {};


            document.getElementById('total').textContent =
                resume.total ?? 0;

            document.getElementById('critique').textContent =
                resume.critique ?? 0;

            document.getElementById('eleve').textContent =
                resume.eleve ?? 0;

            document.getElementById('moyen').textContent =
                resume.moyen ?? 0;

            document.getElementById(
                'quantiteCommande'
            ).textContent =
                resume.quantite_totale_a_commander ?? 0;


            /*
            |--------------------------------------------------------------------------
            | PREVISIONS
            |--------------------------------------------------------------------------
            */

            const previsions =
                Array.isArray(data.previsions)
                    ? data.previsions
                    : [];


            if (previsions.length === 0) {

                loading.style.display = 'none';

                empty.style.display = 'block';

            } else {

                previsions.forEach(
                    function (item) {

                        const jours =
                            item.jours_restants;

                        let joursTexte =
                            'Non déterminé';

                        if (
                            jours !== null &&
                            jours !== undefined
                        ) {

                            joursTexte =
                                jours + ' jour' +
                                (
                                    Number(jours) > 1
                                        ? 's'
                                        : ''
                                );
                        }


                        const unite =
                            item.unite
                                ? ' ' + escapeHtml(item.unite)
                                : '';


                        const row =
                            document.createElement('tr');


                        row.innerHTML = `

                            <td>

                                <strong>
                                    ${escapeHtml(
                                        item.produit
                                    )}
                                </strong>

                                ${
                                    item.categorie
                                        ? `
                                            <div
                                                style="
                                                    font-size:11px;
                                                    color:#9ca3af;
                                                    margin-top:3px;
                                                "
                                            >
                                                ${escapeHtml(
                                                    item.categorie
                                                )}
                                            </div>
                                          `
                                        : ''
                                }

                            </td>


                            <td>

                                <strong>
                                    ${escapeHtml(
                                        item.stock_actuel
                                    )}
                                </strong>

                                ${unite}

                            </td>


                            <td>
                                ${escapeHtml(
                                    item.seuil_minimal
                                )}
                            </td>


                            <td>
                                ${escapeHtml(
                                    item.sorties_30_jours
                                )}
                                ${unite}
                            </td>


                            <td>
                                ${escapeHtml(
                                    item.consommation_moyenne
                                )}
                                ${unite}/jour
                            </td>


                            <td>

                                <span
                                    class="${getDaysClass(
                                        jours
                                    )}"
                                >
                                    ${joursTexte}
                                </span>

                            </td>


                            <td>

                                <span
                                    class="${getRiskClass(
                                        item.niveau_risque
                                    )}"
                                >
                                    ${getRiskText(
                                        item.niveau_risque
                                    )}
                                </span>

                            </td>


                            <td>

                                ${
                                    Number(
                                        item.quantite_commande
                                    ) > 0

                                        ? `
                                            <span
                                                class="order-quantity"
                                            >
                                                +
                                                ${escapeHtml(
                                                    item.quantite_commande
                                                )}
                                                ${unite}
                                            </span>
                                          `

                                        : `
                                            <span
                                                style="
                                                    color:#9ca3af;
                                                "
                                            >
                                                Aucune
                                            </span>
                                          `
                                }

                            </td>

                        `;


                        body.appendChild(row);

                    }
                );


                loading.style.display = 'none';

                table.style.display = 'table';

            }


            /*
            |--------------------------------------------------------------------------
            | DATE DE MISE A JOUR
            |--------------------------------------------------------------------------
            */

            const maintenant =
                new Date();

            document.getElementById(
                'lastUpdate'
            ).textContent =
                'Mis à jour à ' +
                maintenant.toLocaleTimeString(
                    'fr-FR',
                    {
                        hour: '2-digit',
                        minute: '2-digit'
                    }
                );

        } catch (error) {

            console.error(
                'Erreur prévisions:',
                error
            );

            loading.style.display = 'none';

            errorBox.style.display = 'block';

            errorBox.textContent =
                '❌ ' + error.message;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | LANCEMENT AUTOMATIQUE
    |--------------------------------------------------------------------------
    */

    chargerPrevisions();

</script>

</body>

</html>
