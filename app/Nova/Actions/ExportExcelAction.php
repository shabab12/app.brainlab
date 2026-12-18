<?php

namespace App\Nova\Actions;

use App\Exports\QuizSubmissionsExport;
use App\Models\QuizSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Maatwebsite\Excel\Facades\Excel;

class ExportExcelAction extends Action
{
    use InteractsWithQueue, Queueable;

    public $onlyOnDetail = true;

    public function name(): string
    {
        return __('label.export_excel');
    }


    public function handle(ActionFields $fields, Collection $models): array
    {
        $quizSubmission = $models->first();
        Excel::store(new QuizSubmissionsExport($quizSubmission), $quizSubmission->user->name. $quizSubmission->id .  'quiz_submissions.xlsx');

        $excelUrl = Storage::url($quizSubmission->user->name. $quizSubmission->id .  'quiz_submissions.xlsx');
        return Action::download($excelUrl , $quizSubmission->user->name. $quizSubmission->id .  'quiz_submissions.xlsx');
    }


    public function fields(): array
    {
        return [];
    }
}
