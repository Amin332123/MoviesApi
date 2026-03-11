<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\MovielistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class , 'userinfo']);




    /* 
        [POST] /api/movies → Ajouter un nouveau film à la watchlist de l'utilisateur authentifié.
        [GET] /api/movies → Lister tous les films de l'utilisateur authentifié.
        [GET] /api/movies/{id} → Afficher un film spécifique de l'utilisateur authentifié.
        [PUT] /api/movies/{id} → Modifier un film appartenant à l'utilisateur authentifié.
        [DELETE] /api/movies/{id} → Supprimer un film appartenant à l'utilisateur authentifié.

    */


    Route::post('/movies', [MovieController::class, 'store']);
    Route::get('/movies', [MovieController::class, 'index']);
    Route::get('/movies/{id}', [MovieController::class, 'show']);
    Route::put('/movies/{id}', [MovieController::class, 'update']);
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

    /* 
    [POST] /api/lists → Créer une nouvelle liste.
    [GET] /api/lists → Lister toutes les listes de l'utilisateur.
    [GET] /api/lists/{id} → Afficher une liste spécifique.
    [PUT] /api/lists/{id} → Modifier une liste.
    [DELETE] /api/lists/{id} → Supprimer une liste.
    [POST] /api/lists/{id}/movies → Associer des films à une liste.

    */


    Route::post('/lists', [MovielistController::class, 'store']);
    Route::get('/lists', [MovielistController::class, 'index']);
    Route::get('/lists/{id}', [MovielistController::class, 'show']);
    Route::put('/lists/{id}', [MovielistController::class, 'update']);
    Route::delete('/lists/{id}', [MovielistController::class, 'destroy']);







});
