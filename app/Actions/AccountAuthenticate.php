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
        $requestFromStudent = substr($request->name, 0, 4) == "csnd";

        // Request from a student
        if($requestFromStudent) {
            $user = User::where('name', $request->name)->first();

        // Request from other personnal
        } else {
            // Kinda dirty
            $users = User::where('name', 'LIKE', 'ctnd%')->get();
            foreach ($users as $u)
                if(Hash::check($request->clear_dn, $u->distinguished_name)) {
                    $user = $u;
                    break;
                }
        }

        if($user == null) {
            $user = new User();
            if($requestFromStudent)
                $user->name = $request->name;
            else {
                // TODO
                $user->name = 'ctnd';
            }
            $user->distinguished_name = Hash::make($request->clear_dn);
            $user->save();
        }
        Auth::login($user);
        return $next($request);
    }
}
