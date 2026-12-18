<?php

namespace Database\Seeders;

use App\Actions\GenerateQuizReportAction;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class QuizSubmissionSeeder extends Seeder
{
    protected GenerateQuizReportAction $generateQuizReportAction;

    public function __construct(GenerateQuizReportAction $generateQuizReportAction)
    {
        $this->generateQuizReportAction = $generateQuizReportAction;
    }
    public function run()
    {
        $faker = Faker::create();
        $firstQuiz = Quiz::first();

        $quizSubmissionOne = QuizSubmission::create([
            'user_id' => 5,
            'quiz_id' => 1,
        ]);
        $firstQuiz->questions()->each(function ($question) use($faker, $quizSubmissionOne) {

            $quizSubmissionOne->answerSubmissions()->create([
               'question_id' => $question->id,
               'answer_id' => $faker->randomElement($question->answers()->pluck('id')),
            ]);
        });
        (new GenerateQuizReportAction)($quizSubmissionOne);

        $secondQuiz = Quiz::find(2);

        $quizSubmissionTwo = QuizSubmission::create([
            'user_id' => 5,
            'quiz_id' => $secondQuiz->id
        ]);

        $secondQuiz->questions()->each(function ($question) use($faker , $quizSubmissionTwo) {
            $quizSubmissionTwo->answerSubmissions()->create([
                'question_id' => $question->id,
                'answer_id' => $faker->randomElement($question->answers()->pluck('id')),
            ]);
        });

        (new GenerateQuizReportAction)($quizSubmissionTwo);
    }
}
