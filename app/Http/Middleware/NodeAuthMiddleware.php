<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NodeAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('node_token')) {
            return redirect()->route('member.login')->withErrors('Please log in to continue.');
        }

        return $next($request);
    }
}
