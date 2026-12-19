<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Throwable;

class DashboardController extends Controller
{
    public function __construct(
        private DjangoApiService $django
    ) {}

    /**
     * Récupère une liste depuis Django, paginée ou non.
     * Une API indisponible ne bloque pas tout le tableau de bord.
     */
    private function getList(string $endpoint, array &$apiErrors): Collection
    {
        try {
            $response = $this->django->get($endpoint);

            if (!$response->successful()) {
                $apiErrors[] = $endpoint;
                return collect();
            }

            $data = $response->json();

            if (isset($data['results']) && is_array($data['results'])) {
                return collect($data['results']);
            }

            return is_array($data) && array_is_list($data)
                ? collect($data)
                : collect();

        } catch (Throwable $e) {
            $apiErrors[] = $endpoint;
            report($e);

            return collect();
        }
    }

    public function index()
    {
        $apiErrors = [];

        // Données de l'exploitation active
        $bovins = $this->getList('bovins/', $apiErrors);
        $unites = $this->getList('unites-production/', $apiErrors);
        $productions = $this->getList('productions-lait/', $apiErrors);
        $reproductions = $this->getList('reproductions/', $apiErrors);
        $gestations = $this->getList('gestations/', $apiErrors);
        $velages = $this->getList('velages/', $apiErrors);
        $vaccinations = $this->getList('vaccinations/', $apiErrors);
        $stocks = $this->getList('stocks/', $apiErrors);
        $alertes = $this->getList('stocks/alertes/', $apiErrors);
        $mouvements = $this->getList('mouvements-stock/', $apiErrors);

        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        // Cheptel
        $totalBovins = $bovins->count();

        $totalFemelles = $bovins->filter(
            fn ($b) => strtoupper((string) data_get($b, 'sexe')) === 'FEMELLE'
        )->count();

        $totalMales = $bovins->filter(
            fn ($b) => strtoupper((string) data_get($b, 'sexe')) === 'MALE'
                || strtoupper((string) data_get($b, 'sexe')) === 'MÂLE'
        )->count();

        // Production laitière
        $productionJour = $productions
            ->filter(fn ($p) => data_get($p, 'date_production') === $today)
            ->sum(fn ($p) => (float) data_get($p, 'quantite_litres', 0));

        $productionMois = $productions
            ->filter(fn ($p) => data_get($p, 'date_production') >= $monthStart
                && data_get($p, 'date_production') <= $today)
            ->sum(fn ($p) => (float) data_get($p, 'quantite_litres', 0));

        // Évolution de la production sur les six derniers mois
        $moisLabels = [];
        $productionParMois = [];

        for ($i = 5; $i >= 0; $i--) {
            $debut = now()->startOfMonth()->subMonths($i);
            $fin = $debut->copy()->endOfMonth();

            $moisLabels[] = $debut->format('m/Y');

            $productionParMois[] = round(
                $productions
                    ->filter(function ($p) use ($debut, $fin) {
                        $date = data_get($p, 'date_production');

                        return $date
                            && $date >= $debut->toDateString()
                            && $date <= $fin->toDateString();
                    })
                    ->sum(fn ($p) => (float) data_get($p, 'quantite_litres', 0)),
                2
            );
        }

        // Reproduction et élevage
        $nombreReproductions = $reproductions->count();
        $nombreGestations = $gestations->count();
        $nombreVelages = $velages->count();

        $nombreVeaux = $velages->sum(
            fn ($v) => (int) data_get($v, 'nombre_veaux', 0)
        );

        // Vaccinations et rappels
        $nombreVaccinations = $vaccinations->count();

        $rappelsAvenir = $vaccinations->filter(function ($v) use ($today) {
            $date = data_get($v, 'date_prochain_rappel');

            return $date && $date >= $today;
        })->count();

        $rappelsEnRetard = $vaccinations->filter(function ($v) use ($today) {
            $date = data_get($v, 'date_prochain_rappel');

            return $date && $date < $today;
        })->count();

        // Stocks
        $quantiteTotaleStock = $stocks->sum(
            fn ($s) => (float) data_get($s, 'quantite', 0)
        );

        // Dernières activités
        $dernieresProductions = $productions
            ->sortByDesc('date_production')
            ->take(5)
            ->values();

        $derniersMouvements = $mouvements
            ->sortByDesc('date_mouvement')
            ->take(5)
            ->values();

        return view('home', compact(
            'apiErrors',
            'totalBovins',
            'totalFemelles',
            'totalMales',
            'unites',
            'productionJour',
            'productionMois',
            'moisLabels',
            'productionParMois',
            'nombreReproductions',
            'nombreGestations',
            'nombreVelages',
            'nombreVeaux',
            'nombreVaccinations',
            'rappelsAvenir',
            'rappelsEnRetard',
            'stocks',
            'alertes',
            'quantiteTotaleStock',
            'dernieresProductions',
            'derniersMouvements'
        ));
    }
}
