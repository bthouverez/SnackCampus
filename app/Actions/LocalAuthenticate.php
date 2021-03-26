<?php


namespace App\Actions;


use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocalAuthenticate
{

    /**
     * @param $request Illuminate\Http\Request
     * @param $next Closure
     */
    public function handle(Request $request, Closure $next) {
        $user = User::find($request->name);
        if($user == null) return redirect('/login')->withErrors('User not found');
        else {
            Auth::login($user);
            session(['displayname' => $user->is_admin ? 'admin' : 'user']);
            return $next($request);
        }
    }
}
