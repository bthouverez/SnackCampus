<?php

namespace App\Actions;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AccountAuthenticate {

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        $users = null;
        if($request->objectguid == null) return redirect('/login')->withErrors('Incorrect user from LDAP, contact administrator');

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
