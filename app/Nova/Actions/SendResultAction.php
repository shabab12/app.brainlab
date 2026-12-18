<?php

namespace App\Nova\Actions;

use App\Notifications\SendReportNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class SendResultAction extends Action
{
    use InteractsWithQueue, Queueable;

    public function name(): string
    {
        return __('label.send_results');
    }

    public function handle(ActionFields $fields, Collection $models)
    {
        foreach ($models as $model) {
            $user = $model->user;
            $user->notify(new SendReportNotification($model));

        }
    }

    public function fields(): array
    {
        return [];
    }
}
