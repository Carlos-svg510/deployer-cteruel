<?php

// Aquest fitxer és el "mapa de carreteres" de l'aplicació web.
// Cada Route::get() diu: "quan l'usuari visite aquesta URL, executa aquest codi".
// Laravel llegeix aquest fitxer en cada petició HTTP i busca una ruta que coincidisca.

use Illuminate\Support\Facades\Route;

// Importem el controlador perquè Laravel sàpiga on trobar la classe
use App\Http\Controllers\RecorregutController;

// Ruta per defecte de Laravel: mostra la pàgina de benvinguda
Route::get('/', function () {
    return view('welcome');
});

// Ruta del microrepte R3M1:
// GET /recorregut → crida el mètode index() de RecorregutController
// Prova-la a: http://localhost:8080/recorregut?nom=Pere
Route::get('/recorregut', [RecorregutController::class, 'index']);
