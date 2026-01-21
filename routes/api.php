<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RendezvousController;

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées avec Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard du secrétaire
    Route::get('/secretaire/dashboard', function(Request $request){
        if($request->user()->role !== 'secretaire'){
            return response()->json(['message'=>'Accès refusé'], 403);
        }
        return response()->json(['message'=>'Bienvenue Secretaire']);
    });

    // Dashboard du patient
    Route::get('/patient/dashboard', function(Request $request){
        if($request->user()->role !== 'patient'){
            return response()->json(['message'=>'Accès refusé'], 403);
        }
        return response()->json(['message'=>'Bienvenue Patient']);
    });

    // Rendez-vous (secrétaire uniquement)
    Route::post('/rendezvous', [RendezvousController::class, 'store']);
    Route::get('/rendezvous', [RendezvousController::class, 'index']);
    Route::post('/rendezvous/demander', [RendezvousController::class, 'demander']);
    Route::put('/rendezvous/{id}/valider', [RendezvousController::class, 'valider']);
    Route::put('/rendezvous/{id}/refuser', [RendezvousController::class, 'refuser']);
    Route::get('/mes-rendezvous', [RendezvousController::class, 'mesRendezvous']);

    // Liste des utilisateurs (pour RN)
    Route::get('/users', function(Request $request){
        // retourner tous les patients uniquement
        $patients = \App\Models\User::where('role','patient')->get();
        return response()->json($patients);
    });
});
