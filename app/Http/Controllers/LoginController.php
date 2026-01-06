<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Display the HTML form
    public function showForm()
    {
        return view('login');
    }

    // Process the login
    public function login(Request $request)
    {
        // 1. Validate the input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt to login (Checks password automatically)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        // 3. If login fails, go back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}