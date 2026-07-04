<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureIsExpert
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'expert') {
            abort(403);
        }

        $expert = auth()->user()->expert;
        if (!$expert) {
            abort(403);
        }

        view()->share('currentExpert', $expert);

        return $next($request);
    }
}
