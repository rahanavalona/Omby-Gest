
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouveau cycle de production</h1>
    <p>Associez un cycle à une campagne existante.</p>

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
        <form action="{{ route('cycles-production.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="id_campagne">Campagne *</label>
                <select name="id_campagne" id="id_campagne" required>
                    <option value="">Sélectionner une campagne</option>
                    @foreach($campagnes as $campagne)
                        <option value="{{ $campagne->id_campagne }}"
                            @selected(old('id_campagne') == $campagne->id_campagne)>
                            {{ $campagne->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nom">Nom du cycle *</label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom') }}" required maxlength="150">
            </div>

            <div class="form-group">
                <label for="type_production">Type de production *</label>
                <select name="type_production" id="type_production" required>
                    <option value="LAIT">Production laitière</option>
                    <option value="REPRODUCTION">Reproduction</option>
                    <option value="ENGRAISSEMENT">Engraissement</option>
                    <option value="ELEVAGE">Élevage</option>
                    <option value="AUTRE">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="grid">
                <div class="form-group">
                    <label for="date_debut">Date de début *</label>
                    <input type="date" name="date_debut" id="date_debut"
                           value="{{ old('date_debut') }}" required>
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" name="date_fin" id="date_fin"
                           value="{{ old('date_fin') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="statut">Statut *</label>
                <select name="statut" id="statut" required>
                    <option value="PLANIFIEE">Planifié</option>
                    <option value="EN_COURS">En cours</option>
                    <option value="TERMINEE">Terminé</option>
                    <option value="ANNULEE">Annulé</option>
                </select>
            </div>

            <button type="submit" class="btn">Enregistrer le cycle</button>
            <a href="{{ route('cycles-production.index') }}" class="btn">Annuler</a>
        </form>
    </div>
</div>
@endsection

