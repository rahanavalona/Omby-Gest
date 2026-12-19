
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Catégories financières</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <h2>Ajouter une catégorie</h2>

        <form action="{{ route('finances.categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom">Nom de la catégorie *</label>
                <input type="text" name="nom" id="nom"
                       value="{{ old('nom') }}" maxlength="100" required
                       placeholder="Ex : Alimentation, Vente de lait...">
            </div>

            <div class="form-group">
                <label for="type">Type *</label>
                <select name="type" id="type" required>
                    <option value="">Choisir un type</option>
                    <option value="DEPENSE" @selected(old('type') === 'DEPENSE')>Dépense</option>
                    <option value="RECETTE" @selected(old('type') === 'RECETTE')>Recette</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn">Ajouter la catégorie</button>
        </form>
    </div>

    <div class="card">
        <h2>Liste des catégories</h2>

        @if(count($categories))
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $categorie)
                            <tr>
                                <td>{{ $categorie->nom }}</td>
                                <td>
                                    {{ $categorie->type === 'DEPENSE' ? 'Dépense' : 'Recette' }}
                                </td>
                                <td>{{ $categorie->description ?: '—' }}</td>
                                <td>{{ $categorie->actif ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <form action="{{ route('finances.categories.destroy', $categorie->id_categorie_financiere) }}"
                                          method="POST"
                                          onsubmit="return confirm('Supprimer cette catégorie ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>Aucune catégorie financière enregistrée.</p>
        @endif
    </div>

    <a href="{{ route('finances.index') }}" class="btn">Retour aux finances</a>
</div>
@endsection
