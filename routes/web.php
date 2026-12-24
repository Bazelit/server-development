<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Телефон', 'value' => '+7 (999) 123-45-67'],
        ['name' => 'Email', 'value' => 'info@example.com'],
        ['name' => 'Адрес', 'value' => 'г. Москва, ул. Пушкина, д. Колотушкина'],
    ];

    return view('contacts', compact('contacts'));
});

Route::get('/galery', [MainController::class, 'galery'])->name('galery');

Route::get('/signin', [AuthController::class, 'create'])->name('auth.create');
Route::post('/signin', [AuthController::class, 'registration'])->name('auth.registration');
