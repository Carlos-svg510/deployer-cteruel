<?php

// Aquest fitxer és el "mapa de carreteres" de l'aplicació web.
// Cada Route::get() diu: "quan l'usuari visite aquesta URL, executa aquest codi".
// Laravel llegeix aquest fitxer en cada petició HTTP i busca una ruta que coincidisca.

use Illuminate\Support\Facades\Route;

// Importem els controladors perquè Laravel sàpiga on trobar les classes
use App\Http\Controllers\RecorregutController;
use App\Http\Controllers\HistorialDemoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\AuthController;

// Ruta per defecte de Laravel: mostra la pàgina de benvinguda
Route::get('/', function () {
    return view('welcome');
});

// R3M1: GET /recorregut → mostra el recorregut d'una petició
Route::get('/recorregut', [RecorregutController::class, 'index']);

// R3M2: GET /historial-demo → llistat públic (qualsevol pot veure'l)
Route::get('/historial-demo', [HistorialDemoController::class, 'index']) ->name('historial-demo');

// R3M5 · Rutes d'INVITAT: només per a usuaris SENSE sessió.
// middleware('guest') redirigeix fora si ja has iniciat sessió.
Route::middleware('guest')->group(function () {
    // name('login') és el nom que Laravel usa per enviar els no autenticats a /login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// R3M5 · Rutes PROTEGIDES: només per a usuaris AUTENTICATS.
// middleware('auth') envia a /login qui no tinga sessió iniciada.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // R3M3: crear reserva
    // name('reserva.store') és el nom que usa route('reserva.store') al formulari (reserva.blade.php)
    Route::get('/reserva',  [ReservaController::class, 'create']);
    Route::post('/reserva', [ReservaController::class, 'store'])->name('reserva.store');

    // R3M4: editar, actualitzar i eliminar.
    // {reserva} és Route Model Binding: Laravel busca la Reserva o retorna 404.
    Route::get('/reserva/{reserva}/editar', [ReservaController::class, 'edit']);
    Route::patch('/reserva/{reserva}',      [ReservaController::class, 'update']);
    Route::delete('/reserva/{reserva}',     [ReservaController::class, 'destroy']);
});
