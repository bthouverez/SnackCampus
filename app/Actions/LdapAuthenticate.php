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
            // TODO change 'email' for 'username' or 'login'
            ->where('samaccountname', '=', $request->email)
            ->first();
        if ($connection->auth()->attempt($user['distinguishedname'][0], $request->password)) {
            // Successfully authenticated user.
            dd("ok");
            return $next($request);
        } else {
            // Username or password is incorrect.
            dd("nok");
            return redirect('/login')->withErrors('User not found in Ldap Active Directory');
        }
    }
}
