@extends('layouts.app')

@push('vite')
    @vite([
        'resources/css/pages/dashboard.css',
        'resources/js/pages/dashboard.js'
    ])
@endpush

@section('header_actions')
<button
    id="openAiButton"
    type="button"
    class="ai-header-button"
    title="Ouvrir l'assistant IA"
    aria-label="Ouvrir l'assistant IA">
    IA
</button>
@endsection

@section('content')
<!-- CARTES STATISTIQUES -->
<div class="stats-grid">

    <div class="stat-card border-green-600">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total produits</p>
                <h3 id="totalProducts" class="text-3xl font-bold text-gray-800 mt-2">0</h3>
            </div>
            <div class="bg-green-100 p-4 rounded-full text-2xl">💊</div>
        </div>
    </div>

    <div class="stat-card border-blue-600">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Stock total</p>
                <h3 id="totalStock" class="text-3xl font-bold text-gray-800 mt-2">0</h3>
            </div>
            <div class="bg-blue-100 p-4 rounded-full text-2xl">📦</div>
        </div>
    </div>

    <div class="stat-card border-purple-600">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Fournisseurs</p>
                <h3 id="totalSuppliers" class="text-3xl font-bold text-gray-800 mt-2">0</h3>
            </div>
            <div class="bg-purple-100 p-4 rounded-full text-2xl">🚚</div>
        </div>
    </div>

    <div class="stat-card border-indigo-600">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total lots</p>
                <h3 id="totalLots" class="text-3xl font-bold text-gray-800 mt-2">0</h3>
            </div>
            <div class="bg-indigo-100 p-4 rounded-full text-2xl">🧾</div>
        </div>
    </div>

    <div class="stat-card border-red-600">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Stock faible</p>
                <h3 id="lowStock" class="text-3xl font-bold text-red-600 mt-2">0</h3>
            </div>
            <div class="bg-red-100 p-4 rounded-full text-2xl">⚠️</div>
        </div>
    </div>

    <div class="stat-card border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Péremption proche</p>
                <h3 id="nearExpiry" class="text-3xl font-bold text-yellow-600 mt-2">0</h3>
            </div>
            <div class="bg-yellow-100 p-4 rounded-full text-2xl">⏳</div>
        </div>
    </div>

    <div class="stat-card border-red-700">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Produits périmés</p>
                <h3 id="expiredProducts" class="text-3xl font-bold text-red-700 mt-2">0</h3>
            </div>
            <div class="bg-red-100 p-4 rounded-full text-2xl">❌</div>
        </div>
    </div>

</div>


<!-- ALERTES -->
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>⚠️ Alertes importantes</strong>
        </div>

        <button id="viewAlertsButton" type="button" class="btn-green">
            Voir les alertes
        </button>

    </div>

    <div class="card-body">

        <div id="alertsContainer">
            <p class="text-gray-500">Chargement des alertes...</p>
        </div>

    </div>

</section>


<!-- DERNIERS MOUVEMENTS -->
<section class="content-card">

    <div class="card-header">

        <div>
            <strong>🔄 Derniers mouvements de stock</strong>
        </div>

    </div>

    <div class="table-container">

        <div id="movementsContainer" class="card-body" style="padding: 0;">

            <p class="text-gray-500" style="padding: 20px;">
                Chargement des mouvements...
            </p>

        </div>

    </div>

</section>
@endsection

@section('modals')
<!-- MODAL ALERTES -->
<div id="alertsModal" class="modal hidden">

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">⚠️ Liste des alertes</div>

            <button id="closeAlertsButton" type="button" class="modal-close">×</button>

        </div>

        <div id="alertsModalContent" class="modal-body">
            <p class="text-gray-500">Chargement...</p>
        </div>

    </div>

</div>


<!-- MODAL IA -->
<div id="aiModal" class="modal hidden">

    <div class="modal-content ai-modal-content">

        <!-- HEADER IA -->
        <div class="modal-header ai-modal-header">

            <div class="ai-title-wrapper">

                <div class="ai-title-icon">🤖</div>

                <div>

                    <div class="modal-title">Assistant IA Pharma Stock</div>

                    <div class="ai-subtitle">Analyse intelligente de votre stock</div>

                </div>

            </div>

            <button id="closeAiButton" type="button" class="modal-close">×</button>

        </div>

        <!-- CORPS IA -->
        <div class="modal-body">

            <!-- RESUME -->
            <div class="ai-summary-grid">

                <div class="ai-summary-card">
                    <div class="ai-summary-label">🚨 Risques critiques</div>
                    <div id="aiCriticalCount" class="ai-summary-number text-red-600">0</div>
                </div>

                <div class="ai-summary-card">
                    <div class="ai-summary-label">⚠️ Risques élevés</div>
                    <div id="aiHighCount" class="ai-summary-number text-orange-600">0</div>
                </div>

                <div class="ai-summary-card">
                    <div class="ai-summary-label">🟡 Risques moyens</div>
                    <div id="aiMediumCount" class="ai-summary-number text-yellow-600">0</div>
                </div>

            </div>

            <!-- ANALYSE -->
            <div>

                <div class="flex items-center justify-between mb-3">

                    <div>

                        <h3 class="font-bold text-gray-800">📊 Analyse du stock</h3>

                        <p class="text-gray-500 text-sm mt-1">
                            Prévision basée sur les sorties des 30 derniers jours.
                        </p>

                    </div>

                    <span class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-xs font-semibold">
                        IA Stock
                    </span>

                </div>

                <div id="aiStockContainer">
                    <p class="text-gray-500">🤖 Analyse du stock en cours...</p>
                </div>

            </div>

            <!-- QUESTION -->
            <div class="ai-question-box">

                <div class="ai-question-title">💬 Posez votre question à l'IA</div>

                <div class="ai-question-help">
                    Vous pouvez demander des informations sur les stocks,
                    les ruptures, les produits ou les mouvements.
                </div>

                <div class="ai-question-row">

                    <input
                        type="text"
                        id="aiQuestionInput"
                        class="ai-question-input"
                        placeholder="Ex : Quels produits vont bientôt être en rupture ?"
                        autocomplete="off">

                    <button type="button" id="aiSendButton" class="ai-send-button">
                        Envoyer
                    </button>

                </div>

                <div class="ai-quick-questions">

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Quels produits vont bientôt être en rupture ?">
                        🚨 Ruptures
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Pourquoi le Paracétamol est-il critique ?">
                        🔎 Pourquoi critique ?
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Quel produit dois-je commander en priorité ?">
                        📦 Commande prioritaire
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Quels produits sont bientôt périmés ?">
                        ⏳ Péremptions
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Donne-moi un résumé de l'état du stock.">
                        📊 Résumé du stock
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Combien de jours de stock reste-t-il ?">
                        ⏳ Jours de stock
                    </button>

                    <button type="button" class="ai-quick-button"
                            data-ai-question="Quels produits ont le plus de sorties ?">
                        📈 Plus de sorties
                    </button>

                </div>

                <div id="aiAnswer" class="ai-answer">

                    <div class="ai-answer-title">🤖 Réponse</div>

                    <div id="aiAnswerText"></div>

                </div>

            </div>

            <!-- INFORMATION -->
            <div class="mt-4 text-xs text-gray-400">
                💡 L'analyse affichée utilise actuellement les données disponibles
                dans votre système Pharma Stock.
            </div>

        </div>

    </div>

</div>
@endsection
