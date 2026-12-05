
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche du bovin - Omby-Gest</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f7f5;
            color: #26352a;
        }

        h1, h2 {
            color: #285c3b;
        }

        .fiche {
            max-width: 850px;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .informations {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .information {
            padding: 12px;
            background: #f5f7f5;
            border-radius: 5px;
        }

        .information strong {
            display: block;
            color: #285c3b;
            margin-bottom: 6px;
        }

        .actions {
            margin-top: 25px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .bouton {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            background: #285c3b;
            color: white;
        }

        .retour {
            background: #647568;
        }

        @media (max-width: 600px) {
            .informations {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="fiche">

        <h1>Fiche du bovin</h1>
        <h2>{{ $bovin->nom ?? 'Sans nom' }}</h2>

        <div class="informations">

            <div class="information">
                <strong>Numéro d'identification</strong>
                {{ $bovin->numero_identification }}
            </div>

            <div class="information">
                <strong>Sexe</strong>
                {{ $bovin->sexe === 'FEMELLE' ? 'Femelle' : 'Mâle' }}
            </div>

            <div class="information">
                <strong>Exploitation</strong>
                {{ $bovin->exploitation?->nom ?? 'Non renseignée' }}
            </div>

            <div class="information">
                <strong>Race</strong>
                {{ $bovin->race?->nom ?? 'Non renseignée' }}
            </div>

            <div class="information">
                <strong>Date de naissance</strong>
                {{ $bovin->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}
            </div>

            <div class="information">
                <strong>Origine</strong>
                {{ $bovin->origine ?? 'Non renseignée' }}
            </div>

            <div class="information">
                <strong>Robe</strong>
                {{ $bovin->robe ?? 'Non renseignée' }}
            </div>

            <div class="information">
                <strong>Statut</strong>
                {{ $bovin->statut ?? 'Non renseigné' }}
            </div>

            <div class="information">
                <strong>Identifiant de la mère</strong>
                {{ $bovin->id_mere ?? 'Non renseigné' }}
            </div>

            <div class="information">
                <strong>Identifiant du père</strong>
                {{ $bovin->id_pere ?? 'Non renseigné' }}
            </div>

        </div>

        <div class="actions">

            <a href="{{ route('bovins.edit', $bovin->id_bovin) }}"
               class="bouton">
                Modifier
            </a>

            <a href="{{ route('bovins.index') }}"
               class="bouton retour">
                Retour à la liste
            </a>

        </div>

    </div>

</body>
</html>
