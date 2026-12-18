<?php

namespace App\Nova\Filters;

use App\Models\DomainReport;
use App\Models\Quiz;
use App\Models\SymbolReport;
use Illuminate\Http\Request;
use Laravel\Nova\Filters\Filter;

class ReportFilter extends Filter
{
    /**
     * The filter's component.
     *
     * @var string
     */
    public $component = 'select-filter';

    public function apply(Request $request, $query, $value)
    {
        return $query->whereHas('quizReport' , function ($query) use ($value) {
            return $query->where('symbol_report_id' , $value)->orWhere('domain_report_id' , $value);
        });
    }

    public function name(): string
    {
        return __('label.reports');
    }

    public function options(Request $request)
    {
        $symbolReports = SymbolReport::all();
        $symbolReports = $symbolReports->pluck('id' , 'symbol_name')->all();
        $domainReports = DomainReport::all();
        $domainReports = $domainReports->pluck('id' , 'domain_name')->all();

        return array_merge($symbolReports , $domainReports);
    }
}
