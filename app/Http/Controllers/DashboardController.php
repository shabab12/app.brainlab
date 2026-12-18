<?php

namespace App\Http\Controllers;

use App\Actions\GenerateQuizReportAction;
use App\Models\QuizSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    private $generateQuizReportAction;

    public function __construct(GenerateQuizReportAction $generateQuizReportAction)
    {
        $this->generateQuizReportAction = $generateQuizReportAction;
    }


    public function index(): \Inertia\Response
    {

        $user = User::where('id' , Auth::id())->with('counselor')->first();
        $availableQuizzes = $user->availableQuizzes()->where('taken' , '!=' , true)->with('quiz.questions')->get();
        $quizzes = $availableQuizzes->flatMap(function ($values) {
            return $values->quiz()->with('questions')->get();
        });


        return Inertia::render('Dashboard' , [
            'authenticatedUser' => $user,
            'availableQuizzes' => $availableQuizzes,
            'quizzes' => $quizzes
        ]);
    }

    public function test()
    {
        $test = QuizSubmission::first();
        ($this->generateQuizReportAction)($test);
    }
}
