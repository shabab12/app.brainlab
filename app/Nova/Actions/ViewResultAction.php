<?php

namespace App\Nova\Actions;

use App\Notifications\ViewResultsNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class ViewResultAction extends Action
{
    use InteractsWithQueue, Queueable;

    public function name(): string
    {
        return __('label.view_results');
    }
    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            $user = $model->user;

            if ($model->available_quiz_id != null) {
                $model->quizReport->view_results = 1;
                $model->quizReport->save();
            }
        }
    }

    public function fields(): array
    {
        return [];
    }

}
