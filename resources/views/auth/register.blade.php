
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Omby-Gest</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: #f4f7f4;
            font-family: Arial, sans-serif;
            color: #24352b;
        }

        .card {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 32px;
            border: 1px solid #dbe6df;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        h1 { color: #1a5a37; margin-top: 0; }
        .subtitle { color: #5f7268; margin-bottom: 25px; }

        label {
            display: block;
            font-weight: 600;
            margin: 15px 0 7px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cfdad4;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            background: #237547;
            color: white;
            border: 0;
            border-radius: 7px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover { background: #1a5a37; }

        .error {
            background: #fde8e8;
            color: #9b2c2c;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #237547;
        }
    </style>
</head>
<body>
<main class="card">
    <h1>Créer un compte</h1>
    <p class="subtitle">
        Inscrivez-vous et demandez à rejoindre une exploitation.
    </p>

    @if($errors->any())
        <div class="error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label for="nom">Nom</label>
        <input id="nom" type="text" name="nom"
               value="{{ old('nom') }}" required maxlength="100">

        <label for="prenom">Prénom</label>
        <input id="prenom" type="text" name="prenom"
               value="{{ old('prenom') }}" required maxlength="100">

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email"
               value="{{ old('email') }}" required autocomplete="email">

        <label for="id_exploitation">Exploitation à rejoindre</label>
        <select id="id_exploitation" name="id_exploitation" required>
            <option value="">-- Choisir une exploitation --</option>
            @foreach($exploitations as $exploitation)
                <option value="{{ $exploitation->id_exploitation }}"
                    @selected(old('id_exploitation') == $exploitation->id_exploitation)>
                    {{ $exploitation->nom }} - {{ $exploitation->localisation }}
                </option>
            @endforeach
        </select>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password"
               required minlength="8" autocomplete="new-password">

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password"
               name="password_confirmation" required minlength="8"
               autocomplete="new-password">

        <button type="submit">Créer mon compte et envoyer la demande</button>
    </form>

    <a class="link" href="{{ route('login') }}">
        Déjà inscrit ? Se connecter
    </a>
</main>
</body>
</html>
