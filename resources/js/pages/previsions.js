/* =====================================================
   PAGE PREVISIONS
===================================================== */

/* ---------- AUTHENTIFICATION ----------
   Le nom, le rôle, le menu Utilisateurs et la déconnexion
   sont gérés par public/js/layout.js. */

const token = localStorage.getItem('pharma_token');

function redirectToLogin() {

    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');

    window.location.href = '/login';

}

if (!token) {
    redirectToLogin();
}


/* ---------- ECHAPPEMENT HTML ---------- */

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


/* ---------- CLASSE ET TEXTE DU RISQUE ---------- */

function getRiskClass(risque) {

    switch (risque) {
        case 'CRITIQUE': return 'risk-badge risk-critical';
        case 'ELEVE':    return 'risk-badge risk-high';
        case 'MOYEN':    return 'risk-badge risk-medium';
        default:         return 'risk-badge risk-low';
    }

}

function getRiskText(risque) {

    switch (risque) {
        case 'CRITIQUE': return '🔴 CRITIQUE';
        case 'ELEVE':    return '🟠 ÉLEVÉ';
        case 'MOYEN':    return '🟡 MOYEN';
        default:         return '🟢 FAIBLE';
    }

}


/* ---------- CLASSE DES JOURS ---------- */

function getDaysClass(jours) {

    if (jours !== null && jours !== undefined && jours <= 3) {
        return 'days-danger';
    }

    if (jours !== null && jours !== undefined && jours <= 7) {
        return 'days-warning';
    }

    return '';

}


/* ---------- CHARGEMENT DES PREVISIONS ---------- */

async function chargerPrevisions() {

    const loading = document.getElementById('loading');
    const table = document.getElementById('predictionTable');
    const empty = document.getElementById('empty');
    const errorBox = document.getElementById('error');
    const body = document.getElementById('predictionBody');

    loading.style.display = 'block';
    table.style.display = 'none';
    empty.style.display = 'none';
    errorBox.style.display = 'none';

    body.innerHTML = '';

    try {

        const response = await fetch('/api/previsions-ruptures', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        if (!response.ok) {
            throw new Error('Impossible de récupérer les prévisions.');
        }

        const data = await response.json();

        /* ----- RESUME ----- */

        const resume = data.resume || {};

        document.getElementById('total').textContent = resume.total ?? 0;
        document.getElementById('critique').textContent = resume.critique ?? 0;
        document.getElementById('eleve').textContent = resume.eleve ?? 0;
        document.getElementById('moyen').textContent = resume.moyen ?? 0;
        document.getElementById('quantiteCommande').textContent =
            resume.quantite_totale_a_commander ?? 0;

        /* ----- PREVISIONS ----- */

        const previsions = Array.isArray(data.previsions) ? data.previsions : [];

        if (previsions.length === 0) {

            loading.style.display = 'none';
            empty.style.display = 'block';

        } else {

            previsions.forEach(function (item) {

                const jours = item.jours_restants;

                let joursTexte = 'Non déterminé';

                if (jours !== null && jours !== undefined) {
                    joursTexte = jours + ' jour' + (Number(jours) > 1 ? 's' : '');
                }

                const unite = item.unite ? ' ' + escapeHtml(item.unite) : '';

                const categorie = item.categorie
                    ? `<div class="product-category">${escapeHtml(item.categorie)}</div>`
                    : '';

                const aCommander = Number(item.quantite_commande) > 0
                    ? `<span class="order-quantity">+ ${escapeHtml(item.quantite_commande)}${unite}</span>`
                    : '<span class="no-order">Aucune</span>';

                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>
                        <strong>${escapeHtml(item.produit)}</strong>
                        ${categorie}
                    </td>

                    <td>
                        <strong>${escapeHtml(item.stock_actuel)}</strong>${unite}
                    </td>

                    <td>${escapeHtml(item.seuil_minimal)}</td>

                    <td>${escapeHtml(item.sorties_30_jours)}${unite}</td>

                    <td>${escapeHtml(item.consommation_moyenne)}${unite}/jour</td>

                    <td>
                        <span class="${getDaysClass(jours)}">${joursTexte}</span>
                    </td>

                    <td>
                        <span class="${getRiskClass(item.niveau_risque)}">
                            ${getRiskText(item.niveau_risque)}
                        </span>
                    </td>

                    <td>${aCommander}</td>
                `;

                body.appendChild(row);

            });

            loading.style.display = 'none';
            table.style.display = 'table';

        }

        /* ----- DATE DE MISE A JOUR ----- */

        document.getElementById('lastUpdate').textContent =
            'Mis à jour à ' +
            new Date().toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            });

    } catch (error) {

        console.error('Erreur prévisions:', error);

        loading.style.display = 'none';

        errorBox.style.display = 'block';
        errorBox.textContent = '❌ ' + error.message;

    }

}


/* ---------- EVENEMENTS ---------- */

document.getElementById('refreshButton')
    .addEventListener('click', chargerPrevisions);


/* ---------- LANCEMENT AUTOMATIQUE ---------- */

if (token) {
    chargerPrevisions();
}
