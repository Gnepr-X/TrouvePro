<?php

use App\Http\Controllers\Auth\ProRegisterController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pro\AbonnementController;
use App\Http\Controllers\Pro\AgendaController;
use App\Http\Controllers\Pro\DashboardController as ProDashboardController;
use App\Http\Controllers\Pro\PhotoController;
use App\Http\Controllers\Pro\ProfilController;
use App\Http\Controllers\Pro\ServiceController;
use App\Http\Controllers\ProfessionnelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\WaveWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/recherche', [RechercheController::class, 'index'])->name('recherche');

Route::get('/pros/{slug}', [ProfessionnelController::class, 'show'])->name('pros.show');
Route::post('/pros/{slug}/rendez-vous', [RendezVousController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('pros.rendez-vous');

/*
|--------------------------------------------------------------------------
| Avis des clients
|--------------------------------------------------------------------------
*/
Route::get('/pros/{slug}/avis', [AvisController::class, 'rediriger'])
    ->middleware('auth')
    ->name('pros.avis.redirection');

Route::post('/pros/{slug}/avis', [AvisController::class, 'store'])
    ->middleware(['auth', 'role:client', 'throttle:10,1'])
    ->name('pros.avis.store');

Route::delete('/pros/{slug}/avis', [AvisController::class, 'destroy'])
    ->middleware(['auth', 'role:client'])
    ->name('pros.avis.destroy');

/*
|--------------------------------------------------------------------------
| Webhook Wave (appelé par les serveurs de Wave, sécurisé par signature)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/wave', WaveWebhookController::class)->name('webhooks.wave');

/*
|--------------------------------------------------------------------------
| Inscription des professionnels
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/inscription-pro', [ProRegisterController::class, 'create'])->name('pro.register');
    Route::post('/inscription-pro', [ProRegisterController::class, 'store'])
        ->middleware('throttle:10,1');
});

/*
|--------------------------------------------------------------------------
| Redirection après connexion selon le rôle
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match (true) {
        $user->estAdmin() => redirect()->route('admin.dashboard'),
        $user->estProfessionnel() => redirect()->route('pro.dashboard'),
        default => view('dashboard'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Espace administrateur
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Espace professionnel
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:professionnel', 'pro.profil'])
    ->prefix('pro')
    ->name('pro.')
    ->group(function () {

        // --- Toujours accessible : abonnement et paiement ---
        Route::get('/abonnement', [AbonnementController::class, 'index'])->name('abonnement.index');
        Route::post('/abonnement/payer', [AbonnementController::class, 'payer'])
            ->middleware('throttle:10,1')
            ->name('abonnement.payer');
        Route::get('/abonnement/retour/{reference}', [AbonnementController::class, 'retour'])->name('abonnement.retour');
        Route::get('/abonnement/erreur/{reference}', [AbonnementController::class, 'retour'])->name('abonnement.erreur');
        Route::post('/abonnement/verifier/{reference}', [AbonnementController::class, 'verifier'])->name('abonnement.verifier');
        Route::get('/abonnement/simulation/{reference}', [AbonnementController::class, 'simulation'])->name('abonnement.simulation');
        Route::post('/abonnement/simulation/{reference}', [AbonnementController::class, 'simulationConfirmer'])->name('abonnement.simulation.confirmer');

        // --- Réservé aux professionnels avec un abonnement actif ---
        Route::middleware('pro.abonne')->group(function () {
            Route::get('/', [ProDashboardController::class, 'index'])->name('dashboard');

            Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
            Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

            Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
            Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
            Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
            Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

            Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
            Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
            Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

            Route::get('/rendez-vous', [AgendaController::class, 'index'])->name('rendez-vous.index');
            Route::patch('/rendez-vous/{rendezVous}', [AgendaController::class, 'update'])->name('rendez-vous.update');
        });
    });

/*
|--------------------------------------------------------------------------
| Profil (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';