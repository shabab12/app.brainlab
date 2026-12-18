<?php

namespace App\Actions;

use App\Models\Domain;
use App\Models\DomainReport;
use App\Models\QuizReport;
use App\Models\QuizSubmission;

class GenerateThirdQuizReportAction
{
    public function __invoke(QuizSubmission $quizSubmission)
    {

        foreach ($quizSubmission->answerSubmissions as $answerSubmission) {
            $domainArrays[] = ['domain' => $answerSubmission->question->domain->name ?? '' , 'weight' => $answerSubmission->answer->weight ?? 0];
        }

        $domainArrays = collect($domainArrays);
        $domainArraysCount = $domainArrays->groupBy('domain')->map(function ($items) use ($quizSubmission) {
            return $items->sum('weight');
        });

        if ($domainArraysCount->count() < 2) {
            return null;
        }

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

        return $quizReport ?? null;
    }

}
