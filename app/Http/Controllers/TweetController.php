<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    /** Home feed */
    public function index()
    {
        $user = Auth::user();

        $followingIds = $user->followings()->pluck('users.id');
        $followingIds->push($user->id);

        $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments', 'quotedTweet.user'])
            ->visibleTo($user)
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->paginate(20);

        $suggestedUsers = User::whereNotIn('id', $followingIds)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('tweets.index', compact('tweets', 'suggestedUsers'));
    }

    /** Post a new tweet */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body'  => 'required|string|max:280',
            'image' => 'nullable|image|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tweet-images', 'public');
        }

        Auth::user()->tweets()->create([
            'body'  => $validated['body'],
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Your tweet was posted!');
    }

    /** Show the quote tweet composer */
    public function quote(Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        abort_if($tweet->user->private_account, 403);
        $tweet->load('user');

        return view('tweets.quote', compact('tweet'));
    }

    /** Post a quote tweet */
    public function storeQuote(Request $request, Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        abort_if($tweet->user->private_account, 403);
        $validated = $request->validate([
            'body'  => 'required|string|max:280',
            'image' => 'nullable|image|max:4096',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tweet-images', 'public');
        }

        Auth::user()->tweets()->create([
            'body'            => $validated['body'],
            'image'           => $imagePath,
            'quoted_tweet_id' => $tweet->id,
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Your quote tweet was posted!');
    }

    /** Pin or unpin a tweet */
    public function togglePin(Tweet $tweet)
    {
        abort_if($tweet->user_id !== Auth::id(), 403);

        $user = Auth::user();

        if ($user->pinned_tweet_id == $tweet->id) {
            $user->pinned_tweet_id = null;
            $user->save();

            return back()->with(
                'success',
                'Tweet unpinned from your profile.'
            );
        }

        $user->pinned_tweet_id = $tweet->id;
        $user->save();

        return back()->with(
            'success',
            'Tweet pinned to your profile.'
        );
    }

    /** Single tweet with all its replies */
    public function show(Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        $tweet->load(['user', 'likes', 'retweets', 'comments.user', 'quotedTweet.user']);
        $tweet->setRelation('comments', $tweet->comments->filter(function ($comment) {
            return $comment->user->canViewTweets(Auth::user());
        }));
        return view('tweets.show', compact('tweet'));
    }

    /** Delete a tweet */
    public function destroy(Tweet $tweet)
    {
        abort_if($tweet->user_id !== Auth::id(), 403);
        $tweet->delete();
        return back()->with('success', 'Tweet deleted.');
    }

    /** Explore */
    public function explore()
    {
        $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments', 'quotedTweet.user'])
            ->visibleTo(Auth::user())
            ->latest()
            ->paginate(20);

        return view('tweets.explore', compact('tweets'));
    }
}