@extends('layouts.app')

@section('page_title', 'Prévision intelligente du stock')
@section('page_subtitle', 'Analyse des consommations et prévision des risques de rupture')

@push('vite')
    @vite([
        'resources/css/pages/previsions.css',
        'resources/js/pages/previsions.js'
    ])
@endpush

@section('content')
<!-- INTRODUCTION -->
<div class="content-card">

    <div class="card-body">

        <h3 class="intro-title">🤖 Analyse intelligente du stock</h3>

        <p class="intro-text">
            L'analyse utilise les sorties des 30 derniers jours afin d'estimer
            la consommation quotidienne et le nombre de jours avant une
            éventuelle rupture.
        </p>

        <button type="button" id="refreshButton" class="btn-green" style="margin-top:16px;">
            🔄 Actualiser l'analyse
        </button>

    </div>

</div>


<!-- RESUME -->
<div id="summaryGrid" class="summary-grid">

    <div class="summary-card">
        <div class="summary-title">Produits analysés</div>
        <div id="total" class="summary-number total">-</div>
    </div>

    <div class="summary-card">
        <div class="summary-title">Risque critique</div>
        <div id="critique" class="summary-number critical">-</div>
    </div>

    <div class="summary-card">
        <div class="summary-title">Risque élevé</div>
        <div id="eleve" class="summary-number high">-</div>
    </div>

    <div class="summary-card">
        <div class="summary-title">Risque moyen</div>
        <div id="moyen" class="summary-number medium">-</div>
    </div>

    <div class="summary-card">
        <div class="summary-title">Quantité à commander</div>
        <div id="quantiteCommande" class="summary-number low">-</div>
    </div>

</div>


<!-- EXPLICATION -->
<div class="analysis-box">

    <strong>💡 Comment fonctionne cette prévision ?</strong>

    <div class="analysis-box-text">
        Le système analyse les quantités sorties pendant les 30 derniers jours.
        Il calcule ensuite la consommation moyenne quotidienne et estime le nombre
        de jours pendant lesquels le stock actuel peut encore couvrir la demande.
    </div>

</div>


<!-- TABLE -->
<section class="content-card">

    <div class="card-header">

        <h3 class="table-title">📊 Prévisions de rupture</h3>

        <span id="lastUpdate" class="last-update">-</span>

    </div>

    <div class="table-container">

        <div id="loading" class="forecast-loading">
            🤖 Analyse du stock en cours...
        </div>

        <div id="error" class="forecast-error" style="display:none;"></div>

        <table id="predictionTable" class="prediction-table" style="display:none;">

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

            <tbody id="predictionBody"></tbody>

        </table>

        <div id="empty" class="forecast-empty" style="display:none;">
            ✅ Aucun risque de rupture détecté.
        </div>

    </div>

</section>
@endsection
