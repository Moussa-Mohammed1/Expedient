<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class CoachMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! Gate::forUser($request->user())->any(['coach-access', 'admin-access'])) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Coach access required.',
                ], 403);
            }

            return redirect('/home');
        }

        return $next($request);
    }
}