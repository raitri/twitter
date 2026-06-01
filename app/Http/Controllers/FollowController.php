<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function toggle(User $user)
    {
        $me = Auth::user();

        if ($me->id === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        if ($me->isFollowing($user)) {
            $me->followings()->detach($user->id);
        } else {
            $me->followings()->attach($user->id);
        }

        return back();
    }
}