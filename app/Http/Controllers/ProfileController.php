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
        $user = User::where('username', $username)->firstOrFail();
        $canViewTweets = $user->canViewTweets(Auth::user());

        // Pinned tweet
        $pinnedTweet = $user->tweets()
            ->visibleTo(Auth::user())
            ->with(['user','likes','retweets','comments','quotedTweet.user'])
            ->whereKey($user->pinned_tweet_id)
            ->first();

        // Own tweets
        $ownTweets = $user->tweets()
            ->visibleTo(Auth::user())
            ->when($pinnedTweet, function ($query) use ($pinnedTweet) {
                $query->where('id', '!=', $pinnedTweet->id);
            })
            ->with(['user', 'likes', 'retweets', 'comments', 'quotedTweet.user'])
            ->get()
            ->map(fn($t) => ['tweet' => $t, 'is_retweet' => false, 'sort_time' => $t->created_at]);

        // Retweeted tweets
        $retweetedTweets = $user->retweets()
            ->with(['tweet.user', 'tweet.likes', 'tweet.retweets', 'tweet.comments', 'tweet.quotedTweet.user'])
            ->whereHas('tweet', function ($query) {
                $query->visibleTo(Auth::user());
            })
            ->get()
            ->filter(fn($r) =>
                $r->tweet &&
                (!$pinnedTweet || $r->tweet->id !== $pinnedTweet->id)
            )
            ->map(fn($r) => ['tweet' => $r->tweet, 'is_retweet' => true, 'sort_time' => $r->created_at]);

        // Merge and sort newest first, then paginate manually
        $allTweets = $ownTweets->concat($retweetedTweets)
            ->filter(fn($item) => $canViewTweets && $item['tweet'] && $item['tweet']->isVisibleTo(Auth::user()))
            ->sortByDesc('sort_time')
            ->values();

        // Simple manual pagination
        $page        = request()->get('page', 1);
        $perPage     = 20;
        $tweets      = new \Illuminate\Pagination\LengthAwarePaginator(
            $allTweets->forPage($page, $perPage),
            $allTweets->count(),
            $perPage,
            $page,
            ['path' => request()->url()]
        );

        $followersCount = $user->followers()->count();
        $followingCount = $user->followings()->count();
        $tweetCount     = $user->tweets()->count();

        return view('profile.show', compact('user', 'tweets', 'pinnedTweet', 'followersCount', 'followingCount', 'tweetCount', 'canViewTweets'));
    }

    public function followers(string $username)
    {
        $user      = User::where('username', $username)->firstOrFail();
        abort_unless($user->canViewTweets(Auth::user()), 403);
        $users     = $user->followers()->paginate(20);
        $listTitle = 'Followers';
        return view('profile.user-list', compact('user', 'users', 'listTitle'));
    }

    public function following(string $username)
    {
        $user      = User::where('username', $username)->firstOrFail();
        abort_unless($user->canViewTweets(Auth::user()), 403);
        $users     = $user->followings()->paginate(20);
        $listTitle = 'Following';
        return view('profile.user-list', compact('user', 'users', 'listTitle'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'username'     => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'bio'          => 'nullable|string|max:160',
            'location'     => 'nullable|string|max:100',
            'website'      => 'nullable|url|max:255',
            'avatar'       => 'nullable|image|max:4096',
            'header_image' => 'nullable|image|max:8192',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($validated['avatar']);
        }

        if ($request->hasFile('header_image')) {
            if ($user->header_image) {
                Storage::disk('public')->delete($user->header_image);
            }
            $validated['header_image'] = $request->file('header_image')->store('headers', 'public');
        } else {
            unset($validated['header_image']);
        }

        $user->update($validated);

        return redirect()
            ->route('profile.show', $user->username)
            ->with('success', 'Profile updated!');
    }
}
