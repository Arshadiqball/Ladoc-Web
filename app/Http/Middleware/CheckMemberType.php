<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMemberType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$types): Response
    {
         if (!auth()->check()) {
            return redirect()->route('member.login')
                ->with('error', 'Please log in to access this page.');
        }

        if (!in_array(auth()->user()->member_type, $types)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
