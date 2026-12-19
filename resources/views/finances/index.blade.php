
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1>Gestion financière</h1>
            <p>Suivi des dépenses, recettes et rentabilité de l'exploitation.</p>
        </div>
        <a href="{{ route('finances.create') }}" class="btn">
            + Nouvelle opération
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="grid">
        <div class="card">
            <h3>Recettes totales</h3>
            <h2>{{ number_format((float)($resume->total_recettes ?? 0), 2, ',', ' ') }} Ar</h2>
        </div>

        <div class="card">
            <h3>Dépenses totales</h3>
            <h2>{{ number_format((float)($resume->total_depenses ?? 0), 2, ',', ' ') }} Ar</h2>
        </div>

        <div class="card">
            <h3>Résultat net</h3>
            <h2>{{ number_format((float)($resume->resultat_net ?? 0), 2, ',', ' ') }} Ar</h2>
        </div>

        <div class="card">
            <h3>Marge bénéficiaire</h3>
            <h2>{{ $resume->marge_pourcentage ?? 'N/A' }} %</h2>
        </div>
    </div>

    <div class="card mt-4">
        <div class="flex justify-between items-center mb-3">
            <h2>Opérations financières</h2>
            <a href="{{ route('finances.categories') }}" class="btn">
                Gérer les catégories
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Libellé</th>
                        <th>Catégorie</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operations as $operation)
                        <tr>
                            <td>{{ $operation->date_operation }}</td>
                            <td>{{ $operation->libelle }}</td>
                            <td>{{ $operation->nom_categorie ?? 'Catégorie #' . $operation->id_categorie_financiere }}</td>
                            <td>{{ $operation->type }}</td>
                            <td>{{ number_format((float)$operation->montant, 2, ',', ' ') }} Ar</td>
                            <td>
                                <a href="{{ route('finances.edit', $operation->id_operation_financiere) }}">Modifier</a>
                                |
                                <form action="{{ route('finances.destroy', $operation->id_operation_financiere) }}"
                                      method="POST" style="display:inline"
                                      onsubmit="return confirm('Supprimer cette opération ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Aucune opération financière enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
