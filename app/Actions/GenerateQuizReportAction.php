<?php

namespace App\Actions;

use App\Models\Domain;
use App\Models\DomainReport;
use App\Models\QuizReport;
use App\Models\QuizSubmission;
use App\Models\Symbol;
use App\Models\SymbolReport;

class GenerateQuizReportAction
{

    public function __invoke(QuizSubmission $quizSubmission)
    {
        if ($quizSubmission->quiz->type_id == 1) {
            $symbolArrays = [];
            foreach ($quizSubmission->answerSubmissions as $answerSubmission) {

                $symbolArrays[] = $answerSubmission->answer->symbol->symbol ?? '';
                $symbolArrays = array_filter($symbolArrays);
                $symbolArrays = array_count_values($symbolArrays);
                arsort($symbolArrays);
                $symbolArrays = array_slice(array_keys($symbolArrays), 0, 4, true);
            }
            $symbols = Symbol::where('symbol', $symbolArrays[0])
                ->orWhere('symbol', $symbolArrays[1])
                ->orWhere('symbol', $symbolArrays[2])
                ->orWhere('symbol', $symbolArrays[3])->pluck('id');


            $symbolReport = SymbolReport::all()->filter(function ($item) use ($symbols) {
                $return = true;
                foreach ($symbols as $symbol) {
                    if ($item->symbols()->where('symbol_id', $symbol)->count() == 0) {
                        return false;
                    }

                }
                return $return;
            });


            $quizReport = QuizReport::create([
                'quiz_submission_id' => $quizSubmission->id,
                'quiz_id' => $quizSubmission->quiz_id,
                'user_id' => $quizSubmission->user_id,
                'symbol_report_id' => $symbolReport->first()->id ?? null,
                'view_results' => $quizSubmission->availableQuiz->view_results ?? 0
            ]);
        }
        if ($quizSubmission->quiz->type_id == 2) {
            foreach ($quizSubmission->answerSubmissions as $answerSubmission) {
                $domainArrays[] = ['domain' => $answerSubmission->question->domain->name ?? '' , 'weight' => $answerSubmission->answer->weight ?? 0];
            }

            $domainArrays = collect($domainArrays);
            $domainArraysCount = $domainArrays->groupBy('domain')->map(function ($items) {
                 return $items->sum('weight');
            });

            $domainArraysCount = $domainArraysCount->toArray();
            arsort($domainArraysCount);
            $domainArraysCount = array_slice(array_keys($domainArraysCount), 0, 2, true);

            $domains = Domain::where('name', $domainArraysCount[0])
                ->orWhere('name', $domainArraysCount[1])->pluck('id');


            $domainReport = DomainReport::all()->filter(function ($item) use ($domains) {
                $return = true;

                foreach ($domains as $domain) {
                    if (!$item->domains()->where('domain_id', $domain)->count()) {
                        return false;
                    }
                }
                return $return;
            });

            $quizReport = QuizReport::create([
                'quiz_submission_id' => $quizSubmission->id,
                'quiz_id' => $quizSubmission->quiz_id,
                'user_id' => $quizSubmission->user_id,
                'domain_report_id' => !is_null($domainReport->first()) ? $domainReport->first()->id : null,
                'view_results' => $quizSubmission->availableQuiz->view_results ?? 0
            ]);
        }

        return $quizReport ?? null;
    }
}

