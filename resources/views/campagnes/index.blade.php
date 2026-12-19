
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1>Campagnes d'élevage</h1>
            <p>Planification et suivi des campagnes de production.</p>
        </div>
        <a href="{{ route('campagnes.create') }}" class="btn">
            + Nouvelle campagne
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
                        <th>Nom</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($campagnes as $campagne)
                        <tr>
                            <td>{{ $campagne->nom }}</td>
                            <td>{{ $campagne->date_debut }}</td>
                            <td>{{ $campagne->date_fin ?? 'Non définie' }}</td>
                            <td>{{ $campagne->statut }}</td>
                            <td>
                                <a href="{{ route('campagnes.show', $campagne->id_campagne) }}">Voir</a>
                                |
                                <a href="{{ route('campagnes.edit', $campagne->id_campagne) }}">Modifier</a>
                                |
                                <form action="{{ route('campagnes.destroy', $campagne->id_campagne) }}"
                                      method="POST" style="display:inline"
                                      onsubmit="return confirm('Supprimer cette campagne ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Aucune campagne enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

