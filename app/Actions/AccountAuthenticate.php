<?php

namespace App\Actions;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use LdapRecord\Container;


class AccountAuthenticate {

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        $user = $users = null;
        $hash = crypt($request->objectguid, '$6$');
        $user = User::where('hash_objectguid', $hash)->first();

        if($user == null) {
            $user = new User();
            $user->hash_objectguid = $hash;
            $user->save();
        }
        Auth::login($user);
        session(['displayname' => $request->displayname]);
        return $next($request);
    }
}
