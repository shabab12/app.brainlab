<?php

namespace Laravel\Nova\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Nova\Nova;

class Authorize
{
    /**
     * Handle the incoming request.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @return RedirectResponse|Response
     */
    public function handle($request, $next)
    {
        return Nova::check($request) ? $next($request) : redirect()->route('dashboard');
    }
}
