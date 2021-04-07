<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the orders panel.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function orders()
    {
        return view('admin.orders');
    }

    /**
     * Show the stock panel.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function stock()
    {
        return view('admin.stock');
    }

    /**
     * Redirect users/admins after login on their dashboard
     *
     * @return \Illuminate\Routing\Redirector
     */
    public function redirectTo() {
        if(auth()->user()->is_admin)
            return redirect('/admin/orders');
        return redirect('/dashboard');
    }
}
