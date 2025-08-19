<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('is_active', true)
            ->withCount('questions')
            ->select('id', 'title', 'description', 'duration')
            ->get();

        return response()->json($quizzes);
    }

    public function show(Quiz $quiz)
    {
        if (!$quiz->is_active) {
            return response()->json(['message' => 'Quiz not available'], 404);
        }

        $quiz->load(['questions.options']);

        return response()->json($quiz);
    }

    public function start(Request $request, Quiz $quiz)
    {
        if (!$quiz->is_active) {
            return response()->json(['message' => 'Quiz not available'], 404);
        }

        $guestSessionId = $request->session()->getId() ?: Str::uuid()->toString();
        
        // Check if there's already an active attempt
        $existingAttempt = QuizAttempt::where('guest_session_id', $guestSessionId)
            ->where('quiz_id', $quiz->id)
            ->whereNull('completed_at')
            ->first();

        if ($existingAttempt) {
            return response()->json([
                'attempt_id' => $existingAttempt->id,
                'guest_session_id' => $guestSessionId,
                'message' => 'Resuming existing attempt',
            ]);
        }

        $attempt = QuizAttempt::create([
            'guest_session_id' => $guestSessionId,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'total_questions' => $quiz->questions()->count(),
            'total_marks' => $quiz->total_marks ?: $quiz->questions()->sum('marks'),
        ]);

        return response()->json([
            'attempt_id' => $attempt->id,
            'guest_session_id' => $guestSessionId,
            'message' => 'Quiz attempt started',
        ]);
    }

    public function saveAnswer(Request $request, Quiz $quiz)
    {
        $request->validate([
            'attempt_id' => ['required', 'exists:quiz_attempts,id'],
            'question_id' => ['required', 'exists:questions,id'],
            'option_id' => ['nullable', 'exists:options,id'],
            'answer_text' => ['nullable', 'string'],
        ]);

        $attempt = QuizAttempt::findOrFail($request->attempt_id);
        
        if ($attempt->completed_at) {
            return response()->json(['message' => 'Quiz already completed'], 422);
        }

        $answer = QuizAnswer::updateOrCreate(
            [
                'quiz_attempt_id' => $request->attempt_id,
                'question_id' => $request->question_id,
            ],
            [
                'option_id' => $request->option_id,
                'answer_text' => $request->answer_text,
                'is_correct' => $this->checkAnswer($request),
            ]
        );

        return response()->json([
            'message' => 'Answer saved',
            'is_correct' => $answer->is_correct,
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $request->validate([
            'attempt_id' => ['required', 'exists:quiz_attempts,id'],
        ]);

        $attempt = QuizAttempt::with(['answers', 'quiz.questions'])->findOrFail($request->attempt_id);
        
        if ($attempt->completed_at) {
            return response()->json(['message' => 'Quiz already completed'], 422);
        }

        // Calculate final score
        $correctAnswers = $attempt->answers->where('is_correct', true)->count();
        $attemptedQuestions = $attempt->answers->count();
        $score = $attempt->answers->where('is_correct', true)->sum(function ($answer) {
            return $answer->question->marks ?? 1;
        });

        $attempt->update([
            'completed_at' => now(),
            'attempted_questions' => $attemptedQuestions,
            'correct_answers' => $correctAnswers,
            'score' => $score,
        ]);

        return response()->json([
            'message' => 'Quiz completed',
            'result' => [
                'total_questions' => $attempt->total_questions,
                'attempted_questions' => $attemptedQuestions,
                'correct_answers' => $correctAnswers,
                'score' => $score,
                'total_marks' => $attempt->total_marks,
                'percentage' => $attempt->total_marks > 0 ? round(($score / $attempt->total_marks) * 100, 2) : 0,
            ],
            'result_url' => route('quiz.result', [
                'quiz' => $quiz->id,
                'guest' => $attempt->guest_session_id
            ]),
        ]);
    }

    public function result(Quiz $quiz, $guestId)
    {
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('guest_session_id', $guestId)
            ->whereNotNull('completed_at')
            ->with(['quiz', 'answers.question', 'answers.option'])
            ->firstOrFail();

        return response()->json([
            'quiz' => $attempt->quiz,
            'result' => [
                'total_questions' => $attempt->total_questions,
                'attempted_questions' => $attempt->attempted_questions,
                'correct_answers' => $attempt->correct_answers,
                'score' => $attempt->score,
                'total_marks' => $attempt->total_marks,
                'percentage' => $attempt->total_marks > 0 ? round(($attempt->score / $attempt->total_marks) * 100, 2) : 0,
                'completed_at' => $attempt->completed_at,
            ],
            'answers' => $attempt->answers,
        ]);
    }

    private function checkAnswer(Request $request): bool
    {
        if ($request->option_id) {
            $option = \App\Models\Option::find($request->option_id);
            return $option ? $option->is_correct : false;
        }

        // For descriptive questions, we'll mark as correct by default
        // In a real app, this would need manual review
        return false;
    }
}
