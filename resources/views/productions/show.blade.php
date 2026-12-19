@extends('layouts.app')

@section('title', 'Détail production laitière - Omby-Gest')

@section('content')
    <h1>Détail de la production laitière</h1>
    <p class="subtitle">Enregistrement #{{ $production->id_production_lait }}</p>

    <div class="details">
        <p><strong>Bovin (ID) :</strong> {{ $production->id_bovin }}</p>
        <p><strong>Date :</strong> {{ $production->date_production }}</p>
        <p><strong>Période :</strong> {{ $production->periode }}</p>
        <p><strong>Quantité :</strong> {{ $production->quantite_litres }} litres</p>
        <p><strong>Observation :</strong> {{ $production->observation ?? 'Aucune' }}</p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route('productions.edit', $production->id_production_lait) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route('productions.index') }}">Retour à la liste</a>
    </div>
@endsection
