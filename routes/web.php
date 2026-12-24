<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('/about', 'about');

Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Телефон', 'value' => '+7 (999) 123-45-67'],
        ['name' => 'Email', 'value' => 'info@example.com'],
        ['name' => 'Адрес', 'value' => 'г. Москва, ул. Пушкина, д. Колотушкина'],
    ];

    return view('contacts', compact('contacts'));
});

Route::resource('articles', ArticleController::class)->only(['index', 'show']);
Route::resource('articles.comments', CommentController::class)
    ->scoped(['article' => 'id', 'comment' => 'id']);
