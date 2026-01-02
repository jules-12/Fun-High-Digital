<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// À propos
Route::get('/apropos', function () {
    return view('pages.apropos');
})->name('about');

// Services
Route::get('/services', function () {
    return view('pages.services');
})->name('services');

// Contact (formulaire)
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Traitement du formulaire contact
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');