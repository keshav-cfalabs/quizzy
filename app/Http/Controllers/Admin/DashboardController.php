<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Guest;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $analytics = [
            'total_quizzes' => Quiz::count(),
            'active_quizzes' => Quiz::where('is_active', true)->count(),
            'total_attempts' => QuizAttempt::count(),
            'completed_attempts' => QuizAttempt::whereNotNull('completed_at')->count(),
            'total_participants' => Guest::count(),
            'average_score' => round(QuizAttempt::whereNotNull('completed_at')->avg('score') ?? 0, 1),
            'recent_attempts' => QuizAttempt::whereNotNull('completed_at')
                ->orderBy('completed_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function($attempt) {
                    $guest = Guest::where('session_id', $attempt->guest_session_id)->first();
                    $quiz = Quiz::find($attempt->quiz_id);
                    return [
                        'id' => $attempt->id,
                        'participant_name' => $guest->name ?? 'Unknown',
                        'participant_email' => $guest->email ?? 'N/A',
                        'quiz_title' => $quiz->title ?? 'Unknown Quiz',
                        'score' => $attempt->score,
                        'total_marks' => $attempt->total_marks,
                        'percentage' => $attempt->total_marks > 0 ? round(($attempt->score / $attempt->total_marks) * 100, 1) : 0,
                        'completed_at' => $attempt->completed_at,
                    ];
                }),
            'quiz_stats' => Quiz::withCount([
                'attempts',
                'attempts as completed_count' => function($query) {
                    $query->whereNotNull('completed_at');
                }
            ])->get()->map(function($quiz) {
                $completedAttempts = QuizAttempt::where('quiz_id', $quiz->id)
                    ->whereNotNull('completed_at')
                    ->get();
                
                $avgScore = $completedAttempts->avg('score') ?? 0;
                $avgTotal = $completedAttempts->avg('total_marks') ?? 1;
                
                return [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'is_active' => $quiz->is_active,
                    'total_attempts' => $quiz->attempts_count,
                    'completed_attempts' => $quiz->completed_count,
                    'average_percentage' => $avgTotal > 0 ? round(($avgScore / $avgTotal) * 100, 1) : 0,
                ];
            })
        ];

        return Inertia::render('Admin/Dashboard', [
            'analytics' => $analytics
        ]);
    }
}
