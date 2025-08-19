<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample quiz
        $quiz = Quiz::create([
            'title' => 'General Knowledge Quiz',
            'description' => 'Test your general knowledge with this fun quiz!',
            'duration' => 10, // 10 minutes
            'total_marks' => 10,
            'is_active' => true,
        ]);

        // Question 1: Multiple Choice
        $question1 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What is the capital of France?',
            'type' => 'multiple_choice',
            'marks' => 2,
            'order' => 1,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'London',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Paris',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Berlin',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question1->id,
            'option_text' => 'Madrid',
            'is_correct' => false,
        ]);

        // Question 2: True/False
        $question2 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'The Earth is flat.',
            'type' => 'true_false',
            'marks' => 1,
            'order' => 2,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'True',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question2->id,
            'option_text' => 'False',
            'is_correct' => true,
        ]);

        // Question 3: Multiple Choice
        $question3 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Which planet is known as the Red Planet?',
            'type' => 'multiple_choice',
            'marks' => 2,
            'order' => 3,
        ]);

        Option::create([
            'question_id' => $question3->id,
            'option_text' => 'Venus',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question3->id,
            'option_text' => 'Mars',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question3->id,
            'option_text' => 'Jupiter',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question3->id,
            'option_text' => 'Saturn',
            'is_correct' => false,
        ]);

        // Question 4: True/False
        $question4 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'PHP stands for Personal Home Page.',
            'type' => 'true_false',
            'marks' => 1,
            'order' => 4,
        ]);

        Option::create([
            'question_id' => $question4->id,
            'option_text' => 'True',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question4->id,
            'option_text' => 'False',
            'is_correct' => true,
        ]);

        // Question 5: Multiple Choice
        $question5 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Which programming language is known as the "language of the web"?',
            'type' => 'multiple_choice',
            'marks' => 2,
            'order' => 5,
        ]);

        Option::create([
            'question_id' => $question5->id,
            'option_text' => 'Python',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question5->id,
            'option_text' => 'Java',
            'is_correct' => false,
        ]);

        Option::create([
            'question_id' => $question5->id,
            'option_text' => 'JavaScript',
            'is_correct' => true,
        ]);

        Option::create([
            'question_id' => $question5->id,
            'option_text' => 'C++',
            'is_correct' => false,
        ]);

        // Update total marks
        $totalMarks = $quiz->questions()->sum('marks');
        $quiz->update(['total_marks' => $totalMarks]);
    }
}
