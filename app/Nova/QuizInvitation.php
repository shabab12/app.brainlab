<?php

namespace App\Nova;

use Benjacho\BelongsToManyField\BelongsToManyField;
use Epartment\NovaDependencyContainer\NovaDependencyContainer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class QuizInvitation extends Resource
{

    public static string $model = \App\Models\QuizInvitation::class;

    public static $title = 'id';

    public static $search = [
        'id',
    ];

    public static function group(): string
    {
        return 'الاداره';
    }

    public static function label(): string
    {
        return __('label.quiz_invitations');
    }

    public static function singularLabel(): string
    {
        return __('label.quiz_invitation');
    }

    public function fields(Request $request): array
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),
            Text::make(__('label.email'), 'email')->sortable(),
            BelongsTo::make(__('label.counselor'), 'counselor', User::class)->canSee(function () {
                return Auth::user()->role != 'counselor';
            })->hideWhenCreating()->hideWhenUpdating(),
            Select::make(__('label.counselor') , 'counselor_id')->options(function () {
                return \App\Models\User::where('role', 'counselor')->get()->pluck('name', 'id');
            })->canSee(function () {
                return Auth::user()->role == 'super_admin';
            })->onlyOnForms(),
            Select::make(__('label.counselor') , 'counselor_id')->options(function () {
                return \App\Models\User::where('role', 'counselor')->where('team_id' ,Auth::user()->team_id)->get()->pluck('name', 'id');
            })->canSee(function () {
                return Auth::user()->role == 'team_owner';
            })->onlyOnForms(),
            BelongsToManyField::make(__('label.quiz'), 'quizzes', Quiz::class)->required()->hideFromDetail()->hideFromIndex(),
            Text::make(__('label.quiz') , function () {
                return $this->resource->quizzes->pluck('name')->implode(', ');
            })->hideWhenCreating()->hideWhenUpdating()->sortable(),
            Textarea::make(__('label.email_subject'), 'email_subject')->nullable(),
            Trix::make(__('label.email_content'), 'email_content')->sortable()->nullable(),
            Boolean::make(__('label.send_now'), 'now')->sortable()->nullable()->onlyOnForms(),
            Boolean::make(__('label.view_results'), 'view_results')->sortable()->nullable(),
            NovaDependencyContainer::make([
                DateTime::make(__('label.send_date'), 'send_date')->sortable()->nullable()
            ])->dependsOn('now', false),
            DateTime::make(__('label.sent_at'), 'sent_at')->sortable()->nullable()->hideWhenCreating()->hideWhenUpdating()
        ];
    }

    public static function indexQuery(NovaRequest $request, $query): Builder
    {
        if (Auth::user()->role == 'counselor') {
            return $query->where('counselor_id', Auth::id());
        }
        if (Auth::user()->role == 'team_owner') {
            return $query->whereHas('counselor', function ($q) {
                $q->where('team_id', Auth::user()->team_id);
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
        return [];
    }

    public function lenses(Request $request): array
    {
        return [];
    }

    public function actions(Request $request)
    {
        return [new Actions\ImportQuizInvitations()];
    }
}
