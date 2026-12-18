<?php

namespace App\Nova;

use App\Nova\Actions\DownloadReport;
use App\Nova\Actions\ExportExcelAction;
use App\Nova\Actions\RetakeQuizAction;
use App\Nova\Actions\ViewResultAction;
use App\Nova\Actions\SendResultAction;
use App\Nova\Filters\DateToFilter;
use App\Nova\Filters\QuizFilter;
use App\Nova\Filters\ReportFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Titasgailius\SearchRelations\SearchesRelations;
use Maatwebsite\LaravelNovaExcel\Actions\DownloadExcel;

class QuizSubmission extends Resource
{
    use SearchesRelations;

    public static string $model = \App\Models\QuizSubmission::class;
    public static $title = 'id';
    public static $search = [
        'id',
    ];

    public static function searchableRelations(): array
    {
        return [
            'user' => ['name', 'email']
        ];
    }

    public static function label(): string
    {
        return 'العملاء';
    }

    public static function group(): string
    {
        return 'الاداره';
    }

    public static function singularLabel(): string
    {
        return 'العميل';
    }

    public function fields(Request $request): array
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),
            BelongsTo::make(__('label.user'), 'user', User::class)->sortable()->hideWhenCreating()->hideWhenUpdating()->searchable(),
            BelongsTo::make(__('label.quiz'), 'quiz', Quiz::class)->sortable()->hideWhenCreating()->hideWhenUpdating()->searchable(),
            Boolean::make(__('label.finished'), 'finished')->sortable(),
            Date::make(__('label.date'), 'created_at')->sortable(),
            Boolean::make(__('label.view_results'), function () {
                if ($this->resource->available_quiz_id == null) {
                    return false;
                } else if($this->resource->availableQuiz == null) {
                    return false;
                }
                else if ($this->resource->availableQuiz->view_results == true) {
                    return true;
                }
                else{
                    return false;
                }
            })->hideWhenCreating()->hideWhenUpdating()->sortable(),
            Text::make(__('label.code') , function () {
                return $this->user->code->code ?? '';
            })->sortable(),
            HasOne::make(__('label.quiz_report') , 'quizReport' , QuizReport::class)->sortable(),
            HasMany::make(__('label.answer_submission'), 'answerSubmissions' , AnswerSubmission::class)->sortable(),
        ];
    }
    public static function indexQuery(NovaRequest $request, $query): Builder
    {
        if (Auth::user()->role == 'counselor') {
            return $query->whereHas('user', function ($query) {
                return $query->where('counselor_id' , Auth::id());
            });
        }
        if(Auth::user()->role == 'team_owner'){
            return $query->whereHas('user', function ($query) {
                return $query->where('team_id' , Auth::user()->team_id);
            });
        }
        return $query;
    }


    public function cards(Request $request): array
    {
        return [];
    }

    public function filters(Request $request): array
    {
        return [
            new QuizFilter(),
            new DateToFilter(),
            new ReportFilter()
        ];
    }

    public function lenses(Request $request): array
    {
        return [];
    }

    public function actions(Request $request): array
    {
        return [
            RetakeQuizAction::make(),
            ViewResultAction::make(),
            SendResultAction::make(),
            ExportExcelAction::make()
        ];
    }
}
