<?php

namespace App\Http\Middleware;

use Closure;
use Session;
use Auth;

class User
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
		if(Auth::user()){
			Session::put('user',Auth::user()->email);
		}
		// dd(session('user'));
		
		/* if($request->user()->role !='admin'){
            return $next($request);
        } */
        if(empty(session('user')) || $request->user()==NULL  ){
			 
            return redirect()->route('login.form');
        }
        else{
            return $next($request);
        }
    }
}
