<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\MatiereController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES (AUTH)
|--------------------------------------------------------------------------
*/

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES PAR JWT
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    // Profil utilisateur
    Route::get('profile', [AuthController::class, 'getUser']);
    Route::put('profile', [AuthController::class, 'updateUser']);
    Route::post('logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | GESTION DES ÉTUDIANTS
    |--------------------------------------------------------------------------
    */

    Route::get('etudiants', [EtudiantController::class, 'getEtudiants']);
    Route::post('etudiants', [EtudiantController::class, 'createEtudiant']);
    Route::get('etudiants/{id}', [EtudiantController::class, 'getEtudiantById']);
    Route::put('etudiants/{id}', [EtudiantController::class, 'updateEtudiant']);
    Route::delete('etudiants/{id}', [EtudiantController::class, 'deleteEtudiant']);

    /*
    |--------------------------------------------------------------------------
    | GESTION DES MATIÈRES
    |--------------------------------------------------------------------------
    */

    Route::get('matieres', [MatiereController::class, 'getMatiere']);
    Route::post('matieres', [MatiereController::class, 'createMatiere']);
    Route::get('matieres/{id}', [MatiereController::class, 'getMatiereById']);
    Route::put('matieres/{id}', [MatiereController::class, 'updateMatiere']);
    Route::delete('matieres/{id}', [MatiereController::class, 'deleteMatiere']);
});