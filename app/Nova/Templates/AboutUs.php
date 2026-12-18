<?php

namespace App\Nova\Templates;

use Emilianotisato\NovaTinyMCE\NovaTinyMCE;
use Illuminate\Http\Request;
use Whitecube\NovaPage\Pages\Template;

class AboutUs extends Template
{

    public function fields(Request $request): array
    {
        return [
            NovaTinyMCE::make(__('label.title'), 'title'),
            NovaTinyMCE::make(__('label.description'), 'description'),
        ];
    }

    public function cards(Request $request): array
    {
        return [];
    }
}
