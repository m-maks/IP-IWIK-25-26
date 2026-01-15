<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user(); // web guard (sesja)

        if (! $user || (int) $user->role !== 3) {
            // jeśli nie admin, to na stronę logowania admina
            return redirect()->route('admin.login.form');
        }

        return $next($request);
    }
}
