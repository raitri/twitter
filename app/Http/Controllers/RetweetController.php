<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Support\Facades\Auth;

class RetweetController extends Controller
{
    public function toggle(Tweet $tweet)
    {
        $user = Auth::user();
        $existing = $user->retweets()->where('tweet_id', $tweet->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            $user->retweets()->create(['tweet_id' => $tweet->id]);
        }

        return back();
    }
}