
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouvelle campagne</h1>
    <p>Renseignez les informations de la campagne d'élevage.</p>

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
        <form action="{{ route('campagnes.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom">Nom de la campagne *</label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom') }}" required maxlength="150">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="objectif">Objectif</label>
                <textarea id="objectif" name="objectif" rows="3">{{ old('objectif') }}</textarea>
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" id="date_debut" name="date_debut"
                           value="{{ old('date_debut') }}" required>
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" id="date_fin" name="date_fin"
                           value="{{ old('date_fin') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="statut">Statut *</label>
                <select name="statut" id="statut" required>
                    <option value="PLANIFIEE">Planifiée</option>
                    <option value="EN_COURS">En cours</option>
                    <option value="TERMINEE">Terminée</option>
                    <option value="ANNULEE">Annulée</option>
                </select>
            </div>

            <button type="submit" class="btn">Enregistrer la campagne</button>
            <a href="{{ route('campagnes.index') }}" class="btn">Annuler</a>
        </form>
    </div>
</div>
@endsection
