<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // ----- SHOW LOGIN -----
    public function showLogin()
    {
        return view("auth.login");
    }

    // ----- SHOW REGISTER -----
    public function showRegister()
    {
        return view("auth.register");
    }

    // ----- LOGIN -----
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'status' => 'active',
        ])) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'customer') {
                return redirect()->intended('/customer/dashboard');
            }

            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->role === 'super_admin') {
                return redirect()->intended('/super-admin/dashboard');
            }

            Auth::logout();

            return redirect('/login')->withErrors([
                'email' => 'Your account has an invalid role.',
            ]);
        }

        return back()->withErrors([
            'email' => 'The email or password you entered is incorrect.',
        ])->onlyInput('email');
    }

    // ----- LOGOUT -----
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/");
    }
    // ----- REGISTER -----
    public function register(Request $request)
    {
        // Validate registration data
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create customer account
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Automatically log in the new customer
        Auth::login($user);

        // Regenerate session for security
        $request->session()->regenerate();

        return redirect('/');
    }
}
