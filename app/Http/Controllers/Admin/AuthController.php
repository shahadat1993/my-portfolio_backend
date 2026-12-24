<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->is_admin) return redirect()->route('admin.dashboard');
        return view('admin.auth.login');
    }

    public function login(Request $r)
{
    $cred = $r->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = \App\Models\User::where('email', $cred['email'])->first();

    if ($user && (bool) $user->is_admin && \Illuminate\Support\Facades\Hash::check($cred['password'], $user->password)) {
        \Illuminate\Support\Facades\Auth::login($user, $r->boolean('remember'));
        $r->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    return back()->withErrors([
        'email' => 'These credentials do not match an admin account.',
    ])->onlyInput('email');
}

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
