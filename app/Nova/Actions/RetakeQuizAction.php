<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class RetakeQuizAction extends Action
{
    use InteractsWithQueue, Queueable;


    public function name(): string
    {
        return __('label.retake_quiz');
    }

    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            $model->save();
            if ($model->available_quiz_id != null) {
                $model->availableQuiz->taken = false;
                $model->availableQuiz->save();
                $model->answerSubmissions->each(function ($answerSubmission) {
                    $answerSubmission->answer_id = null;
                    $answerSubmission->save();
                });
            }
        }
    }

    public function fields(): array
    {
        return [];
    }
}
