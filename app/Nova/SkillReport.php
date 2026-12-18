<?php

namespace App\Nova;

use Benjacho\BelongsToManyField\BelongsToManyField;
use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Whitecube\NovaFlexibleContent\Flexible;

class SkillReport extends Resource
{
    public static $group = 'الاختبارات';
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\SkillReport::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'skill_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
    ];

    public static function availableForNavigation(Request $request): bool
    {
        return false;
    }

    public static function label(): string
    {
        return __('label.skill_reports');
    }

    public static function singularLabel(): string
    {
        return __('label.skill_report');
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
            Text::make(__('label.skills'), 'skill_name')->sortable(),
            BelongsToManyField::make(__('label.skills'), 'skills', Skill::class),
            Flexible::make(__('label.description'), 'report_json')
                ->addLayout(__('label.section'), 'wysiwyg', [
                    NovaTinyMCE::make(__('label.description') , 'title'),
                    NovaTinyMCE::make(__('label.description'), 'report'),
                ])->button(__('label.add_section')),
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
