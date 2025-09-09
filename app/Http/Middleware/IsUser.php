<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsUser
{
public function handle(Request $request, Closure $next): Response
{
    if (Auth::check() && in_array(strtolower(Auth::user()->getRoleNames()->first()), ['user', 'users'])) {
        return $next($request);
    }

    abort(403, 'Unauthorized');
}

}

