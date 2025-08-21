<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => app()->version(),
        'phpVersion' => PHP_VERSION,
    ]);
});

// Guest quiz routes
Route::get('/quizzes', fn() => Inertia::render('Quizzes/Index'))->name('quizzes.index');
Route::get('/quiz/{quiz}', fn($quiz) => Inertia::render('Quizzes/Take', ['quizId' => $quiz]))->name('quiz.take');
Route::get('/quiz/{quiz}/result/{guest}', fn($quiz, $guest) => Inertia::render('Quizzes/Result', [
    'quizId' => $quiz,
    'guestId' => $guest,
]))->name('quiz.result');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Protected admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('quizzes', AdminQuizController::class);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
