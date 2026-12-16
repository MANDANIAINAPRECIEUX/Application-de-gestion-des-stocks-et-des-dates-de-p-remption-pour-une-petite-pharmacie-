<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::post('/language', function (Request $request) {
    $validated = $request->validate([
        'locale' => 'required|in:fr,en',
    ]);

    session(['locale' => $validated['locale']]);

    return redirect()->back();
})->name('language.switch');

Route::get('/', function () {
    return redirect('/login');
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

Route::view('/mot-de-passe-oublie', 'mot-de-passe');

Route::view('/reinitialiser-mot-de-passe', 'mot-de-passe');
