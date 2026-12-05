
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un bovin - Omby-Gest</title>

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

        form {
            max-width: 650px;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .champ {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .erreur {
            color: #b42318;
            font-size: 14px;
        }

        button {
            background: #285c3b;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .retour {
            display: inline-block;
            margin-top: 20px;
            color: #285c3b;
        }
    </style>
</head>

<body>

    <h1>Modifier un bovin</h1>
    <p>Modification des informations de {{ $bovin->numero_identification }}.</p>

    <form action="{{ route('bovins.update', $bovin->id_bovin) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="id_exploitation">Exploitation</label>
            <select name="id_exploitation" id="id_exploitation" required>
                @foreach ($exploitations as $exploitation)
                    <option value="{{ $exploitation->id_exploitation }}"
                        {{ old('id_exploitation', $bovin->id_exploitation) == $exploitation->id_exploitation ? 'selected' : '' }}>
                        {{ $exploitation->nom }}
                    </option>
                @endforeach
            </select>
            @error('id_exploitation')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="numero_identification">Numéro d'identification</label>
            <input type="text" name="numero_identification" id="numero_identification"
                value="{{ old('numero_identification', $bovin->numero_identification) }}" required>
            @error('numero_identification')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom"
                value="{{ old('nom', $bovin->nom) }}">
            @error('nom')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="sexe">Sexe</label>
            <select name="sexe" id="sexe" required>
                <option value="MALE" {{ old('sexe', $bovin->sexe) == 'MALE' ? 'selected' : '' }}>Mâle</option>
                <option value="FEMELLE" {{ old('sexe', $bovin->sexe) == 'FEMELLE' ? 'selected' : '' }}>Femelle</option>
            </select>
            @error('sexe')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="id_race">Race</label>
            <select name="id_race" id="id_race">
                <option value="">Race non précisée</option>
                @foreach ($races as $race)
                    <option value="{{ $race->id_race }}"
                        {{ old('id_race', $bovin->id_race) == $race->id_race ? 'selected' : '' }}>
                        {{ $race->nom }}
                    </option>
                @endforeach
            </select>
            @error('id_race')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance"
                value="{{ old('date_naissance', $bovin->date_naissance?->format('Y-m-d')) }}">
            @error('date_naissance')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="origine">Origine</label>
            <select name="origine" id="origine">
                <option value="">Non précisée</option>
                <option value="NE_EXPLOITATION" {{ old('origine', $bovin->origine) == 'NE_EXPLOITATION' ? 'selected' : '' }}>Né dans l'exploitation</option>
                <option value="ACHETE" {{ old('origine', $bovin->origine) == 'ACHETE' ? 'selected' : '' }}>Acheté</option>
            </select>
            @error('origine')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="id_mere">Mère</label>
            <select name="id_mere" id="id_mere">
                <option value="">Non renseignée</option>
                @foreach ($meres as $mere)
                    <option value="{{ $mere->id_bovin }}"
                        {{ old('id_mere', $bovin->id_mere) == $mere->id_bovin ? 'selected' : '' }}>
                        {{ $mere->numero_identification }}
                    </option>
                @endforeach
            </select>
            @error('id_mere')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="id_pere">Père</label>
            <select name="id_pere" id="id_pere">
                <option value="">Non renseigné</option>
                @foreach ($peres as $pere)
                    <option value="{{ $pere->id_bovin }}"
                        {{ old('id_pere', $bovin->id_pere) == $pere->id_bovin ? 'selected' : '' }}>
                        {{ $pere->numero_identification }}
                    </option>
                @endforeach
            </select>
            @error('id_pere')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="robe">Robe</label>
            <input type="text" name="robe" id="robe"
                value="{{ old('robe', $bovin->robe) }}">
            @error('robe')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="statut">Statut</label>
            <select name="statut" id="statut">
                <option value="ACTIF" {{ old('statut', $bovin->statut) == 'ACTIF' ? 'selected' : '' }}>Actif</option>
                <option value="MALADE" {{ old('statut', $bovin->statut) == 'MALADE' ? 'selected' : '' }}>Malade</option>
                <option value="DECEDE" {{ old('statut', $bovin->statut) == 'DECEDE' ? 'selected' : '' }}>Décédé</option>
                <option value="VENDU" {{ old('statut', $bovin->statut) == 'VENDU' ? 'selected' : '' }}>Vendu</option>
            </select>
            @error('statut')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <a class="retour" href="{{ route('bovins.index') }}">← Retour à la liste</a>

</body>
</html>
