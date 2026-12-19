
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le cycle de production</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('cycles-production.update', $cycle->id_cycle_production) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="id_campagne">Campagne *</label>
                <select name="id_campagne" id="id_campagne" required>
                    @foreach($campagnes as $campagne)
                        <option value="{{ $campagne->id_campagne }}"
                            @selected(old('id_campagne', $cycle->id_campagne) == $campagne->id_campagne)>
                            {{ $campagne->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nom">Nom du cycle *</label>
                <input type="text" name="nom" id="nom"
                       value="{{ old('nom', $cycle->nom) }}" required maxlength="150">
            </div>

            <div class="form-group">
                <label for="type_production">Type de production *</label>
                <select name="type_production" id="type_production" required>
                    @foreach([
                        'LAIT' => 'Production laitière',
                        'REPRODUCTION' => 'Reproduction',
                        'ENGRAISSEMENT' => 'Engraissement',
                        'ELEVAGE' => 'Élevage',
                        'AUTRE' => 'Autre'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('type_production', $cycle->type_production) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3">{{ old('description', $cycle->description) }}</textarea>
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" name="date_debut" id="date_debut"
                           value="{{ old('date_debut', $cycle->date_debut) }}" required>
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" name="date_fin" id="date_fin"
                           value="{{ old('date_fin', $cycle->date_fin) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="statut">Statut *</label>
                <select name="statut" id="statut" required>
                    @foreach([
                        'PLANIFIEE' => 'Planifié',
                        'EN_COURS' => 'En cours',
                        'TERMINEE' => 'Terminé',
                        'ANNULEE' => 'Annulé'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('statut', $cycle->statut) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn">Enregistrer les modifications</button>
            <a href="{{ route('cycles-production.index') }}" class="btn">Annuler</a>
        </form>
    </div>
</div>
@endsection
