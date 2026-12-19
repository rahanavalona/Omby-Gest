@extends('layouts.app')

@section('title', 'Enregistrer une vaccination - Omby-Gest')

@section('content')
    <h1>Enregistrer une vaccination</h1>
    <p class="subtitle">Associer un vaccin à un bovin.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($bovins->isEmpty())
        <div class="alert alert-error">Aucun bovin actif disponible. Ajoutez ou réactivez un bovin.</div>
    @elseif($vaccins->isEmpty())
        <div class="alert alert-error">Aucun vaccin actif disponible. <a href="{{ route('vaccins.create') }}">Enregistrer d'abord un vaccin</a>.</div>
    @else
        <form class="form-card" action="{{ route('vaccinations.store') }}" method="POST">
            @csrf

            <label for="id_bovin">Bovin *</label>
            <select name="id_bovin" id="id_bovin" required>
                <option value="">Choisir un bovin</option>
                @foreach($bovins as $bovin)
                    <option value="{{ $bovin['id_bovin'] }}" {{ (string) old('id_bovin') === (string) $bovin['id_bovin'] ? 'selected' : '' }}>
                        {{ $bovin['numero_identification'] ?? ('Bovin #'.$bovin['id_bovin']) }} - {{ $bovin['nom'] ?? 'Sans nom' }}
                    </option>
                @endforeach
            </select>
            @error('id_bovin') <div class="field-error">{{ $message }}</div> @enderror

            <label for="id_vaccin">Vaccin *</label>
            <select name="id_vaccin" id="id_vaccin" required>
                <option value="">Choisir un vaccin</option>
                @foreach($vaccins as $vaccin)
                    <option value="{{ $vaccin['id_vaccin'] }}" {{ (string) old('id_vaccin') === (string) $vaccin['id_vaccin'] ? 'selected' : '' }}>
                        {{ $vaccin['nom'] }} - {{ $vaccin['maladie_cible'] }}
                    </option>
                @endforeach
            </select>
            @error('id_vaccin') <div class="field-error">{{ $message }}</div> @enderror

            <label for="date_vaccination">Date de vaccination *</label>
            <input type="date" id="date_vaccination" name="date_vaccination" value="{{ old('date_vaccination', date('Y-m-d')) }}" required>
            @error('date_vaccination') <div class="field-error">{{ $message }}</div> @enderror

            <label for="dose">Dose</label>
            <input type="text" id="dose" name="dose" maxlength="50" value="{{ old('dose') }}">
            @error('dose') <div class="field-error">{{ $message }}</div> @enderror

            <label for="numero_lot">Numéro de lot</label>
            <input type="text" id="numero_lot" name="numero_lot" maxlength="100" value="{{ old('numero_lot') }}">
            @error('numero_lot') <div class="field-error">{{ $message }}</div> @enderror

            <label for="date_prochain_rappel">Date du prochain rappel</label>
            <input type="date" id="date_prochain_rappel" name="date_prochain_rappel" value="{{ old('date_prochain_rappel') }}">
            @error('date_prochain_rappel') <div class="field-error">{{ $message }}</div> @enderror

            <label for="observation">Observation</label>
            <textarea id="observation" name="observation">{{ old('observation') }}</textarea>
            @error('observation') <div class="field-error">{{ $message }}</div> @enderror

            <div class="actions-row" style="margin-top:20px;">
                <button class="btn" type="submit">Enregistrer la vaccination</button>
                <a class="btn btn-secondary" href="{{ route('vaccinations.index') }}">Annuler</a>
            </div>
        </form>
    @endif
@endsection
