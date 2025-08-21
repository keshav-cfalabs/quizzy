<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuestionController;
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
    Route::resource('quizzes', AdminQuizController::class)->names([
        'index' => 'admin.quizzes.index',
        'create' => 'admin.quizzes.create',
        'store' => 'admin.quizzes.store',
        'show' => 'admin.quizzes.show',
        'edit' => 'admin.quizzes.edit',
        'update' => 'admin.quizzes.update',
        'destroy' => 'admin.quizzes.destroy',
    ]);
    Route::resource('quizzes.questions', QuestionController::class)->names([
        'index' => 'admin.quizzes.questions.index',
        'create' => 'admin.quizzes.questions.create',
        'store' => 'admin.quizzes.questions.store',
        'edit' => 'admin.quizzes.questions.edit',
        'update' => 'admin.quizzes.questions.update',
        'destroy' => 'admin.quizzes.questions.destroy',
    ]);
    Route::get('quizzes/{quiz}/attempts/{attempt}', [AdminQuizController::class, 'showAttempt'])->name('admin.quizzes.attempts.show');
    Route::post('quizzes/{quiz}/attempts/{attempt}/mark', [AdminQuizController::class, 'markAnswer'])->name('admin.quizzes.attempts.mark');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
