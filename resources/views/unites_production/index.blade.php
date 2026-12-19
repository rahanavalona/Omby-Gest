@extends('layouts.app')

@section('title', 'Unités de production - Omby-Gest')

@section('content')
    <h1>Unités de production</h1>
    <p class="subtitle">Gérez les unités rattachées aux exploitations.</p>

    <div class="actions-row">
        <a href="{{ route('unites-production.create') }}" class="btn">+ Ajouter une unité</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Exploitation</th>
                    <th>Type</th>
                    <th>Capacité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($unites as $unite)
                    <tr>
                        <td>{{ $unite->nom }}</td>
                        <td>{{ $unite->exploitation->nom ?? 'Exploitation inconnue' }}</td>
                        <td>{{ $unite->type }}</td>
                        <td>{{ $unite->capacite ?? 'Non définie' }}</td>
                        <td>
                            <div class="actions-row" style="margin:0;">
                                <a class="btn" href="{{ route('unites-production.show', $unite->id_unite_production) }}">Voir</a>
                                <a class="btn btn-secondary" href="{{ route('unites-production.edit', $unite->id_unite_production) }}">Modifier</a>
                                <form class="inline" action="{{ route('unites-production.destroy', $unite->id_unite_production) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cette unité ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Aucune unité de production enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $unites->links() }}</div>
@endsection
