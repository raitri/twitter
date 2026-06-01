<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Retweet;
use App\Models\Tweet;
use App\Models\User;
use Illuminate\Database\Seeder;

class TweetSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        // ─── Tweets ───────────────────────────────────────────────
        $tweetTexts = [
            [0, 'Just shipped a new feature! That feeling when all tests go green 🟢 #coding #laravel'],
            [0, 'Hot take: clean code beats clever code every time. Readability > premature optimisation.'],
            [1, 'Design tip: whitespace is not wasted space. Embrace it! ✨ #ux #design'],
            [1, 'Just redesigned our dashboard and users are loving it. Hard work pays off :D'],
            [2, 'AI is changing everything.'],
            [2, 'The best time to start a tech project was 10 years ago. The second best time is now 🚀'],
            [3, 'Currently reading "Clean Code" by Robert Martin. Must-read for every developer!'],
            [3, 'There is nothing quite like a quiet Sunday morning with a good book and tea ☕📚'],
            [4, 'Laravel tip: use query scopes to keep Eloquent queries clean and reusable. Your future self will thank you.'],
            [4, 'Open source contribution of the day: fixed a bug in a popular package. Small things matter!'],
            [0, 'Debugging is twice as hard as writing the code in the first place. So write the simplest code you can.'],
            [1, 'Colour theory reminder: use your brand colours sparingly. Give them room to breathe!'],
            [2, 'PHP 8.3 is out and it is incredible. The language has come so far! #php #webdev'],
            [3, 'Language learning update: 30 days into learning a new language. Challenging but rewarding!'],
            [4, 'Reminder: document your code as you write it. Do not leave it for "later" - later never comes 😅'],
        ];

        $tweets = [];
        foreach ($tweetTexts as [$idx, $body]) {
            $tweets[] = Tweet::create([
                'user_id' => $users[$idx]->id,
                'body'    => $body,
            ]);
        }

        // ─── Follows ──────────────────────────────────────────────
        $followPairs = [
            [0, 1], [0, 2], [0, 3],
            [1, 0], [1, 2], [1, 4],
            [2, 0], [2, 1], [2, 3], [2, 4],
            [3, 0], [3, 1],
            [4, 0], [4, 2],
        ];

        foreach ($followPairs as [$follower, $following]) {
            Follow::create([
                'follower_id'  => $users[$follower]->id,
                'following_id' => $users[$following]->id,
            ]);
        }

        // ─── Likes ────────────────────────────────────────────────
        $likePairs = [
            [0, 2], [0, 5], [0, 8],
            [1, 0], [1, 3], [1, 9],
            [2, 1], [2, 4], [2, 7],
            [3, 0], [3, 2], [3, 6],
            [4, 1], [4, 3], [4, 11],
        ];

        foreach ($likePairs as [$userIdx, $tweetIdx]) {
            Like::create([
                'user_id'  => $users[$userIdx]->id,
                'tweet_id' => $tweets[$tweetIdx]->id,
            ]);
        }

        // ─── Retweets ─────────────────────────────────────────────
        $retweetPairs = [
            [1, 0], [2, 4], [3, 8], [4, 2],
        ];

        foreach ($retweetPairs as [$userIdx, $tweetIdx]) {
            Retweet::create([
                'user_id'  => $users[$userIdx]->id,
                'tweet_id' => $tweets[$tweetIdx]->id,
            ]);
        }

        // ─── Comments ─────────────────────────────────────────────
        $commentData = [
            [1, 0, 'Congrats! That green checkmark feeling is unbeatable 🎉'],
            [2, 0, 'What feature was it? Would love to hear more!'],
            [0, 2, 'So true! I always over-design my first drafts 😅'],
            [3, 4, 'Totally agree.'],
            [4, 8, 'Great tip! Query scopes saved my sanity on a large project.'],
            [0, 7, 'Clean Code is a must-read! Have you tried "The Pragmatic Programmer" too?'],
        ];

        foreach ($commentData as [$userIdx, $tweetIdx, $body]) {
            Comment::create([
                'user_id'  => $users[$userIdx]->id,
                'tweet_id' => $tweets[$tweetIdx]->id,
                'body'     => $body,
            ]);
        }
    }
}