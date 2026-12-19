@extends('layouts.app')

@section('title', 'Fiche du bovin - Omby-Gest')

@section('content')
    <h1>Fiche du bovin</h1>
    <p class="subtitle">{{ $bovin->nom ?? $bovin->numero_identification }}</p>

    <div class="details" style="max-width:850px;">
        <p><strong>Numéro d'identification :</strong> {{ $bovin->numero_identification }}</p>
        <p><strong>Nom :</strong> {{ $bovin->nom ?? 'Sans nom' }}</p>
        <p><strong>Sexe :</strong> {{ $bovin->sexe === 'FEMELLE' ? 'Femelle' : 'Mâle' }}</p>
        <p><strong>Exploitation :</strong> {{ $bovin->exploitation?->nom ?? 'Non renseignée' }}</p>
        <p><strong>Race :</strong> {{ $bovin->race?->nom ?? 'Non renseignée' }}</p>
        <p><strong>Date de naissance :</strong> {{ $bovin->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}</p>
        <p><strong>Origine :</strong> {{ $bovin->origine === 'NE_EXPLOITATION' ? "Né dans l'exploitation" : ($bovin->origine === 'ACHETE' ? 'Acheté' : 'Non renseignée') }}</p>
        <p><strong>Robe :</strong> {{ $bovin->robe ?? 'Non renseignée' }}</p>
        <p><strong>Statut :</strong> {{ $bovin->statut ?? 'Non renseigné' }}</p>
        <p><strong>Mère :</strong>
            @if($bovin->mere)
                {{ $bovin->mere->numero_identification }}{{ $bovin->mere->nom ? ' - '.$bovin->mere->nom : '' }}
            @else
                Non renseignée
            @endif
        </p>
        <p><strong>Père :</strong>
            @if($bovin->pere)
                {{ $bovin->pere->numero_identification }}{{ $bovin->pere->nom ? ' - '.$bovin->pere->nom : '' }}
            @else
                Non renseigné
            @endif
        </p>
    </div>

    <div class="actions-row" style="margin-top:20px;">
        <a class="btn" href="{{ route('bovins.edit', $bovin->id_bovin) }}">Modifier</a>
        <a class="btn btn-secondary" href="{{ route('bovins.index') }}">Retour à la liste</a>
    </div>
@endsection
