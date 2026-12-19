
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1>Cycles de production</h1>
            <p>Suivi des différents cycles associés aux campagnes.</p>
        </div>
        <a href="{{ route('cycles-production.create') }}" class="btn">
            + Nouveau cycle
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom du cycle</th>
                        <th>Campagne</th>
                        <th>Type</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cycles as $cycle)
                        <tr>
                            <td>{{ $cycle->nom }}</td>
                            <td>{{ $cycle->nom_campagne ?? 'Campagne #' . $cycle->id_campagne }}</td>
                            <td>{{ $cycle->type_production }}</td>
                            <td>{{ $cycle->date_debut }}</td>
                            <td>{{ $cycle->date_fin ?? 'Non définie' }}</td>
                            <td>{{ $cycle->statut }}</td>
                            <td>
                                <a href="{{ route('cycles-production.show', $cycle->id_cycle_production) }}">Voir</a>
                                |
                                <a href="{{ route('cycles-production.edit', $cycle->id_cycle_production) }}">Modifier</a>
                                |
                                <form action="{{ route('cycles-production.destroy', $cycle->id_cycle_production) }}"
                                      method="POST" style="display:inline"
                                      onsubmit="return confirm('Supprimer ce cycle ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Aucun cycle de production enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
