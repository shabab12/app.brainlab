<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Spatie\Browsershot\Browsershot;

class DownloadReport extends Action
{
    use InteractsWithQueue;
    use Queueable;

    public function name()
    {
        return __('label.download_report');
    }

    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        /** @var \App\Models\QuizSubmission $quizSubmission */
        $quizSubmission = $models->first();

        $file = Storage::disk('public')->path("report-{$quizSubmission->id}.pdf");

        Browsershot::url(url(\Illuminate\Support\Facades\URL::signedRoute('quiz.report.show', $quizSubmission->quizReport, now()->addMinutes(10), false)))->savePdf($file);

        return Action::download(Storage::url("report-{$quizSubmission->id}.pdf"),
            $quizSubmission->user->name.'-'.
            $quizSubmission->quiz->name.'-'.
            $quizSubmission->created_at->timestamp.'.pdf'
        );
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields()
    {
        return [];
    }
}
