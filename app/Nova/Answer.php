<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Titasgailius\SearchRelations\SearchesRelations;
use Laravel\Nova\Http\Requests\NovaRequest;

class Answer extends Resource
{
    public static $group = 'الاختبارات';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Answer::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'answer';

    public static $trafficCop = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'answer'
    ];

    public static function searchableRelations(): array
    {
        return [
            'symbols' => ['symbol']
        ];
    }

    public static $displayInNavigation = false;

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
            BelongsTo::make(__('label.question'), 'question', Question::class)->sortable(),
            Trix::make(__('label.answer'), 'answer')->hideFromIndex()->rules('required')->sortable(),
            Text::make(__('label.answer'), 'answer')->asHtml()->onlyOnIndex()->sortable(),
            Select::make(__('label.emoji'), 'emoji')->options([
                '😍' => '😍',
                '🙂' => '🙂',
                '😐' => '😐',
                '🙁' => '🙁',
                '😡' => '😡',
                '👍' => '👍',
                '👎' => '👎',
                '🤔' => '🤔'
            ])->sortable(),
            Number::make(__('label.weight'), 'weight')->sortable(),
            BelongsTo::make(__('label.symbol'), 'symbol', Symbol::class)->nullable()->sortable()
        ];
    }

    public static function label()
    {
        return __('label.answers');
    }

    public static function singularLabel(): string
    {
        return __('label.answer');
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
