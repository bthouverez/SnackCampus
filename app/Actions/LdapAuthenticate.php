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

        if ($connection->auth()->attempt($user['distinguishedname'][0], $request->password)) {
            // Successfully authenticated user.
            // TODO
            // dd($user['distinguishedname'][0], $user['objectguid'][0], $user['samaccountname'][0], $user['displayname'][0]);

            $dn = $user['distinguishedname'][0];
            $request->clear_dn = $dn;
            return $next($request);
        } else {
            // Username or password is incorrect.
            return redirect('/login')->withErrors('User not found in Ldap Active Directory');
        }
    }
}
