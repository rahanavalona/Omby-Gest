
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('dossiers-sanitaires.index') }}"
           class="text-decoration-none text-muted">
            ← Retour aux dossiers
        </a>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <h2 class="fw-bold mb-1">Dossier sanitaire #{{ $dossier->id_dossier_sanitaire }}</h2>
                <p class="text-muted mb-0">Historique médical du bovin.</p>
            </div>

            <a href="{{ route('dossiers-sanitaires.edit', $dossier->id_dossier_sanitaire) }}"
               class="btn btn-success">
                Modifier le dossier
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informations du bovin</h5>

                    <div class="mb-3">
                        <small class="text-muted">Nom</small>
                        <div class="fw-semibold">{{ $bovin->nom ?? 'Non renseigné' }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Identification</small>
                        <div class="fw-semibold">{{ $bovin->numero_identification ?? 'Non renseignée' }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Sexe</small>
                        <div class="fw-semibold">{{ $bovin->sexe ?? 'Non renseigné' }}</div>
                    </div>

                    <div>
                        <small class="text-muted">Statut</small>
                        <div class="fw-semibold">{{ $bovin->statut ?? 'Non renseigné' }}</div>
                    </div>

                    <hr>

                    <small class="text-muted">Date de consultation</small>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::parse($dossier->date_consultation)->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Informations médicales</h5>
                        <span class="badge bg-success-subtle text-success">
                            Données déchiffrées
                        </span>
                    </div>

                    @php
                        $medical = $dossier->donnees_medicales ?? [];
                    @endphp

                    <div class="mb-4">
                        <label class="text-muted small">Maladie</label>
                        <p class="fw-semibold">
                            {{ $medical['maladie'] ?? 'Non renseignée' }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Diagnostic vétérinaire</label>
                        <p class="fw-semibold">
                            {{ $medical['diagnostic'] ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Traitement prescrit</label>
                        <p class="fw-semibold">
                            {{ $medical['traitement'] ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div>
                        <label class="text-muted small">Observations vétérinaires</label>
                        <p class="fw-semibold">
                            {{ $medical['observations'] ?? 'Aucune observation' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
