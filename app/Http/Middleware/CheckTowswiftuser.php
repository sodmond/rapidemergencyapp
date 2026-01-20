<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTowswiftuser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array(auth('web')->user()->user_role_id, [1,2])) {
            return back()->withErrors(['err_msg' => 'You do not have the privilege to proceed.']);
        }
        return $next($request);
    }
}
