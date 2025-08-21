<?php

use App\Http\Controllers\Api\QuizController as ApiQuizController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Quiz API routes
Route::middleware(['web'])->group(function () {
    Route::get('/quizzes', [ApiQuizController::class, 'index']);
    Route::get('/quiz/{quiz}', [ApiQuizController::class, 'show']);
    Route::get('/quiz/{quiz}/status', [ApiQuizController::class, 'status']);
    Route::post('/quiz/{quiz}/start', [ApiQuizController::class, 'start']);
    Route::post('/quiz/{quiz}/answer', [ApiQuizController::class, 'saveAnswer']);
    Route::post('/quiz/{quiz}/submit', [ApiQuizController::class, 'submit']);
    Route::get('/quiz/{quiz}/result/{guest}', [ApiQuizController::class, 'result']);
});
