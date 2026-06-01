<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query  = trim($request->get('q', ''));
        $users  = collect();
        $tweets = collect();

        if ($query !== '') {
            $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('username', 'like', "%{$query}%")
                ->limit(10)
                ->get();

            $tweets = Tweet::with(['user', 'likes', 'retweets', 'comments'])
                ->where('body', 'like', "%{$query}%")
                ->latest()
                ->limit(20)
                ->get();
        }

        return view('search.index', compact('query', 'users', 'tweets'));
    }
}