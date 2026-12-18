<?php

namespace App\Nova;

use App\Nova\Actions\ActivateTeam;
use App\Nova\Actions\SuspendTeam;
use Ebess\AdvancedNovaMediaLibrary\Fields\Images;
use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Yna\NovaSwatches\Swatches;

class Team extends Resource
{
    public static $group = 'الاداره';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Team::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    public static function availableForNavigation(Request $request): bool
    {
        if (Auth::user()->role == 'counselor') {
            return false;
        }
        return true;
    }

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),
            Text::make(__('label.name'), 'name')->sortable()->rules('required'),
            Text::make(__('label.email'), 'owner_email')->rules('required')->sortable(),
            Text::make(__('label.team_owner_name') , function () {
               return \App\Models\User::where('email' , $this->resource->owner_email)->first()->name ?? '';
            })->hideWhenUpdating()->hideWhenCreating()->sortable(),
            NovaTinyMCE::make(__('label.description'), 'description')->nullable()->sortable(),
            Boolean::make(__('label.status'), 'status')
                ->hideWhenCreating(function () {
                    return auth()->user()->role == 'counselor';
                })
                ->hideWhenUpdating(function () {
                    return auth()->user()->role == 'counselor';
                })
                ->trueValue(__('label.active'))
                ->falseValue(__('label.suspended'))->sortable(),
            Image::make(__('label.logo'), 'logo')->sortable()->hideFromIndex(),
            Images::make(__('label.cover_picture'), 'cover_picture')->sortable()->hideFromIndex(),
            Swatches::make(__('label.primary_color'), 'primary_color')->sortable(),
            Swatches::make(__('label.secondary_color'), 'secondary_color')->sortable(),

            HasMany::make(__('label.invitations'), 'invitations', Invitation::class)->sortable(),

            HasMany::make(__('label.users'), 'users', User::class)->sortable(),
        ];
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if (Auth::user()->role == 'counselor' || Auth::user()->role == 'team_owner') {
            return $query->where('id', Auth::user()->team_id);
        } else {
            return $query;
        }
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    public static function label()
    {
        if (Auth::user()->role == 'counselor') {
            return __('label.my_team');
        }
        return __('label.teams');
    }

    public static function singularLabel()
    {
        return __('label.team');
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function actions(Request $request)
    {
        if (Auth::user()->role == 'super_admin') {
            return [
                (new ActivateTeam),
                (new SuspendTeam())
            ];
        }
        return [];
    }
}
