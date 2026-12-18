<?php

namespace App\Http\Controllers;

use App\Models\AvailableQuiz;
use Inertia\Inertia;
use Inertia\Response;

class TakeQuizController extends Controller
{
    public function show(int $availableQuizId): Response
    {
        $availableQuiz = AvailableQuiz::where('id',$availableQuizId)->with('quiz.questions')->first();
        return Inertia::render('TakeQuiz', ['availableQuiz' => $availableQuiz]);
    }
}
