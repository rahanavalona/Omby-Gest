@extends('layouts.app')

@section('title', 'Vaccins - Omby-Gest')

@section('content')
    <h1>Vaccins</h1>
    <p class="subtitle">Catalogue des vaccins disponibles.</p>

    <div class="actions-row">
        <a class="btn" href="{{ route('vaccins.create') }}">+ Ajouter un vaccin</a>
        <a class="btn btn-secondary" href="{{ route('vaccinations.index') }}">Voir les vaccinations</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Maladie ciblée</th>
                    <th>Laboratoire</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vaccins as $vaccin)
                    @php $id = $vaccin['id_vaccin'] ?? null; @endphp
                    <tr>
                        <td>{{ $vaccin['nom'] ?? '-' }}</td>
                        <td>{{ $vaccin['maladie_cible'] ?? '-' }}</td>
                        <td>{{ $vaccin['laboratoire'] ?? '-' }}</td>
                        <td>{{ (int) ($vaccin['actif'] ?? 0) === 1 ? 'Actif' : 'Inactif' }}</td>
                        <td>
                            <div class="actions-row" style="margin:0;">
                                <a class="btn" href="{{ route('vaccins.show', $id) }}">Voir</a>
                                <a class="btn btn-secondary" href="{{ route('vaccins.edit', $id) }}">Modifier</a>
                                <form class="inline" action="{{ route('vaccins.destroy', $id) }}" method="POST" onsubmit="return confirm('Supprimer ce vaccin ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Aucun vaccin enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
