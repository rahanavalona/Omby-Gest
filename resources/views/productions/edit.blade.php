@extends('layouts.app')

@section('title', 'Modifier une production - Omby-Gest')

@section('content')
    <h1>Modifier une production laitière</h1>
    <p class="subtitle">Mettre à jour l'enregistrement.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ route('productions.update', $production->id_production_lait) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="id_bovin">Bovin *</label>
        <select name="id_bovin" id="id_bovin" required>
            @foreach($bovins as $bovin)
                <option value="{{ $bovin['id_bovin'] }}" {{ (string) old('id_bovin', $production->id_bovin) === (string) $bovin['id_bovin'] ? 'selected' : '' }}>
                    {{ $bovin['numero_identification'] ?? ('Bovin #'.$bovin['id_bovin']) }} - {{ $bovin['nom'] ?? 'Sans nom' }}
                </option>
            @endforeach
        </select>
        @error('id_bovin') <div class="field-error">{{ $message }}</div> @enderror

        <label for="date_production">Date de production *</label>
        <input type="date" name="date_production" id="date_production" value="{{ old('date_production', $production->date_production) }}" required>
        @error('date_production') <div class="field-error">{{ $message }}</div> @enderror

        <label for="periode">Période *</label>
        <select name="periode" id="periode" required>
            <option value="MATIN" {{ old('periode', $production->periode) == 'MATIN' ? 'selected' : '' }}>Matin</option>
            <option value="SOIR" {{ old('periode', $production->periode) == 'SOIR' ? 'selected' : '' }}>Soir</option>
        </select>
        @error('periode') <div class="field-error">{{ $message }}</div> @enderror

        <label for="quantite_litres">Quantité (litres) *</label>
        <input type="number" step="0.01" min="0.01" name="quantite_litres" id="quantite_litres" value="{{ old('quantite_litres', $production->quantite_litres) }}" required>
        @error('quantite_litres') <div class="field-error">{{ $message }}</div> @enderror

        <label for="observation">Observation</label>
        <textarea name="observation" id="observation">{{ old('observation', $production->observation) }}</textarea>
        @error('observation') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-secondary" href="{{ route('productions.index') }}">Annuler</a>
        </div>
    </form>
@endsection
