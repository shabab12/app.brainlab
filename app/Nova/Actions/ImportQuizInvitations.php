<?php

namespace App\Nova\Actions;

use Anaseqal\NovaImport\Actions\Action;
use App\Imports\QuizInvitationsImport;
use App\Models\Quiz;
use App\Models\User;
use Epartment\NovaDependencyContainer\NovaDependencyContainer;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Trix;
use Maatwebsite\Excel\Facades\Excel;
use OptimistDigital\MultiselectField\Multiselect;

class ImportQuizInvitations extends Action
{
    use InteractsWithQueue, Queueable, SerializesModels;


    public function shownOnIndex()
    {
        return true;
    }

    public function shownOnDetail()
    {
        return false;
    }

    public function name()
    {
        return __('Import Quiz Invitations');
    }


    public function uriKey(): string
    {
        return 'import-quiz-invitations';
    }

    /**
     * Perform the action on the given models.
     *
     * @param \Laravel\Nova\Fields\ActionFields $fields
     * @return mixed
     */
    public function handle(ActionFields $fields)
    {

        Excel::import(new QuizInvitationsImport(
            json_decode($fields->quiz),
            $fields->subject,
            $fields->content,
            $fields->now,
            $fields->date,
            $fields->view_results,
            $fields->counselor
        ), $fields->file);
        return Action::message('It worked!');
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields()
    {        $data = [
        File::make(__('label.file'), 'file')
            ->rules('required'),
    ];
        if (Auth::user()->role == 'super_admin') {
            $data[] = Select::make(__('label.counselor'), 'counselor_id')->options(
                User::where('role', 'counselor')->pluck('name', 'id'));
        }
        if (Auth::user()->role == 'team_owner') {
            $data[] = Select::make(__('label.counselor'), 'counselor_id')->options(
                User::where('role', 'counselor')->where('team_id' , Auth::user()->team_id)->pluck('name', 'id'));
        }
        $default = [
            Multiselect::make(__('label.quiz'), 'quiz')->options(
                Quiz::all()->pluck('name', 'id')
            )->required(),
            Trix::make(__('label.email_subject'), 'subject')->nullable(),
            Trix::make(__('label.email_content'), 'content')->nullable(),
            Boolean::make(__('label.send_now'), 'now')->nullable(),
            Boolean::make(__('label.view_results'), 'view_results')->nullable(),
            NovaDependencyContainer::make([
                DateTime::make(__('label.send_date'), 'date')->nullable()
            ])->dependsOn('now', 0),

        ];
        $data = array_merge($data,$default);
        return $data;
    }
}
