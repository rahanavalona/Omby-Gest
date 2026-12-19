
@extends('layouts.app')

@section('title', 'Tableau de bord - Omby-Gest')

@section('content')

<style>
    .dashboard {
        display: flex;
        flex-direction: column;
        gap: 26px;
        color: #263b30;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .dashboard-header h1 {
        margin: 0;
        font-size: 27px;
        font-weight: 750;
        color: #183e2b;
        letter-spacing: -0.7px;
    }

    .dashboard-header p {
        margin: 6px 0 0;
        color: #78877e;
        font-size: 14px;
    }

    .dashboard-date {
        padding: 9px 14px;
        background: #f0f5f1;
        border: 1px solid #dce8df;
        border-radius: 9px;
        color: #42634e;
        font-size: 13px;
        font-weight: 600;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 17px;
        font-weight: 700;
        color: #24543a;
        margin: 0 0 15px;
    }

    .section-title::before {
        content: "";
        width: 4px;
        height: 19px;
        background: #348657;
        border-radius: 4px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 15px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 19px;
        background: #fff;
        border: 1px solid #e1eae4;
        border-radius: 13px;
        box-shadow: 0 2px 8px rgba(28, 65, 43, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(28, 65, 43, .08);
    }

    .stat-label {
        color: #718078;
        font-size: 12px;
        font-weight: 600;
        padding-right: 36px;
    }

    .stat-value {
        font-size: 28px;
        line-height: 1.3;
        font-weight: 750;
        color: #205d39;
        margin: 11px 0 5px;
        letter-spacing: -.5px;
    }

    .stat-detail {
        color: #89968e;
        font-size: 11px;
    }

    .stat-icon {
        position: absolute;
        top: 15px;
        right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        color: #348657;
        background: #edf6ef;
    }

    .stat-icon svg {
        width: 21px;
        height: 21px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
    }

    .dashboard-panel {
        min-width: 0;
        padding: 21px;
        background: #fff;
        border: 1px solid #e1eae4;
        border-radius: 13px;
        box-shadow: 0 2px 8px rgba(28, 65, 43, .035);
    }

    .dashboard-panel .section-title {
        margin-bottom: 13px;
    }

    .muted {
        color: #849188;
        font-size: 12px;
    }

    .chart-bars {
        height: 190px;
        display: flex;
        align-items: flex-end;
        gap: 12px;
        padding: 15px 4px 0;
        border-bottom: 1px solid #e5ece7;
    }

    .chart-column {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .chart-bar {
        width: min(38px, 85%);
        min-height: 3px;
        background: linear-gradient(180deg, #72bb8b, #237547);
        border-radius: 6px 6px 0 0;
        transition: height .3s ease;
    }

    .chart-value {
        font-size: 10px;
        color: #53665b;
        font-weight: 600;
    }

    .chart-label {
        font-size: 11px;
        color: #718078;
    }

    .distribution {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 22px;
    }

    .distribution-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .distribution-row strong {
        color: #315a40;
    }

    .progress {
        height: 9px;
        background: #edf2ee;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #60a979, #348657);
        border-radius: 20px;
    }

    .progress-fill.male {
        background: linear-gradient(90deg, #91b5d4, #5487b4);
    }

    .alert-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 13px 0;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
    }

    .alert-item:last-child {
        border-bottom: 0;
    }

    .status-danger,
    .status-warning {
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 650;
    }

    .status-danger {
        color: #b83232;
        background: #fdecec;
    }

    .status-warning {
        color: #916318;
        background: #fff3d9;
    }

    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 11px;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #dfe9e2;
        border-radius: 10px;
        text-decoration: none;
        color: #315a40;
        background: #fff;
        font-size: 12px;
        font-weight: 650;
        transition: all .2s ease;
    }

    .quick-link:hover {
        color: #1d653a;
        background: #f0f7f1;
        border-color: #9fc7aa;
        transform: translateY(-2px);
    }

    .quick-link svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .empty-state {
        color: #89968e;
        font-size: 13px;
        padding: 15px 0;
        text-align: center;
    }

    .dashboard-table {
        width: 100%;
        font-size: 12px;
        border-collapse: collapse;
    }

    .dashboard-table th {
        color: #718078;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        background: #f7faf8;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 11px 9px;
        border-bottom: 1px solid #edf1ee;
    }

    .dashboard-table td {
        color: #45574b;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dashboard-table tbody tr:hover {
        background: #f8fbf9;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .links {
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid #edf1ee;
    }

    .links a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #348657;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
    }

    .links a:hover {
        color: #205d39;
    }

    .links svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dashboard-note {
        padding: 13px 16px;
        border: 1px solid #dce9df;
        border-radius: 9px;
        background: #f2f7f3;
        color: #52665a;
        font-size: 12px;
        line-height: 1.6;
    }

    .stock-total {
        font-size: 29px;
        font-weight: 750;
        color: #237547;
        margin-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        .dashboard {
            gap: 20px;
        }

        .dashboard-header h1 {
            font-size: 22px;
        }

        .dashboard-panel {
            padding: 15px;
        }

        .chart-bars {
            gap: 5px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-value {
            font-size: 23px;
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            top: 11px;
            right: 11px;
        }

        .stat-icon svg {
            width: 18px;
            height: 18px;
        }
    }
</style>

<div class="dashboard">

    {{-- EN-TÊTE --}}
    <div class="dashboard-header">
        <div>
            <h1>Tableau de bord</h1>
            <p>Vue générale de votre exploitation bovine.</p>
        </div>

        <div class="dashboard-date">
            {{ now()->translatedFormat('l d F Y') }}
        </div>
    </div>

    {{-- ERREURS API --}}
    @if(count($apiErrors) > 0)
        <div class="alert alert-error">
            Certaines données n'ont pas pu être chargées :
            {{ implode(', ', $apiErrors) }}.
            Les statistiques correspondantes peuvent être incomplètes.
        </div>
    @endif

    {{-- STATISTIQUES PRINCIPALES --}}
    <section>
        <h2 class="section-title">Vue générale</h2>

        <div class="stats-grid">

            {{-- TOTAL BOVINS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 10 2 7l4 1"/>
                        <path d="m20 10 2-3-4 1"/>
                        <path d="M5 9c0-2 3-4 7-4s7 2 7 4v6c0 3-3 5-7 5s-7-2-7-5z"/>
                        <path d="M8 12h.01M16 12h.01"/>
                        <path d="M9 16c1.5 1 4.5 1 6 0"/>
                    </svg>
                </span>
                <div class="stat-label">Total des bovins</div>
                <div class="stat-value">{{ $totalBovins }}</div>
                <div class="stat-detail">Effectif enregistré</div>
            </div>

            {{-- FEMELLES --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M9 8h.01M15 8h.01"/>
                    </svg>
                </span>
                <div class="stat-label">Femelles</div>
                <div class="stat-value">{{ $totalFemelles }}</div>
                <div class="stat-detail">Femelles enregistrées</div>
            </div>

            {{-- MÂLES --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10" cy="14" r="6"/>
                        <path d="M14.5 9.5 21 3"/>
                        <path d="M15 3h6v6"/>
                    </svg>
                </span>
                <div class="stat-label">Mâles</div>
                <div class="stat-value">{{ $totalMales }}</div>
                <div class="stat-detail">Mâles enregistrés</div>
            </div>

            {{-- UNITÉS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l7-4 7 4v14"/>
                        <path d="M9 21v-5h6v5"/>
                        <path d="M9 9h.01M15 9h.01"/>
                        <path d="M9 12h.01M15 12h.01"/>
                    </svg>
                </span>
                <div class="stat-label">Unités de production</div>
                <div class="stat-value">{{ $unites->count() }}</div>
                <div class="stat-detail">Unités de l'exploitation</div>
            </div>

            {{-- PRODUCTION DU JOUR --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3s7 7.2 7 12a7 7 0 0 1-14 0c0-4.8 7-12 7-12z"/>
                        <path d="M9 16a3 3 0 0 0 3 3"/>
                    </svg>
                </span>
                <div class="stat-label">Production aujourd'hui</div>
                <div class="stat-value">
                    {{ number_format($productionJour, 2, ',', ' ') }}
                </div>
                <div class="stat-detail">Litres de lait</div>
            </div>

            {{-- PRODUCTION DU MOIS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3v18h18"/>
                        <path d="m7 14 4-4 4 3 6-7"/>
                        <path d="M16 6h5v5"/>
                    </svg>
                </span>
                <div class="stat-label">Production du mois</div>
                <div class="stat-value">
                    {{ number_format($productionMois, 2, ',', ' ') }}
                </div>
                <div class="stat-detail">Litres de lait</div>
            </div>

        </div>
    </section>

    {{-- GRAPHIQUES --}}
    <section>
        <h2 class="section-title">Analyse de l'exploitation</h2>

        <div class="dashboard-grid">

            {{-- PRODUCTION LAITIÈRE --}}
            <div class="dashboard-panel">
                <h3 class="section-title">Production laitière</h3>

                <p class="muted" style="font-size:12px;">
                    Évolution des six derniers mois (litres)
                </p>

                @php
                    $maxProduction = max($productionParMois ?: [0]);
                @endphp

                <div class="chart-bars">
                    @foreach($productionParMois as $index => $valeur)
                        <div class="chart-column">
                            <span class="chart-value">
                                {{ number_format($valeur, 0, ',', ' ') }}
                            </span>

                            <div class="chart-bar"
                                 style="height:{{ $maxProduction > 0 ? max(3, ($valeur / $maxProduction) * 135) : 3 }}px;">
                            </div>

                            <span class="chart-label">
                                {{ $moisLabels[$index] ?? '' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- RÉPARTITION DU CHEPTEL --}}
            <div class="dashboard-panel">
                <h3 class="section-title">Répartition du cheptel</h3>

                @php
                    $femellesPourcentage = $totalBovins > 0
                        ? ($totalFemelles / $totalBovins) * 100 : 0;

                    $malesPourcentage = $totalBovins > 0
                        ? ($totalMales / $totalBovins) * 100 : 0;
                @endphp

                <div class="distribution">

                    <div>
                        <div class="distribution-row">
                            <span>Femelles</span>
                            <strong>
                                {{ $totalFemelles }}
                                ({{ number_format($femellesPourcentage, 1) }} %)
                            </strong>
                        </div>

                        <div class="progress">
                            <div class="progress-fill"
                                 style="width:{{ $femellesPourcentage }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="distribution-row">
                            <span>Mâles</span>
                            <strong>
                                {{ $totalMales }}
                                ({{ number_format($malesPourcentage, 1) }} %)
                            </strong>
                        </div>

                        <div class="progress">
                            <div class="progress-fill male"
                                 style="width:{{ $malesPourcentage }}%">
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-note">
                        Effectif total :
                        <strong>{{ $totalBovins }} bovins</strong>.

                        @if($totalFemelles + $totalMales < $totalBovins)
                            Certains bovins ont un sexe non reconnu ou non renseigné.
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- REPRODUCTION ET SANTÉ --}}
    <section>
        <h2 class="section-title">Reproduction et santé animale</h2>

        <div class="stats-grid">

            {{-- REPRODUCTIONS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                    </svg>
                </span>
                <div class="stat-label">Reproductions</div>
                <div class="stat-value">{{ $nombreReproductions }}</div>
                <div class="stat-detail">Enregistrements</div>
            </div>

            {{-- GESTATIONS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                        <path d="m9 15 2 2 4-4"/>
                    </svg>
                </span>
                <div class="stat-label">Gestations</div>
                <div class="stat-value">{{ $nombreGestations }}</div>
                <div class="stat-detail">Gestations enregistrées</div>
            </div>

            {{-- VÊLAGES --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3v3"/>
                        <path d="M8 6 6 4M16 6l2-2"/>
                        <path d="M5 11c0-2 3-4 7-4s7 2 7 4v5c0 3-3 5-7 5s-7-2-7-5z"/>
                        <path d="M9 13h.01M15 13h.01"/>
                        <path d="M10 17h4"/>
                    </svg>
                </span>
                <div class="stat-label">Vêlages</div>
                <div class="stat-value">{{ $nombreVelages }}</div>
                <div class="stat-detail">{{ $nombreVeaux }} veaux enregistrés</div>
            </div>

            {{-- VACCINATIONS --}}
            <div class="stat-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                <div class="stat-label">Vaccinations</div>
                <div class="stat-value">{{ $nombreVaccinations }}</div>
                <div class="stat-detail">Actes enregistrés</div>
            </div>

        </div>
    </section>

    {{-- STOCK ET ALERTES --}}
    <section>
        <h2 class="section-title">Gestion des stocks</h2>

        <div class="dashboard-grid">

            <div class="dashboard-panel">
                <h3 class="section-title">État des stocks</h3>

                <div class="stock-total">
                    {{ $stocks->count() }}
                </div>

                <p class="muted">Stocks enregistrés</p>

                <div style="margin-top:15px;">
                    <strong>Quantité totale :</strong>
                    {{ number_format($quantiteTotaleStock, 3, ',', ' ') }}
                </div>

                <div style="margin-top:18px;">
                    <a href="{{ route('stocks.index') }}" class="btn">
                        Gérer les stocks
                    </a>
                </div>
            </div>

            <div class="dashboard-panel">
                <h3 class="section-title">
                    Alertes de stock
                    <span class="status-danger">{{ $alertes->count() }}</span>
                </h3>

                @forelse($alertes as $alerte)
                    <div class="alert-item">
                        <div>
                            <strong>
                                {{ data_get($alerte, 'nom_intrant', 'Intrant') }}
                            </strong>

                            <div class="muted">
                                Quantité :
                                {{ data_get($alerte, 'quantite', 0) }}
                                {{ data_get($alerte, 'unite_mesure', '') }}
                            </div>
                        </div>

                        <span class="status-danger">Stock bas</span>
                    </div>
                @empty
                    <p class="empty-state">
                        Aucune alerte de stock pour le moment.
                    </p>
                @endforelse
            </div>

        </div>
    </section>

    {{-- RAPPELS --}}
    <section>
        <h2 class="section-title">Suivi sanitaire</h2>

        <div class="dashboard-grid">

            <div class="dashboard-panel">
                <h3 class="section-title">Rappels de vaccination</h3>

                <div class="alert-item">
                    <span>Rappels à venir</span>
                    <strong class="status-warning">
                        {{ $rappelsAvenir }}
                    </strong>
                </div>

                <div class="alert-item">
                    <span>Rappels en retard</span>
                    <strong class="status-danger">
                        {{ $rappelsEnRetard }}
                    </strong>
                </div>

                <div style="margin-top:15px;">
                    <a href="{{ route('vaccinations.index') }}" class="btn">
                        Voir les vaccinations
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- DERNIÈRES ACTIVITÉS --}}
    <section>
        <h2 class="section-title">Dernières activités</h2>

        <div class="dashboard-grid">

            {{-- DERNIÈRES PRODUCTIONS --}}
            <div class="dashboard-panel">
                <h3 class="section-title">Dernières productions</h3>

                <div class="table-wrap">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Période</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($dernieresProductions as $production)
                                <tr>
                                    <td>
                                        {{ data_get($production, 'date_production', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($production, 'periode', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($production, 'quantite_litres', 0) }} L
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        Aucune production enregistrée.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="links">
                    <a href="{{ route('productions.index') }}">
                        Voir toutes les productions
                        <svg viewBox="0 0 24 24">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- DERNIERS MOUVEMENTS --}}
            <div class="dashboard-panel">
                <h3 class="section-title">Derniers mouvements de stock</h3>

                <div class="table-wrap">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($derniersMouvements as $mouvement)
                                <tr>
                                    <td>
                                        {{ data_get($mouvement, 'date_mouvement', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($mouvement, 'type_mouvement', '-') }}
                                    </td>

                                    <td>
                                        {{ data_get($mouvement, 'quantite', 0) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        Aucun mouvement enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="links">
                    <a href="{{ route('stocks.index') }}">
                        Voir les stocks
                        <svg viewBox="0 0 24 24">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- ACCÈS RAPIDES --}}
    <section>
        <h2 class="section-title">Accès rapides</h2>

        <div class="quick-links">

            <a class="quick-link" href="{{ route('bovins.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Ajouter un bovin
            </a>

            <a class="quick-link" href="{{ route('productions.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3s7 7.2 7 12a7 7 0 0 1-14 0c0-4.8 7-12 7-12z"/>
                </svg>
                Saisir une production
            </a>

            <a class="quick-link" href="{{ route('vaccinations.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                Nouvelle vaccination
            </a>

            <a class="quick-link" href="{{ route('reproductions.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                </svg>
                Nouvelle reproduction
            </a>

            <a class="quick-link" href="{{ route('unites-production.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M3 21h18"/>
                    <path d="M5 21V7l7-4 7 4v14"/>
                    <path d="M9 21v-5h6v5"/>
                </svg>
                Ajouter une unité
            </a>

            <a class="quick-link" href="{{ route('stocks.index') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
                </svg>
                Gérer les stocks
            </a>

        </div>
    </section>

    {{-- INFORMATIONS --}}
    <div class="dashboard-note">
        Les statistiques affichées concernent l'exploitation actuellement sélectionnée.
        Dernière consultation : {{ now()->format('d/m/Y à H:i') }}.
    </div>

</div>

@endsection

