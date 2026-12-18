<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Whitecube\NovaPage\Pages\Manager;
use Whitecube\NovaPage\Pages\Template;

class PublicDashboardController extends Controller
{
    public function index(Template $template , Manager $page): Response
    {
        $test = $template->getRaw();

        return Inertia::render("PublicDashboard", [
            'templates' => $test,
            'page' => $page,
        ]);
    }
}
