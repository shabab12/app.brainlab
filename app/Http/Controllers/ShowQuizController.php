<?php

namespace App\Http\Controllers;

use App\Models\QuizReport;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ShowQuizController extends Controller
{
    public function show(QuizReport $quizReport): Factory|View|Application
    {
        $quizReport = $quizReport->load(['domainReport' , 'skillReport' , 'symbolReport']);
        return view('report.show', [
            'quizReport' => $quizReport
        ]);
    }
}
