/* =====================================================
   PAGE DASHBOARD
===================================================== */

/* ---------- AUTHENTIFICATION ---------- */

const token = localStorage.getItem('pharma_token');

function redirectToLogin() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.replace('/login');

}

if (!token) {
    redirectToLogin();
}

window.addEventListener('pageshow', function () {

    if (!localStorage.getItem('pharma_token')) {
        window.location.replace('/login');
    }

});

/* Le nom, le rôle, le menu Utilisateurs et la déconnexion
   sont gérés par public/js/layout.js. */


/* ---------- VARIABLES ---------- */

let currentPredictions = [];
let currentDashboardData = null;


/* ---------- PROTECTION HTML ---------- */

function escapeHtml(value) {

    const div = document.createElement('div');
    div.textContent = value ?? '';

    return div.innerHTML;

}


/* ---------- OUTILS POPUPS ---------- */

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


/* ---------- ANALYSE IA ---------- */

function getRiskStyle(level) {

    if (level === 'CRITIQUE') {
        return {
            background: 'bg-red-50',
            border: 'border-red-300',
            titleColor: 'text-red-800',
            badge: 'bg-red-100 text-red-700',
            icon: '🚨'
        };
    }

    if (level === 'ELEVE') {
        return {
            background: 'bg-orange-50',
            border: 'border-orange-200',
            titleColor: 'text-orange-700',
            badge: 'bg-orange-100 text-orange-700',
            icon: '⚠️'
        };
    }

    if (level === 'MOYEN') {
        return {
            background: 'bg-yellow-50',
            border: 'border-yellow-200',
            titleColor: 'text-yellow-700',
            badge: 'bg-yellow-100 text-yellow-700',
            icon: '🟡'
        };
    }

    return {
        background: 'bg-green-50',
        border: 'border-green-200',
        titleColor: 'text-green-700',
        badge: 'bg-green-100 text-green-700',
        icon: '✅'
    };

}

function infoBox(label, value) {

    return `
        <div class="bg-white rounded-lg p-3 border border-gray-100">
            <p class="text-gray-500 text-xs">${label}</p>
            <p class="font-bold text-gray-800 mt-1">${escapeHtml(value)}</p>
        </div>
    `;

}

function renderAiAnalysis(predictions) {

    currentPredictions = predictions ?? [];

    const aiStockContainer = document.getElementById('aiStockContainer');

    let critical = 0;
    let high = 0;
    let medium = 0;

    currentPredictions.forEach(function (prediction) {

        if (prediction.niveau_risque === 'CRITIQUE') {
            critical++;
        } else if (prediction.niveau_risque === 'ELEVE') {
            high++;
        } else if (prediction.niveau_risque === 'MOYEN') {
            medium++;
        }

    });

    document.getElementById('aiCriticalCount').textContent = critical;
    document.getElementById('aiHighCount').textContent = high;
    document.getElementById('aiMediumCount').textContent = medium;

    if (currentPredictions.length === 0) {

        aiStockContainer.innerHTML = `
            <div class="ai-empty">

                <div class="flex items-start gap-3">

                    <div class="text-2xl">🤖</div>

                    <div>

                        <p class="text-green-700 font-semibold">
                            Aucune prévision de rupture détectée.
                        </p>

                        <p class="text-green-600 text-sm mt-1">
                            Aucun produit ne présente actuellement un risque de rupture
                            selon les données disponibles.
                        </p>

                    </div>

                </div>

            </div>
        `;

        return;

    }

    aiStockContainer.innerHTML = currentPredictions.map(function (prediction) {

        const style = getRiskStyle(prediction.niveau_risque);

        let joursTexte = 'Données insuffisantes';

        if (
            prediction.jours_restants !== null &&
            prediction.jours_restants !== undefined
        ) {
            joursTexte = `${prediction.jours_restants} jour(s)`;
        }

        let recommandation = '';

        if (Number(prediction.quantite_commande) > 0) {

            recommandation = `
                <div class="mt-4 bg-white border border-gray-200 rounded-lg p-3">

                    <p class="text-sm text-gray-700">

                        🤖 <strong>Recommandation :</strong>

                        prévoir une commande d'environ
                        <strong>${escapeHtml(prediction.quantite_commande)}</strong>
                        unité(s) pour maintenir environ 30 jours de stock.

                    </p>

                </div>
            `;

        }

        return `
            <div class="${style.background} border ${style.border} ai-prediction">

                <div class="flex items-start gap-4">

                    <div class="text-2xl">${style.icon}</div>

                    <div class="flex-1">

                        <div class="flex flex-wrap items-center justify-between gap-2">

                            <h4 class="font-bold ${style.titleColor}">
                                ${escapeHtml(prediction.produit)}
                            </h4>

                            <span class="${style.badge} px-3 py-1 rounded-full text-xs font-bold">
                                ${escapeHtml(prediction.niveau_risque)}
                            </span>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-4">

                            ${infoBox('Stock actuel', prediction.stock_actuel)}
                            ${infoBox('Sorties / 30 jours', prediction.sorties_30_jours)}
                            ${infoBox('Consommation / jour', prediction.consommation_moyenne)}
                            ${infoBox('Stock estimé', joursTexte)}

                        </div>

                        <div class="mt-4 flex flex-wrap gap-4">

                            <div class="text-sm text-gray-700">
                                📊 Seuil minimal :
                                <strong>${escapeHtml(prediction.seuil_minimal)}</strong>
                            </div>

                            <div class="text-sm text-gray-700">
                                📦 Quantité recommandée :
                                <strong>${escapeHtml(prediction.quantite_commande)}</strong>
                            </div>

                        </div>

                        ${recommandation}

                    </div>

                </div>

            </div>
        `;

    }).join('');

}


/* ---------- QUESTIONS A L'IA ---------- */

async function answerAiQuestion(question) {

    const answerBox = document.getElementById('aiAnswer');
    const answerText = document.getElementById('aiAnswerText');

    answerText.innerHTML = `
        <div class="flex items-center gap-3 text-gray-500">
            <span class="text-xl">🤖</span>
            <span>Analyse des données de Pharma Stock...</span>
        </div>
    `;

    answerBox.classList.add('visible');

    try {

        const response = await fetch('/api/ai/analyser', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({ question: question })
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Impossible d\'analyser les données.');
        }

        answerText.innerHTML = data.answer || 'Aucune réponse disponible.';

    } catch (error) {

        console.error('Erreur IA :', error);

        answerText.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                <p class="text-red-700 font-semibold">
                    ❌ Impossible d'analyser les données.
                </p>

                <p class="text-red-600 text-sm mt-1">
                    Vérifiez que l'API Laravel est démarrée et que la route IA est disponible.
                </p>

            </div>
        `;

    }

}


/* ---------- CHARGER LE DASHBOARD ---------- */

function alertCard(colorClasses, labelColor, numberColor, subColor, label, value) {

    return `
        <div class="${colorClasses} rounded-lg p-4">

            <p class="${labelColor} text-sm">${label}</p>

            <p class="text-2xl font-bold ${numberColor} mt-1">${value}</p>

            <p class="${subColor} text-sm">lot(s) concerné(s)</p>

        </div>
    `;

}

async function loadDashboard() {

    try {

        const response = await fetch('/api/dashboard', {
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
            throw new Error('Erreur lors du chargement du dashboard');
        }

        const data = await response.json();

        currentDashboardData = data;

        const statistiques = data.statistiques ?? {};

        /* ----- STATISTIQUES ----- */

        document.getElementById('totalProducts').textContent =
            statistiques.total_produits ?? 0;

        document.getElementById('totalStock').textContent =
            statistiques.stock_total ?? 0;

        document.getElementById('totalSuppliers').textContent =
            statistiques.total_fournisseurs ?? 0;

        document.getElementById('totalLots').textContent =
            statistiques.total_lots ?? 0;

        document.getElementById('lowStock').textContent =
            statistiques.stock_faible ?? 0;

        document.getElementById('nearExpiry').textContent =
            statistiques.peremption_proche ?? 0;

        document.getElementById('expiredProducts').textContent =
            statistiques.produits_perimes ?? 0;

        /* ----- PREVISIONS IA ----- */

        renderAiAnalysis(data.previsions_rupture ?? []);

        /* ----- ALERTES ----- */

        const alertsContainer = document.getElementById('alertsContainer');

        const stockFaible = statistiques.stock_faible ?? 0;
        const peremptionProche = statistiques.peremption_proche ?? 0;
        const produitsPerimes = statistiques.produits_perimes ?? 0;

        if (stockFaible === 0 && peremptionProche === 0 && produitsPerimes === 0) {

            alertsContainer.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">

                    <p class="text-green-700 font-semibold">
                        ✅ Aucune alerte importante.
                    </p>

                    <p class="text-green-600 text-sm mt-1">
                        Tous les stocks et les dates de péremption sont corrects.
                    </p>

                </div>
            `;

        } else {

            alertsContainer.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    ${alertCard(
                        'bg-red-50 border border-red-200',
                        'text-red-600', 'text-red-700', 'text-red-500',
                        '📦 Stock faible', stockFaible
                    )}

                    ${alertCard(
                        'bg-yellow-50 border border-yellow-200',
                        'text-yellow-700', 'text-yellow-700', 'text-yellow-600',
                        '⏳ Péremption proche', peremptionProche
                    )}

                    ${alertCard(
                        'bg-red-50 border border-red-300',
                        'text-red-700', 'text-red-800', 'text-red-600',
                        '❌ Produits périmés', produitsPerimes
                    )}

                </div>
            `;

        }

        /* ----- DERNIERS MOUVEMENTS ----- */

        const movements = data.derniers_mouvements ?? [];

        const movementsContainer = document.getElementById('movementsContainer');

        if (movements.length === 0) {

            movementsContainer.innerHTML = `
                <p class="text-gray-500" style="padding: 20px;">
                    Aucun mouvement enregistré.
                </p>
            `;

        } else {

            movementsContainer.innerHTML = `
                <table>

                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Fournisseur</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        ${movements.map(function (movement) {

                            const produit = movement.lot?.produit?.nom ?? 'N/A';
                            const fournisseur = movement.lot?.fournisseur?.nom ?? 'N/A';

                            const typeClass =
                                movement.type === 'ENTREE'
                                    ? 'text-green-600'
                                    : 'text-red-600';

                            return `
                                <tr>

                                    <td>${escapeHtml(produit)}</td>

                                    <td>${escapeHtml(fournisseur)}</td>

                                    <td>
                                        <span class="${typeClass} font-semibold">
                                            ${escapeHtml(movement.type ?? 'N/A')}
                                        </span>
                                    </td>

                                    <td>${escapeHtml(movement.quantite ?? 0)}</td>

                                    <td>${escapeHtml(movement.date_mouvement ?? 'N/A')}</td>

                                </tr>
                            `;

                        }).join('')}

                    </tbody>

                </table>
            `;

        }

    } catch (error) {

        console.error('Erreur :', error);

        document.getElementById('alertsContainer').innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                <p class="text-red-600">
                    ❌ Impossible de charger les données du dashboard.
                </p>

            </div>
        `;

        document.getElementById('aiStockContainer').innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                <p class="text-red-600">
                    ❌ Impossible d'effectuer l'analyse intelligente du stock.
                </p>

                <p class="text-red-500 text-sm mt-1">
                    Vérifiez que l'API du dashboard est accessible.
                </p>

            </div>
        `;

    }

}


/* ---------- CHARGER LES ALERTES DETAILLEES ---------- */

function detailedAlert(options) {

    return `
        <div class="${options.box} rounded-lg p-5">

            <div class="flex items-start gap-3">

                <div class="text-2xl">${options.icon}</div>

                <div class="flex-1">

                    <h4 class="font-bold ${options.titleColor}">${options.title}</h4>

                    <p class="text-gray-700 mt-1">
                        ${escapeHtml(options.alerte.produit ?? 'N/A')}
                    </p>

                    <p class="text-sm text-gray-600 mt-2">
                        Fournisseur :
                        <strong>${escapeHtml(options.alerte.fournisseur ?? 'N/A')}</strong>
                    </p>

                    <p class="text-sm text-gray-600">
                        Lot :
                        <strong>${escapeHtml(options.alerte.numero_lot ?? 'N/A')}</strong>
                    </p>

                    ${options.extra}

                </div>

            </div>

        </div>
    `;

}

async function loadAlerts() {

    const alertsModalContent = document.getElementById('alertsModalContent');

    alertsModalContent.innerHTML = `
        <p class="text-gray-500">Chargement des alertes...</p>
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
            redirectToLogin();
            return;
        }

        if (!response.ok) {
            throw new Error('Erreur lors du chargement des alertes');
        }

        const data = await response.json();

        const alertes = data.alertes ?? [];

        if (alertes.length === 0) {

            alertsModalContent.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-5">

                    <p class="text-green-700 font-semibold">✅ Aucune alerte.</p>

                    <p class="text-green-600 text-sm mt-1">
                        Aucun stock faible ou problème de péremption détecté.
                    </p>

                </div>
            `;

            return;

        }

        alertsModalContent.innerHTML = `
            <div class="space-y-4">

                ${alertes.map(function (alerte) {

                    if (alerte.type === 'STOCK_FAIBLE') {

                        return detailedAlert({
                            alerte: alerte,
                            box: 'bg-red-50 border border-red-200',
                            icon: '📦',
                            titleColor: 'text-red-700',
                            title: 'Stock faible',
                            extra: `
                                <p class="text-sm text-red-600 mt-2">
                                    Stock actuel :
                                    <strong>${escapeHtml(alerte.quantite_actuelle ?? 0)}</strong>
                                    — Seuil minimal :
                                    <strong>${escapeHtml(alerte.seuil_minimal ?? 0)}</strong>
                                </p>
                            `
                        });

                    }

                    if (alerte.type === 'PEREMPTION_PROCHE') {

                        return detailedAlert({
                            alerte: alerte,
                            box: 'bg-yellow-50 border border-yellow-200',
                            icon: '⏳',
                            titleColor: 'text-yellow-700',
                            title: 'Péremption proche',
                            extra: `
                                <p class="text-sm text-yellow-700 mt-2">
                                    Date de péremption :
                                    <strong>${escapeHtml(alerte.date_peremption ?? 'N/A')}</strong>
                                </p>

                                <p class="text-sm text-yellow-700">
                                    Jours restants :
                                    <strong>${escapeHtml(alerte.jours_restants ?? 0)}</strong>
                                </p>
                            `
                        });

                    }

                    if (alerte.type === 'PRODUIT_PERIME') {

                        return detailedAlert({
                            alerte: alerte,
                            box: 'bg-red-50 border border-red-300',
                            icon: '❌',
                            titleColor: 'text-red-800',
                            title: 'Produit périmé',
                            extra: `
                                <p class="text-sm text-red-700 mt-2">
                                    Date de péremption :
                                    <strong>${escapeHtml(alerte.date_peremption ?? 'N/A')}</strong>
                                </p>

                                <p class="text-sm text-red-700">
                                    Périmé depuis :
                                    <strong>${escapeHtml(alerte.jours_depuis_peremption ?? 0)}</strong>
                                    jour(s)
                                </p>
                            `
                        });

                    }

                    return '';

                }).join('')}

            </div>
        `;

    } catch (error) {

        console.error('Erreur alertes :', error);

        alertsModalContent.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">

                <p class="text-red-600">❌ Impossible de charger les alertes.</p>

            </div>
        `;

    }

}


/* ---------- POPUP ALERTES ---------- */

document.getElementById('viewAlertsButton')
    .addEventListener('click', async function () {

        openModal('alertsModal');

        await loadAlerts();

    });

document.getElementById('closeAlertsButton')
    .addEventListener('click', function () {
        closeModal('alertsModal');
    });


/* ---------- POPUP IA ---------- */

document.getElementById('openAiButton')
    .addEventListener('click', function () {

        openModal('aiModal');

        document.getElementById('aiQuestionInput').focus();

    });

document.getElementById('closeAiButton')
    .addEventListener('click', function () {
        closeModal('aiModal');
    });

document.getElementById('aiSendButton')
    .addEventListener('click', function () {

        const input = document.getElementById('aiQuestionInput');
        const question = input.value.trim();

        if (!question) {
            input.focus();
            return;
        }

        answerAiQuestion(question);

    });

document.getElementById('aiQuestionInput')
    .addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            document.getElementById('aiSendButton').click();

        }

    });

document.querySelectorAll('[data-ai-question]')
    .forEach(function (button) {

        button.addEventListener('click', function () {

            const question = this.getAttribute('data-ai-question');

            document.getElementById('aiQuestionInput').value = question;

            answerAiQuestion(question);

        });

    });


/* ---------- ECHAP : FERMER LES POPUPS ---------- */

document.addEventListener('keydown', function (event) {

    if (event.key !== 'Escape') {
        return;
    }

    closeModal('aiModal');
    closeModal('alertsModal');

});


/* ---------- LANCEMENT ---------- */

if (token) {

    loadDashboard();

    loadAlerts().catch(function (error) {
        console.warn('Préchargement des alertes impossible :', error);
    });

}
