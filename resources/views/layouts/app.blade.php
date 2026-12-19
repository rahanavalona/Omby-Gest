
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Omby-Gest') | Gestion agricole</title>

    <style>
        :root {
            --primary: #176b45;
            --primary-dark: #104d33;
            --primary-light: #e8f3ed;
            --sidebar: #142c23;
            --sidebar-hover: #203d30;
            --background: #f5f7f6;
            --surface: #ffffff;
            --text: #1c2b24;
            --muted: #78877f;
            --border: #e7ece9;
            --danger: #c03939;
            --success: #218653;
            --warning: #b7791f;
            --radius: 14px;
            --shadow: 0 4px 18px rgba(20, 44, 35, .045);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
        }

        a {
            color: inherit;
        }

        .app-layout {
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 258px;
            background: var(--sidebar);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s ease, width .25s ease;
        }

        .brand {
            height: 82px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 24px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #238455;
            display: grid;
            place-items: center;
            font-size: 19px;
            font-weight: 800;
            color: white;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 750;
            letter-spacing: -.5px;
        }

        .brand-subtitle {
            color: #a6bcb0;
            font-size: 10px;
            margin-top: 3px;
        }

        .sidebar-content {
            padding: 22px 14px;
            overflow-y: auto;
            flex: 1;
        }

        .nav-section {
            margin-bottom: 25px;
        }

        .nav-heading {
            color: #829b8d;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 9px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 9px;
            text-decoration: none;
            color: #c2d1c9;
            font-size: 13px;
            font-weight: 500;
            transition: .18s ease;
        }

        .sidebar-nav a:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-nav a.active {
            background: #23784f;
            color: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,.12);
        }

        .sidebar-nav .nav-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 9px;
            color: #c2d1c9;
            font-size: 12px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .nav-icon {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-footer {
            padding: 17px 20px;
            border-top: 1px solid rgba(255,255,255,.08);
            color: #91a99b;
            font-size: 11px;
            flex-shrink: 0;
        }

        /* MAIN */

        .main-area {
            min-height: 100vh;
            margin-left: 258px;
            transition: margin .25s ease;
        }

        .topbar {
            min-height: 82px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .page-heading {
            font-size: 17px;
            font-weight: 700;
        }

        .page-subheading {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .menu-toggle {
            border: 0;
            background: transparent;
            color: var(--text);
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            display: grid;
            place-items: center;
        }

        .menu-toggle:hover {
            background: var(--background);
        }

        .menu-toggle svg {
            width: 21px;
            height: 21px;
        }

        .tenant-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
        }

        .tenant-symbol {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 800;
        }

        .tenant-info {
            min-width: 100px;
        }

        .tenant-label {
            color: var(--muted);
            font-size: 10px;
        }

        .tenant-name {
            font-size: 12px;
            font-weight: 700;
            margin-top: 3px;
        }

        .tenant-box form {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .tenant-box select {
            max-width: 145px;
            border: 1px solid var(--border);
            background: #f9fbfa;
            border-radius: 7px;
            padding: 7px;
            font-size: 11px;
        }

        .tenant-box button {
            border: 0;
            border-radius: 7px;
            padding: 8px 10px;
            color: white;
            background: var(--primary);
            cursor: pointer;
            font-size: 11px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 750;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .user-info {
            font-size: 12px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .user-role {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .content-area {
            padding: 30px 34px 45px;
        }

        .content-inner {
            max-width: 1500px;
            margin: auto;
        }

        /* GLOBAL COMPONENTS */

        .card,
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
        }

        h1 {
            color: var(--text);
            font-size: 25px;
            font-weight: 750;
            letter-spacing: -.6px;
            margin: 0 0 8px;
        }

        h2 {
            font-size: 19px;
            font-weight: 700;
        }

        h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .subtitle {
            color: var(--muted);
            margin: 0 0 24px;
            line-height: 1.6;
        }

        .muted {
            color: var(--muted);
        }

        .btn,
        button.btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 650;
            transition: .2s ease;
        }

        .btn:hover,
        button.btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #eef2ef;
            color: #405248;
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #e1e9e4;
            color: var(--text);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .actions-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e9f6ee;
            color: #176b45;
            border: 1px solid #ccebd8;
        }

        .alert-error {
            background: #fff0f0;
            color: #a52e2e;
            border: 1px solid #f3d0d0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 17px;
        }

        .stat {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px;
        }

        .stat h3 {
            color: var(--primary);
            margin: 0 0 8px;
        }

        .stat p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f7faf8;
            color: #53675b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
        }

        td {
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fafcfb;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            color: #405248;
            font-size: 13px;
            font-weight: 650;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce5df;
            border-radius: 9px;
            background: #fff;
            color: var(--text);
            font: inherit;
            font-size: 13px;
            outline: none;
            transition: border .2s, box-shadow .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #4c9b70;
            box-shadow: 0 0 0 3px rgba(35,117,71,.09);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 5px;
        }

        .details p {
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            margin: 0;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 14px;
            margin-bottom: 20px;
            padding: 17px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .filters .field {
            min-width: 180px;
            flex: 1;
        }

        .filters label {
            margin-top: 0;
        }

        .pagination {
            margin-top: 18px;
        }

        nav[role="navigation"] svg {
            width: 16px;
            height: 16px;
        }

        nav[role="navigation"] div {
            margin-top: 10px;
        }

        .inline {
            display: inline;
        }

        .links {
            margin-top: 16px;
        }

        /* RESPONSIVE */

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 1050px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-area {
                margin-left: 0;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.38);
                z-index: 90;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                height: auto;
                min-height: 72px;
                padding: 13px 16px;
            }

            .topbar-right {
                gap: 9px;
            }

            .tenant-box {
                padding: 6px;
            }

            .tenant-info {
                display: none;
            }

            .tenant-box select {
                max-width: 110px;
            }

            .user-info {
                display: none;
            }

            .content-area {
                padding: 20px 14px 35px;
            }

            .card,
            .form-card {
                padding: 17px;
            }

            h1 {
                font-size: 22px;
            }
        }

        @media (max-width: 420px) {
            .tenant-box form {
                flex-wrap: wrap;
            }

            .tenant-box button {
                display: none;
            }

            .page-heading {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

@php
    $tenantOptions = collect();
    $activeTenant = null;
    $activeTenantId = (int) session('current_exploitation_id');

    if (auth()->check()) {
        $tenantOptions = auth()->user()
            ->exploitations()
            ->where('exploitations.actif', '>', 0)
            ->orderBy('exploitations.nom')
            ->get();

        $activeTenant = $tenantOptions->firstWhere(
            'id_exploitation',
            $activeTenantId
        );
    }

    $currentTitle = trim($__env->yieldContent('title', 'Tableau de bord'));

    $userEmail = auth()->check()
        ? auth()->user()->email
        : '';

    $userInitial = $userEmail
        ? strtoupper(substr($userEmail, 0, 1))
        : 'U';

    $currentRole = $activeTenant?->pivot?->role ?? 'Utilisateur';
@endphp

<div class="app-layout">

    <!-- BARRE LATERALE -->
    <aside class="sidebar" id="sidebar">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">O</span>

            <span>
                <span class="brand-name">OMBY-GEST</span>
                <span class="brand-subtitle" style="display:block">
                    GESTION D'EXPLOITATION
                </span>
            </span>
        </a>

        <div class="sidebar-content">

            <!-- GENERAL -->
            <div class="nav-section">
                <div class="nav-heading">Général</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                            </svg>
                        </span>
                        Tableau de bord
                    </a>

                    <a href="{{ route('exploitations.index') }}"
                       class="{{ request()->routeIs('exploitations.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 21V8l9-5 9 5v13"/>
                                <path d="M9 21v-8h6v8M3 10h18"/>
                            </svg>
                        </span>
                        Exploitations
                    </a>

                    <a href="{{ route('unites-production.index') }}"
                       class="{{ request()->routeIs('unites-production.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-7h6v7"/>
                            </svg>
                        </span>
                        Unités de production
                    </a>

                </nav>
            </div>

            <!-- ELEVAGE BOVIN -->
            <div class="nav-section">
                <div class="nav-heading">Élevage bovin</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('bovins.index') }}"
                       class="{{ request()->routeIs('bovins.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 10 2 7l4 1M20 10l2-3-4 1M5 10c0-2 3-4 7-4s7 2 7 4v7c0 2-3 4-7 4s-7-2-7-4z"/>
                                <path d="M9 13h.01M15 13h.01M10 17h4"/>
                            </svg>
                        </span>
                        Bovins
                    </a>

                    <a href="{{ route('reproductions.index') }}"
                       class="{{ request()->routeIs('reproductions.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11z"/>
                            </svg>
                        </span>
                        Reproductions
                    </a>

                    <a href="{{ route('gestations.index') }}"
                       class="{{ request()->routeIs('gestations.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                        Gestations
                    </a>

                    <a href="{{ route('velages.index') }}"
                       class="{{ request()->routeIs('velages.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 3v18M5 8l7-5 7 5M5 16l7 5 7-5"/>
                            </svg>
                        </span>
                        Vêlages
                    </a>

                </nav>
            </div>

            <!-- PRODUCTION -->
            <div class="nav-section">
                <div class="nav-heading">Production</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('productions.index') }}"
                       class="{{ request()->routeIs('productions.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M8 3h8v3l-1 2v11a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2V8L8 6z"/>
                                <path d="M8 13h8"/>
                            </svg>
                        </span>
                        Production laitière
                    </a>

                </nav>
            </div>

            <!-- SANTE ANIMALE -->
            <div class="nav-section">
                <div class="nav-heading">Santé animale</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('vaccins.index') }}"
                       class="{{ request()->routeIs('vaccins.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m14 4 6 6M4 20l5-1 11-11-4-4L5 15zM12 6l6 6"/>
                            </svg>
                        </span>
                        Vaccins
                    </a>

                    <a href="{{ route('vaccinations.index') }}"
                       class="{{ request()->routeIs('vaccinations.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 3v18M3 12h18"/>
                            </svg>
                        </span>
                        Vaccinations
                    </a>

                    <a href="{{ route('dossiers-sanitaires.index') }}"
                       class="{{ request()->routeIs('dossiers-sanitaires.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16v16H4z"/>
                                <path d="M12 8v8M8 12h8"/>
                            </svg>
                        </span>
                        Dossiers sanitaires
                    </a>

                </nav>
            </div>

            <!-- GESTION DES RESSOURCES -->
            <div class="nav-section">
                <div class="nav-heading">Gestion des ressources</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('stocks.index') }}"
                       class="{{ request()->routeIs('stocks.*', 'intrants.*', 'mouvements-stock.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 7 12 3l9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/>
                            </svg>
                        </span>
                        Stocks et intrants
                    </a>

                    <!-- FINANCES -->
                    <a href="{{ route('finances.index') }}"
                       class="{{ request()->routeIs('finances.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="M3 10h18M7 15h3"/>
                            </svg>
                        </span>
                        Finances
                    </a>

                </nav>
            </div>

            <!-- OUTILS -->
            <div class="nav-section">
                <div class="nav-heading">Outils</div>

                <nav class="sidebar-nav">

                    <a href="{{ route('cryptographie.index') }}"
                       class="{{ request()->routeIs('cryptographie.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
                            </svg>
                        </span>
                        Cryptographie
                    </a>

                </nav>
            </div>

            <!-- SECURITE ET ADMINISTRATION -->
            <div class="nav-section">

                <div class="nav-heading">
                    Sécurité et administration
                </div>

                <nav class="sidebar-nav">

                    @if($activeTenant?->pivot?->role === 'ADMINISTRATEUR')

                        <a href="{{ route('utilisateurs.index') }}"
                           class="{{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}">

                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="9" cy="8" r="4"/>
                                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                                    <path d="M17 11a4 4 0 0 0 0-7"/>
                                    <path d="M22 21v-2a7 7 0 0 0-5-6.7"/>
                                </svg>
                            </span>

                            Gestion des utilisateurs
                        </a>

                    @endif

                </nav>

                <div class="nav-info">
                    <span class="nav-icon">●</span>
                    Authentification : Active
                </div>

                <div class="nav-info">
                    <span class="nav-icon">●</span>
                    Utilisateur : {{ $userEmail }}
                </div>

                <div class="nav-info">
                    <span class="nav-icon">●</span>
                    Rôle actuel : {{ $currentRole }}
                </div>

            </div>

        </div>

        <div class="sidebar-footer">
            Omby-Gest · Gestion agricole
        </div>

    </aside>

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-area">

        <!-- BARRE SUPERIEURE -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle"
                        id="menuToggle"
                        type="button"
                        aria-label="Ouvrir le menu">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <div>
                    <div class="page-heading">
                        @yield('title', 'Tableau de bord')
                    </div>

                    <div class="page-subheading">
                        Espace de gestion de votre exploitation
                    </div>
                </div>

            </div>

            <div class="topbar-right">

                <!-- EXPLOITATION ACTIVE -->
                @if($activeTenant)

                    <div class="tenant-box">

                        <div class="tenant-symbol">E</div>

                        <div class="tenant-info">
                            <div class="tenant-label">
                                Exploitation active
                            </div>

                            <div class="tenant-name">
                                {{ $activeTenant->nom }}
                            </div>
                        </div>

                        @if($tenantOptions->count() > 1)

                            <form method="POST"
                                  action="{{ route('exploitation.switch') }}">

                                @csrf

                                <select name="exploitation_id"
                                        aria-label="Choisir une exploitation">

                                    @foreach($tenantOptions as $tenant)

                                        <option value="{{ $tenant->id_exploitation }}"
                                            {{ $tenant->id_exploitation == $activeTenantId ? 'selected' : '' }}>

                                            {{ $tenant->nom }}

                                        </option>

                                    @endforeach

                                </select>

                                <button type="submit">
                                    Changer
                                </button>

                            </form>

                        @endif

                    </div>

                @endif

                <!-- UTILISATEUR CONNECTE -->
                @if(auth()->check())

                    <div class="user-avatar">
                        {{ $userInitial }}
                    </div>

                    <div class="user-info">

                        {{ $userEmail }}

                        <span class="user-role">
                            {{ $currentRole }}
                        </span>

                    </div>

                @endif

                <!-- DECONNEXION -->
                @if(auth()->check())

                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit" class="btn btn-secondary">
                            Déconnexion
                        </button>

                    </form>

                @endif

            </div>

        </header>

        <!-- CONTENU DES PAGES -->
        <main class="content-area">

            <div class="content-inner">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->has('api'))
                    <div class="alert alert-error">
                        {{ $errors->first('api') }}
                    </div>
                @endif

                @yield('content')

            </div>

        </main>

    </div>

</div>

<!-- JAVASCRIPT MENU RESPONSIVE -->
<script>
    (() => {

        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !toggle || !overlay) {
            return;
        }

        const closeMenu = () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        };

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', closeMenu);

        document.querySelectorAll('.sidebar-nav a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

    })();
</script>

@stack('scripts')

</body>
</html>
