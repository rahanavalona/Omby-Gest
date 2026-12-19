@extends('layouts.app')

@section('title', 'Modifier une vaccination - Omby-Gest')

@section('content')
    <h1>Modifier une vaccination</h1>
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

    <form class="form-card" action="{{ route('vaccinations.update', $vaccination->id_vaccination) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="id_bovin">Bovin *</label>
        <select name="id_bovin" id="id_bovin" required>
            @foreach($bovins as $bovin)
                <option value="{{ $bovin['id_bovin'] }}" {{ (string) old('id_bovin', $vaccination->id_bovin) === (string) $bovin['id_bovin'] ? 'selected' : '' }}>
                    {{ $bovin['numero_identification'] ?? ('Bovin #'.$bovin['id_bovin']) }} - {{ $bovin['nom'] ?? 'Sans nom' }}
                </option>
            @endforeach
        </select>
        @error('id_bovin') <div class="field-error">{{ $message }}</div> @enderror

        <label for="id_vaccin">Vaccin *</label>
        <select name="id_vaccin" id="id_vaccin" required>
            @foreach($vaccins as $vaccin)
                <option value="{{ $vaccin['id_vaccin'] }}" {{ (string) old('id_vaccin', $vaccination->id_vaccin) === (string) $vaccin['id_vaccin'] ? 'selected' : '' }}>
                    {{ $vaccin['nom'] }} - {{ $vaccin['maladie_cible'] }}
                </option>
            @endforeach
        </select>
        @error('id_vaccin') <div class="field-error">{{ $message }}</div> @enderror

        <label for="date_vaccination">Date de vaccination *</label>
        <input type="date" id="date_vaccination" name="date_vaccination" value="{{ old('date_vaccination', $vaccination->date_vaccination) }}" required>
        @error('date_vaccination') <div class="field-error">{{ $message }}</div> @enderror

        <label for="dose">Dose</label>
        <input type="text" id="dose" name="dose" value="{{ old('dose', $vaccination->dose) }}">
        @error('dose') <div class="field-error">{{ $message }}</div> @enderror

        <label for="numero_lot">Numéro de lot</label>
        <input type="text" id="numero_lot" name="numero_lot" value="{{ old('numero_lot', $vaccination->numero_lot) }}">
        @error('numero_lot') <div class="field-error">{{ $message }}</div> @enderror

        <label for="date_prochain_rappel">Date du prochain rappel</label>
        <input type="date" id="date_prochain_rappel" name="date_prochain_rappel" value="{{ old('date_prochain_rappel', $vaccination->date_prochain_rappel) }}">
        @error('date_prochain_rappel') <div class="field-error">{{ $message }}</div> @enderror

        <label for="observation">Observation</label>
        <textarea id="observation" name="observation">{{ old('observation', $vaccination->observation) }}</textarea>
        @error('observation') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-secondary" href="{{ route('vaccinations.index') }}">Annuler</a>
        </div>
    </form>
@endsection
