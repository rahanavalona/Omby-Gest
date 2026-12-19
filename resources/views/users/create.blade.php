
@extends('layouts.app')

@section('title', 'Ajouter un utilisateur')

@section('content')

<h1>Ajouter un utilisateur</h1>
<p class="subtitle">
    Créer un nouveau compte ou rattacher un compte existant à
    {{ $exploitation->nom }}.
</p>

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-card" style="max-width:750px;">

    <form method="POST" action="{{ route('utilisateurs.store') }}">
        @csrf

        <label for="nom">Nom</label>
        <input type="text"
               id="nom"
               name="nom"
               value="{{ old('nom') }}"
               required>

        <label for="prenom">Prénom</label>
        <input type="text"
               id="prenom"
               name="prenom"
               value="{{ old('prenom') }}"
               required>

        <label for="email">Adresse e-mail</label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               required>

        <label for="password">Mot de passe</label>
        <input type="password"
               id="password"
               name="password"
               minlength="8"
               autocomplete="new-password">

        <p class="muted" style="font-size:12px;">
            Obligatoire pour un nouveau compte. Laisser vide si cet
            utilisateur possède déjà un compte Omby-Gest.
        </p>

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               autocomplete="new-password">

        <label for="role">Rôle dans cette exploitation</label>
        <select name="role" id="role" required>
            <option value="">Sélectionner un rôle</option>

            <option value="ADMINISTRATEUR"
                {{ old('role') === 'ADMINISTRATEUR' ? 'selected' : '' }}>
                Administrateur
            </option>

            <option value="RESPONSABLE"
                {{ old('role') === 'RESPONSABLE' ? 'selected' : '' }}>
                Responsable
            </option>

            <option value="AGENT"
                {{ old('role') === 'AGENT' ? 'selected' : '' }}>
                Agent
            </option>
        </select>

        <div class="actions-row" style="margin-top:25px;">
            <button type="submit" class="btn">
                Enregistrer
            </button>

            <a href="{{ route('utilisateurs.index') }}"
               class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>

@endsection
