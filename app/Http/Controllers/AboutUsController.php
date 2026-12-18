<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Whitecube\NovaPage\Pages\Template;


class AboutUsController extends Controller
{
    public function index(Template $template): Response
    {
        $test = $template->getRaw();
        return Inertia::render("AboutUs", [
            'templates' => $test,
        ]);
    }
}
