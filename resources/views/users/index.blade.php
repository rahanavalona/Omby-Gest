
@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:24px;">
    <div>
        <h1>Utilisateurs</h1>
        <p class="subtitle">
            Gestion des membres de {{ $exploitation->nom }}.
        </p>
    </div>

    <a href="{{ route('utilisateurs.create') }}" class="btn">
        Ajouter un utilisateur
    </a>
</div>

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Compte</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->nom }}</td>
                        <td>{{ $user->prenom }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="badge-role">
                                {{ $user->pivot->role }}
                            </span>
                        </td>

                        <td>
                            @if($user->actif)
                                <span style="color:#218653;font-weight:700;">
                                    Actif
                                </span>
                            @else
                                <span style="color:#c03939;font-weight:700;">
                                    Désactivé
                                </span>
                            @endif
                        </td>

                        <td>
                            <div style="display:flex;gap:7px;flex-wrap:wrap;">
                                <a href="{{ route('utilisateurs.show', $user->id_user) }}"
                                   class="btn btn-secondary">
                                    Voir
                                </a>

                                <a href="{{ route('utilisateurs.edit', $user->id_user) }}"
                                   class="btn">
                                    Modifier
                                </a>

                                @if($user->id_user !== auth()->user()->id_user)
                                    <form method="POST"
                                          action="{{ route('utilisateurs.destroy', $user->id_user) }}"
                                          onsubmit="return confirm('Retirer cet utilisateur de cette exploitation ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Retirer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;">
                            Aucun utilisateur dans cette exploitation.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>

<style>
    .badge-role {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #e8f3ed;
        color: #176b45;
        font-size: 11px;
        font-weight: 700;
    }
</style>

@endsection
