<?php

namespace App\Nova;

use Ebess\AdvancedNovaMediaLibrary\Fields\Images;
use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;

class Quiz extends Resource
{
    public static $group = 'الاختبارات';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Quiz::class;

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
        'id', 'name'
    ];

    public static function label(): string
    {
        return __('label.available_quizzes');
    }

    public static function singularLabel(): string
    {
        return __('label.available_quiz');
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
            Text::make(__('label.name'), 'name')->rules('required')->sortable(),
            Image::make(__('label.image'), 'image'),
            Image::make(__('label.show_result_icon'), 'show_result_icon'),
            Image::make(__('label.take_test_icon'), 'take_test_icon'),
            Image::make(__('label.report_icon'), 'report_icon'),
            Trix::make(__('label.description'), 'description')->withFiles('public')->rules('required'),
            HasMany::make(__('label.questions'), 'questions', Question::class)->onlyOnDetail(),
            NovaTinyMCE::make(__('label.after_quiz_message'), 'after_quiz_message')->rules('required'),
            NovaTinyMCE::make(__('label.threshold_message'), 'not_enough_threshold')->nullable(),
            NovaTinyMCE::make(__('label.report_text'), 'report_text')->nullable(),
            Number::make(__('label.threshold'), 'threshold')->nullable(),
            BelongsTo::make(__('label.type'), 'type', Type::class),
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
