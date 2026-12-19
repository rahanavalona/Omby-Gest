@extends('layouts.app')

@section('title', 'Gestion des bovins - Omby-Gest')

@section('content')
    <h1>Gestion des bovins</h1>
    <p class="subtitle">Liste des bovins enregistrés dans les exploitations.</p>

    <div class="actions-row">
        <a href="{{ route('bovins.create') }}" class="btn">+ Ajouter un bovin</a>
    </div>

    <form action="{{ route('bovins.index') }}" method="GET" class="filters">
        <div class="field">
            <label for="id_exploitation">Exploitation</label>
            <select name="id_exploitation" id="id_exploitation">
                <option value="">Toutes les exploitations</option>
                @foreach ($exploitations as $exploitation)
                    <option value="{{ $exploitation->id_exploitation }}" {{ (string) request('id_exploitation') === (string) $exploitation->id_exploitation ? 'selected' : '' }}>
                        {{ $exploitation->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="sexe">Sexe</label>
            <select name="sexe" id="sexe">
                <option value="">Tous</option>
                <option value="MALE" {{ request('sexe') == 'MALE' ? 'selected' : '' }}>Mâle</option>
                <option value="FEMELLE" {{ request('sexe') == 'FEMELLE' ? 'selected' : '' }}>Femelle</option>
            </select>
        </div>
        <div class="field">
            <label for="statut">Statut</label>
            <select name="statut" id="statut">
                <option value="">Tous</option>
                <option value="ACTIF" {{ request('statut') == 'ACTIF' ? 'selected' : '' }}>Actif</option>
                <option value="MALADE" {{ request('statut') == 'MALADE' ? 'selected' : '' }}>Malade</option>
                <option value="DECEDE" {{ request('statut') == 'DECEDE' ? 'selected' : '' }}>Décédé</option>
                <option value="VENDU" {{ request('statut') == 'VENDU' ? 'selected' : '' }}>Vendu</option>
            </select>
        </div>
        <div class="actions-row" style="margin:0;">
            <button type="submit" class="btn">Filtrer</button>
            <a href="{{ route('bovins.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Identification</th>
                    <th>Nom</th>
                    <th>Sexe</th>
                    <th>Exploitation</th>
                    <th>Race</th>
                    <th>Date de naissance</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bovins as $bovin)
                    <tr>
                        <td>{{ $bovin->numero_identification }}</td>
                        <td>{{ $bovin->nom ?? 'Sans nom' }}</td>
                        <td>{{ $bovin->sexe === 'FEMELLE' ? 'Femelle' : 'Mâle' }}</td>
                        <td>{{ $bovin->exploitation?->nom ?? 'Non renseignée' }}</td>
                        <td>{{ $bovin->race?->nom ?? 'Non renseignée' }}</td>
                        <td>{{ $bovin->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}</td>
                        <td>{{ $bovin->statut ?? 'Non renseigné' }}</td>
                        <td>
                            <div class="actions-row" style="margin:0;">
                                <a href="{{ route('bovins.show', $bovin->id_bovin) }}" class="btn">Voir</a>
                                <a href="{{ route('bovins.edit', $bovin->id_bovin) }}" class="btn btn-secondary">Modifier</a>
                                @if ($bovin->statut !== 'DECEDE')
                                    <form action="{{ route('bovins.destroy', $bovin->id_bovin) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment marquer ce bovin comme décédé ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Marquer décédé</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="muted">Aucun bovin ne correspond aux critères sélectionnés.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $bovins->links() }}</div>
@endsection
