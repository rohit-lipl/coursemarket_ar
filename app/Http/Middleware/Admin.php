<?php 

namespace App\Http\Middleware;
use Closure;
use Auth;

class Admin {

    public function handle($request, Closure $next)
    {

        if(Auth::check() && auth()->user()->hasRole(config('constants.ROLE_TYPE_SUPERADMIN_ID')))
        {
            return $next($request);
        }

        return redirect('/');

    }

}