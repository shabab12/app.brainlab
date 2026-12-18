<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;

class QuizReport extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\QuizReport::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    public static function group(): string
    {
        return 'الاداره';
    }

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
    ];

    public static function label(): string
    {
        return __('label.quiz_reports');
    }

    public static function singularLabel(): string
    {
        return __('label.quiz_report');
    }


    public function fields(Request $request)
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),
            BelongsTo::make(__('label.student') , 'user' , User::class)->sortable(),
            BelongsTo::make(__('label.quiz') , 'quiz' , Quiz::class)->sortable(),
            BelongsTo::make(__('label.domain_report') , 'domainReport' , DomainReport::class)->nullable()->sortable(),
            BelongsTo::make(__('label.symbol_report') , 'symbolReport' , SymbolReport::class)->nullable()->sortable(),
            Boolean::make(__('label.view_results') , 'view_results')->nullable()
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
