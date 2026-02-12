<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Rute GET simple
Route::get('/', function () {
    return "Pagina principală";
});

Route::get('/about', function () {
    return "Pagina About";
});

Route::get('/contact', function () {
    return "Pagina Contact";
});

// Ruta GET → afișează formularul login
Route::get('/login', function () {
    return view('login'); // Afișează view-ul login.blade.php
});

// Ruta POST → procesează formularul
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    return "Autentificare efectuată pentru user: $username (demo)";
});

// Ruta cu parametru
Route::get('/user/{id}', function ($id) {
    return "Profil utilizator cu ID = $id";
});

// Ruta cu doi parametri
Route::get('/article/{category}/{id}', function ($category, $id) {
    return "Articolul din categoria $category cu ID = $id";
});

// Grup rute admin (demo, fără autentificare reală)
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return "Zona admin – acces restricționat (demo)";
    });
    Route::get('/users', function () {
        return "Gestionare utilizatori";
    });
    Route::get('/settings', function () {
        return "Setări aplicație";
    });
});