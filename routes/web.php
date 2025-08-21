<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn() => Inertia::render('Home'))->name('home');
Route::get('/about', fn() => Inertia::render('About'))->name('about');
Route::get('/contact', fn() => Inertia::render('Contact'))->name('contact');

// Legacy welcome route - redirects to home
Route::get('/welcome', function () {
    return redirect()->route('home');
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
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Protected user routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::resource('quizzes', AdminQuizController::class)->names([
        'index' => 'quizzes.index',
        'create' => 'quizzes.create', 
        'store' => 'quizzes.store',
        'show' => 'quizzes.show',
        'edit' => 'quizzes.edit',
        'update' => 'quizzes.update',
        'destroy' => 'quizzes.destroy',
    ]);
    Route::resource('quizzes.questions', QuestionController::class)->names([
        'index' => 'quizzes.questions.index',
        'create' => 'quizzes.questions.create',
        'store' => 'quizzes.questions.store', 
        'edit' => 'quizzes.questions.edit',
        'update' => 'quizzes.questions.update',
        'destroy' => 'quizzes.questions.destroy',
    ]);
    Route::get('quizzes/{quiz}/attempts/{attempt}', [AdminQuizController::class, 'showAttempt'])->name('quizzes.attempts.show');
    Route::post('quizzes/{quiz}/attempts/{attempt}/mark', [AdminQuizController::class, 'markAnswer'])->name('quizzes.attempts.mark');
});

// Protected admin routes (keep for existing admin functionality)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('quizzes', AdminQuizController::class)->names([
        'index' => 'admin.quizzes.index',
        'create' => 'admin.quizzes.create',
        'store' => 'admin.quizzes.store',
        'show' => 'admin.quizzes.show',
        'edit' => 'admin.quizzes.edit',
        'update' => 'admin.quizzes.update',
        'destroy' => 'admin.quizzes.destroy',
    ]);
});
