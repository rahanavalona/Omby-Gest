
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $campagne->nom }}</h1>

    <div class="card">
        <p><strong>Description :</strong> {{ $campagne->description ?: 'Aucune description' }}</p>
        <p><strong>Objectif :</strong> {{ $campagne->objectif ?: 'Non défini' }}</p>
        <p><strong>Date de début :</strong> {{ $campagne->date_debut }}</p>
        <p><strong>Date de fin :</strong> {{ $campagne->date_fin ?: 'Non définie' }}</p>
        <p><strong>Statut :</strong> {{ $campagne->statut }}</p>
    </div>

    <a href="{{ route('campagnes.edit', $campagne->id_campagne) }}" class="btn">Modifier</a>
    <a href="{{ route('campagnes.index') }}" class="btn">Retour</a>
</div>
@endsection
