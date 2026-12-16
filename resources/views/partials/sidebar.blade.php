@php
    $menuItems = [
        ['/dashboard',         'dashboardMenu', 'dashboard', 'dashboard',    'dashboard*'],
        ['/produits',          'productsMenu',  'products',  'produits',     'produits*'],
        ['/fournisseurs',      'suppliersMenu', 'suppliers', 'fournisseurs', 'fournisseurs*'],
        ['/lots',              'lotsMenu',      'batches',   'lots',         'lots*'],
        ['/mouvements-stocks', 'movementsMenu', 'movements', 'mouvements',   'mouvements-stocks*'],
        ['/alertes',           'alertsMenu',    'alerts',    'alertes',      'alertes*'],
        ['/rapports',          'reportsMenu',   'reports',   'rapports',     'rapports*'],
        ['/utilisateurs',      'usersMenu',     'users',     'utilisateurs','utilisateurs*'],
    ];
@endphp

<aside class="sidebar">
    <div class="sidebar-content">

        <div class="sidebar-brand">
            <img src="/images/pharma-logo.png" alt="Pharma Stock" class="sidebar-brand-logo">
            <div class="sidebar-brand-title">PHARMA STOCK</div>
            <div class="sidebar-brand-subtitle">{{ __('messages.pharmacy_management') }}</div>
        </div>

        <nav class="sidebar-nav">
            @foreach ($menuItems as [$url, $id, $label, $icon, $pattern])
                <a href="{{ $url }}"
                   id="{{ $id }}"
                   class="sidebar-link {{ request()->is($pattern) ? 'active' : '' }} {{ $id === 'usersMenu' ? 'hidden' : '' }}">

                    <img src="/images/sidebar/{{ $icon }}.png" alt="{{ $label }}" class="sidebar-icon">
                    <img src="/images/sidebar/{{ $icon }} - Copy.png" alt="{{ $label }}" class="sidebar-icon-copy">

                    <span>{{ __('messages.' . $label) }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-user">
            <div id="sidebarUserName" class="sidebar-user-name">Utilisateur</div>
            <div id="sidebarUserRole" class="sidebar-user-role">Employé</div>
        </div>

        <button type="button" id="logoutButton" class="logout-button">
            <svg class="logout-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 17L15 12L10 7" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M15 12H3" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M21 19V5C21 3.89543 20.1046 3 19 3H13" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span>{{ __('messages.logout') }}</span>
        </button>

    </div>
</aside>
