<?php

namespace App\Nova;

use Benjacho\BelongsToManyField\BelongsToManyField;
use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Whitecube\NovaFlexibleContent\Flexible;

class SymbolReport extends Resource
{
    public static $group = 'الاختبارات';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\SymbolReport::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'symbol_name';

    public static $trafficCop = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'symbol_name' , 'description'
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        try {
            return [
                ID::make(__('ID'), 'id')->sortable(),
                Text::make(__('label.symbols'), 'symbol_name')->sortable()->canSee(function ($request) {
                    return Auth::user()->role == 'super_admin';
                }),
                BelongsToManyField::make(__('label.symbols'), 'symbols', Symbol::class)->canSee(function ($request) {
                    return Auth::user()->role == 'super_admin';
                }),
                Flexible::make(__('label.description'), 'report_json')
                    ->addLayout(__('label.section'), 'wysiwyg', [
                        Text::make(__('label.title'), 'title')->sortable(),
                        Flexible::make(__('label.subtitles'), 'subtitles')
                            ->addLayout(__('label.subtitle'), 'text' , [
                                Text::make(__('label.subtitle'), 'subtitle')->sortable(),
                                Flexible::make(__('label.points'), 'points')
                                    ->addLayout(__('label.point'), 'text' , [
                                        Text::make(__('label.point'), 'point')->sortable(),
                                    ])->button(__('label.add_point'))
                            ])->button(__('label.add_subtitle')),
                    ])->button(__('label.add_section'))->canSee(function ($request) {
                        return Auth::user()->role == 'super_admin';
                    }),
                File::make(__('label.file_report'), 'file')->disk('public')->hideFromIndex()->rules('required','mimes:pdf'),

            ];
        } catch (\Exception $e) {
        }
    }

    public static function label()
    {
        return __('label.symbol_reports');
    }

    public static function singularLabel()
    {
        return __('label.symbol_report');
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
        return [];
    }
}
