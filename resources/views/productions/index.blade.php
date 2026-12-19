@extends('layouts.app')

@section('title', 'Productions laitières - Omby-Gest')

@section('content')
    <h1>Productions laitières</h1>
    <p class="subtitle">Suivi des productions par bovin et par période.</p>

    <div class="actions-row">
        <a href="{{ route('productions.create') }}" class="btn">+ Ajouter une production</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Bovin</th>
                    <th>Période</th>
                    <th>Quantité (litres)</th>
                    <th>Observation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productions as $production)
                    <tr>
                        <td>{{ $production->date_production ?? '-' }}</td>
                        <td>
                            @php $b = data_get($production, 'bovin'); @endphp
                            {{ data_get($b, 'numero_identification', 'Bovin #'.($production->id_bovin ?? '-')) }}
                            @if(data_get($b, 'nom')) - {{ data_get($b, 'nom') }} @endif
                        </td>
                        <td>{{ $production->periode ?? '-' }}</td>
                        <td>{{ $production->quantite_litres ?? '-' }}</td>
                        <td>{{ $production->observation ?? '-' }}</td>
                        <td>
                            <div class="actions-row" style="margin:0;">
                                <a class="btn" href="{{ route('productions.show', $production->id_production_lait) }}">Voir</a>
                                <a class="btn btn-secondary" href="{{ route('productions.edit', $production->id_production_lait) }}">Modifier</a>
                                <form class="inline" action="{{ route('productions.destroy', $production->id_production_lait) }}" method="POST" onsubmit="return confirm('Supprimer cette production ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Aucune production enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
