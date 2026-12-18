<?php

namespace App\Actions;

use App\Models\Domain;
use App\Models\QuizReport;

class GenerateReportCountAction
{
    public function __invoke(QuizReport $quizReport): array
    {
        $count = [];
        $analaytic = [];
        $countSymbols = [];
        $domainArrays = [];
        if (!is_null($quizReport?->quizSubmission?->answerSubmissions)) {
            if ($quizReport->quiz->type->id == 1 || $quizReport->quiz->type->id == 4) {
                foreach ($quizReport?->quizSubmission?->answerSubmissions as $answerSubmission) {
                    if (isset($answerSubmission?->answer?->symbol)) {
                        $count[] = $answerSubmission?->answer?->symbol?->symbol;
                        $countSymbols[] = $answerSubmission?->answer?->symbol;
                    }
                }


                $counts = collect(array_count_values($count))->sortDesc();
                $countSymbols = collect($countSymbols);

                foreach ($counts as $i => $count) {
                    if (null !== ($countSymbols->where('symbol', $i))->first()) {
                        $analaytic[] = collect($countSymbols->where('symbol', $i)->first())->put('count', $count);
                    }
                }
            } else {
                foreach ($quizReport->quizSubmission->answerSubmissions as $answerSubmission) {
                    $domainArrays[] = ['domain' => $answerSubmission->question->domain->name ?? '', 'weight' => $answerSubmission->answer->weight ?? 0];
                }
                $domainArrays = collect($domainArrays);
                $countDomains = $domainArrays->groupBy('domain')->map(function ($items) {
                    return $items->sum('weight');
                });
                $domains = Domain::whereIn('name', $countDomains->keys())->get();

                foreach ($countDomains as $domain => $weight) {
                    if (null !== ($domains->where('name', $domain))->first()) {
                        $analaytic[] = collect($domains->where('name', $domain)->first())->put('count', $weight);
                    }
                }
            }
        }

        return $analaytic;
    }
}
