
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExploitationController;
use App\Http\Controllers\UniteProductionController;
use App\Http\Controllers\BovinController;
use App\Http\Controllers\ProductionLaitController;
use App\Http\Controllers\VaccinController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\ReproductionController;
use App\Http\Controllers\GestationController;
use App\Http\Controllers\VelageController;
use App\Http\Controllers\CryptographieController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DossierSanitaireController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\DemandeAccesController;
use App\Http\Controllers\CampagneController;
use App\Http\Controllers\CycleProductionController;
use App\Http\Controllers\FinanceController;
/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');
// Inscription publique
// Inscription réservée aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/register', [InscriptionController::class, 'create'])
        ->name('register');

    Route::post('/register', [InscriptionController::class, 'store'])
        ->name('register.store');
});
/*
|--------------------------------------------------------------------------
| Routes réservées aux utilisateurs connectés
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])
        ->name('home');

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Changement d'exploitation
    Route::post('/switch-exploitation', [
        AuthController::class,
        'switchExploitation'
    ])->name('exploitation.switch');

    // Exploitations
    // Exploitations
    Route::resource('exploitations', ExploitationController::class);

    // Unités de production
    Route::resource('unites-production', UniteProductionController::class);

    // Bovins
    Route::resource('bovins', BovinController::class);

    // Production laitière
    Route::resource('productions', ProductionLaitController::class);

    // Vaccins
    Route::resource('vaccins', VaccinController::class);

    // Vaccinations
    Route::resource('vaccinations', VaccinationController::class);

    // Reproductions
    Route::resource('reproductions', ReproductionController::class);

    // Gestations
    Route::resource('gestations', GestationController::class);

    // Vêlages
    Route::resource('velages', VelageController::class);

    // Stocks
    Route::get('/stocks', [StockController::class, 'index'])
        ->name('stocks.index');

    Route::post('/stocks/intrants', [
        StockController::class,
        'storeIntrant'
    ])->name('stocks.intrants.store');

    Route::post('/stocks/mouvements', [
        StockController::class,
        'storeMouvement'
    ])->name('stocks.mouvements.store');

    Route::patch('/stocks/{id}/seuil-alerte', [
        StockController::class,
        'updateSeuil'
    ])->name('stocks.seuil.update');

    // Cryptographie
    Route::get('/cryptographie', [
        CryptographieController::class,
        'index'
    ])->name('cryptographie.index');

    Route::post('/cryptographie/execute', [
        CryptographieController::class,
        'execute'
    ])->name('cryptographie.execute');
    // Dossiers sanitaires
    Route::resource(
        'dossiers-sanitaires',
        DossierSanitaireController::class
    );
    // Gestion des utilisateurs et des rôles
    Route::resource('utilisateurs', UserController::class)
        ->parameters(['utilisateurs' => 'user']);
    
    // Gestion des demandes d'accès
    Route::get('/demandes-acces', [
        DemandeAccesController::class,
        'index'
    ])->name('demandes-acces.index');

    Route::post('/demandes-acces/{id}/accepter', [
        DemandeAccesController::class,
        'accepter'
    ])->name('demandes-acces.accepter');

    Route::post('/demandes-acces/{id}/refuser', [
        DemandeAccesController::class,
        'refuser'
    ])->name('demandes-acces.refuser');
    // Campagnes et cycles de production
    Route::resource('campagnes', CampagneController::class);

    Route::resource('cycles-production', CycleProductionController::class);

    // Gestion financière et rentabilité
    Route::get('/finances', [FinanceController::class, 'index'])
        ->name('finances.index');

    Route::get('/finances/create', [FinanceController::class, 'create'])
        ->name('finances.create');

    Route::post('/finances', [FinanceController::class, 'store'])
        ->name('finances.store');

    Route::get('/finances/{id}/edit', [FinanceController::class, 'edit'])
        ->name('finances.edit');

    Route::put('/finances/{id}', [FinanceController::class, 'update'])
        ->name('finances.update');

    Route::delete('/finances/{id}', [FinanceController::class, 'destroy'])
        ->name('finances.destroy');

    // Catégories financières
    Route::get('/finances/categories', [FinanceController::class, 'categories'])
        ->name('finances.categories');

    Route::post('/finances/categories', [FinanceController::class, 'storeCategorie'])
        ->name('finances.categories.store');

    Route::delete('/finances/categories/{id}', [FinanceController::class, 'destroyCategorie'])
        ->name('finances.categories.destroy');
});

