<?php

namespace App\Actions;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LdapRecord\Container;


class AccountAuthenticate {

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        $user = User::where('name', $request->name)->first();
        if($user == null) {
            $user = new User();
            $user->name = $request->name;
            $user->save();
        }
        Auth::login($user);
        return $next($request);
    }
}
