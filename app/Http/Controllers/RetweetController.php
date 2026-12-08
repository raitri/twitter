<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Support\Facades\Auth;

class RetweetController extends Controller
{
    public function toggle(Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        $user = Auth::user();
        $existing = $user->retweets()->where('tweet_id', $tweet->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            abort_if($tweet->user->private_account, 403);
            $user->retweets()->create(['tweet_id' => $tweet->id]);
        }

        return back();
    }
}