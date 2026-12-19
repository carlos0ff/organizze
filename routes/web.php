<?php

use App\Http\Controllers\Auth\AuthenticateController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AppController;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

/**
 * Rotas de autenticação (usuários não autenticados)
 */
Route::prefix('app')->middleware('auth')->name('app.')->group(function () {

    Route::get('/', function () {
        return Inertia::render('App/App');
    })->name('app');

});

Route::prefix('auth')->middleware('guest')->name('auth.')->group(function () {

    /** ---------- Login ---------- */
    Route::get('/entrar', [AppController::class, 'index'])->name('login');
    Route::post('/entrar', AuthenticateController::class)->name('login.attempt');

    /** ---------- Cadastro ---------- */
    Route::get('/cadastrar', [AppController::class, 'index'])->name('register');
    Route::post('/cadastrar', AuthenticateController::class)->name('register.store');

    /** ---------- Recuperação de senha ---------- */
    Route::get('/recuperar-senha', [AppController::class, 'index'])->name('password.request');
    Route::post('/recuperar-senha', AuthenticateController::class)->name('password.email');

});
