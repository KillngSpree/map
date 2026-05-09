<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureIsDriver
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isDriver()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Driver access required.'], 403);
            }
            return redirect()->route('login')->with('error', 'Driver access required.');
        }
        return $next($request);
    }
}
