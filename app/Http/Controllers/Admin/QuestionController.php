<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $questions = $quiz->questions()->with('options')->orderBy('order')->get();
        
        return Inertia::render('Admin/Questions/Index', [
            'quiz' => $quiz,
            'questions' => $questions,
        ]);
    }

    public function create(Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($quiz->is_active) {
            return redirect()->route('quizzes.questions.index', $quiz)
                ->with('error', 'Cannot add questions to an active quiz.');
        }
        
        return Inertia::render('Admin/Questions/Create', [
            'quiz' => $quiz,
            'questionTypes' => [
                'multiple_choice' => 'Multiple Choice',
                'true_false' => 'True/False',
                'descriptive' => 'Descriptive',
            ],
        ]);
    }

    public function store(Request $request, Quiz $quiz)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $rules = [
            'question_text' => ['required', 'string'],
            'type' => ['required', 'in:multiple_choice,true_false,descriptive'],
            'marks' => ['required', 'integer', 'min:1'],
        ];

        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            $rules['options'] = ['required', 'array', 'min:2'];
            $rules['options.*.text'] = ['required', 'string'];
            $rules['options.*.is_correct'] = ['required', 'boolean'];
        }

        $request->validate($rules);

        // Additional validation for correct answer selection
        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            $hasCorrectAnswer = collect($request->options)->contains('is_correct', true);
            if (!$hasCorrectAnswer) {
                return back()->withErrors(['options' => 'Please select at least one correct answer.']);
            }
        }

        $question = $quiz->questions()->create([
            'question_text' => $request->question_text,
            'type' => $request->type,
            'marks' => $request->marks,
            'order' => $quiz->questions()->count() + 1,
        ]);

        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            foreach ($request->options as $optionData) {
                $question->options()->create([
                    'option_text' => $optionData['text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            }
        }

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Question added successfully.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($quiz->is_active) {
            return redirect()->route('quizzes.questions.index', $quiz)
                ->with('error', 'Cannot edit questions of an active quiz.');
        }
        
        $question->load('options');
        
        return Inertia::render('Admin/Questions/Edit', [
            'quiz' => $quiz,
            'question' => $question,
            'questionTypes' => [
                'multiple_choice' => 'Multiple Choice',
                'true_false' => 'True/False',
                'descriptive' => 'Descriptive',
            ],
        ]);
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        $rules = [
            'question_text' => ['required', 'string'],
            'type' => ['required', 'in:multiple_choice,true_false,descriptive'],
            'marks' => ['required', 'integer', 'min:1'],
        ];

        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            $rules['options'] = ['required', 'array', 'min:2'];
            $rules['options.*.text'] = ['required', 'string'];
            $rules['options.*.is_correct'] = ['required', 'boolean'];
        }

        $request->validate($rules);

        // Additional validation for correct answer selection
        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            $hasCorrectAnswer = collect($request->options)->contains('is_correct', true);
            if (!$hasCorrectAnswer) {
                return back()->withErrors(['options' => 'Please select at least one correct answer.']);
            }
        }

        $question->update([
            'question_text' => $request->question_text,
            'type' => $request->type,
            'marks' => $request->marks,
        ]);

        if (in_array($request->type, ['multiple_choice', 'true_false'])) {
            $question->options()->delete();
            foreach ($request->options as $optionData) {
                $question->options()->create([
                    'option_text' => $optionData['text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            }
        } else {
            $question->options()->delete();
        }

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        if ($quiz->user_id !== auth()->id()) {
            abort(403);
        }
        
        if ($quiz->is_active) {
            return redirect()->route('quizzes.questions.index', $quiz)
                ->with('error', 'Cannot delete questions from an active quiz.');
        }
        
        $question->delete();
        
        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Question deleted successfully.');
    }
}