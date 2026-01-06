<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Show the HTML form
    public function showForm()
    {
        return view('register');
    }

    // Save the user
    public function register(Request $request)
    {
        // 1. Validate the inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users', // Check if email already exists
            'password' => 'required|min:6|confirmed', // "confirmed" checks if password matches password_confirmation
        ]);

        // 2. Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Always encrypt passwords
        ]);

        // 3. Log them in automatically (Optional)
        Auth::login($user);

        // 4. Redirect to home
        return redirect('/');
    }
}