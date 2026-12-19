<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\AppController;

/**
 * Web Controller
 */
Route::prefix('auth')->middleware('guest')->group(function(){

    /** Entrar **/
    Route::get("/entrar", [AppController::class, "index"])->name("entrar");
    Route::post("/entrar/post", [AppController::class, "store"])->name("post.entrar");

    /** Entrar Social **/
    // Facebook
    Route::get("/entrar/{facebook_id}", [AppController::class, "index"])->name("entrar");
    Route::post("/entrar/post", [AppController::class, "store"])->name("post.entrar");

    // Google 
    Route::get("/entrar/{facebook_id}", [AppController::class, "index"])->name("entrar");
    Route::post("/entrar/post", [AppController::class, "store"])->name("post.entrar");

    /** Cadastrar **/
    Route::get("/entrar", [AppController::class, "index"])->name("cadastro");
    Route::post("/cadastrar/post", [AppController::class, "store"])->name("cadastro.post");

    /** Recuperar **/
    Route::get("/recuperar", [AppController::class, "index"])->name("recuperar");
    Route::post("/recuperar/post", [AppController::class, "store"])->name("recuperar.post");


    /** Token Recuperar **/
    Route::get("/recuperar/{token}", [AppController::class, "index"])->name("token");
    Route::post("/recuperar/validar/{token}", [AppController::class, "store"])->name("validar.token");



});
