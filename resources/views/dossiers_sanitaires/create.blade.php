
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('dossiers-sanitaires.index') }}"
           class="text-decoration-none text-muted">
            ← Retour aux dossiers
        </a>

        <h2 class="fw-bold mt-3 mb-1">Nouveau dossier sanitaire</h2>
        <p class="text-muted">
            Enregistrer une consultation et les informations médicales d'un bovin.
        </p>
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

            <form method="POST" action="{{ route('dossiers-sanitaires.store') }}">
                @csrf

                <h5 class="fw-bold mb-3">Informations générales</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Bovin concerné *</label>

                        <select name="id_bovin" class="form-select" required>
                            <option value="">Sélectionner un bovin</option>

                            @foreach($bovins as $bovin)
                                <option value="{{ $bovin['id_bovin'] }}"
                                    @selected(old('id_bovin') == $bovin['id_bovin'])>
                                    {{ $bovin['numero_identification'] }}
                                    — {{ $bovin['nom'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date de consultation *</label>

                        <input type="date"
                               name="date_consultation"
                               class="form-control"
                               value="{{ old('date_consultation', date('Y-m-d')) }}"
                               required>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold mb-1">Informations médicales</h5>

                <p class="text-muted small mb-3">
                    Ces informations seront automatiquement protégées par chiffrement AES-256-GCM.
                </p>

                <div class="mb-3">
                    <label class="form-label">Maladie</label>

                    <input type="text"
                           name="maladie"
                           class="form-control"
                           value="{{ old('maladie') }}"
                           maxlength="2000"
                           placeholder="Exemple : Mammite">
                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnostic vétérinaire</label>

                    <textarea name="diagnostic"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Décrire le diagnostic...">{{ old('diagnostic') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Traitement prescrit</label>

                    <textarea name="traitement"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Décrire le traitement...">{{ old('traitement') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Observations vétérinaires</label>

                    <textarea name="observations"
                              class="form-control"
                              rows="4"
                              maxlength="2000"
                              placeholder="Ajouter des observations...">{{ old('observations') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dossiers-sanitaires.index') }}"
                       class="btn btn-light">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-success">
                        Enregistrer le dossier
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
