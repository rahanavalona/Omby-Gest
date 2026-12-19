<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Omby-Gest</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f7f4;
            font-family: Arial, sans-serif;
            color: #24352b;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 32px;
            border: 1px solid #dbe6df;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }
        h1 { color: #1a5a37; margin: 0 0 8px; }
        .subtitle { color: #5f7268; margin-bottom: 25px; }
        label {
            display: block;
            font-weight: 600;
            margin: 16px 0 7px;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cfdad4;
            border-radius: 7px;
            font-size: 15px;
        }
        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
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
        .success {
            background: #dff3e6;
            color: #1f5f3a;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
        }
        .remember input { width: auto; }
        .remember label { margin: 0; font-weight: normal; }
    </style>
</head>
<body>
    <main class="login-card">
        <h1>Omby-Gest</h1>
        <p class="subtitle">Connectez-vous à votre espace de gestion bovine.</p>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

            <label for="password">Mot de passe</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <div class="remember">
                <input type="checkbox" name="remember" id="remember" value="1">
                <label for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit">Se connecter</button>
            <p style="text-align:center; margin-top:20px;">
                Vous n'avez pas de compte ?
                <a href="{{ route('register') }}" style="color:#237547;">
                    Créer un compte
                </a>
            </p>
        </form>
    </main>
</body>
</html>
