<?php

namespace App\Http\Middleware;

use Closure;

class Asesor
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
        if(auth()->user()->rol == 'Asesor'){
            return redirect('Asesor/Home');
        }

        return $next($request);

    }


}
