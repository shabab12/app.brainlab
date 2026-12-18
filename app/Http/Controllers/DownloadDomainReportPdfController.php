<?php

namespace App\Http\Controllers;

use App\Models\DomainReport;
use App\Models\SymbolReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadDomainReportPdfController extends Controller
{
    public function __invoke(int $reportId): StreamedResponse|RedirectResponse
    {
        $report = DomainReport::where('id' , $reportId)->first();

        if ($report->file) {
            return Storage::download($report->file);
        }
        return redirect()->back();
    }
}
