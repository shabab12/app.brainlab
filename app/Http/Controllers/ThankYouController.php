<?php

namespace App\Http\Controllers;

use App\Models\QuizSubmission;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ThankYouController extends Controller
{
    public function index(int $quizSubmissionId)
    {
        $quizSubmission = QuizSubmission::where('id', $quizSubmissionId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $message = $quizSubmission->quiz->after_quiz_message;
        return Inertia::render('ThankYou', ['message' => $message]);
    }
}
