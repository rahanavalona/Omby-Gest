
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('dossiers-sanitaires.show', $dossier->id_dossier_sanitaire) }}"
           class="text-decoration-none text-muted">
            ← Retour au dossier
        </a>

        <h2 class="fw-bold mt-3 mb-1">Modifier le dossier sanitaire</h2>
        <p class="text-muted">Dossier #{{ $dossier->id_dossier_sanitaire }}</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @php
                $medical = $dossier->donnees_medicales ?? [];
            @endphp

            <form method="POST"
                  action="{{ route('dossiers-sanitaires.update', $dossier->id_dossier_sanitaire) }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Bovin concerné</label>

                    <select name="id_bovin" class="form-select" required>
                        @foreach($bovins as $bovin)
                            <option value="{{ $bovin['id_bovin'] }}"
                                @selected(old('id_bovin', $dossier->id_bovin) == $bovin['id_bovin'])>
                                {{ $bovin['numero_identification'] }} — {{ $bovin['nom'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de consultation</label>

                    <input type="date"
                           name="date_consultation"
                           class="form-control"
                           value="{{ old('date_consultation', $dossier->date_consultation) }}"
                           required>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Maladie</label>
                    <input type="text"
                           name="maladie"
                           class="form-control"
                           maxlength="2000"
                           value="{{ old('maladie', $medical['maladie'] ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnostic</label>
                    <textarea name="diagnostic"
                              class="form-control"
                              rows="3"
                              maxlength="2000">{{ old('diagnostic', $medical['diagnostic'] ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Traitement</label>
                    <textarea name="traitement"
                              class="form-control"
                              rows="3"
                              maxlength="2000">{{ old('traitement', $medical['traitement'] ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Observations</label>
                    <textarea name="observations"
                              class="form-control"
                              rows="4"
                              maxlength="2000">{{ old('observations', $medical['observations'] ?? '') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dossiers-sanitaires.show', $dossier->id_dossier_sanitaire) }}"
                       class="btn btn-light">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-success">
                        Enregistrer les modifications
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
