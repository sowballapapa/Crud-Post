<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::apiResource('posts', \App\Http\Controllers\PostController::class);

//Lister les posts
Route::get('/posts', [\App\Http\Controllers\PostController::class, 'index']);
//Créer un post
Route::post('/posts', [\App\Http\Controllers\PostController::class, 'store']);
//Afficher un post par son id
Route::get('/posts/{id}', [\App\Http\Controllers\PostController::class, 'show']);
//Modifier un post par son id
Route::put('/posts/{id}', [\App\Http\Controllers\PostController::class, 'update']);
//Supprimer un post par son id
Route::delete('/posts/{id}', [\App\Http\Controllers\PostController::class, 'destroy']);
