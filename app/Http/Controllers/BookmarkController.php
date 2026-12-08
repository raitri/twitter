<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $tweets = Auth::user()->bookmarkedTweets()
            ->visibleTo(Auth::user())
            ->with([
                'user',
                'likes',
                'retweets',
                'comments',
                'quotedTweet.user',
            ])
            ->orderByPivot('created_at', 'desc')
            ->paginate(20);

        return view('bookmarks.index', compact('tweets'));
    }

    public function toggle(Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        $user = Auth::user();

        $existing = $user->bookmarks()
            ->where('tweet_id', $tweet->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with(
                'success',
                'Tweet removed from your Bookmarks.'
            );
        }

        $user->bookmarks()->firstOrCreate([
            'tweet_id' => $tweet->id,
        ]);

        return back()->with(
            'success',
            'Tweet added to your Bookmarks.'
        );
    }
}
