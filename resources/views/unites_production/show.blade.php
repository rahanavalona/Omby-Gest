@extends('layouts.app')

@section('title', "Détails unité - Omby-Gest")

@section('content')
    <h1>{{ $unite->nom }}</h1>
    <p class="subtitle">Fiche de l'unité de production.</p>

    <div class="details">
        <p><strong>Exploitation :</strong> {{ $unite->exploitation->nom ?? 'Exploitation inconnue' }}</p>
        <p><strong>Type :</strong> {{ $unite->type }}</p>
        <p><strong>Capacité :</strong> {{ $unite->capacite ?? 'Non définie' }}</p>
        <p><strong>Description :</strong> {{ $unite->description ?? 'Aucune description' }}</p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route('unites-production.edit', $unite->id_unite_production) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route('unites-production.index') }}">Retour à la liste</a>
    </div>
@endsection
