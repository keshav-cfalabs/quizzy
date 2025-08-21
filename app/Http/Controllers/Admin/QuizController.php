<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::where('user_id', auth()->id())
            ->withCount(['questions', 'attempts'])
            ->paginate(10);

        return Inertia::render('Admin/Quizzes/Index', [
            'quizzes' => $quizzes,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Quizzes/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        Quiz::create($data);

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->load([
            'questions.options', 
            'attempts' => function($query) {
                $query->orderBy('completed_at', 'desc')
                      ->orderBy('started_at', 'desc');
            }
        ]);

        // Load guest information for each attempt
        foreach ($quiz->attempts as $attempt) {
            $guest = \App\Models\Guest::where('session_id', $attempt->guest_session_id)->first();
            $attempt->guest = $guest;
        }

        return Inertia::render('Admin/Quizzes/Show', [
            'quiz' => $quiz,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        return Inertia::render('Admin/Quizzes/Edit', [
            'quiz' => $quiz,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        $quiz->update($request->all());

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->delete();

        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted successfully.');
    }

    public function showAttempt(Quiz $quiz, QuizAttempt $attempt)
    {
        $attempt->load([
            'answers.question.options',
            'quiz'
        ]);

        $guest = \App\Models\Guest::where('session_id', $attempt->guest_session_id)->first();
        $attempt->guest = $guest;

        return Inertia::render('Admin/Quizzes/AttemptDetail', [
            'quiz' => $quiz,
            'attempt' => $attempt,
        ]);
    }

    public function markAnswer(Request $request, Quiz $quiz, QuizAttempt $attempt)
    {
        $answer = \App\Models\QuizAnswer::with('question')->findOrFail($request->answer_id);
        
        $request->validate([
            'answer_id' => ['required', 'exists:quiz_answers,id'],
            'awarded_marks' => [
                'required', 
                'numeric', 
                'min:0', 
                'max:' . $answer->question->marks
            ],
        ], [
            'awarded_marks.max' => 'Awarded marks cannot exceed the maximum marks (' . $answer->question->marks . ') for this question.',
        ]);

        // Answer already loaded with validation
        
        // Ensure the answer belongs to this attempt
        if ($answer->quiz_attempt_id !== $attempt->id) {
            return response()->json(['error' => 'Invalid answer'], 403);
        }

        // Update the awarded marks
        $answer->update([
            'awarded_marks' => $request->awarded_marks,
            'is_correct' => $request->awarded_marks > 0,
        ]);

        // Recalculate attempt totals
        $this->recalculateAttemptScore($attempt);

        return response()->json(['success' => true]);
    }

    private function recalculateAttemptScore(QuizAttempt $attempt)
    {
        $answers = $attempt->answers()->with('question')->get();
        
        $totalScore = 0;
        $correctAnswers = 0;
        
        foreach ($answers as $answer) {
            if ($answer->question->type === 'descriptive') {
                $totalScore += $answer->awarded_marks ?? 0;
                if (($answer->awarded_marks ?? 0) > 0) {
                    $correctAnswers++;
                }
            } else {
                if ($answer->is_correct) {
                    $totalScore += $answer->question->marks ?? 1;
                    $correctAnswers++;
                }
            }
        }
        
        $attempt->update([
            'score' => $totalScore,
            'correct_answers' => $correctAnswers,
        ]);
    }
}
