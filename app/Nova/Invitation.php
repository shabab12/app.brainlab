<?php

namespace App\Nova;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Invitation extends Resource
{
    public static $group = 'الاداره';

    public static $model = \App\Models\Invitation::class;

    public static $title = 'email';

    public static $search = [
        'id',
        'email',
        'invitation_token',
    ];

    public static function availableForNavigation(Request $request): bool
    {
        if (Auth::user()->role == 'counselor') {
            return false;
        }

        return true;
    }

    public static function indexQuery(NovaRequest $request, $query): Builder
    {
        if (
            Auth::user()->role == 'counselor' ||
            Auth::user()->role == 'team_owner'
        ) {
            return $query->where('team_id', Auth::user()->team_id);
        } else {
            return $query;
        }
    }

    public static function label(): string
    {
        return __('label.invitations');
    }

    public static function singularLabel(): string
    {
        return __('label.invitation');
    }

    public function fields(Request $request): array
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),

            BelongsTo::make(__('label.team'), 'team', Team::class)->sortable()
                ->nullable(),

            Text::make(__('label.email'), 'email')
                ->rules('required')
                ->creationRules('unique:invitations,email')
                ->updateRules('unique:invitations,email,{{resourceId}}')
                ->sortable(),

            Text::make(__('label.invitation_token'), 'invitation_token')
                ->nullable()
                ->hideFromIndex()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->sortable(),
            Select::make(__('label.role'), 'role')->options([
                'super_admin' => __('label.super_admin'),
                'team_owner' => __('label.team_owner'),
                'counselor' => __('label.counselor'),
                'student' => __('label.student'),
            ])->displayUsingLabels()
                ->canSee(function () {
                    return Auth::user()->role == 'super_admin';
                })->sortable()->required(),

            Text::make(__('label.link'), function () {
                $url = $this->link;
                return '<a id="invitation-link" href="'.$url.'" target="_blank" class="no-underline text-primary hover:text-primary-70%">Invitation Link</a>';
            })->asHtml()
                ->sortable()
                ->hideFromDetail()
                ->hideWhenCreating()
                ->hideWhenUpdating(),

            Text::make(__('label.link'), 'link')->asHtml()
                ->hideFromIndex()
                ->hideWhenCreating()
                ->hideWhenUpdating()
                ->sortable(),

            Select::make(__('label.role'), 'role')->options([
                'counselor' => __('label.counselor'),
                'student' => __('label.student'),
            ])->displayUsingLabels()
                ->canSee(function () {
                    return
                        Auth::user()->role == 'team_owner';
                })->sortable()->required(),
            Select::make(__('label.role'), 'role')->options([
                'student' => __('label.student'),
            ])->displayUsingLabels()
                ->canSee(function () {
                    return
                        Auth::user()->role == 'counselor';
                })->sortable()->required(),
        ];
    }

    public function cards(Request $request)
    {
        return [];
    }

    public function filters(Request $request)
    {
        return [];
    }

    public function lenses(Request $request)
    {
        return [];
    }

    public function actions(Request $request)
    {
        return [];
    }
}
