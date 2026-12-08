<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Distribox</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/png" href="{{asset('front/logoEmaster.png')}}"/>

    <script src="{{asset('front/js/moment.js')}}"></script>
    <script src="{{asset('front/vendor/chart.js/Chart.js')}}"></script>

    <link href="{{asset('front/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="{{asset('front/css/sb-admin-2.css')}}" rel="stylesheet">
    <link href="{{asset('front/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/css/premium.css')}}" rel="stylesheet">
</head>

@php
    $dxUser = Auth()->user();
    $dxRoles = ['SC' => 'Commercial', 'SP' => 'Superviseur', 'SA' => 'Super Admin', 'FO' => 'Fournisseur', 'CL' => 'Client', 'GE' => 'Gérant', 'DM' => 'Client DMG'];
    $dxRole = $dxRoles[$dxUser->groupe] ?? $dxUser->groupe;
    $dxName = ucfirst($dxUser->personnel);
    $dxParts = preg_split('/\s+/', trim((string) $dxUser->personnel));
    $dxInitials = mb_strtoupper(mb_substr($dxParts[0] ?? '', 0, 1) . mb_substr($dxParts[1] ?? '', 0, 1));
@endphp

<body id="page-top">

<div id="wrapper">

    <!-- ================= Menu latéral ================= -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <a class="sidebar-brand" href="{{route('dashboard')}}">
            <span class="dx-brand">
                <span class="dx-brand-logo"><img src="{{ asset('front/logoEmaster.png') }}" alt="Distribox"></span>
                <span class="dx-brand-text"><strong>DISTRIBOX</strong><span>Gestion commerciale</span></span>
            </span>
        </a>

        <div class="sidebar-heading">Pilotage</div>
        <li class="nav-item {{ Request::is('page/dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('dashboard')}}" title="Tableau de bord">
                <i class="fas fa-chart-pie"></i><span>Tableau de bord</span>
            </a>
        </li>

        <div class="sidebar-heading">Stock</div>
        @if (auth()->user()->groupe != 'GE')
            <li class="nav-item {{ Request::is('page/produits/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{route('produits.index')}}" title="Produits">
                    <i class="fas fa-store"></i><span>Produits</span>
                </a>
            </li>
        @endif
        <li class="nav-item {{ Request::is('page/stock/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('stock.index')}}" title="Gestion du stock">
                <i class="fas fa-box"></i><span>Gestion du stock</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('page/attribution/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('stock.attribution')}}" title="Attribution du stock">
                <i class="fas fa-exchange-alt"></i><span>Attribution du stock</span>
            </a>
        </li>
        @if (auth()->user()->groupe == 'SA')
            <li class="nav-item {{ Request::is('page/entrepots/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{route('entrepots.index')}}" title="Entrepôts">
                    <i class="fas fa-warehouse"></i><span>Entrepôts</span>
                </a>
            </li>
        @endif

        <div class="sidebar-heading">Finances</div>
        <li class="nav-item {{ Request::is('page/recouvrements/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('recouvrements.index')}}" title="Recouvrement">
                <i class="fas fa-hand-holding-usd"></i><span>Recouvrement</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('page/caisses/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('caisses.index')}}" title="Tenue de caisse">
                <i class="fas fa-coins"></i><span>Tenue de caisse</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('page/comptes/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('compte.index')}}" title="Comptes">
                <i class="fas fa-balance-scale"></i><span>Comptes</span>
            </a>
        </li>

        <div class="sidebar-heading">Administration</div>
        <li class="nav-item {{ Request::is('page/utilisateurs/*') ? 'active' : '' }}">
            <a class="nav-link" href="{{route('users.index')}}" title="Utilisateurs">
                <i class="fas fa-users-cog"></i><span>Utilisateurs</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle" title="Réduire / agrandir le menu"></button>
        </div>
    </ul>

    <!-- ================= Contenu ================= -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar static-top">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2" aria-label="Menu">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="d-none d-sm-flex flex-column">
                    <span class="dx-topbar-title">Bonjour, {{ $dxName }}</span>
                    <span class="dx-topbar-date" id="dxToday"></span>
                </div>

                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item d-none d-md-flex mr-3">
                        <span class="dx-role-badge"><i class="fas fa-shield-alt"></i> {{ $dxRole }}</span>
                    </li>
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle dx-user-btn" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="dx-avatar">{{ $dxInitials ?: 'U' }}</span>
                            <span class="d-none d-lg-flex flex-column text-left">
                                <span class="dx-user-name">{{ $dxName }}</span>
                                <span class="dx-user-role">{{ $dxRole }}</span>
                            </span>
                            <i class="fas fa-chevron-down text-muted small ml-1 d-none d-lg-inline"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <h6 class="dropdown-header">Connecté en tant que {{ $dxRole }}</h6>
                            <a class="dropdown-item" href="{{route('admin_pass')}}">
                                <i class="fas fa-key"></i> Modifier le mot de passe
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{route('admin_logout')}}">
                                <i class="fas fa-sign-out-alt text-danger"></i> Déconnexion
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

        <footer class="sticky-footer">
            <div class="container my-auto">
                <div class="dx-footer">
                    © {{ date('Y') }} Distribox Entreprise · Boulevard Marcory VGE, Abidjan, Côte d'Ivoire · +225 0779667033 / 2721266506<br>
                    Développé par <a href="https://christianportfolio.ciatci.com" target="_blank" rel="noopener">Aka Christian</a>
                </div>
            </div>
        </footer>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top" aria-label="Haut de page">
    <i class="fas fa-angle-up"></i>
</a>

<script src="{{asset('front/vendor/jquery/jquery.min.js')}}"></script>
<script src="{{asset('front/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('front/vendor/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('front/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('front/vendor/jquery-easing/jquery.easing.min.js')}}"></script>
<script src="{{asset('front/js/sb-admin-2.min.js')}}"></script>
<script src="{{asset('front/js/premium.js')}}"></script>
<script>
    (function () {
        var el = document.getElementById('dxToday');
        if (el) {
            try { el.textContent = new Date().toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }); } catch (e) {}
        }
    })();
</script>

@yield('js')

</body>
</html>
