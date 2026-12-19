
@extends('layouts.app')

@section('title', 'Gestion des stocks - Omby-Gest')

@section('content')

<h1>Gestion des stocks</h1>
<p class="subtitle">Suivi des intrants, des quantités disponibles et des mouvements.</p>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid">
    <div class="stat">
        <h3>{{ $intrants->count() }}</h3>
        <p>Intrants enregistrés</p>
    </div>

    <div class="stat">
        <h3>{{ $stocks->count() }}</h3>
        <p>Références en stock</p>
    </div>

    <div class="stat">
        <h3>{{ $alertes->count() }}</h3>
        <p>Stocks en alerte</p>
    </div>

    <div class="stat">
        <h3>{{ $mouvements->count() }}</h3>
        <p>Mouvements enregistrés</p>
    </div>
</div>

<hr style="margin:25px 0; border:0; border-top:1px solid #dbe6df;">

<h2>Ajouter un intrant</h2>

<form method="POST" action="{{ route('stocks.intrants.store') }}" class="form-card">
    @csrf

    <label for="nom">Nom de l'intrant *</label>
    <input type="text" id="nom" name="nom"
           value="{{ old('nom') }}" maxlength="150" required
           placeholder="Ex : Aliment pour bovins">

    <label for="categorie">Catégorie *</label>
    <select id="categorie" name="categorie" required>
        <option value="">Choisir une catégorie</option>
        @foreach(['ALIMENTATION', 'MEDICAMENT', 'VACCIN', 'MATERIEL', 'AUTRE'] as $categorie)
            <option value="{{ $categorie }}"
                @selected(old('categorie') === $categorie)>
                {{ $categorie }}
            </option>
        @endforeach
    </select>

    <label for="unite_mesure">Unité de mesure *</label>
    <select id="unite_mesure" name="unite_mesure" required>
        <option value="">Choisir une unité</option>
        @foreach(['kg', 'g', 'L', 'mL', 'unité', 'sac', 'boîte'] as $unite)
            <option value="{{ $unite }}"
                @selected(old('unite_mesure') === $unite)>
                {{ $unite }}
            </option>
        @endforeach
    </select>

    <label for="description">Description</label>
    <textarea id="description" name="description"
              placeholder="Informations complémentaires...">{{ old('description') }}</textarea>

    <button type="submit" class="btn">Ajouter l'intrant</button>
</form>

<hr style="margin:25px 0; border:0; border-top:1px solid #dbe6df;">

<h2>Enregistrer un mouvement</h2>

<form method="POST" action="{{ route('stocks.mouvements.store') }}" class="form-card">
    @csrf

    <label for="id_stock">Intrant *</label>
    <select name="id_stock" id="id_stock" required>
        <option value="">Choisir un intrant</option>
        @foreach($stocks as $stock)
            <option value="{{ $stock->id_stock }}"
                @selected(old('id_stock') == $stock->id_stock)>
                {{ $stock->nom_intrant }}
                — Disponible : {{ $stock->quantite }} {{ $stock->unite_mesure }}
            </option>
        @endforeach
    </select>

    <label for="type_mouvement">Type de mouvement *</label>
    <select name="type_mouvement" id="type_mouvement" required>
        <option value="">Choisir le type</option>
        <option value="ENTREE" @selected(old('type_mouvement') === 'ENTREE')>
            Entrée
        </option>
        <option value="SORTIE" @selected(old('type_mouvement') === 'SORTIE')>
            Sortie
        </option>
        <option value="AJUSTEMENT" @selected(old('type_mouvement') === 'AJUSTEMENT')>
            Ajustement (+ ou -)
        </option>
    </select>

    <label for="quantite">Quantité *</label>
    <input type="number" name="quantite" id="quantite"
           value="{{ old('quantite') }}"
           step="0.001" min="-999999999.999"
           required placeholder="Ex : 25">

    <p class="muted" style="font-size:13px;">
        Pour un ajustement, utilisez une valeur positive ou négative.
        Les entrées et sorties doivent être strictement positives.
    </p>

    <label for="motif">Motif *</label>
    <input type="text" name="motif" id="motif"
           value="{{ old('motif') }}" maxlength="255"
           required placeholder="Ex : Achat de 5 sacs d'aliments">

    <button type="submit" class="btn">Enregistrer le mouvement</button>
</form>

<hr style="margin:25px 0; border:0; border-top:1px solid #dbe6df;">

<h2>État des stocks</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Intrant</th>
                <th>Quantité disponible</th>
                <th>Seuil d'alerte</th>
                <th>Modifier le seuil</th>
                <th>État</th>
            </tr>
        </thead>

        <tbody>
            @forelse($stocks as $stock)
                <tr>
                    <td>{{ $stock->nom_intrant }}</td>

                    <td>
                        {{ $stock->quantite }}
                        {{ $stock->unite_mesure }}
                    </td>

                    <td>
                        {{ $stock->seuil_alerte }}
                        {{ $stock->unite_mesure }}
                    </td>

                    <td>
                        <form method="POST"
                              action="{{ route('stocks.seuil.update', $stock->id_stock) }}"
                              style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">

                            @csrf
                            @method('PATCH')

                            <input
                                type="number"
                                name="seuil_alerte"
                                value="{{ $stock->seuil_alerte }}"
                                min="0"
                                max="999999999.999"
                                step="0.001"
                                required
                                aria-label="Nouveau seuil pour {{ $stock->nom_intrant }}"
                                style="width:110px;"
                            >

                            <button type="submit" class="btn">
                                Modifier
                            </button>
                        </form>
                    </td>

                    <td>
                        @if((float) $stock->quantite <= (float) $stock->seuil_alerte)
                            <span style="color:#b83232;font-weight:bold;">
                                Stock bas
                            </span>
                        @else
                            <span style="color:#237547;font-weight:bold;">
                                Disponible
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">
                        Aucun intrant enregistré pour cette exploitation.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<h2 style="margin-top:30px;">Alertes de stock</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Intrant</th>
                <th>Quantité restante</th>
                <th>Seuil d'alerte</th>
            </tr>
        </thead>

        <tbody>
            @forelse($alertes as $alerte)
                <tr>
                    <td>{{ $alerte->nom_intrant }}</td>
                    <td>{{ $alerte->quantite }} {{ $alerte->unite_mesure }}</td>
                    <td>{{ $alerte->seuil_alerte }} {{ $alerte->unite_mesure }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">
                        Aucun stock en alerte.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<h2 style="margin-top:30px;">Historique des mouvements</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Intrant</th>
                <th>Type</th>
                <th>Quantité</th>
                <th>Motif</th>
                <th>Utilisateur</th>
            </tr>
        </thead>

        <tbody>
            @forelse($mouvements as $mouvement)
                <tr>
                    <td>
                        {{ \Illuminate\Support\Carbon::parse($mouvement->date_mouvement)->format('d/m/Y H:i') }}
                    </td>
                    <td>{{ $mouvement->nom_intrant }}</td>
                    <td>{{ $mouvement->type_mouvement }}</td>
                    <td>{{ $mouvement->quantite }}</td>
                    <td>{{ $mouvement->motif }}</td>
                    <td>{{ $mouvement->id_user ?? 'Inconnu' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="muted">
                        Aucun mouvement enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

