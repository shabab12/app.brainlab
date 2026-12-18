<?php

namespace App\Nova\Filters;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Laravel\Nova\Filters\Filter;

class QuizFilter extends Filter
{
    /**
     * The filter's component.
     *
     * @var string
     */
    public $component = 'select-filter';

    public function name()
    {
        return 'المقاييس';
    }

    public function apply(Request $request, $query, $value)
    {
        return $query->whereHas('quiz' ,function ($query) use($value) {
            $query->where('id' , $value);
        });
    }

    /**
     * Get the filter's available options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function options(Request $request)
    {
        $quizzes = Quiz::all();
        return $quizzes->pluck('id' , 'name')->all();
    }
}
