<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        $user = Auth::user();
        $existing = $user->likes()->where('tweet_id', $tweet->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $user->likes()->create(['tweet_id' => $tweet->id]);
        }

        return back();
    }
}