<?php

namespace App\Nova\Filters;

use Illuminate\Http\Request;
use Laravel\Nova\Filters\Filter;

class DeletedUsersFilter extends Filter
{
    public $component = 'boolean-filter';

    public function name(): string
    {
        return __("label.deleted_users");
    }

    public function apply(Request $request, $query, $value)
    {
        return $query->where('deleted_at' , '!=' , null);
    }

    /**
     * Get the filter's available options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function options(Request $request)
    {
        return [];
    }
}
