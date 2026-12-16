/* =====================================================
   PAGE UTILISATEURS (réservée aux administrateurs)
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

let currentUser = null;
let allUsers = [];

try {
    currentUser = JSON.parse(localStorage.getItem('pharma_user') || 'null');
} catch (error) {
    console.error(error);
    currentUser = null;
}

if (!getToken() || !currentUser) {
    forceLogout();
}

// Page réservée aux administrateurs
if (currentUser && currentUser.role !== 'ADMIN') {
    window.location.replace('/dashboard');
}


/* ---------- ELEMENTS ---------- */

const tableBody = document.getElementById('usersTableBody');
const searchInput = document.getElementById('searchInput');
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


/* ---------- CHARGER UTILISATEURS ---------- */

async function loadUsers() {

    const token = getToken();

    if (!token) {
        forceLogout();
        return;
    }

    tableBody.innerHTML = `
        <tr>
            <td colspan="6" class="text-center py-8 text-gray-500">
                Chargement des utilisateurs...
            </td>
        </tr>
    `;

    try {

        const response = await fetch('/api/users', {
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

        if (response.status === 403) {
            window.location.replace('/dashboard');
            return;
        }

        if (!response.ok) {
            throw new Error('Erreur lors du chargement des utilisateurs');
        }

        const data = await response.json();

        allUsers = Array.isArray(data.users) ? data.users : [];

        updateCounters();
        filterUsers();

    } catch (error) {

        console.error(error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-8 text-red-600">
                    ❌ Impossible de charger les utilisateurs.
                </td>
            </tr>
        `;

    }

}


/* ---------- COMPTEURS ---------- */

function updateCounters() {

    document.getElementById('countUsers').textContent = allUsers.length;

    document.getElementById('countAdmins').textContent =
        allUsers.filter(function (user) {
            return user.role === 'ADMIN';
        }).length;

    document.getElementById('countUsersSimple').textContent =
        allUsers.filter(function (user) {
            return user.role === 'USER';
        }).length;

}


/* ---------- RECHERCHE ---------- */

function filterUsers() {

    const search = searchInput.value.toLowerCase().trim();

    const filtered = allUsers.filter(function (user) {

        const text = [user.name, user.nom, user.email, user.role]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();

        return text.includes(search);

    });

    displayUsers(filtered);

}


/* ---------- TABLEAU ---------- */

function displayUsers(users) {

    if (users.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-10 text-gray-500">

                    <div class="text-4xl mb-3">👥</div>

                    <p class="font-semibold">Aucun utilisateur trouvé</p>

                    <p class="text-sm mt-1">
                        Aucun utilisateur ne correspond à votre recherche.
                    </p>

                </td>
            </tr>
        `;

        return;

    }

    tableBody.innerHTML = users.map(function (user) {

        const roleHtml =
            user.role === 'ADMIN'
                ? `
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                        👑 Administrateur
                    </span>
                `
                : `
                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                        👤 Employé
                    </span>
                `;

        let dateCreation = 'N/A';

        if (user.created_at) {

            const date = new Date(user.created_at);

            if (!isNaN(date.getTime())) {
                dateCreation = date.toLocaleDateString('fr-FR');
            }

        }

        const userName = user.name ?? user.nom ?? 'N/A';

        return `
            <tr>

                <td>
                    <span class="font-mono bg-gray-100 px-2 py-1 rounded">
                        ${escapeHtml(user.id)}
                    </span>
                </td>

                <td><strong>${escapeHtml(userName)}</strong></td>

                <td>
                    <span class="text-gray-600">${escapeHtml(user.email)}</span>
                </td>

                <td>${roleHtml}</td>

                <td class="text-gray-600">${escapeHtml(dateCreation)}</td>

                <td>

                    <div class="actions-cell">

                        <button
                            type="button"
                            onclick="openEditModal(${Number(user.id)})"
                            class="action-button edit-button">

                            <span class="action-text">Modifier</span>

                            <img
                                src="/images/actions/modifier.png"
                                alt="Modifier"
                                class="action-icon">

                        </button>

                        <button
                            type="button"
                            onclick="openDeleteModal(${Number(user.id)})"
                            class="action-button delete-button">

                            <span class="action-text">Supprimer</span>

                            <img
                                src="/images/actions/supprimer.png"
                                alt="Supprimer"
                                class="action-icon">

                        </button>

                    </div>

                </td>

            </tr>
        `;

    }).join('');

}


/* ---------- AJOUT ---------- */

function openAddModal() {

    document.getElementById('addUserForm').reset();

    const modal = document.getElementById('addModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeAddModal() {

    const modal = document.getElementById('addModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('addUserForm')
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
            name: document.getElementById('addName').value.trim(),
            email: document.getElementById('addEmail').value.trim(),
            password: document.getElementById('addPassword').value,
            role: document.getElementById('addRole').value
        };

        try {

            const response = await fetch('/api/users', {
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

                let message = result.message ?? 'Impossible de créer l’utilisateur.';

                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                }

                throw new Error(message);

            }

            closeAddModal();

            showMessage('Utilisateur créé avec succès.');

            await loadUsers();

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

    const user = allUsers.find(function (item) {
        return Number(item.id) === Number(id);
    });

    if (!user) {
        showMessage('Utilisateur introuvable.', 'error');
        return;
    }

    document.getElementById('editUserId').value = user.id;
    document.getElementById('editName').value = user.name ?? user.nom ?? '';
    document.getElementById('editEmail').value = user.email ?? '';
    document.getElementById('editPassword').value = '';
    document.getElementById('editRole').value = user.role ?? 'USER';

    const modal = document.getElementById('editModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

function closeEditModal() {

    const modal = document.getElementById('editModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}

document.getElementById('editUserForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const token = getToken();

        if (!token) {
            forceLogout();
            return;
        }

        const id = document.getElementById('editUserId').value;

        const button = document.getElementById('editSubmitButton');

        button.disabled = true;
        button.textContent = 'Modification...';

        const data = {
            name: document.getElementById('editName').value.trim(),
            email: document.getElementById('editEmail').value.trim(),
            role: document.getElementById('editRole').value
        };

        const password = document.getElementById('editPassword').value;

        if (password.trim() !== '') {
            data.password = password;
        }

        try {

            const response = await fetch(`/api/users/${id}`, {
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

                let message = result.message ?? 'Impossible de modifier l’utilisateur.';

                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                }

                throw new Error(message);

            }

            closeEditModal();

            showMessage('Utilisateur modifié avec succès.');

            await loadUsers();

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

    const user = allUsers.find(function (item) {
        return Number(item.id) === Number(id);
    });

    if (!user) {
        showMessage('Utilisateur introuvable.', 'error');
        return;
    }

    if (currentUser && Number(currentUser.id) === Number(user.id)) {
        showMessage('Vous ne pouvez pas supprimer votre propre compte.', 'error');
        return;
    }

    document.getElementById('deleteUserId').value = user.id;

    const userName = user.name ?? user.nom ?? 'Utilisateur';

    document.getElementById('deleteUserName').textContent =
        `${userName} (${user.email})`;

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

        const id = document.getElementById('deleteUserId').value;

        const button = document.getElementById('confirmDeleteButton');

        button.disabled = true;
        button.textContent = 'Suppression...';

        try {

            const response = await fetch(`/api/users/${id}`, {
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
                    result.message ?? 'Impossible de supprimer l’utilisateur.'
                );
            }

            closeDeleteModal();

            showMessage('Utilisateur supprimé avec succès.');

            await loadUsers();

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

searchInput.addEventListener('input', filterUsers);


/* ---------- FONCTIONS APPELEES PAR onclick="..." ----------
   Vite charge ce fichier comme un module : les fonctions doivent
   être rendues globales pour que les boutons du tableau marchent. */

window.openEditModal = openEditModal;
window.openDeleteModal = openDeleteModal;


/* ---------- CHARGEMENT INITIAL ---------- */

if (getToken() && currentUser && currentUser.role === 'ADMIN') {
    loadUsers();
}
