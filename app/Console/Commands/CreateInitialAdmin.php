<?php

namespace App\Console\Commands;

use App\Models\Exploitation;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateInitialAdmin extends Command
{
    protected $signature = 'omby:create-admin';

    protected $description = 'Créer un administrateur initial pour une exploitation';

    public function handle(): int
    {
        if (!Schema::hasTable('users') ||
            !Schema::hasTable('exploitations') ||
            !Schema::hasTable('exploitation_user')) {
            $this->error('Les tables nécessaires ne sont pas disponibles.');
            return self::FAILURE;
        }

        $exploitationId = (int) $this->ask('ID de l’exploitation');

        $exploitation = Exploitation::find($exploitationId);

        if (!$exploitation || !$exploitation->actif) {
            $this->error('Exploitation inexistante ou inactive.');
            return self::FAILURE;
        }

        $nom = trim($this->ask('Nom'));
        $prenom = trim($this->ask('Prénom'));
        $email = strtolower(trim($this->ask('Adresse e-mail')));

        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nom, prénom ou adresse e-mail invalide.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Cette adresse e-mail est déjà utilisée.');
            return self::FAILURE;
        }

        $password = $this->secret('Mot de passe (12 caractères minimum)');
        $confirmation = $this->secret('Confirmer le mot de passe');

        if (!is_string($password) || strlen($password) < 12) {
            $this->error('Le mot de passe doit contenir au moins 12 caractères.');
            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Les mots de passe ne correspondent pas.');
            return self::FAILURE;
        }

        DB::transaction(function () use (
            $nom,
            $prenom,
            $email,
            $password,
            $exploitation
        ) {
            $user = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $password,
                'actif' => true,
            ]);

            $user->exploitations()->attach(
                $exploitation->id_exploitation,
                [
                    'role' => 'ADMINISTRATEUR',
                    'date_attribution' => now()->toDateString(),
                ]
            );
        });

        $this->info('Administrateur créé avec succès.');
        $this->line('E-mail : ' . $email);
        $this->line('Rôle : ADMINISTRATEUR');
        $this->line('Exploitation : ' . $exploitation->nom);

        return self::SUCCESS;
    }
}
