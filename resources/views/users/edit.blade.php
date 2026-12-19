
@extends('layouts.app')

@section('title', 'Modifier un utilisateur')

@section('content')

<h1>Modifier un utilisateur</h1>
<p class="subtitle">
    Modifier les informations et le rôle de
    {{ $utilisateur->prenom }} {{ $utilisateur->nom }}.
</p>

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="form-card" style="max-width:750px;">

    <form method="POST"
          action="{{ route('utilisateurs.update', $utilisateur->id_user) }}">

        @csrf
        @method('PUT')

        <label for="nom">Nom</label>
        <input type="text"
               name="nom"
               id="nom"
               value="{{ old('nom', $utilisateur->nom) }}"
               required>

        <label for="prenom">Prénom</label>
        <input type="text"
               name="prenom"
               id="prenom"
               value="{{ old('prenom', $utilisateur->prenom) }}"
               required>

        <label for="email">Adresse e-mail</label>
        <input type="email"
               name="email"
               id="email"
               value="{{ old('email', $utilisateur->email) }}"
               required>

        <label for="password">Nouveau mot de passe</label>
        <input type="password"
               name="password"
               id="password"
               minlength="8"
               autocomplete="new-password">

        <p class="muted" style="font-size:12px;">
            Laisser vide pour conserver le mot de passe actuel.
        </p>

        <label for="password_confirmation">
            Confirmer le nouveau mot de passe
        </label>
        <input type="password"
               name="password_confirmation"
               id="password_confirmation"
               autocomplete="new-password">

        <label for="role">Rôle dans cette exploitation</label>
        <select name="role" id="role" required>
            <option value="ADMINISTRATEUR"
                {{ old('role', $utilisateur->pivot->role) === 'ADMINISTRATEUR' ? 'selected' : '' }}>
                Administrateur
            </option>

            <option value="RESPONSABLE"
                {{ old('role', $utilisateur->pivot->role) === 'RESPONSABLE' ? 'selected' : '' }}>
                Responsable
            </option>

            <option value="AGENT"
                {{ old('role', $utilisateur->pivot->role) === 'AGENT' ? 'selected' : '' }}>
                Agent
            </option>
        </select>

        <div class="actions-row" style="margin-top:25px;">
            <button type="submit" class="btn">
                Enregistrer les modifications
            </button>

            <a href="{{ route('utilisateurs.index') }}"
               class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>

@endsection
