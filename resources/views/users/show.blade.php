
@extends('layouts.app')

@section('title', 'Détail utilisateur')

@section('content')

<h1>Détail de l'utilisateur</h1>
<p class="subtitle">Informations du membre de l'exploitation.</p>

<div class="card" style="max-width:750px;">

    <div class="details">
        <p>
            <strong>Nom :</strong>
            {{ $utilisateur->nom }}
        </p>

        <p>
            <strong>Prénom :</strong>
            {{ $utilisateur->prenom }}
        </p>

        <p>
            <strong>Email :</strong>
            {{ $utilisateur->email }}
        </p>

        <p>
            <strong>Rôle :</strong>
            {{ $utilisateur->pivot->role }}
        </p>

        <p>
            <strong>Exploitation :</strong>
            {{ $exploitation->nom }}
        </p>

        <p>
            <strong>Date d'attribution :</strong>
            {{ $utilisateur->pivot->date_attribution }}
        </p>

        <p>
            <strong>Compte :</strong>
            {{ $utilisateur->actif ? 'Actif' : 'Désactivé' }}
        </p>
    </div>

    <div class="actions-row" style="margin-top:22px;">
        <a href="{{ route('utilisateurs.edit', $utilisateur->id_user) }}"
           class="btn">
            Modifier
        </a>

        <a href="{{ route('utilisateurs.index') }}"
           class="btn btn-secondary">
            Retour
        </a>
    </div>

</div>

@endsection
