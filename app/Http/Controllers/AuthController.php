<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'actif' => true,
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Adresse e-mail ou mot de passe incorrect, ou compte désactivé.',
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        $exploitations = $user->exploitations()
            ->where('exploitations.actif', '>', 0)
            ->orderBy('exploitations.nom')
            ->get();

        if ($exploitations->isEmpty()) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Aucune exploitation active n’est associée à ce compte.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Sélectionner la première exploitation autorisée.
        $request->session()->put(
            'current_exploitation_id',
            $exploitations->first()->id_exploitation
        );

        return redirect()->intended(route('home'));
    }

    public function switchExploitation(Request $request)
    {
        $validated = $request->validate([
            'exploitation_id' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user();

        // Vérification réelle de l'appartenance.
        $exploitation = $user->exploitations()
            ->where(
                'exploitations.id_exploitation',
                $validated['exploitation_id']
            )
            ->where('exploitations.actif', '>', 0)
            ->first();

        if (!$exploitation) {
            return back()->withErrors([
                'exploitation_id' =>
                    'Vous n’avez pas accès à cette exploitation.',
            ]);
        }

        $request->session()->put(
            'current_exploitation_id',
            $exploitation->id_exploitation
        );

        return redirect()
            ->route('home')
            ->with('success', 'Exploitation active : ' . $exploitation->nom);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Déconnexion réussie.');
    }
}
