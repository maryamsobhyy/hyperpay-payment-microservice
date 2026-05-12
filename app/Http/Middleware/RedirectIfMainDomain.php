<?php

namespace App\Http\Middleware;

use Closure;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;

class RedirectIfMainDomain
{
    public function handle($request, Closure $next)
    {
        $host = request()->getHost();
        $previousHostname = session('session_url');
        if ($previousHostname && $previousHostname !== $host) {
            // Log the user out
            \Auth::logout();

            // You may also want to perform additional actions, such as redirecting the user to the login page
            return redirect()->back();

        } else {
            session()->put('session_url', $host);
            return $next($request);

        }
    }
}
