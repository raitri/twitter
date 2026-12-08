<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Tweet $tweet)
    {
        abort_unless($tweet->isVisibleTo(Auth::user()), 404);
        $validated = $request->validate([
            'body' => 'required|string|max:280',
        ]);

        Comment::create([
            'user_id'  => Auth::id(),
            'tweet_id' => $tweet->id,
            'body'     => $validated['body'],
        ]);

        return back()->with('success', 'Reply posted!');
    }

    public function destroy(Comment $comment)
    {
        abort_if($comment->user_id !== Auth::id(), 403);
        $comment->delete();
        return back()->with('success', 'Reply deleted.');
    }
}