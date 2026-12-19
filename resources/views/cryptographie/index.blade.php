@extends('layouts.app')

@section('title', 'Cryptographie AES-256 - Omby-Gest')

@section('content')
    <h1>Cryptographie AES-256-GCM</h1>
    <p class="subtitle">
        Protégez vos données avec un chiffrement authentifié.
    </p>

    <div class="form-card">
        <form method="POST" action="{{ route('cryptographie.execute') }}">
            @csrf

            <label for="action">Opération</label>
            <select name="action" id="action" required>
                <option value="encrypt" {{ old('action', 'encrypt') === 'encrypt' ? 'selected' : '' }}>
                    Chiffrer un texte
                </option>
                <option value="decrypt" {{ old('action') === 'decrypt' ? 'selected' : '' }}>
                    Déchiffrer un texte
                </option>
            </select>

            <label for="text">Texte à traiter</label>
            <textarea
                id="text"
                name="text"
                rows="7"
                maxlength="10000"
                required
                placeholder="Saisissez votre texte ou votre texte chiffré..."
            >{{ old('text') }}</textarea>

            @error('action')
                <p class="field-error">{{ $message }}</p>
            @enderror

            @error('text')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <div class="actions-row" style="margin-top:18px;">
                <button type="submit" class="btn">
                    Exécuter AES-256
                </button>

                <a href="{{ route('cryptographie.index') }}" class="btn btn-secondary">
                    Réinitialiser
                </a>
            </div>
        </form>

        @if(session()->has('crypto_result'))
            <hr style="border:0; border-top:1px solid #dbe6df; margin:24px 0;">

            <h2 style="color:#1f5f3a;">
                Résultat du {{ session('crypto_action') === 'encrypt' ? 'chiffrement' : 'déchiffrement' }}
            </h2>

            <label for="crypto-result">Résultat</label>
            <textarea id="crypto-result" rows="7" readonly>{{ session('crypto_result') }}</textarea>

            <div class="actions-row" style="margin-top:12px;">
                <button type="button" class="btn" id="copy-result">
                    Copier le résultat
                </button>
                <span id="copy-status" class="muted" aria-live="polite"></span>
            </div>
        @endif

        <div class="stat" style="margin-top:24px;">
            <h3>À propos de AES-256-GCM</h3>
            <p>
                Le chiffrement et le déchiffrement sont effectués par Django.
                Chaque chiffrement utilise un nonce aléatoire et une vérification
                d'intégrité. La clé secrète n'est jamais transmise à Laravel.
            </p>
        </div>
    </div>
@endsection

@if(session()->has('crypto_result'))
    @push('scripts')
        <script>
            document.getElementById('copy-result')?.addEventListener('click', async () => {
                const field = document.getElementById('crypto-result');
                const status = document.getElementById('copy-status');

                try {
                    await navigator.clipboard.writeText(field.value);
                    status.textContent = 'Résultat copié.';
                } catch (error) {
                    field.select();
                    const copied = document.execCommand('copy');
                    status.textContent = copied
                        ? 'Résultat copié.'
                        : 'Copie impossible.';
                }
            });
        </script>
    @endpush
@endif
