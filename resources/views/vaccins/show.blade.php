@extends('layouts.app')

@section('title', 'Détail vaccin - Omby-Gest')

@section('content')
    <h1>{{ $vaccin->nom }}</h1>
    <p class="subtitle">Détails du vaccin.</p>

    <div class="details">
        <p><strong>Maladie ciblée :</strong> {{ $vaccin->maladie_cible ?? '-' }}</p>
        <p><strong>Laboratoire :</strong> {{ $vaccin->laboratoire ?? '-' }}</p>
        <p><strong>Description :</strong> {{ $vaccin->description ?? '-' }}</p>
        <p><strong>État :</strong> {{ (int) ($vaccin->actif ?? 0) === 1 ? 'Actif' : 'Inactif' }}</p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route('vaccins.edit', $vaccin->id_vaccin) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route('vaccins.index') }}">Retour</a>
    </div>
@endsection
