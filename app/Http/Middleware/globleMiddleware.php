<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;     

class globleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            $countries = ['india','canada','france'];
            if($request->has('country') && !in_array($request->country, $countries)){
                return redirect('invalid');
            }
            // return '$countries';
            return $next($request);   //aagale nu midalewer call thay.

        // Log::info('School Request: '.$request->method() . ' ' .$request->path() );
        // return $next($request);
    }


}

