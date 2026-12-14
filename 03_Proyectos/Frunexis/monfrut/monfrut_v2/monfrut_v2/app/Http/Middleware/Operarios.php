<?php

namespace App\Http\Middleware;

use Closure;

class Operarios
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

        if(auth()->user()->rol == 'Operarios'){
            return redirect('Operarios/Home');
        }

        return $next($request);

    }
}
