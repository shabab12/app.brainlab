<?php

namespace App\Exports;

use App\Models\QuizSubmission;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class QuizSubmissionsExport implements FromCollection
{
    private QuizSubmission $quizSubmission;

    public function __construct(QuizSubmission $quizSubmission)
    {
        $this->quizSubmission = $quizSubmission;
    }

    public function collection(): Collection
    {
        $answerSubmissions = $this->quizSubmission->answerSubmissions()->get();
        $answerSubmissions->each(function ($answerSubmission) {
            $answerSubmission->question_id = $answerSubmission->question->question;
            $answerSubmission->answer_id = $answerSubmission->answer->answer;
            $answerSubmission['user'] = $answerSubmission->quizSubmission->user->name;
        });
        return $answerSubmissions;
    }
}
