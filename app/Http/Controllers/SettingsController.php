<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function account()
    {
        return view('settings.account', ['user' => Auth::user()]);
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Account info updated.');
    }

    public function password()
    {
        return view('settings.password');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', function ($attr, $value, $fail) use ($user) {
                if (! Hash::check($value, $user->password)) {
                    $fail('The current password is incorrect.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function privacy()
    {
        return view('settings.privacy', ['user' => Auth::user()]);
    }

    public function updatePrivacy(Request $request)
    {
        $user = Auth::user();

        $user->update([
            'private_account'     => $request->boolean('private_account'),
            'email_notifications' => $request->boolean('email_notifications'),
        ]);

        return back()->with('success', 'Privacy settings saved.');
    }

    public function deactivate()
    {
        return view('settings.deactivate', ['user' => Auth::user()]);
    }

    public function destroyAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => ['required', function ($attr, $value, $fail) use ($user) {
                if (! Hash::check($value, $user->password)) {
                    $fail('Password is incorrect.');
                }
            }],
        ]);

        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Your account has been deactivated.');
    }
}