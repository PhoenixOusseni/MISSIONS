<?php

use App\Http\Controllers\ApprobationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandePersonnelController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\NoteFraisController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrdreMissionController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValidationController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authentifié
Route::middleware('auth')->group(function () {

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (tous les rôles)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Notifications (tous les rôles)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/lire', [NotificationController::class, 'marquerLue'])->name('notifications.lire');
    Route::post('/notifications/lire-tout', [NotificationController::class, 'lireTout'])->name('notifications.lire-tout');

    // Liste des missions — tous les rôles (filtrage par demandeur géré dans le contrôleur)
    Route::get('/missions', [MissionController::class, 'index'])->name('missions.index');

    // Congés et autorisations d'absence — chaque utilisateur ne voit que ce qui le concerne
    foreach (['conges' => 'conges', 'absences' => 'absences'] as $prefix => $name) {
        Route::prefix($prefix)->name($name.'.')->group(function () {
            Route::get('/', [DemandePersonnelController::class, 'index'])->name('index');
            Route::get('/create', [DemandePersonnelController::class, 'create'])->name('create');
            Route::post('/', [DemandePersonnelController::class, 'store'])->name('store');
            Route::get('/{demande}', [DemandePersonnelController::class, 'show'])->name('show');
            Route::get('/{demande}/telecharger', [DemandePersonnelController::class, 'telecharger'])->name('telecharger');
            Route::get('/{demande}/edit', [DemandePersonnelController::class, 'edit'])->name('edit');
            Route::put('/{demande}', [DemandePersonnelController::class, 'update'])->name('update');
            Route::delete('/{demande}', [DemandePersonnelController::class, 'destroy'])->name('destroy');
            Route::post('/{demande}/soumettre', [DemandePersonnelController::class, 'soumettre'])->name('soumettre');
            Route::post('/{demande}/annuler', [DemandePersonnelController::class, 'annuler'])->name('annuler');
            Route::post('/{demande}/approuver', [DemandePersonnelController::class, 'approuver'])->name('approuver');
            Route::post('/{demande}/rejeter', [DemandePersonnelController::class, 'rejeter'])->name('rejeter');
        });
    }

    // Création / modification / suppression — agent + admin uniquement
    Route::middleware('role:agent,admin')->group(function () {
        Route::get('/missions/create', [MissionController::class, 'create'])->name('missions.create');
        Route::post('/missions', [MissionController::class, 'store'])->name('missions.store');
        Route::get('/missions/{mission}/edit', [MissionController::class, 'edit'])->name('missions.edit');
        Route::put('/missions/{mission}', [MissionController::class, 'update'])->name('missions.update');
        Route::delete('/missions/{mission}', [MissionController::class, 'destroy'])->name('missions.destroy');
        Route::post('/missions/{mission}/soumettre', [MissionController::class, 'soumettre'])->name('missions.soumettre');
    });

    // Voir une mission — tous les rôles autorisés
    Route::get('/missions/{mission}', [MissionController::class, 'show'])->name('missions.show');

    // Validations — raf + agent_comptable + admin (étape 2 : après approbation DG)
    Route::middleware('role:raf,agent_comptable,admin')->group(function () {
        Route::get('/validations', [ValidationController::class, 'index'])->name('validations.index');
        Route::get('/validations/{mission}', [ValidationController::class, 'show'])->name('validations.show');
        Route::post('/validations/{mission}/valider', [ValidationController::class, 'valider'])->name('validations.valider');
        Route::post('/validations/{mission}/rejeter', [ValidationController::class, 'rejeter'])->name('validations.rejeter');
    });

    // Approbations — dg + admin (étape 1 : le DG approuve en premier)
    Route::middleware('role:dg,admin')->group(function () {
        Route::get('/approbations', [ApprobationController::class, 'index'])->name('approbations.index');
        Route::get('/approbations/{mission}', [ApprobationController::class, 'show'])->name('approbations.show');
        Route::post('/approbations/{mission}/approuver', [ApprobationController::class, 'approuver'])->name('approbations.approuver');
        Route::post('/approbations/{mission}/rejeter', [ApprobationController::class, 'rejeter'])->name('approbations.rejeter');
        Route::post('/approbations/{mission}/revision', [ApprobationController::class, 'revision'])->name('approbations.revision');
    });

    // Ordres de mission — agent_comptable + admin
    Route::middleware('role:agent_comptable,admin')->group(function () {
        Route::get('/ordres', [OrdreMissionController::class, 'index'])->name('ordres.index');
        Route::get('/ordres/{mission}', [OrdreMissionController::class, 'show'])->name('ordres.show');
        Route::post('/ordres/{mission}/emettre', [OrdreMissionController::class, 'emettre'])->name('ordres.emettre');
    });

    // Impression de l'ordre — agent_comptable, admin, ou le demandeur de la mission (vérifié dans le contrôleur)
    Route::get('/ordres/{mission}/imprimer', [OrdreMissionController::class, 'imprimer'])->name('ordres.imprimer');

    // Note de frais — demandeur ou admin (création/modification)
    Route::get('/missions/{mission}/note-frais/create', [NoteFraisController::class, 'create'])->name('notes_frais.create');
    Route::post('/missions/{mission}/note-frais', [NoteFraisController::class, 'store'])->name('notes_frais.store');
    Route::get('/missions/{mission}/note-frais', [NoteFraisController::class, 'show'])->name('notes_frais.show');
    Route::get('/missions/{mission}/note-frais/imprimer', [NoteFraisController::class, 'imprimer'])->name('notes_frais.imprimer');

    // Consultation des utilisateurs — admin et RH
    Route::middleware('role:admin,rh')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->whereNumber('user')->name('users.show');
    });

    // Gestion des utilisateurs — admin uniquement
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['index', 'show']);
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });

    // Gestion des projets — admin uniquement
    Route::middleware('role:admin')->group(function () {
        Route::resource('projets', ProjetController::class)->except(['show']);
    });
});
