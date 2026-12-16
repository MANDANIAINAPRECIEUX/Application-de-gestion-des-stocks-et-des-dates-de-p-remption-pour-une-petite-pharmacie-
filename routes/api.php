<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LotController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\PasswordResetController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Utilisateur connecté
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


/*
|--------------------------------------------------------------------------
| PRODUITS
|--------------------------------------------------------------------------
*/

// Consultation pour les utilisateurs authentifiés
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/produits', [
        \App\Http\Controllers\ProduitController::class,
        'index'
    ]);

    Route::get('/produits/{id}', [
        \App\Http\Controllers\ProduitController::class,
        'show'
    ]);
});

// Gestion réservée aux ADMIN
Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {

    Route::post('/produits', [
        \App\Http\Controllers\ProduitController::class,
        'store'
    ]);

    Route::put('/produits/{id}', [
        \App\Http\Controllers\ProduitController::class,
        'update'
    ]);

    Route::delete('/produits/{id}', [
        \App\Http\Controllers\ProduitController::class,
        'destroy'
    ]);
});


/*
|--------------------------------------------------------------------------
| FOURNISSEURS
|--------------------------------------------------------------------------
*/

// Consultation pour les utilisateurs authentifiés
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/fournisseurs', [
        \App\Http\Controllers\FournisseurController::class,
        'index'
    ]);

    Route::get('/fournisseurs/{id}', [
        \App\Http\Controllers\FournisseurController::class,
        'show'
    ]);
});

// Gestion réservée aux ADMIN
Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {

    Route::post('/fournisseurs', [
        \App\Http\Controllers\FournisseurController::class,
        'store'
    ]);

    Route::put('/fournisseurs/{id}', [
        \App\Http\Controllers\FournisseurController::class,
        'update'
    ]);

    Route::delete('/fournisseurs/{id}', [
        \App\Http\Controllers\FournisseurController::class,
        'destroy'
    ]);
});


/*
|--------------------------------------------------------------------------
| LOTS
|--------------------------------------------------------------------------
*/

// Consultation pour les utilisateurs authentifiés
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/lots', [
        LotController::class,
        'index'
    ]);

    Route::get('/lots/{id}', [
        LotController::class,
        'show'
    ]);
});

// Gestion réservée aux ADMIN
Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {

    Route::post('/lots', [
        LotController::class,
        'store'
    ]);

    Route::put('/lots/{id}', [
        LotController::class,
        'update'
    ]);

    Route::delete('/lots/{id}', [
        LotController::class,
        'destroy'
    ]);
});


/*
|--------------------------------------------------------------------------
| MOUVEMENTS DE STOCK
|--------------------------------------------------------------------------
*/

// Consultation pour les utilisateurs authentifiés
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/mouvements-stocks', [
        \App\Http\Controllers\MouvementStockController::class,
        'index'
    ]);

    Route::get('/mouvements-stocks/{id}', [
        \App\Http\Controllers\MouvementStockController::class,
        'show'
    ]);
});

// Création pour les utilisateurs authentifiés
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/mouvements-stocks', [
        \App\Http\Controllers\MouvementStockController::class,
        'store'
    ]);
});

// Modification et suppression réservées aux ADMIN
Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {

    Route::put('/mouvements-stocks/{id}', [
        \App\Http\Controllers\MouvementStockController::class,
        'update'
    ]);

    Route::delete('/mouvements-stocks/{id}', [
        \App\Http\Controllers\MouvementStockController::class,
        'destroy'
    ]);
});


/*
|--------------------------------------------------------------------------
| ALERTES ET DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/alertes', [
        \App\Http\Controllers\AlerteController::class,
        'index'
    ]);

    Route::get('/dashboard', [
        \App\Http\Controllers\DashboardController::class,
        'index'
    ]);
});


/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION
|--------------------------------------------------------------------------
*/

// Connexion
Route::post('/auth/login', [
    \App\Http\Controllers\AuthController::class,
    'login'
]);

// Mot de passe oublié (public, limité à 5 essais par minute)
Route::post('/auth/forgot-password', [
    PasswordResetController::class,
    'forgot'
])->middleware('throttle:5,1');

// Nouveau mot de passe avec le lien reçu par e-mail
Route::post('/auth/reset-password', [
    PasswordResetController::class,
    'reset'
])->middleware('throttle:5,1');

// Routes nécessitant une authentification
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/auth/logout', [
        \App\Http\Controllers\AuthController::class,
        'logout'
    ]);

    Route::get('/auth/me', [
        \App\Http\Controllers\AuthController::class,
        'me'
    ]);
});


/*
|--------------------------------------------------------------------------
| TEST ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:ADMIN'])->get(
    '/admin/test',
    function () {
        return response()->json([
            'message' => 'Accès administrateur autorisé',
        ]);
    }
);


/*
|--------------------------------------------------------------------------
| UTILISATEURS
|--------------------------------------------------------------------------
*/

// Gestion réservée aux ADMIN
Route::middleware(['auth:sanctum', 'role:ADMIN'])->group(function () {

    Route::get('/users', [
        \App\Http\Controllers\UserController::class,
        'index'
    ]);

    Route::post('/users', [
        \App\Http\Controllers\UserController::class,
        'store'
    ]);

    Route::put('/users/{user}', [
        \App\Http\Controllers\UserController::class,
        'update'
    ]);

    Route::delete('/users/{user}', [
        \App\Http\Controllers\UserController::class,
        'destroy'
    ]);
});


/*
|--------------------------------------------------------------------------
| PREVISIONS IA
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/previsions-ruptures', [
        \App\Http\Controllers\PrevisionStockController::class,
        'index'
    ]);

});

Route::middleware('auth:sanctum')->post(
    '/ai/analyser',
    [AiAssistantController::class, 'analyser']
);
