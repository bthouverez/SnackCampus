<?php

namespace App\Actions;
use Closure;
use Illuminate\Http\Request;
use LdapRecord\Container;


class LdapAuthenticate {

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        $connection = Container::getConnection('default');
        $user =  $connection->query()
            ->where('samaccountname', '=', $request->name)
            ->first();
        if($user == null) return redirect('/login')->withErrors('User not found');

        if ($connection->auth()->attempt($user['distinguishedname'][0], $request->password)) {
            // Successfully authenticated user.
            //dd($user);
            $request->objectguid = $user['objectguid'][0];
            $request->displayname = $user['displayname'][0];
            return $next($request);
        } else {
            // Username or password is incorrect.
            return redirect('/login')->withErrors('Bad password');
        }
    }
}
