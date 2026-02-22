<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleCheck
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') { // ← ROLE CHECK (DEMO POINT 5)
            abort(403, 'Access denied. Admin only.');
        }
        
        return $next($request);
    }
}
