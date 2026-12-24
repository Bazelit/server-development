<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('logout');

Route::resource('news', ArticleController::class)
    ->parameters(['news' => 'article'])
    ->names('articles')
    ->except('show')
    ->middleware('auth:sanctum');

Route::get('/news/{article}', [ArticleController::class, 'show'])
    ->middleware(['auth:sanctum', 'article.view'])
    ->name('articles.show');

Route::resource('news.comments', CommentController::class)
    ->parameters(['news' => 'article'])
    ->scoped(['article' => 'id', 'comment' => 'id'])
    ->names('articles.comments')
    ->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('moderation/comments')->name('moderation.comments.')->group(function () {
    Route::get('/', [CommentController::class, 'moderationIndex'])->name('index');
    Route::post('/{comment}/approve', [CommentController::class, 'approve'])->name('approve');
    Route::delete('/{comment}', [CommentController::class, 'reject'])->name('reject');
});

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
