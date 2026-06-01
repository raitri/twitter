<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(string $username)
    {
        $user           = User::where('username', $username)->firstOrFail();
        $tweets         = $user->tweets()
                               ->with(['user', 'likes', 'retweets', 'comments'])
                               ->latest()
                               ->paginate(20);
        $followersCount = $user->followers()->count();
        $followingCount = $user->followings()->count();
        $tweetCount     = $user->tweets()->count();

        return view('profile.show', compact('user', 'tweets', 'followersCount', 'followingCount', 'tweetCount'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'bio'      => 'nullable|string|max:160',
            'location' => 'nullable|string|max:100',
            'website'  => 'nullable|url|max:255',
            'avatar'   => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()
            ->route('profile.show', $user->username)
            ->with('success', 'Profile updated!');
    }
}