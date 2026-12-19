@extends('layouts.app')

@section('title', 'Détail vaccination - Omby-Gest')

@section('content')
    <h1>Détail de la vaccination</h1>
    <p class="subtitle">Enregistrement #{{ $vaccination->id_vaccination }}</p>

    <div class="details">
        <p><strong>Bovin :</strong> #{{ $vaccination->id_bovin }}</p>
        <p><strong>Vaccin :</strong> #{{ $vaccination->id_vaccin }}</p>
        <p><strong>Date :</strong> {{ $vaccination->date_vaccination }}</p>
        <p><strong>Dose :</strong> {{ $vaccination->dose ?? '-' }}</p>
        <p><strong>Numéro de lot :</strong> {{ $vaccination->numero_lot ?? '-' }}</p>
        <p><strong>Prochain rappel :</strong> {{ $vaccination->date_prochain_rappel ?? '-' }}</p>
        <p><strong>Observation :</strong> {{ $vaccination->observation ?? '-' }}</p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route('vaccinations.edit', $vaccination->id_vaccination) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route('vaccinations.index') }}">Retour</a>
    </div>
@endsection
