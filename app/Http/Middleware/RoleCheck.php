<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        $rolesToFilter = explode(':', $role);
        
        if(Auth::check() && in_array(Auth::user()->role, $rolesToFilter)) {
            return $next($request);
        }
        return redirect('/');
    }
}
