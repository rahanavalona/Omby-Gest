
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes d'accès - Omby-Gest</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f7f4;
            font-family: Arial, sans-serif;
            color: #24352b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #dbe6df;
        }

        h1 { color: #1a5a37; }

        .success, .error {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success { background: #dff3e6; color: #1f5f3a; }
        .error { background: #fde8e8; color: #9b2c2c; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e3eae5;
            text-align: left;
        }

        th { background: #edf4ef; }

        select, button {
            padding: 9px;
            border-radius: 6px;
            border: 1px solid #cfdad4;
        }

        button {
            cursor: pointer;
            color: white;
            border: 0;
        }

        .accept { background: #237547; }
        .refuse { background: #b33a3a; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .status { font-weight: bold; }
        .pending { color: #a66b12; }
        .accepted { color: #237547; }
        .refused { color: #b33a3a; }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #237547;
        }

        @media(max-width: 750px) {
            body { padding: 10px; }
            .container { padding: 15px; overflow-x: auto; }
            table { min-width: 750px; }
        }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="{{ route('home') }}">← Retour au tableau de bord</a>

    <h1>Demandes d'accès</h1>
    <p>
        Exploitation : <strong>{{ $exploitation->nom }}</strong>
    </p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($demandes->isEmpty())
        <p>Aucune demande pour cette exploitation.</p>
    @else
        <table>
            <thead>
            <tr>
                <th>Demandeur</th>
                <th>E-mail</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Traitement</th>
            </tr>
            </thead>
            <tbody>
            @foreach($demandes as $demande)
                <tr>
                    <td>
                        {{ $demande->user->nom }}
                        {{ $demande->user->prenom }}
                    </td>
                    <td>{{ $demande->user->email }}</td>
                    <td>{{ $demande->date_demande->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($demande->statut === 'EN_ATTENTE')
                            <span class="status pending">En attente</span>
                        @elseif($demande->statut === 'ACCEPTEE')
                            <span class="status accepted">Acceptée</span>
                        @else
                            <span class="status refused">Refusée</span>
                        @endif
                    </td>
                    <td>
                        @if($demande->statut === 'EN_ATTENTE')
                            <div class="actions">
                                <form method="POST"
                                      action="{{ route('demandes-acces.accepter', $demande->id_demande) }}">
                                    @csrf
                                    <select name="role_attribue" required>
                                        <option value="AGENT">Agent</option>
                                        <option value="RESPONSABLE">Responsable</option>
                                    </select>
                                    <button class="accept" type="submit">
                                        Accepter
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('demandes-acces.refuser', $demande->id_demande) }}"
                                      onsubmit="return confirm('Refuser cette demande ?')">
                                    @csrf
                                    <button class="refuse" type="submit">
                                        Refuser
                                    </button>
                                </form>
                            </div>
                        @else
                            {{ $demande->role_attribue ?? '—' }}
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $demandes->links() }}
    @endif
</div>
</body>
</html>
