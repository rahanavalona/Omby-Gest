<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exploitation;
use App\Models\DemandeAcces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InscriptionController extends Controller
{
    public function create()
    {
        $exploitations = Exploitation::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view('auth.register', compact('exploitations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'id_exploitation' => [
                'required',
                'integer',
                Rule::exists('exploitations', 'id_exploitation')
                    ->where('actif', true),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                // Le cast "hashed" du modèle User chiffre le mot de passe.
                'password' => $validated['password'],
                'actif' => true,
            ]);

            DemandeAcces::create([
                'id_user' => $user->id_user,
                'id_exploitation' => $validated['id_exploitation'],
                'statut' => 'EN_ATTENTE',
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Inscription réussie. Votre demande est en attente de validation par l’administrateur de l’exploitation.');
    }
}
