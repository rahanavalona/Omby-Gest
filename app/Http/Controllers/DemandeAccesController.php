<?php

namespace App\Http\Controllers;

use App\Models\DemandeAcces;
use App\Models\Exploitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DemandeAccesController extends Controller
{
    /**
     * Vérifie que l'utilisateur est administrateur
     * de l'exploitation actuellement sélectionnée.
     */
    private function exploitationAdmin(Request $request): Exploitation
    {
        $user = $request->user();

        $exploitationId = (int) $request->session()
            ->get('current_exploitation_id');

        abort_if($exploitationId <= 0, 403, 'Aucune exploitation sélectionnée.');

        $exploitation = $user->exploitations()
            ->where('exploitations.id_exploitation', $exploitationId)
            ->where('exploitations.actif', true)
            ->first();

        abort_unless($exploitation, 403, 'Accès à cette exploitation refusé.');

        abort_unless(
            $exploitation->pivot->role === 'ADMINISTRATEUR',
            403,
            'Seul un administrateur peut traiter les demandes.'
        );

        return $exploitation;
    }

    /**
     * Liste les demandes de l'exploitation active.
     */
    public function index(Request $request)
    {
        $exploitation = $this->exploitationAdmin($request);

        $demandes = DemandeAcces::with('user')
            ->where('id_exploitation', $exploitation->id_exploitation)
            ->orderByRaw("CASE WHEN statut = 'EN_ATTENTE' THEN 0 ELSE 1 END")
            ->orderByDesc('date_demande')
            ->paginate(15);

        return view('demandes-acces.index', compact(
            'demandes',
            'exploitation'
        ));
    }

    /**
     * Accepte une demande et attribue un rôle.
     */
    public function accepter(Request $request, int $id)
    {
        $exploitation = $this->exploitationAdmin($request);

        $validated = $request->validate([
            'role_attribue' => [
                'required',
                'in:AGENT,RESPONSABLE',
            ],
        ]);

        DB::transaction(function () use (
            $id,
            $exploitation,
            $request,
            $validated
        ) {
            $demande = DemandeAcces::where('id_demande', $id)
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->lockForUpdate()
                ->firstOrFail();

            if ($demande->statut !== 'EN_ATTENTE') {
                throw ValidationException::withMessages([
                    'demande' => 'Cette demande a déjà été traitée.',
                ]);
            }

            $dejaMembre = DB::table('exploitation_user')
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->where('id_user', $demande->id_user)
                ->exists();

            if ($dejaMembre) {
                throw ValidationException::withMessages([
                    'demande' => 'Cet utilisateur appartient déjà à cette exploitation.',
                ]);
            }

            // Création du rattachement avec le rôle choisi par l'admin.
            $exploitation->users()->attach($demande->id_user, [
                'role' => $validated['role_attribue'],
                'date_attribution' => now()->toDateString(),
            ]);

            $demande->update([
                'statut' => 'ACCEPTEE',
                'role_attribue' => $validated['role_attribue'],
                'traite_par' => $request->user()->id_user,
                'date_traitement' => now(),
            ]);
        });

        return redirect()
            ->route('demandes-acces.index')
            ->with('success', 'Demande acceptée. L’utilisateur peut maintenant accéder à cette exploitation.');
    }

    /**
     * Refuse une demande.
     */
    public function refuser(Request $request, int $id)
    {
        $exploitation = $this->exploitationAdmin($request);

        DB::transaction(function () use (
            $id,
            $exploitation,
            $request
        ) {
            $demande = DemandeAcces::where('id_demande', $id)
                ->where('id_exploitation', $exploitation->id_exploitation)
                ->lockForUpdate()
                ->firstOrFail();

            if ($demande->statut !== 'EN_ATTENTE') {
                throw ValidationException::withMessages([
                    'demande' => 'Cette demande a déjà été traitée.',
                ]);
            }

            $demande->update([
                'statut' => 'REFUSEE',
                'traite_par' => $request->user()->id_user,
                'date_traitement' => now(),
            ]);
        });

        return redirect()
            ->route('demandes-acces.index')
            ->with('success', 'Demande refusée.');
    }
}
