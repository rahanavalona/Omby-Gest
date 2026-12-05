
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

        .ajouter:hover {
            background: #1b4332;
        }

        .table-container {
            overflow-x: auto;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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
                </tr>
            </thead>

            <tbody>
                @forelse ($bovins as $bovin)
                    <tr>
                        <td>{{ $bovin->numero_identification }}</td>

                        <td>{{ $bovin->nom ?? 'Sans nom' }}</td>

                        <td>
                            {{ $bovin->sexe === 'FEMELLE' ? 'Femelle' : 'Mâle' }}
                        </td>

                        <td>
                            {{ $bovin->exploitation?->nom ?? 'Non renseignée' }}
                        </td>

                        <td>
                            {{ $bovin->race?->nom ?? 'Non renseignée' }}
                        </td>

                        <td>
                            {{ $bovin->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}
                        </td>

                        <td>{{ $bovin->statut ?? 'Non renseigné' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="vide">
                            Aucun bovin enregistré pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $bovins->links() }}
    </div>

</body>
</html>
