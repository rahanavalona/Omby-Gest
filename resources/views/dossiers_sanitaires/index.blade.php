
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Dossiers sanitaires</h2>
            <p class="text-muted mb-0">
                Suivi médical et historique sanitaire des bovins.
            </p>
        </div>

        <a href="{{ route('dossiers-sanitaires.create') }}"
           class="btn btn-success">
            + Nouveau dossier
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Bovin</th>
                            <th>Date de consultation</th>
                            <th>Maladie</th>
                            <th>Diagnostic</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dossiers as $dossier)
                            <tr>
                                <td>
                                    #{{ $dossier->id_dossier_sanitaire }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $dossier->bovin['nom'] ?? 'Bovin inconnu' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $dossier->bovin['numero_identification'] ?? '' }}
                                    </small>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($dossier->date_consultation)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $dossier->donnees_medicales['maladie'] ?? '—' }}
                                </td>

                                <td>
                                    {{ $dossier->donnees_medicales['diagnostic'] ?? '—' }}
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('dossiers-sanitaires.show', $dossier->id_dossier_sanitaire) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Consulter
                                    </a>

                                    <a href="{{ route('dossiers-sanitaires.edit', $dossier->id_dossier_sanitaire) }}"
                                       class="btn btn-sm btn-outline-success">
                                        Modifier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Aucun dossier sanitaire enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
