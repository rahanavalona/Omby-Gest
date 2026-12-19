<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;
use RuntimeException;

class DjangoApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.django.url'),
            '/'
        );

        if ($this->baseUrl === '') {
            throw new RuntimeException(
                'URL de l’API Django non configurée.'
            );
        }
    }

    /**
     * Prépare une requête authentifiée auprès de Django.
     */
    protected function client(bool $withContext = true): PendingRequest
    {
        $token = config('services.django.token');

        if (!is_string($token) || $token === '') {
            throw new RuntimeException(
                'Token interne Django non configuré.'
            );
        }

        $headers = [
            'X-Internal-Token' => $token,
        ];

        if ($withContext) {

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Utilisateur non authentifié.'
                );
            }

            $selectedId = session('current_exploitation_id');

            /*
             * Vérification stricte de l'exploitation active.
             */
            if ($selectedId !== null) {

                if (
                    !is_numeric($selectedId) ||
                    (int) $selectedId <= 0
                ) {
                    throw new RuntimeException(
                        'Identifiant d’exploitation invalide.'
                    );
                }

                $exploitation = $user->exploitations()
                    ->where(
                        'exploitations.id_exploitation',
                        (int) $selectedId
                    )
                    ->where('exploitations.actif', '>', 0)
                    ->first();

                if (!$exploitation) {
                    throw new RuntimeException(
                        'Accès refusé : vous n’appartenez pas à cette exploitation.'
                    );
                }

            } else {

                /*
                 * Première exploitation autorisée si aucune
                 * exploitation n'est encore sélectionnée.
                 */
                $exploitation = $user->exploitations()
                    ->where('exploitations.actif', '>', 0)
                    ->orderBy('exploitations.id_exploitation')
                    ->first();

                if (!$exploitation) {
                    throw new RuntimeException(
                        'Aucune exploitation active autorisée pour cet utilisateur.'
                    );
                }

                session([
                    'current_exploitation_id' =>
                        $exploitation->id_exploitation,
                ]);
            }

            /*
             * Transmission du contexte sécurisé à Django.
             */
            $headers['X-User-Id'] = (string) $user->id_user;

            $headers['X-Exploitation-Id'] =
                (string) $exploitation->id_exploitation;
        }

        return Http::acceptJson()
            ->withHeaders($headers)
            ->timeout(10);
    }

    /**
     * Récupération de données.
     */
    public function get(string $endpoint, array $params = [])
    {
        return $this->client()->get(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $params
        );
    }

    /**
     * Création de données.
     */
    public function post(string $endpoint, array $data = [])
    {
        return $this->client()->post(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $data
        );
    }

    /**
     * Remplacement de données.
     */
    public function put(string $endpoint, array $data = [])
    {
        return $this->client()->put(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $data
        );
    }

    /**
     * Modification partielle de données.
     */
    public function patch(string $endpoint, array $data = [])
    {
        return $this->client()->patch(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $data
        );
    }

    /**
     * Suppression de données.
     */
    public function delete(string $endpoint)
    {
        return $this->client()->delete(
            $this->baseUrl . '/' . ltrim($endpoint, '/')
        );
    }

    /**
     * Requête interne sans contexte d'exploitation.
     * Réservée aux opérations internes autorisées.
     */
    public function postInternal(string $endpoint, array $data = [])
    {
        return $this->client(false)->post(
            $this->baseUrl . '/' . ltrim($endpoint, '/'),
            $data
        );
    }
}
