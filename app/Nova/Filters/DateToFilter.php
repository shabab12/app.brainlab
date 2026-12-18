<?php

namespace App\Nova\Filters;

use DigitalCreative\RangeInputFilter\RangeDateFilter;
use DigitalCreative\RangeInputFilter\RangeInputFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DateToFilter extends RangeDateFilter
{
    public function name(): string
    {
        return 'التاريخ من و إالى';
    }

    public function apply(Request $request, $query, $value)
    {
        if ((isset($value['from']) && isset($value['to'])) && (!empty($value['from']) && !empty($value['to']))) {
            return $query->whereBetween('created_at' , [$value['from'] , $value['to']]);
        } elseif ((isset($value['from']) && !isset($value['to']))) {
            return $query->where('created_at' , '>=' , $value['from']);
        } elseif ((isset($value['to']) && !isset($value['from']))) {
            if (empty($value['to'])) {
                $value['to'] = now();
            }
            return $query->where('created_at' , '<' , $value['to']);
        }
        return $query;
    }

    public function options(Request $request): array
    {
        return [
            'fromPlaceholder' => 'من',
            'toPlaceholder' => 'إلى',
            'dividerLabel' => 'إلى'
        ];
    }
}
