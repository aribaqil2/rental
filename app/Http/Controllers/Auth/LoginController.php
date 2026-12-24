<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // Batasi percobaan login untuk menahan brute force.
        $this->middleware('throttle:10,1')->only('login');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Admin masuk ke dashboard, user biasa kembali ke katalog rental.
     */
    protected function authenticated(Request $request, $user): RedirectResponse
    {
        return redirect()->intended($user->is_admin
            ? route('admin.dashboard.index')
            : route('homepage'));
    }
}
