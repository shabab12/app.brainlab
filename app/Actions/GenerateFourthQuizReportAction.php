<?php

namespace App\Actions;

use App\Models\AnswerSubmission;
use App\Models\Domain;
use App\Models\DomainReport;
use App\Models\QuizReport;
use App\Models\QuizSubmission;
use App\Models\Symbol;
use App\Models\SymbolReport;

class GenerateFourthQuizReportAction
{
    public function __invoke(QuizSubmission $quizSubmission)
    {
        $mostSymbolArrays = [];
        $leastSymbolArrays = [];
        foreach ($quizSubmission->answerSubmissions as $answerSubmission) {
            if ($answerSubmission->most_or_least === 'most') {
                $mostSymbolArrays[] = ['symbol' => $answerSubmission->answer->symbol->symbol ?? '' , 'weight' => $answerSubmission->answer->weight ?? 0];
            }
            elseif($answerSubmission->most_or_least === 'least') {
                $leastSymbolArrays[] = ['symbol' => $answerSubmission->answer->symbol->symbol ?? '' , 'weight' => (0 - ($answerSubmission->answer->weight ?? 0))];
            }
        }

//        $mostSymbolArrays = $quizSubmission->answerSubmissions->filter(fn($answerSubmission) => $answerSubmission->most_or_least == 'most');
//        $leastSymbolArrays = $quizSubmission->answerSubmissions->filter(fn($answerSubmission) => $answerSubmission->most_or_least == 'least');
//
//
//        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//        $quizSubmission->load('answerSubmissions.answer')->answerSubmissions->groupBy('answer.symbol')->groupBy('most_or_least');

        $symbolCollection = collect(array_merge($mostSymbolArrays, $leastSymbolArrays))->groupBy('symbol')->map(function ($items) {
            return $items->sum('weight');
        })->sortDesc()->take(4)->keys();
        $symbols = Symbol::whereIn('symbol', $symbolCollection)->pluck('id');
        $symbolReport = SymbolReport::all()->filter(function ($item) use ($symbols) {
            $return = true;
            foreach ($symbols as $symbol) {
                if (!$item->symbols()->where('symbol_id', $symbol)->count()) {
                    return false;
                }
            }
            return $return;
        });
        $quizReport = QuizReport::create([
            'quiz_submission_id' => $quizSubmission->id,
            'quiz_id' => $quizSubmission->quiz_id,
            'user_id' => $quizSubmission->user_id,
            'symbol_report_id' => $symbolReport->first()->id,
            'view_results' => $quizSubmission->availableQuiz->view_results ?? 0
        ]);
        return $quizReport;
    }
}
