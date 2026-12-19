@extends('layouts.app')

@section('title', 'Vaccinations - Omby-Gest')

@section('content')
    <h1>Suivi des vaccinations</h1>
    <p class="subtitle">Historique des vaccinations réalisées.</p>

    <div class="actions-row">
        <a class="btn" href="{{ route('vaccinations.create') }}">+ Enregistrer une vaccination</a>
        <a class="btn btn-secondary" href="{{ route('vaccins.index') }}">Gérer les vaccins</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Bovin</th>
                    <th>Vaccin</th>
                    <th>Date</th>
                    <th>Dose</th>
                    <th>Prochain rappel</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vaccinations as $v)
                    <tr>
                        <td>{{ data_get($v, 'bovin.numero_identification', 'Bovin #'.($v->id_bovin ?? '-')) }} @if(data_get($v,'bovin.nom')) - {{ data_get($v,'bovin.nom') }} @endif</td>
                        <td>{{ data_get($v, 'vaccin.nom', 'Vaccin #'.($v->id_vaccin ?? '-')) }}</td>
                        <td>{{ $v->date_vaccination ?? '-' }}</td>
                        <td>{{ $v->dose ?? '-' }}</td>
                        <td>{{ $v->date_prochain_rappel ?? '-' }}</td>
                        <td>
                            <div class="actions-row" style="margin:0;">
                                <a class="btn" href="{{ route('vaccinations.show', $v->id_vaccination) }}">Voir</a>
                                <a class="btn btn-secondary" href="{{ route('vaccinations.edit', $v->id_vaccination) }}">Modifier</a>
                                <form class="inline" action="{{ route('vaccinations.destroy', $v->id_vaccination) }}" method="POST" onsubmit="return confirm('Supprimer cette vaccination ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">Aucune vaccination enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
