<?php

namespace App\Nova;

use Benjacho\BelongsToManyField\BelongsToManyField;
use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Whitecube\NovaFlexibleContent\Flexible;

class DomainReport extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\DomainReport::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'domain_name';

    public static $trafficCop = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'domain_name', 'domain_description'
    ];

    public static function group(): string
    {
        return 'الاختبارات';
    }

    public static function label(): string
    {
        return __('label.domain_reports');
    }

    public static function singularLabel(): string
    {
        return __('label.domain_report');
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     * @throws \Exception
     */
    public function fields(Request $request)
    {
        return [
            ID::make(__('ID'), 'id')->sortable(),
            Text::make(__('label.domains'), 'domain_name')->sortable()->canSee(function ($request) {
                return Auth::user()->role == 'super_admin';
            }),
            BelongsToManyField::make(__('label.domains'), 'domains', Domain::class)->canSee(function ($request) {
                return Auth::user()->role == 'super_admin';
            })->sortable(),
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
        return [];
    }
}
