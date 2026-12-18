<?php

namespace App\Http\Controllers;

use App\Models\QuizSubmission;
use Inertia\Inertia;
use Inertia\Response;

class ThresholdNotPassedController extends Controller
{
    public function index(int $quizSubmissionId): Response
    {
        $quizSubmission = QuizSubmission::where('id', $quizSubmissionId)->first();

        $message = $quizSubmission->quiz->not_enough_threshold;
        return Inertia::render('ThresholdNotPassed', ['message' => $message]);
    }
}
