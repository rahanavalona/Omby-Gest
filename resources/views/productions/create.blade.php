@extends('layouts.app')

@section('title', 'Ajouter une production - Omby-Gest')

@section('content')
    <h1>Ajouter une production laitière</h1>
    <p class="subtitle">Enregistrer la production d'un bovin.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ route('productions.store') }}" method="POST">
        @csrf

        <label for="id_bovin">Bovin *</label>
        <select name="id_bovin" id="id_bovin" required>
            <option value="">-- Sélectionner un bovin --</option>
            @foreach($bovins as $bovin)
                <option value="{{ $bovin['id_bovin'] }}" {{ (string) old('id_bovin') === (string) $bovin['id_bovin'] ? 'selected' : '' }}>
                    {{ $bovin['numero_identification'] ?? ('Bovin #'.$bovin['id_bovin']) }} - {{ $bovin['nom'] ?? 'Sans nom' }}
                </option>
            @endforeach
        </select>
        @error('id_bovin') <div class="field-error">{{ $message }}</div> @enderror
        @if(count($bovins) === 0)
            <div class="field-error">Aucun bovin actif disponible. Vérifiez le statut des bovins.</div>
        @endif

        <label for="date_production">Date de production *</label>
        <input type="date" name="date_production" id="date_production" value="{{ old('date_production', date('Y-m-d')) }}" required>
        @error('date_production') <div class="field-error">{{ $message }}</div> @enderror

        <label for="periode">Période *</label>
        <select name="periode" id="periode" required>
            <option value="">-- Sélectionner --</option>
            <option value="MATIN" {{ old('periode') === 'MATIN' ? 'selected' : '' }}>Matin</option>
            <option value="SOIR" {{ old('periode') === 'SOIR' ? 'selected' : '' }}>Soir</option>
        </select>
        @error('periode') <div class="field-error">{{ $message }}</div> @enderror

        <label for="quantite_litres">Quantité (litres) *</label>
        <input type="number" name="quantite_litres" id="quantite_litres" step="0.01" min="0.01" max="999999.99" value="{{ old('quantite_litres') }}" required>
        @error('quantite_litres') <div class="field-error">{{ $message }}</div> @enderror

        <label for="observation">Observation</label>
        <textarea name="observation" id="observation" rows="4">{{ old('observation') }}</textarea>
        @error('observation') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer</button>
            <a href="{{ route('productions.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
@endsection
