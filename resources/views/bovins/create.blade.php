@extends('layouts.app')

@section('title', 'Ajouter un bovin - Omby-Gest')

@section('content')
    <h1>Ajouter un bovin</h1>
    <p class="subtitle">Enregistrer un nouveau bovin dans une exploitation.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul style="margin:8px 0 0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ route('bovins.store') }}" method="POST">
        @csrf

        <label for="id_exploitation">Exploitation *</label>
        <select name="id_exploitation" id="id_exploitation" required>
            <option value="">Sélectionner une exploitation</option>
            @foreach ($exploitations as $exploitation)
                <option value="{{ $exploitation->id_exploitation }}" {{ (string) old('id_exploitation') === (string) $exploitation->id_exploitation ? 'selected' : '' }}>
                    {{ $exploitation->nom }}
                </option>
            @endforeach
        </select>
        @error('id_exploitation') <div class="field-error">{{ $message }}</div> @enderror

        <label for="numero_identification">Numéro d'identification *</label>
        <input type="text" name="numero_identification" id="numero_identification" value="{{ old('numero_identification') }}" required>
        @error('numero_identification') <div class="field-error">{{ $message }}</div> @enderror

        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="{{ old('nom') }}">
        @error('nom') <div class="field-error">{{ $message }}</div> @enderror

        <label for="sexe">Sexe *</label>
        <select name="sexe" id="sexe" required>
            <option value="">Sélectionner</option>
            <option value="MALE" {{ old('sexe') == 'MALE' ? 'selected' : '' }}>Mâle</option>
            <option value="FEMELLE" {{ old('sexe') == 'FEMELLE' ? 'selected' : '' }}>Femelle</option>
        </select>
        @error('sexe') <div class="field-error">{{ $message }}</div> @enderror

        <label for="id_race">Race</label>
        <select name="id_race" id="id_race">
            <option value="">Race non précisée</option>
            @foreach ($races as $race)
                <option value="{{ $race->id_race }}" {{ (string) old('id_race') === (string) $race->id_race ? 'selected' : '' }}>
                    {{ $race->nom }}
                </option>
            @endforeach
        </select>
        @error('id_race') <div class="field-error">{{ $message }}</div> @enderror

        <label for="date_naissance">Date de naissance</label>
        <input type="date" name="date_naissance" id="date_naissance" value="{{ old('date_naissance') }}">
        @error('date_naissance') <div class="field-error">{{ $message }}</div> @enderror

        <label for="origine">Origine *</label>
        <select name="origine" id="origine" required>
            <option value="">Sélectionner</option>
            <option value="NE_EXPLOITATION" {{ old('origine') == 'NE_EXPLOITATION' ? 'selected' : '' }}>Né dans l'exploitation</option>
            <option value="ACHETE" {{ old('origine') == 'ACHETE' ? 'selected' : '' }}>Acheté</option>
        </select>
        @error('origine') <div class="field-error">{{ $message }}</div> @enderror

        <label for="id_mere">Mère</label>
        <select name="id_mere" id="id_mere">
            <option value="">Non renseignée</option>
            @foreach ($meres as $mere)
                <option value="{{ $mere->id_bovin }}" {{ (string) old('id_mere') === (string) $mere->id_bovin ? 'selected' : '' }}>
                    {{ $mere->numero_identification }} - {{ $mere->nom ?? 'Sans nom' }}
                </option>
            @endforeach
        </select>
        @error('id_mere') <div class="field-error">{{ $message }}</div> @enderror

        <label for="id_pere">Père</label>
        <select name="id_pere" id="id_pere">
            <option value="">Non renseigné</option>
            @foreach ($peres as $pere)
                <option value="{{ $pere->id_bovin }}" {{ (string) old('id_pere') === (string) $pere->id_bovin ? 'selected' : '' }}>
                    {{ $pere->numero_identification }} - {{ $pere->nom ?? 'Sans nom' }}
                </option>
            @endforeach
        </select>
        @error('id_pere') <div class="field-error">{{ $message }}</div> @enderror

        <label for="robe">Robe</label>
        <input type="text" name="robe" id="robe" value="{{ old('robe') }}">
        @error('robe') <div class="field-error">{{ $message }}</div> @enderror

        <label for="statut">Statut *</label>
        <select name="statut" id="statut" required>
            <option value="ACTIF" {{ old('statut', 'ACTIF') == 'ACTIF' ? 'selected' : '' }}>Actif</option>
            <option value="MALADE" {{ old('statut') == 'MALADE' ? 'selected' : '' }}>Malade</option>
            <option value="DECEDE" {{ old('statut') == 'DECEDE' ? 'selected' : '' }}>Décédé</option>
            <option value="VENDU" {{ old('statut') == 'VENDU' ? 'selected' : '' }}>Vendu</option>
        </select>
        @error('statut') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer le bovin</button>
            <a class="btn btn-secondary" href="{{ route('bovins.index') }}">Annuler</a>
        </div>
    </form>
@endsection
