<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exploitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private const ROLES = [
        'ADMINISTRATEUR',
        'RESPONSABLE',
        'AGENT',
    ];

    /**
     * Vérifie l'exploitation active et le rôle de l'utilisateur connecté.
     */
    private function exploitationAdmin(Request $request): Exploitation
    {
        $user = $request->user();

        abort_unless($user, 401);

        $exploitationId = (int) $request->session()
            ->get('current_exploitation_id');

        abort_if($exploitationId <= 0, 403, 'Aucune exploitation sélectionnée.');

        $exploitation = $user->exploitations()
            ->where('exploitations.id_exploitation', $exploitationId)
            ->where('exploitations.actif', '>', 0)
            ->first();

        abort_unless(
            $exploitation,
            403,
            'Vous ne faites pas partie de cette exploitation.'
        );

        abort_unless(
            $exploitation->pivot->role === 'ADMINISTRATEUR',
            403,
            'Seul un administrateur peut gérer les utilisateurs.'
        );

        return $exploitation;
    }

    /**
     * Vérifie qu'un utilisateur appartient à l'exploitation active.
     */
    private function findTenantUser(
        Exploitation $exploitation,
        int $userId
    ): User {
        $user = $exploitation->users()
            ->where('users.id_user', $userId)
            ->first();

        abort_unless($user, 404, 'Utilisateur introuvable dans cette exploitation.');

        return $user;
    }

    /**
     * Liste des utilisateurs de l'exploitation active.
     */
    public function index(Request $request)
    {
        $exploitation = $this->exploitationAdmin($request);

        $users = $exploitation->users()
            ->orderBy('users.nom')
            ->orderBy('users.prenom')
            ->paginate(15);

        return view('users.index', compact('users', 'exploitation'));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request)
    {
        $exploitation = $this->exploitationAdmin($request);

        return view('users.create', compact('exploitation'));
    }

    /**
     * Création d'un compte ou rattachement d'un compte existant.
     */
    public function store(Request $request)
    {
        $exploitation = $this->exploitationAdmin($request);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        return DB::transaction(function () use (
            $validated,
            $exploitation
        ) {
            $user = User::where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            if (!$user) {
                if (empty($validated['password'])) {
                    throw ValidationException::withMessages([
                        'password' => 'Un mot de passe est obligatoire pour un nouveau compte.',
                    ]);
                }

                $user = User::create([
                    'nom' => $validated['nom'],
                    'prenom' => $validated['prenom'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'actif' => true,
                ]);
            } else {
                $alreadyAttached = $exploitation->users()
                    ->where('users.id_user', $user->id_user)
                    ->exists();

                if ($alreadyAttached) {
                    throw ValidationException::withMessages([
                        'email' => 'Cet utilisateur appartient déjà à cette exploitation.',
                    ]);
                }
            }

            $exploitation->users()->attach($user->id_user, [
                'role' => $validated['role'],
                'date_attribution' => now()->toDateString(),
            ]);

            return redirect()
                ->route('utilisateurs.index')
                ->with('success', 'Utilisateur ajouté à l’exploitation avec succès.');
        });
    }

    /**
     * Affiche les informations d'un utilisateur.
     */
    public function show(Request $request, int $user)
    {
        $exploitation = $this->exploitationAdmin($request);

        $utilisateur = $this->findTenantUser($exploitation, $user);

        return view('users.show', compact('utilisateur', 'exploitation'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Request $request, int $user)
    {
        $exploitation = $this->exploitationAdmin($request);

        $utilisateur = $this->findTenantUser($exploitation, $user);

        return view('users.edit', compact('utilisateur', 'exploitation'));
    }

    /**
     * Modification des informations et du rôle dans l'exploitation active.
     */
    public function update(Request $request, int $user)
    {
        $exploitation = $this->exploitationAdmin($request);

        $utilisateur = $this->findTenantUser($exploitation, $user);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore(
                    $utilisateur->id_user,
                    'id_user'
                ),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        DB::transaction(function () use (
            $validated,
            $utilisateur,
            $exploitation,
            $request
        ) {
            $pivot = DB::table('exploitation_user')
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->where('id_user', $utilisateur->id_user)
                ->lockForUpdate()
                ->first();

            abort_unless($pivot, 404, 'Rattachement introuvable.');

            $isLastAdmin = $pivot->role === 'ADMINISTRATEUR'
                && $validated['role'] !== 'ADMINISTRATEUR'
                && DB::table('exploitation_user')
                    ->where('id_exploitation', $exploitation->id_exploitation)
                    ->where('role', 'ADMINISTRATEUR')
                    ->count() <= 1;

            if ($isLastAdmin) {
                throw ValidationException::withMessages([
                    'role' => 'Impossible de retirer le rôle du dernier administrateur de cette exploitation.',
                ]);
            }

            $utilisateur->nom = $validated['nom'];
            $utilisateur->prenom = $validated['prenom'];
            $utilisateur->email = $validated['email'];

            if (!empty($validated['password'])) {
                $utilisateur->password = Hash::make($validated['password']);
            }

            $utilisateur->save();

            DB::table('exploitation_user')
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->where('id_user', $utilisateur->id_user)
                ->update([
                    'role' => $validated['role'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Retire un utilisateur de l'exploitation active.
     * Le compte global n'est pas supprimé.
     */
    public function destroy(Request $request, int $user)
    {
        $exploitation = $this->exploitationAdmin($request);

        $utilisateur = $this->findTenantUser($exploitation, $user);

        abort_if(
            $utilisateur->id_user === $request->user()->id_user,
            403,
            'Vous ne pouvez pas vous retirer vous-même de cette exploitation.'
        );

        DB::transaction(function () use ($exploitation, $utilisateur) {
            $pivot = DB::table('exploitation_user')
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->where('id_user', $utilisateur->id_user)
                ->lockForUpdate()
                ->first();

            if (!$pivot) {
                abort(404, 'Rattachement introuvable.');
            }

            if ($pivot->role === 'ADMINISTRATEUR') {
                $adminCount = DB::table('exploitation_user')
                    ->where('id_exploitation', $exploitation->id_exploitation)
                    ->where('role', 'ADMINISTRATEUR')
                    ->count();

                if ($adminCount <= 1) {
                    throw ValidationException::withMessages([
                        'user' => 'Impossible de retirer le dernier administrateur.',
                    ]);
                }
            }

            $exploitation->users()->detach($utilisateur->id_user);
        });

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur retiré de cette exploitation.');
    }
}
