@extends('layouts.app')

@section('title', $config['title'].' - Omby-Gest')

@section('content')
    <h1>{{ $config['title'] }}</h1>
    <p class="subtitle">Gestion des enregistrements via l'API Django.</p>

    <div class="actions-row">
        <a class="btn" href="{{ route($config['route'].'.create') }}">+ Ajouter</a>
    </div>

    @if(count($items))
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        @foreach($config['columns'] as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            @foreach($config['columns'] as $key => $label)
                                <td>{{ $item[$key] ?? '-' }}</td>
                            @endforeach
                            <td>
                                <div class="actions-row" style="margin:0;">
                                    <a class="btn" href="{{ route($config['route'].'.show', $item[$config['key']]) }}">Voir</a>
                                    <a class="btn btn-secondary" href="{{ route($config['route'].'.edit', $item[$config['key']]) }}">Modifier</a>
                                    <form class="inline" method="POST" action="{{ route($config['route'].'.destroy', $item[$config['key']]) }}" onsubmit="return confirm('Confirmer la suppression ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="muted">Aucun enregistrement pour le moment.</p>
    @endif
@endsection
