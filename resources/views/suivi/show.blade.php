@extends('layouts.app')

@section('title', $config['title'].' - Détails')

@section('content')
    <h1>{{ $config['title'] }}</h1>
    <p class="subtitle">Détails de l'enregistrement.</p>

    <div class="details">
        @foreach($config['columns'] as $key => $label)
            <p><strong>{{ $label }} :</strong> {{ $item[$key] ?? '-' }}</p>
        @endforeach
        <p><strong>Observation :</strong> {{ $item['observation'] ?? '-' }}</p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route($config['route'].'.edit', $item[$config['key']]) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route($config['route'].'.index') }}">Retour</a>
    </div>
@endsection
