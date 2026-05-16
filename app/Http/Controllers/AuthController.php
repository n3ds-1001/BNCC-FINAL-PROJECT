<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name'     => ['required', 'string', 'min:3', 'max:40'],
            'email'         => ['required', 'string', 'email', 'unique:users', 'regex:/^[\w\.\-]+@gmail\.com$/'],
            'password'      => ['required', 'string', 'min:6', 'max:12', 'confirmed'],
            'mobile_number' => ['required', 'string', 'regex:/^08/'],
        ], [
            'email.regex'         => 'Email must be a @gmail.com address.',
            'mobile_number.regex' => 'Mobile number must start with 08.',
        ]);

        User::create([
            'full_name'     => $request->full_name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'mobile_number' => $request->mobile_number,
            'role'          => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Account created! Please log in.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
            if (Auth::user()->isAdmin()) {
                return redirect()->route('items.index'); // admin CRUD page
            }

            return redirect()->route('items.catalog'); // regular user page
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}