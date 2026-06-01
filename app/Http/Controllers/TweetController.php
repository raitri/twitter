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

        $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments'])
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

    /** Single tweet with all its replies */
    public function show(Tweet $tweet)
    {
        $tweet->load(['user', 'likes', 'retweets', 'comments.user']);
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
        $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments'])
            ->latest()
            ->paginate(20);

        return view('tweets.explore', compact('tweets'));
    }
}