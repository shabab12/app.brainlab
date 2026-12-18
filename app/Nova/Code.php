<?php

namespace App\Nova;

use App\Nova\Actions\ImportCodes;
use Benjacho\BelongsToManyField\BelongsToManyField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Code extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Code::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'code';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'code'
    ];

    public static function label()
    {
        return __('label.codes');
    }

    public static function singularLabel()
    {
        return __('label.code');
    }

    public static function group()
    {
        return 'الاداره';
    }

    public static function indexQuery(NovaRequest $request, $query): \Illuminate\Database\Eloquent\Builder
    {
        if (Auth::user()->role == 'counselor') {
            return $query->where('counselor_id', Auth::id());
        }else if (Auth::user()->role == 'team_owner'){
            return $query->whereHas('counselor' , function ($q1) {
                $q1->where('team_id' , Auth::user()->team_id);
            });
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
            ID::make(__('ID'), 'id')->sortable(),
            Text::make(__('label.code'), 'code')->rules('required')->sortable(),
            Select::make(__('label.counselor'), 'counselor_id')->options(
                \App\Models\User::where('role', 'counselor')->pluck('name', 'id')
            )->onlyOnForms()->canSee(function () {
                return Auth::user()->role == 'super_admin';
            })->sortable(),

            Select::make(__('label.counselor') , 'counselor_id')->options(
                \App\Models\User::where('role' , 'counselor')->where('team_id' , Auth::user()->team_id)->pluck('name' ,'id')
            )->onlyOnForms()->canSee(function () {
                return Auth::user()->role == 'team_owner';
            }),
            BelongsTo::make(__('label.counselor'), 'counselor', User::class)
                ->hideWhenUpdating()
                ->hideWhenCreating()
                ->canSee(function () {
                    return Auth::user()->role == 'super_admin' || Auth::user()->role == 'team_owner';
                })->sortable(),
            Text::make(__('label.counselor_email'), 'counselor_email')->canSee(function () {
                return Auth::user()->role == 'super_admin';
            })->sortable(),
            Boolean::make(__('label.view_results'), 'view_results')->sortable()->nullable(),
            Boolean::make(__('label.consumed') , 'consumed')->hideWhenCreating()->sortable()->hideWhenCreating(),
            BelongsToManyField::make(__('label.quizzes'), 'quizzes', Quiz::class)->required()->hideFromDetail()->hideFromIndex(),
            Text::make(__('label.quizzes'), function () {
                return $this->resource->quizzes->pluck('name')->implode(', ');
            })->hideWhenCreating()->hideWhenUpdating()->sortable(),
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
        return [];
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
        if(Auth::user()->role == 'super_admin') {
            $data = [
                new ImportCodes(),
            ];
        }
        else{
            $data = [];
        }
        return $data;
    }
}
