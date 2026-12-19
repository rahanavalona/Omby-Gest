
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouvelle opération financière</h1>
    <p>Enregistrer une dépense ou une recette de l'exploitation.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('finances.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="type">Type d'opération *</label>
                <select name="type" id="type" required>
                    <option value="DEPENSE" @selected(old('type') === 'DEPENSE')>Dépense</option>
                    <option value="RECETTE" @selected(old('type') === 'RECETTE')>Recette</option>
                </select>
            </div>

            <div class="form-group">
                <label for="id_categorie_financiere">Catégorie *</label>
                <select name="id_categorie_financiere" id="id_categorie_financiere" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id_categorie_financiere }}"
                            data-type="{{ $categorie->type }}"
                            @selected(old('id_categorie_financiere') == $categorie->id_categorie_financiere)>
                            {{ $categorie->nom }} ({{ $categorie->type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="libelle">Libellé *</label>
                <input type="text" name="libelle" id="libelle"
                       value="{{ old('libelle') }}" maxlength="180" required>
            </div>

            <div class="form-group">
                <label for="montant">Montant (Ar) *</label>
                <input type="number" name="montant" id="montant"
                       value="{{ old('montant') }}" min="0.01" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="date_operation">Date de l'opération *</label>
                <input type="date" name="date_operation" id="date_operation"
                       value="{{ old('date_operation', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="id_campagne">Campagne associée</label>
                <select name="id_campagne" id="id_campagne">
                    <option value="">Aucune campagne</option>
                    @foreach($campagnes as $campagne)
                        <option value="{{ $campagne->id_campagne }}"
                            @selected(old('id_campagne') == $campagne->id_campagne)>
                            {{ $campagne->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="id_cycle_production">Cycle de production associé</label>
                <select name="id_cycle_production" id="id_cycle_production">
                    <option value="">Aucun cycle</option>
                    @foreach($cycles as $cycle)
                        <option value="{{ $cycle->id_cycle_production }}"
                            @selected(old('id_cycle_production') == $cycle->id_cycle_production)>
                            {{ $cycle->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mode_paiement">Mode de paiement</label>
                <select name="mode_paiement" id="mode_paiement">
                    <option value="">Non précisé</option>
                    <option value="ESPECES">Espèces</option>
                    <option value="MOBILE_MONEY">Mobile Money</option>
                    <option value="VIREMENT">Virement bancaire</option>
                    <option value="CHEQUE">Chèque</option>
                    <option value="AUTRE">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="reference">Référence</label>
                <input type="text" name="reference" id="reference"
                       value="{{ old('reference') }}" maxlength="100">
            </div>

            <div class="form-group">
                <label for="observation">Observation</label>
                <textarea name="observation" id="observation" rows="3">{{ old('observation') }}</textarea>
            </div>

            <button type="submit" class="btn">Enregistrer l'opération</button>
            <a href="{{ route('finances.index') }}" class="btn">Annuler</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('type');
    const categorie = document.getElementById('id_categorie_financiere');

    function filtrerCategories() {
        const valeur = type.value;
        let selectionValide = false;

        Array.from(categorie.options).forEach(option => {
            if (!option.value) return;

            const visible = option.dataset.type === valeur;
            option.hidden = !visible;

            if (visible && option.selected) {
                selectionValide = true;
            }
        });

        if (!selectionValide) categorie.value = '';
    }

    type.addEventListener('change', filtrerCategories);
    filtrerCategories();
});
</script>
@endsection

