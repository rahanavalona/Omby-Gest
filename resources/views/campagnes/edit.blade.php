
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la campagne</h1>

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
        <form action="{{ route('campagnes.update', $campagne->id_campagne) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom">Nom de la campagne *</label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom', $campagne->nom) }}" required maxlength="150">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $campagne->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="objectif">Objectif</label>
                <textarea id="objectif" name="objectif" rows="3">{{ old('objectif', $campagne->objectif) }}</textarea>
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" id="date_debut" name="date_debut"
                           value="{{ old('date_debut', $campagne->date_debut) }}" required>
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" id="date_fin" name="date_fin"
                           value="{{ old('date_fin', $campagne->date_fin) }}">
                </div>
            </div>

            <div class="form-group">
                <label for="statut">Statut *</label>
                <select name="statut" id="statut" required>
                    @foreach([
                        'PLANIFIEE' => 'Planifiée',
                        'EN_COURS' => 'En cours',
                        'TERMINEE' => 'Terminée',
                        'ANNULEE' => 'Annulée'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('statut', $campagne->statut) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn">Enregistrer les modifications</button>
            <a href="{{ route('campagnes.index') }}" class="btn">Annuler</a>
        </form>
    </div>
</div>
@endsection
