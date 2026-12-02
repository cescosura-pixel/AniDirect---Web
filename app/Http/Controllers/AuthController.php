<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        // Only non-privileged roles are offered publicly.
        return view('auth.register', ['roles' => User::PUBLIC_ROLES]);
    }

    public function login(Request $r)
    {
        $credentials = $r->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        // The role is NOT taken from the form; it comes from the users table.
        if (! $this->authService->attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $r->session()->regenerate();

        return redirect()->route($r->user()->dashboardRoute());
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name'         => 'required|string|max:80',
            'organization' => 'required|string|max:120',
            'email'        => 'required|email|max:255|unique:users,email',
            'password'     => 'required|min:8|confirmed',
            // Whitelist: 'admin' is rejected here, always.
            'role'         => ['required', Rule::in(array_keys(User::PUBLIC_ROLES))],
        ]);

        $this->authService->register($d);

        return redirect()->route('login')->with('success', 'Account created. You can sign in now.');
    }

    public function logout(Request $r)
    {
        $this->authService->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been successfully logged out.');
    }
}
