<?php

namespace App\Nova;

use Epartment\NovaDependencyContainer\HasDependencies;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Whitecube\NovaFlexibleContent\Flexible;
use Zareismail\NovaWizard\Contracts\Wizard;
use Zareismail\NovaWizard\Step;

class
Question extends Resource implements Wizard
{
    use HasDependencies;

    public static $group = 'الاختبارات';

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Question::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'question';

    public static $trafficCop = false;

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'question'
    ];

    public static $displayInNavigation = false;

    /**
     * @return array|Application|Translator|string|null
     */
    public static function label()
    {
        return __('label.questions');
    }

    public static function singularLabel()
    {
        return __('label.question');
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @param Request $request
     * @return array
     */
    public function fields(Request $request)
    {

        try {
            return [
                (new Step(__('label.question'), [
                    ID::make(__('ID'), 'id')->sortable(),
                    BelongsTo::make(__('label.quiz'), 'quiz', Quiz::class)->sortable(),
                    BelongsTo::make(__('label.skill'), 'skill', Skill::class)
                        ->sortable()
                        ->nullable()
                        ->help('أختار إذا كان المقياس من نوع ماهر'),
                    Text::make(__('label.most_phrase'), 'most_phrase')
                        ->nullable()
                        ->help('إملئ إذا كات نوع المقياس DiCA'),
                    Text::make(__('label.least_phrase'), 'least_phrase')
                        ->nullable()
                        ->help('إملئ إذا كات نوع المقياس DiCA'),
                    BelongsTo::make(__('label.domains'), 'domain', Domain::class)->nullable()->hideFromIndex(),
                    Trix::make(__('label.question'), 'question')->rules('required')->hideFromIndex()->nullable(),
                    Text::make(__('label.question'), 'question')->onlyOnIndex()->asHtml(),
                    Number::make(__('label.order'), 'order')->rules('required')->sortable(),
                ]))->withToolbar(),
                (new Step(__('label.answers'), [
                    Flexible::make(__('label.answers'), 'answers')
                        ->addLayout(__('label.answer'), 'wysiwyg', [
                            Trix::make(__('label.answer'), 'answer'),
                            Number::make(__('label.weight'), 'weight')->withMeta(['value' => '0']),
                            Select::make(__('label.symbol'), 'symbol')->options(
                                \App\Models\Symbol::all()->pluck('symbol', 'id')
                            )->displayUsingLabels()->nullable(),
                            Select::make(__('label.emoji'), 'emoji')->options([
                                '😍' => '😍',
                                '🙂' => '🙂',
                                '😐' => '😐',
                                '🙁' => '🙁',
                                '😡' => '😡',
                                '👍' => '👍',
                                '👎' => '👎',
                                '🤔' => '🤔'
                            ]),
                        ])->button(__('label.add_answer'))
                ]))->withToolbar(),
                HasMany::make(__('label.answers'), 'answers', Answer::class)
            ];
        } catch (Exception $e) {
        }
    }

    /**
     * Get the cards available for the request.
     *
     * @param Request $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param Request $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param Request $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param Request $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}
