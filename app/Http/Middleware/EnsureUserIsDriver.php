<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsDriver
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || $user->user_type !== 'driver') {
            
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
            flash(translate('You must be a driver to access that page.'))->error();
            return redirect('/');
        }

        return $next($request);
    }
}
