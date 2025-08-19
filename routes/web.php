<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Api\QuizController as ApiQuizController;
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
Route::get('/quizzes', function () {
    return Inertia::render('Quizzes/Index');
})->name('quizzes.index');

Route::get('/quiz/{quiz}', function ($quiz) {
    return Inertia::render('Quizzes/Take', [
        'quizId' => $quiz,
    ]);
})->name('quiz.take');

Route::get('/quiz/{quiz}/result/{guest}', function ($quiz, $guest) {
    return Inertia::render('Quizzes/Result', [
        'quizId' => $quiz,
        'guestId' => $guest,
    ]);
})->name('quiz.result');

// Guest API routes
Route::prefix('api')->group(function () {
    Route::get('/quizzes', [ApiQuizController::class, 'index']);
    Route::get('/quiz/{quiz}', [ApiQuizController::class, 'show']);
    Route::post('/quiz/{quiz}/start', [ApiQuizController::class, 'start']);
    Route::post('/quiz/{quiz}/answer', [ApiQuizController::class, 'saveAnswer']);
    Route::post('/quiz/{quiz}/submit', [ApiQuizController::class, 'submit']);
    Route::get('/quiz/{quiz}/result/{guest}', [ApiQuizController::class, 'result']);
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Protected admin routes
Route::middleware('admin')->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('admin/quizzes', AdminQuizController::class)->names('admin.quizzes');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
