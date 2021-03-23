<?php

namespace App\Actions;
use Closure;
use Illuminate\Http\Request;
use LdapRecord\Container;


class RegisterAccount {

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        //dd($request);
        // Find user
            // create account if false
        // next
        return $next($request);
    }
}
