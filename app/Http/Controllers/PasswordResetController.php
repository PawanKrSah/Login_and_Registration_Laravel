<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class PasswordResetController extends Controller
{
    // 1. Show the form to request a password reset link
    public function showLinkRequestForm()
    {
        return view('forgot-password');
    }

    // 2. Send the reset link (This writes to the log file locally)
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(['status' => __($status)]);
        }

        return back()->withErrors(['email' => __($status)]);
    }

    // 3. Show the form to create a new password (clicked from the email)
    public function showResetForm(Request $request, $token = null)
    {
        return view('reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    // 4. Actually reset the password
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill([
                'password' => bcrypt($password) // Hash the new password
            ])->save();

            $user->setRememberToken(Str::random(60));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/login')->with('status', 'Password has been reset!');
        }

        return back()->withErrors(['email' => __($status)]);
    }
}