
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des bovins - Omby-Gest</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f7f5;
            color: #26352a;
        }

        h1 {
            color: #285c3b;
        }

        .success {
            background: #d8f3dc;
            color: #1b4332;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .ajouter {
            display: inline-block;
            background: #285c3b;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .filtre {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .filtre h3 {
            margin-top: 0;
            color: #285c3b;
        }

        .filtre label {
            display: inline-block;
            margin: 8px 5px 8px 0;
        }

        .filtre select {
            padding: 8px;
            margin-right: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .filtrer, .reinitialiser {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .filtrer {
            background: #285c3b;
            color: white;
        }

        .reinitialiser {
            background: #e5e7eb;
            color: #26352a;
        }

        .table-container {
            overflow-x: auto;
            background: white;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #285c3b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f0f5f1;
        }

        .vide {
            text-align: center;
            padding: 20px;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modifier, .voir {
            color: #285c3b;
            font-weight: bold;
            text-decoration: none;
        }

        .modifier:hover, .voir:hover {
            text-decoration: underline;
        }

        .supprimer {
            background: #a83232;
            color: white;
            padding: 7px 9px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .supprimer:hover {
            background: #812525;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h1>Gestion des bovins</h1>
    <p>Liste des bovins enregistrés dans les exploitations.</p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('bovins.create') }}" class="ajouter">
        + Ajouter un bovin
    </a>

    <!-- Formulaire de filtrage -->
    <form action="{{ route('bovins.index') }}" method="GET" class="filtre">

        <h3>Filtrer les bovins</h3>

        <label for="id_exploitation">Exploitation :</label>
        <select name="id_exploitation" id="id_exploitation">
            <option value="">Toutes les exploitations</option>

            @foreach ($exploitations as $exploitation)
                <option value="{{ $exploitation->id_exploitation }}"
                    {{ request('id_exploitation') == $exploitation->id_exploitation ? 'selected' : '' }}>
                    {{ $exploitation->nom }}
                </option>
            @endforeach
        </select>

        <label for="sexe">Sexe :</label>
        <select name="sexe" id="sexe">
            <option value="">Tous</option>
            <option value="MALE" {{ request('sexe') == 'MALE' ? 'selected' : '' }}>Mâle</option>
            <option value="FEMELLE" {{ request('sexe') == 'FEMELLE' ? 'selected' : '' }}>Femelle</option>
        </select>

        <label for="statut">Statut :</label>
        <select name="statut" id="statut">
            <option value="">Tous</option>
            <option value="ACTIF" {{ request('statut') == 'ACTIF' ? 'selected' : '' }}>Actif</option>
            <option value="MALADE" {{ request('statut') == 'MALADE' ? 'selected' : '' }}>Malade</option>
            <option value="DECEDE" {{ request('statut') == 'DECEDE' ? 'selected' : '' }}>Décédé</option>
            <option value="VENDU" {{ request('statut') == 'VENDU' ? 'selected' : '' }}>Vendu</option>
        </select>

        <button type="submit" class="filtrer">Filtrer</button>

        <a href="{{ route('bovins.index') }}" class="reinitialiser">
            Réinitialiser
        </a>

    </form>

    <!-- Tableau des bovins -->
    <div class="table-container">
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
                            <div class="actions">

                                <!-- Consulter la fiche -->
                                <a href="{{ route('bovins.show', $bovin->id_bovin) }}"
                                   class="voir">
                                    Voir la fiche
                                </a>

                                <!-- Modifier -->
                                <a href="{{ route('bovins.edit', $bovin->id_bovin) }}"
                                   class="modifier">
                                    Modifier
                                </a>

                                <!-- Changer le statut -->
                                @if ($bovin->statut !== 'DECEDE')
                                    <form action="{{ route('bovins.destroy', $bovin->id_bovin) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment marquer ce bovin comme décédé ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="supprimer">
                                            Marquer comme décédé
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="vide">
                            Aucun bovin ne correspond aux critères sélectionnés.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $bovins->links() }}
    </div>

</body>
</html>
