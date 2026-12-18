<?php

namespace App\Imports;

use App\Models\QuizInvitation;
use Maatwebsite\Excel\Concerns\ToModel;

class QuizInvitationsImport implements ToModel
{
    private $quiz;
    private $emailSubject;
    private $emailContent;
    private $sendNow;
    private $sendDate;
    private $viewResults;
    private $counselor;

    public function __construct(
        $quiz,
        $emailSubject,
        $emailContent,
        $sendNow = null,
        $sendDate = null,
        $viewResults = null,
        $counselor = null
    )
    {
        $this->quiz = $quiz;
        $this->emailSubject = $emailSubject;
        $this->emailContent = $emailContent;
        $this->sendNow = $sendNow;
        $this->sendDate = $sendDate;
        $this->viewResults = $viewResults;
        $this->counselor = $counselor;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $quizInvitation = QuizInvitation::create([
            'email' => $row[0],
            'now' => $this->sendNow,
            'send_date' => $this->sendDate,
            'email_subject' => $this->emailSubject,
            'email_content' => $this->emailContent,
            'view_results' => $this->viewResults,
            'counselor_id' => $this->counselor,
        ]);
        $quizInvitation->quizzes()->attach($this->quiz);

        return $quizInvitation;
    }
}
