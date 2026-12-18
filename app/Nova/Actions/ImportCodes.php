<?php

namespace App\Nova\Actions;

use Anaseqal\NovaImport\Actions\Action;
use App\Imports\CodeImport;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Maatwebsite\Excel\Facades\Excel;
use OptimistDigital\MultiselectField\Multiselect;

class ImportCodes extends Action
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Indicates if this action is only available on the resource detail view.
     *
     * @var bool
     */
    public $onlyOnIndex = true;


    public function shownOnDetail(): bool
    {
        return false;
    }

    public function shownOnIndex(): bool
    {
        return true;
    }

    /**
     * Get the displayable name of the action.
     *
     * @return string
     */
    public function name()
    {
        return __('Import Codes');
    }

    /**
     * @return string
     */
    public function uriKey(): string
    {
        return 'import-codes';
    }

    public $availableForEntireResource = true;

    /**
     * Perform the action on the given models.
     *
     * @param ActionFields $fields
     * @param Collection $models
     * @return mixed
     */
    public function handle(ActionFields $fields)
    {
        Excel::import(new CodeImport(
            $fields->counselor_id,
            $fields->counselor_email,
            $fields->view_results,
            json_decode($fields->quizzes)
        ), $fields->file);
        return Action::message("تم رفع الأكواد");
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields()
    {
        $data = [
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
            Multiselect::make(__('label.quizzes'), 'quizzes')->options(
                Quiz::all()->pluck('name', 'id')
            )->required(),
            Auth::user()->role == 'super_admin' ? Text::make(__('label.counselor_email'), 'counselor_email')
                ->nullable()
                ->canSee(function () {
                    return Auth::user()->role == 'super_admin';
                }) : Text::make(__('label.counselor_email'), 'counselor_email')->nullable()->readonly(),
            Boolean::make(__('label.view_results'), 'view_results')->nullable(),

        ];
        $data = array_merge($data,$default);
        return $data;
    }
}
