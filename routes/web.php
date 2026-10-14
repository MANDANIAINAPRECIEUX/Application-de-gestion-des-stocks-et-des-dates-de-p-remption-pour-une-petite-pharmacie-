<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

Route::get('/produits', function () {
    return view('produits.index');
});

Route::get('/produits/create', function () {
    return view('produits.create');
});

Route::get('/produits/{id}/edit', function ($id) {
    return view('produits.edit', ['id' => $id]);
});

Route::get('/lots', function () {
    return view('lots.index');
});

Route::get('/mouvements-stocks', function () {
    return view('mouvements-stocks.index');
});

Route::get('/fournisseurs', function () {
    return view('fournisseurs.index');
});

Route::view('/alertes', 'alertes.index');

Route::view('/utilisateurs', 'utilisateurs.index');

Route::get('/rapports', function () {
    return view('rapports.index');
});

Route::get('/previsions-ruptures', function () {
    return view('previsions.index');
});
