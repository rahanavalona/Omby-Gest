@extends('layouts.app')

@section('title', 'Ajouter un vaccin - Omby-Gest')

@section('content')
    <h1>Ajouter un vaccin</h1>
    <p class="subtitle">Enregistrer un nouveau vaccin.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ route('vaccins.store') }}" method="POST">
        @csrf

        <label for="nom">Nom du vaccin *</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" maxlength="150" required>
        @error('nom') <div class="field-error">{{ $message }}</div> @enderror

        <label for="maladie_cible">Maladie ciblée *</label>
        <input type="text" id="maladie_cible" name="maladie_cible" value="{{ old('maladie_cible') }}" maxlength="150" required>
        @error('maladie_cible') <div class="field-error">{{ $message }}</div> @enderror

        <label for="laboratoire">Laboratoire</label>
        <input type="text" id="laboratoire" name="laboratoire" value="{{ old('laboratoire') }}" maxlength="150">
        @error('laboratoire') <div class="field-error">{{ $message }}</div> @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        @error('description') <div class="field-error">{{ $message }}</div> @enderror

        <label for="actif">État *</label>
        <select id="actif" name="actif" required>
            <option value="1" {{ old('actif', '1') == '1' ? 'selected' : '' }}>Actif</option>
            <option value="0" {{ old('actif') == '0' ? 'selected' : '' }}>Inactif</option>
        </select>
        @error('actif') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-secondary" href="{{ route('vaccins.index') }}">Annuler</a>
        </div>
    </form>
@endsection
