
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $cycle->nom }}</h1>

    <div class="card">
        <p><strong>Campagne :</strong> {{ $cycle->nom_campagne ?? 'Campagne #' . $cycle->id_campagne }}</p>
        <p><strong>Type :</strong> {{ $cycle->type_production }}</p>
        <p><strong>Description :</strong> {{ $cycle->description ?: 'Aucune description' }}</p>
        <p><strong>Date de début :</strong> {{ $cycle->date_debut }}</p>
        <p><strong>Date de fin :</strong> {{ $cycle->date_fin ?: 'Non définie' }}</p>
        <p><strong>Statut :</strong> {{ $cycle->statut }}</p>
    </div>

    <a href="{{ route('cycles-production.edit', $cycle->id_cycle_production) }}" class="btn">Modifier</a>
    <a href="{{ route('cycles-production.index') }}" class="btn">Retour</a>
</div>
@endsection
