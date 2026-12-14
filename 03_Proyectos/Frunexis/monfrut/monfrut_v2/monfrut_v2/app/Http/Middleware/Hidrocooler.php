<?php

namespace App\Http\Middleware;

use Closure;

class Hidrocooler
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        if(auth()->user()->rol == 'Hidrocooler' || auth()->user()->rol == 'Administracion'){
            return redirect('v2/Hidrocooler/Index');
        }

        return $next($request);

    }
}
