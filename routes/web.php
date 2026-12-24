<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);
Route::resource('news', ArticleController::class)
    ->parameters(['news' => 'article'])
    ->names('articles');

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
