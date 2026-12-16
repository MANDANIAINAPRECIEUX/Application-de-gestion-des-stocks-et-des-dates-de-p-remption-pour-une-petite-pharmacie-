/* =====================================================
   I18N - Pharma Stock (FR -> EN)
   Traduit automatiquement tout le texte affiché quand
   <html lang="en"> : texte des pages, placeholders,
   titres, messages, tableaux et contenus ajoutés par
   JavaScript. En français : ne fait rien.
   Les noms de produits, fournisseurs, etc. ne sont
   jamais modifiés (ils ne sont pas dans le dictionnaire).
===================================================== */

(function () {
    'use strict';

    var html = document.documentElement;

    function isEnglish() {
        return String(html.lang || 'fr').toLowerCase().indexOf('en') === 0;
    }

    if (!isEnglish()) {
        return;
    }


    /* ---------- FORMATS DATE / HEURE / NOMBRES ---------- */

    function patchLocale(proto, method, frLocales, enLocale) {
        var original = proto[method];

        proto[method] = function (locale, options) {
            if (
                isEnglish() &&
                (locale === undefined || frLocales.indexOf(locale) !== -1)
            ) {
                locale = enLocale;
            }
            return original.call(this, locale, options);
        };
    }

    patchLocale(Date.prototype, 'toLocaleDateString', ['fr-FR', 'fr'], 'en-GB');
    patchLocale(Date.prototype, 'toLocaleTimeString', ['fr-FR', 'fr'], 'en-GB');
    patchLocale(Date.prototype, 'toLocaleString', ['fr-FR', 'fr'], 'en-GB');
    patchLocale(Number.prototype, 'toLocaleString', ['fr-FR', 'fr'], 'en-US');


    /* ---------- DICTIONNAIRE FR -> EN ---------- */

    var DICT = {

        /* ===== Commun / layout / paramètres ===== */
        'Paramètres': 'Settings',
        'Ouvrir les paramètres': 'Open settings',
        'Fermer': 'Close',
        'Langue / Language': 'Language',
        'Langue': 'Language',
        'Choisissez votre langue préférée.': 'Choose your preferred language.',
        'Choisir la langue': 'Choose language',
        'Apparence': 'Appearance',
        'Mode sombre': 'Dark mode',
        "Réduit la luminosité de l'écran.": 'Reduces screen brightness.',
        'Activer le mode sombre': 'Enable dark mode',
        'Utilisateur': 'User',
        'Administrateur': 'Administrator',
        'Administrateurs': 'Administrators',
        'Employé': 'Employee',
        'Déconnexion': 'Logout',
        'Déconnexion...': 'Logging out...',
        'Chargement...': 'Loading...',
        'Modifier': 'Edit',
        'Supprimer': 'Delete',
        'Détails': 'Details',
        'Annuler': 'Cancel',
        'Enregistrer': 'Save',
        'Ajouter': 'Add',
        'Actions': 'Actions',
        'Actualiser': 'Refresh',
        'Envoyer': 'Send',
        'Nom': 'Name',
        'Produit': 'Product',
        'Produits': 'Products',
        'Fournisseur': 'Supplier',
        'Fournisseurs': 'Suppliers',
        'Fournisseur :': 'Supplier:',
        'Lot': 'Batch',
        'Lot :': 'Batch:',
        'Lots': 'Batches',
        'Quantité': 'Quantity',
        'Statut': 'Status',
        'Adresse': 'Address',
        'Catégorie': 'Category',
        'Unité': 'Unit',
        'Prix': 'Price',
        'Prix (Ar)': 'Price (Ar)',
        'Valeur': 'Value',
        'Seuil': 'Threshold',
        'Seuil minimal': 'Minimum threshold',
        'Seuil minimal :': 'Minimum threshold:',
        'Péremption': 'Expiry',
        'Péremption :': 'Expiry:',
        'Date de péremption': 'Expiry date',
        'Date de péremption :': 'Expiry date:',
        'Numéro de lot': 'Batch number',
        'Jours restants': 'Days left',
        'Jours restants :': 'Days left:',
        'Périmé depuis': 'Expired for',
        'Périmé depuis :': 'Expired for:',
        'jour(s)': 'day(s)',
        'Non renseigné': 'Not provided',
        'Stock': 'Stock',
        'Stock actuel': 'Current stock',
        'Stock actuel :': 'Current stock:',
        'Stock total': 'Total stock',
        'Stock faible': 'Low stock',
        'Stock normal': 'Normal stock',
        'Normal': 'Normal',
        'Rupture': 'Out of stock',
        'Total produits': 'Total products',
        'Total lots': 'Total batches',
        'Péremption proche': 'Expiring soon',
        'Produits périmés': 'Expired products',
        'Produit périmé': 'Expired product',
        'Lots périmés': 'Expired batches',
        'lot(s) concerné(s)': 'affected batch(es)',
        'Attention': 'Warning',
        'Danger': 'Danger',
        'Valide': 'Valid',
        'Expiré': 'Expired',
        'Expire bientôt': 'Expiring soon',
        'Périmé': 'Expired',
        'Très proche': 'Very close',
        'Proche': 'Close',
        'Entrée': 'Stock in',
        'Sortie': 'Stock out',
        'ENTREE': 'STOCK IN',
        'ENTRÉE': 'STOCK IN',
        'SORTIE': 'STOCK OUT',
        'N/A': 'N/A',
        'Erreur': 'Error',
        'Vérifiez': 'Check',

        /* ===== Messages serveur / erreurs courantes ===== */
        'Impossible de contacter le serveur Laravel.': 'Unable to reach the Laravel server.',
        'Accès refusé.': 'Access denied.',
        'Une erreur est survenue.': 'An error occurred.',
        'Erreur lors de la suppression.': 'Error while deleting.',
        'Non autorisé.': 'Unauthorized.',

        /* ===== Alertes ===== */
        'Liste des alertes': 'Alerts list',
        'Rechercher par produit, fournisseur ou numéro de lot...': 'Search by product, supplier or batch number...',
        'Toutes les alertes': 'All alerts',
        'Niveau': 'Level',
        'Type': 'Type',
        'Informations': 'Information',
        'Chargement des alertes...': 'Loading alerts...',
        "Détails de l'alerte": 'Alert details',
        'Aucune alerte trouvée': 'No alerts found',
        'Aucun élément ne correspond à votre recherche.': 'No item matches your search.',
        'Impossible de charger les alertes.': 'Unable to load alerts.',
        'Erreur lors du chargement des alertes': 'Error while loading alerts',
        'Le stock actuel est inférieur ou égal au seuil minimal.': 'Current stock is at or below the minimum threshold.',
        'Ce lot arrive prochainement à sa date de péremption.': 'This batch is approaching its expiry date.',
        'Ce lot a dépassé sa date de péremption.': 'This batch has passed its expiry date.',
        'Aucune alerte.': 'No alerts.',
        'Aucun stock faible ou problème de péremption détecté.': 'No low stock or expiry issue detected.',
        'Aucune alerte importante.': 'No important alerts.',
        'Tous les stocks et les dates de péremption sont corrects.': 'All stock levels and expiry dates are fine.',
        'Voir les alertes': 'View alerts',
        'Alertes importantes': 'Important alerts',

        /* ===== Dashboard ===== */
        'Derniers mouvements de stock': 'Latest stock movements',
        'Chargement des mouvements...': 'Loading movements...',
        'Aucun mouvement enregistré.': 'No movements recorded.',
        "Ouvrir l'assistant IA": 'Open AI assistant',
        'Assistant IA Pharma Stock': 'Pharma Stock AI Assistant',
        'Analyse intelligente de votre stock': 'Smart analysis of your stock',
        'Risques critiques': 'Critical risks',
        'Risques élevés': 'High risks',
        'Risques moyens': 'Medium risks',
        'Analyse du stock': 'Stock analysis',
        'Prévision basée sur les sorties des 30 derniers jours.': 'Forecast based on outgoing stock over the last 30 days.',
        'IA Stock': 'Stock AI',
        'Analyse du stock en cours...': 'Stock analysis in progress...',
        "Posez votre question à l'IA": 'Ask the AI your question',
        'Vous pouvez demander des informations sur les stocks, les ruptures, les produits ou les mouvements.': 'You can ask about stock levels, stockouts, products or movements.',
        'Ex : Quels produits vont bientôt être en rupture ?': 'E.g. Which products will soon be out of stock?',
        'Ruptures': 'Stockouts',
        'Pourquoi critique ?': 'Why critical ?',
        'Commande prioritaire': 'Priority order',
        'Péremptions': 'Expiries',
        'Résumé du stock': 'Stock summary',
        'Jours de stock': 'Days of stock',
        'Plus de sorties': 'Most outgoing',
        'Réponse': 'Answer',
        "L'analyse affichée utilise actuellement les données disponibles dans votre système Pharma Stock.": 'The analysis shown currently uses the data available in your Pharma Stock system.',
        'Aucune prévision de rupture détectée.': 'No stockout forecast detected.',
        'Aucun produit ne présente actuellement un risque de rupture selon les données disponibles.': 'No product currently shows a risk of stockout based on the available data.',
        'Sorties / 30 jours': 'Outgoing / 30 days',
        'Consommation / jour': 'Consumption / day',
        'Stock estimé': 'Estimated stock',
        'Quantité recommandée :': 'Recommended quantity:',
        'Recommandation :': 'Recommendation:',
        "prévoir une commande d'environ": 'plan an order of about',
        'unité(s) pour maintenir environ 30 jours de stock.': 'unit(s) to maintain about 30 days of stock.',
        'Données insuffisantes': 'Insufficient data',
        'CRITIQUE': 'CRITICAL',
        'ELEVE': 'HIGH',
        'MOYEN': 'MEDIUM',
        'FAIBLE': 'LOW',
        'Analyse des données de Pharma Stock...': 'Analyzing Pharma Stock data...',
        "Impossible d'analyser les données.": 'Unable to analyze the data.',
        "Vérifiez que l'API Laravel est démarrée et que la route IA est disponible.": 'Check that the Laravel API is running and that the AI route is available.',
        'Aucune réponse disponible.': 'No answer available.',
        'Impossible de charger les données du dashboard.': 'Unable to load dashboard data.',
        "Impossible d'effectuer l'analyse intelligente du stock.": 'Unable to run the smart stock analysis.',
        "Vérifiez que l'API du dashboard est accessible.": 'Check that the dashboard API is reachable.',

        /* ===== Fournisseurs ===== */
        'Liste des fournisseurs': 'Suppliers list',
        'Rechercher un fournisseur...': 'Search for a supplier...',
        'Chargement des fournisseurs...': 'Loading suppliers...',
        'Ajouter un fournisseur': 'Add a supplier',
        'Nom du fournisseur': 'Supplier name',
        'Contact': 'Contact',
        'Téléphone ou email': 'Phone or email',
        'Adresse du fournisseur': 'Supplier address',
        'Modifier le fournisseur': 'Edit supplier',
        'Supprimer le fournisseur': 'Delete supplier',
        'Voulez-vous vraiment supprimer le fournisseur :': 'Do you really want to delete the supplier:',
        'Cette action est définitive.': 'This action is permanent.',
        'Aucun fournisseur trouvé.': 'No supplier found.',
        'Impossible de charger les fournisseurs.': 'Unable to load suppliers.',
        'Impossible de charger les informations du fournisseur.': 'Unable to load the supplier information.',
        'Accès refusé : seuls les administrateurs peuvent modifier un fournisseur.': 'Access denied: only administrators can edit a supplier.',
        'Accès refusé : seuls les administrateurs peuvent supprimer un fournisseur.': 'Access denied: only administrators can delete a supplier.',
        'Accès refusé : seuls les administrateurs peuvent ajouter un fournisseur.': 'Access denied: only administrators can add a supplier.',
        'Impossible de modifier le fournisseur.': 'Unable to edit the supplier.',
        'Impossible de supprimer le fournisseur.': 'Unable to delete the supplier.',
        "Impossible d'ajouter le fournisseur.": 'Unable to add the supplier.',
        'Fournisseur modifié avec succès.': 'Supplier updated successfully.',
        'Fournisseur supprimé avec succès.': 'Supplier deleted successfully.',
        'Fournisseur ajouté avec succès.': 'Supplier added successfully.',
        'Fournisseur introuvable.': 'Supplier not found.',

        /* ===== Produits ===== */
        'Liste des produits': 'Products list',
        'Rechercher par nom ou catégorie...': 'Search by name or category...',
        'Chargement des produits...': 'Loading products...',
        'Modifier le produit': 'Edit product',
        'Nom du produit': 'Product name',
        'Ajouter un produit': 'Add a product',
        'Ex : boîte, flacon...': 'E.g. box, bottle...',
        'Supprimer le produit': 'Delete product',
        'Voulez-vous vraiment supprimer le produit :': 'Do you really want to delete the product:',
        'Cette action peut également supprimer les lots associés.': 'This action may also delete the associated batches.',
        'Aucun produit trouvé.': 'No product found.',
        'Impossible de charger les produits.': 'Unable to load products.',
        'Impossible de charger les informations du produit.': 'Unable to load the product information.',
        'Accès refusé : seuls les administrateurs peuvent modifier un produit.': 'Access denied: only administrators can edit a product.',
        'Accès refusé : seuls les administrateurs peuvent supprimer un produit.': 'Access denied: only administrators can delete a product.',
        'Accès refusé : seuls les administrateurs peuvent ajouter un produit.': 'Access denied: only administrators can add a product.',
        'Impossible de modifier le produit.': 'Unable to edit the product.',
        'Impossible de supprimer le produit.': 'Unable to delete the product.',
        "Impossible d'ajouter le produit.": 'Unable to add the product.',
        'Produit modifié avec succès.': 'Product updated successfully.',
        'Produit supprimé avec succès.': 'Product deleted successfully.',
        'Produit ajouté avec succès.': 'Product added successfully.',
        'Produit introuvable.': 'Product not found.',
        'Un produit avec ce nom existe déjà.': 'A product with this name already exists.',
        'Un lot avec ce numéro existe déjà pour ce produit et ce fournisseur.': 'A batch with this number already exists for this product and supplier.',

        /* ===== Lots ===== */
        'Liste des lots': 'Batches list',
        'Ajouter un lot': 'Add a batch',
        'Modifier le lot': 'Edit batch',
        'Supprimer le lot': 'Delete batch',
        'Sélectionner un produit': 'Select a product',
        'Sélectionner un fournisseur': 'Select a supplier',
        'Sélectionner un lot': 'Select a batch',
        'Voulez-vous vraiment supprimer le lot :': 'Do you really want to delete the batch:',
        'Cette action est irréversible.': 'This action cannot be undone.',
        'Aucun lot trouvé.': 'No batch found.',
        'Impossible de charger les lots.': 'Unable to load batches.',
        "Vous n'avez pas l'autorisation de modifier un lot.": 'You are not allowed to edit a batch.',
        "Vous n'avez pas l'autorisation d'ajouter un lot.": 'You are not allowed to add a batch.',
        "Vous n'avez pas l'autorisation de supprimer un lot.": 'You are not allowed to delete a batch.',
        "Vous n'avez pas l'autorisation d'effectuer cette action.": 'You are not allowed to perform this action.',
        'Lot introuvable.': 'Batch not found.',
        'Lot ajouté avec succès.': 'Batch added successfully.',
        'Lot modifié avec succès.': 'Batch updated successfully.',
        'Lot supprimé avec succès.': 'Batch deleted successfully.',
        "Impossible d'enregistrer le lot.": 'Unable to save the batch.',
        'Impossible de supprimer le lot.': 'Unable to delete the batch.',

        /* ===== Mouvements ===== */
        'Liste des mouvements': 'Movements list',
        'Rechercher par produit, fournisseur, lot ou type...': 'Search by product, supplier, batch or type...',
        'Date': 'Date',
        'Date du mouvement': 'Movement date',
        'Mouvements': 'Movements',
        'Ajouter un mouvement': 'Add a movement',
        'Modifier un mouvement': 'Edit a movement',
        'Supprimer un mouvement': 'Delete a movement',
        'Le stock sera automatiquement rétabli après la suppression de ce mouvement.': 'Stock will be automatically restored after this movement is deleted.',
        'Voulez-vous vraiment supprimer ce mouvement ?': 'Do you really want to delete this movement?',
        'Aucun mouvement trouvé': 'No movement found',
        'Aucun mouvement ne correspond à votre recherche.': 'No movement matches your search.',
        'Impossible de charger les mouvements.': 'Unable to load movements.',
        'Ajout en cours...': 'Adding...',
        'Modification...': 'Updating...',
        'Suppression...': 'Deleting...',
        'Mouvement ajouté avec succès.': 'Movement added successfully.',
        'Mouvement modifié avec succès.': 'Movement updated successfully.',
        'Mouvement supprimé avec succès.': 'Movement deleted successfully.',
        'Mouvement introuvable.': 'Movement not found.',
        "Impossible d'ajouter le mouvement.": 'Unable to add the movement.',
        'Impossible de modifier le mouvement.': 'Unable to edit the movement.',
        'Impossible de supprimer le mouvement.': 'Unable to delete the movement.',

        /* ===== Rapports ===== */
        'Produits enregistrés': 'Registered products',
        'Valeur du stock': 'Stock value',
        'Valeur totale estimée': 'Estimated total value',
        'Produits sous le seuil': 'Products below threshold',
        'Péremptions proches': 'Upcoming expiries',
        'Dans les 90 prochains jours': 'Within the next 90 days',
        'État des stocks': 'Stock status report',
        'État du stock': 'Stock status',
        'Consultez la situation actuelle des produits et des lots': 'View the current status of products and batches',
        'Imprimer': 'Print',
        'Rechercher un produit, une catégorie ou un lot...': 'Search for a product, category or batch...',
        'Toutes les catégories': 'All categories',
        'Tous les statuts': 'All statuses',
        'Aucun résultat trouvé.': 'No results found.',
        'Imprimer le rapport': 'Print report',
        "Choisissez l'orientation de la page :": 'Choose the page orientation:',
        'Portrait': 'Portrait',
        'Vertical': 'Vertical',
        'Paysage': 'Landscape',
        'Horizontal': 'Horizontal',
        'Gestion de pharmacie': 'Pharmacy management',
        'Pharma Stock — Gestion de pharmacie': 'Pharma Stock — Pharmacy management',
        'Rapport des péremptions': 'Expiry report',
        'Rapport des mouvements': 'Movements report',
        'Actualisation des rapports...': 'Refreshing reports...',
        'Rapports actualisés.': 'Reports refreshed.',
        'Impossible de charger les données.': 'Unable to load data.',
        'Erreur lors du chargement des rapports.': 'Error while loading reports.',

        /* ===== Prévisions ===== */
        'Prévision intelligente du stock': 'Smart stock forecast',
        'Analyse des consommations et prévision des risques de rupture': 'Consumption analysis and stockout risk forecast',
        'Analyse intelligente du stock': 'Smart stock analysis',
        "L'analyse utilise les sorties des 30 derniers jours afin d'estimer la consommation quotidienne et le nombre de jours avant une éventuelle rupture.": 'The analysis uses outgoing stock from the last 30 days to estimate daily consumption and the number of days before a possible stockout.',
        "Actualiser l'analyse": 'Refresh analysis',
        'Produits analysés': 'Analyzed products',
        'Risque critique': 'Critical risk',
        'Risque élevé': 'High risk',
        'Risque moyen': 'Medium risk',
        'Quantité à commander': 'Quantity to order',
        'Le système analyse les quantités sorties pendant les 30 derniers jours. Il calcule ensuite la consommation moyenne quotidienne et estime le nombre de jours pendant lesquels le stock actuel peut encore couvrir la demande.': 'The system analyzes the quantities that went out over the last 30 days. It then calculates the average daily consumption and estimates how many days the current stock can still cover demand.',
        'Prévisions de rupture': 'Stockout forecasts',
        'Sorties 30 jours': 'Outgoing 30 days',
        'Risque': 'Risk',
        'À commander': 'To order',
        'Non déterminé': 'Not determined',
        'Aucune': 'None',
        'ÉLEVÉ': 'HIGH',
        'Aucun risque de rupture détecté': 'No stockout risk detected',
        'Impossible de récupérer les prévisions': 'Unable to retrieve forecasts',

        /* ===== Utilisateurs ===== */
        'Total utilisateurs': 'Total users',
        'compte(s)': 'account(s)',
        'compte(s) ADMIN': 'ADMIN account(s)',
        'Utilisateurs simples': 'Regular users',
        'compte(s) USER': 'USER account(s)',
        'Liste des utilisateurs': 'Users list',
        'Rechercher par nom ou adresse email...': 'Search by name or email address...',
        'Email': 'Email',
        'Rôle': 'Role',
        'Date de création': 'Creation date',
        'Chargement des utilisateurs...': 'Loading users...',
        'Ajouter un utilisateur': 'Add a user',
        'Modifier un utilisateur': 'Edit a user',
        'Supprimer un utilisateur': 'Delete a user',
        'Adresse email': 'Email address',
        'Adresse e-mail': 'Email address',
        'Mot de passe': 'Password',
        'Nouveau mot de passe': 'New password',
        'Minimum 8 caractères.': 'Minimum 8 characters.',
        "Laisser vide pour conserver l'ancien": 'Leave empty to keep the current one',
        'Laissez vide si vous ne souhaitez pas modifier le mot de passe.': 'Leave empty if you do not want to change the password.',
        'Cette action supprimera définitivement ce compte.': 'This action will permanently delete this account.',
        "Voulez-vous vraiment supprimer l'utilisateur :": 'Do you really want to delete the user:',
        'Aucun utilisateur trouvé': 'No user found',
        'Aucun utilisateur ne correspond à votre recherche.': 'No user matches your search.',
        'Impossible de charger les utilisateurs.': 'Unable to load users.',
        'Utilisateur créé avec succès.': 'User created successfully.',
        'Utilisateur modifié avec succès.': 'User updated successfully.',
        'Utilisateur supprimé avec succès.': 'User deleted successfully.',
        'Utilisateur introuvable.': 'User not found.',
        "Impossible de créer l'utilisateur.": 'Unable to create the user.',
        "Impossible de modifier l'utilisateur.": 'Unable to edit the user.',
        "Impossible de supprimer l'utilisateur.": 'Unable to delete the user.',
        'Vous ne pouvez pas supprimer votre propre compte.': 'You cannot delete your own account.',

        /* ===== Page de connexion ===== */
        'Connexion': 'Login',
        'Gestion intelligente de votre pharmacie': 'Smart management of your pharmacy',
        'Bonjour': 'Hello',
        'Connectez-vous à votre compte': 'Log in to your account',
        'Votre mot de passe': 'Your password',
        'Mot de passe oublié ?': 'Forgot password?',
        'Se connecter': 'Log in',
        'Connexion...': 'Logging in...',
        'Email ou mot de passe incorrect.': 'Incorrect email or password.',
        'Une erreur est survenue lors de la connexion.': 'An error occurred while logging in.'
    };


    /* ---------- MOTIFS (textes avec valeurs dynamiques) ---------- */

    function movementTypeEn(type) {
        return String(type).toUpperCase().indexOf('ENTR') === 0 ? 'STOCK IN' : 'STOCK OUT';
    }

    var PATTERNS = [
        [/^Mis à jour à (.+)$/, 'Updated at $1'],
        [/^([^\p{L}]*)Comment fonctionne cette prévision \?$/u, '$1How does this forecast work?'],
        [/^(\d+) jour\(s\)$/, '$1 day(s)'],
        [/^(\d+) jours dépassés$/, '$1 days overdue'],
        [/^(\d+) jour$/, '$1 day'],
        [/^(\d+) jours$/, '$1 days'],
        [/^(.+)\/jour$/, '$1/day'],
        [/^(.+) - Lot (.+)$/, '$1 - Batch $2'],
        [/^(.+) - (ENTREE|ENTRÉE|SORTIE) - (.+)$/, function (m) {
            return m[1] + ' - ' + movementTypeEn(m[2]) + ' - ' + m[3];
        }],
        [/^Imprimé le (.+) à (.+)$/, 'Printed on $1 at $2'],
        [/^Par : (.+)$/, 'By: $1'],
        [/^(.+) \(Administrateur\)$/, '$1 (Administrator)'],
        [/^(.+) \(Employé\)$/, '$1 (Employee)']
    ];


    /* ---------- MOTEUR DE TRADUCTION ---------- */

    function normalize(text) {
        return String(text)
            .replace(/[\u2018\u2019]/g, "'")
            .replace(/\s+/g, ' ')
            .trim();
    }

    function lookup(core) {
        if (Object.prototype.hasOwnProperty.call(DICT, core)) {
            return DICT[core];
        }

        for (var i = 0; i < PATTERNS.length; i++) {
            var match = core.match(PATTERNS[i][0]);

            if (match) {
                var rule = PATTERNS[i][1];

                return (typeof rule === 'function')
                    ? rule(match)
                    : core.replace(PATTERNS[i][0], rule);
            }
        }

        return null;
    }

    function translateCore(text) {

        var direct = lookup(text);

        if (direct !== null) {
            return direct;
        }

        /* Message sans point final (ex : "Produit ajouté avec succès") */
        if (!/[.:!?…]$/.test(text)) {

            var withDot = lookup(text + '.');

            if (withDot !== null) {
                return withDot.replace(/\.$/, '');
            }
        }

        /* Retire les symboles / emojis au début et la ponctuation à la fin */
        var parts = text.match(/^([^\p{L}\p{N}]*)(.*?)([\s.:!?…]*)$/u);

        if (parts && (parts[1] || parts[3]) && parts[2]) {

            var inner = lookup(parts[2]);

            if (inner !== null) {
                return parts[1] + inner + parts[3];
            }
        }

        return null;
    }

    function translateString(raw) {

        if (!raw || !raw.trim()) {
            return null;
        }

        var core = normalize(raw);
        var result = translateCore(core);

        if (result === null || result === core) {
            return null;
        }

        var lead = raw.match(/^\s*/)[0];
        var trail = raw.match(/\s*$/)[0];

        return lead + result + trail;
    }


    /* ---------- APPLICATION AU DOM ---------- */

    var SKIP_TAGS = {
        SCRIPT: 1, STYLE: 1, TEXTAREA: 1, CODE: 1, PRE: 1, NOSCRIPT: 1
    };

    var ATTRIBUTES = ['placeholder', 'title', 'aria-label', 'alt'];

    function shouldSkip(node) {

        var element = node.nodeType === 1 ? node : node.parentElement;

        while (element) {

            if (SKIP_TAGS[element.tagName]) {
                return true;
            }

            if (
                element.hasAttribute &&
                (
                    element.hasAttribute('data-no-i18n') ||
                    element.classList.contains('notranslate')
                )
            ) {
                return true;
            }

            element = element.parentElement;
        }

        return false;
    }

    function translateTextNode(node) {

        if (shouldSkip(node)) {
            return;
        }

        var translated = translateString(node.nodeValue);

        if (translated !== null) {
            node.nodeValue = translated;
        }
    }

    function translateAttribute(element, name) {

        if (!element.getAttribute || shouldSkip(element)) {
            return;
        }

        var value = element.getAttribute(name);
        var translated = translateString(value);

        if (translated !== null) {
            element.setAttribute(name, translated.trim());
        }
    }

    function translateTree(root) {

        if (!root) {
            return;
        }

        if (root.nodeType === 3) {
            translateTextNode(root);
            return;
        }

        if (root.nodeType !== 1 && root.nodeType !== 9 && root.nodeType !== 11) {
            return;
        }

        if (root.nodeType === 1) {

            ATTRIBUTES.forEach(function (name) {
                if (root.hasAttribute(name)) {
                    translateAttribute(root, name);
                }
            });
        }

        var walker = document.createTreeWalker(
            root,
            NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT,
            null
        );

        var node = walker.nextNode();

        while (node) {

            if (node.nodeType === 3) {

                translateTextNode(node);

            } else {

                ATTRIBUTES.forEach(function (name) {
                    if (node.hasAttribute(name)) {
                        translateAttribute(node, name);
                    }
                });
            }

            node = walker.nextNode();
        }
    }

    function translateTitle() {

        var title = document.title;

        if (!title) {
            return;
        }

        var translated = title
            .split(' - ')
            .map(function (part) {
                var result = translateString(part);
                return result === null ? part : result;
            })
            .join(' - ');

        if (translated !== title) {
            document.title = translated;
        }
    }

    function start() {

        translateTree(document.body);
        translateTitle();

        var observer = new MutationObserver(function (mutations) {

            mutations.forEach(function (mutation) {

                if (mutation.type === 'childList') {

                    mutation.addedNodes.forEach(function (node) {
                        translateTree(node);
                    });

                } else if (mutation.type === 'characterData') {

                    translateTextNode(mutation.target);

                } else if (mutation.type === 'attributes') {

                    translateAttribute(mutation.target, mutation.attributeName);
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ATTRIBUTES
        });
    }

    if (document.body) {
        start();
    } else {
        document.addEventListener('DOMContentLoaded', start);
    }

})();
