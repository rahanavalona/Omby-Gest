@extends('layouts.app')

@section('title', 'Modifier une unité de production - Omby-Gest')

@section('content')
    <h1>Modifier une unité de production</h1>
    <p class="subtitle">Mettre à jour {{ $unite->nom }}.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ route('unites-production.update', $unite->id_unite_production) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="id_exploitation">Exploitation *</label>
        <select name="id_exploitation" id="id_exploitation" required>
            @foreach($exploitations as $exploitation)
                <option value="{{ $exploitation->id_exploitation }}" {{ (string) old('id_exploitation', $unite->id_exploitation) === (string) $exploitation->id_exploitation ? 'selected' : '' }}>
                    {{ $exploitation->nom }}
                </option>
            @endforeach
        </select>
        @error('id_exploitation') <div class="field-error">{{ $message }}</div> @enderror

        <label for="nom">Nom de l'unité *</label>
        <input type="text" name="nom" id="nom" value="{{ old('nom', $unite->nom) }}" required>
        @error('nom') <div class="field-error">{{ $message }}</div> @enderror

        <label for="type">Type d'unité *</label>
        <input type="text" name="type" id="type" value="{{ old('type', $unite->type) }}" required>
        @error('type') <div class="field-error">{{ $message }}</div> @enderror

        <label for="capacite">Capacité</label>
        <input type="number" name="capacite" id="capacite" min="1" value="{{ old('capacite', $unite->capacite) }}">
        @error('capacite') <div class="field-error">{{ $message }}</div> @enderror

        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4">{{ old('description', $unite->description) }}</textarea>
        @error('description') <div class="field-error">{{ $message }}</div> @enderror

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-secondary" href="{{ route('unites-production.index') }}">Annuler</a>
        </div>
    </form>
@endsection
