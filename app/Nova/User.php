<?php

namespace App\Nova;

use App\Rules\CodeNotConsumedRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class User extends Resource
{
    public static $group = 'الاداره';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\User::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'name', 'email', 'phone'
    ];

    public static function availableForNavigation(Request $request): bool
    {
        if (Auth::user()->role == 'counselor') {
            return false;
        }
        return true;
    }

    /**
     * Get the displayable label of the resource.
     *
     * @return string
     */
    public static function label(): string
    {
        if (Auth::user()->role == 'counselor') {
            return __('label.my_users') . \App\Models\Team::where('id', Auth::user()->team_id)->first()->name;
        }
        return __('label.users');
    }

    /**
     * @return array|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Translation\Translator|string|null
     */
    public static function singularLabel()
    {
        return __('label.user');
    }

    /**
     * Build an "index" query for the given resource.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function indexQuery(NovaRequest $request, $query): \Illuminate\Database\Eloquent\Builder
    {
        if (Auth::user()->role == 'counselor') {
            return $query->where('email', '!=', Auth::user()->email)
                ->where('team_id', Auth::user()->team_id)
                ->where('counselor_id' , Auth::user()->id);
        } elseif(Auth::user()->role == 'team_owner') {
            return $query->where('team_id' , Auth::user()->team_id);

        } else {
            return $query;
        }
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make(__('label.id'), 'id')->sortable(),

            Avatar::make(__('label.profile_picture'), 'profile_photo_path'),

            BelongsTo::make(__('label.team'), 'team', Team::class)->sortable()->nullable(),

            Text::make(__('label.name'), 'name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make(__('label.email'), 'email')
                ->sortable()
                ->rules('required', 'email', 'max:254')
                ->creationRules('unique:users,email')
                ->updateRules('unique:users,email,{{resourceId}}'),

            Text::make(__('label.phone') , 'phone')
                ->sortable()
                ->nullable(),

            Select::make(__('label.role'), 'role')->options([
                'super_admin' => __('label.super_admin'),
                'counselor' => __('label.counselor'),
                'student' => __('label.student'),
                'team_owner' => __('label.team_owner')
            ])->sortable()->displayUsingLabels(),

            Select::make(__('label.counselor'), 'counselor_id')->options(
                \App\Models\User::where('role', 'counselor')->pluck('name', 'id')->toArray()
            )->onlyOnForms(),


            BelongsTo::make(__('label.counselor'), 'counselor', User::class)
                ->hideWhenUpdating()
                ->hideWhenCreating()
                ->canSee(function ($request) {
                    return Auth::user()->role == 'super_admin' || Auth::user()->role == 'team_owner';
                }),

            BelongsTo::make(__('label.code'), 'code', Code::class)->required(function () {
                return Auth::user()->role == 'student';
            })->sortable()->nullable()->withoutTrashed()->rules(new CodeNotConsumedRule()),


            Password::make(__('label.password'), 'password')
                ->onlyOnForms()
                ->creationRules('required', 'string', 'min:8')
                ->updateRules('nullable', 'string', 'min:8')
                ->sortable(),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [

        ];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}
