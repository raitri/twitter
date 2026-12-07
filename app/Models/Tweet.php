<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tweet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'body', 'image', 'quoted_tweet_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function retweets()
    {
        return $this->hasMany(Retweet::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function quotedTweet()
    {
        return $this->belongsTo(Tweet::class, 'quoted_tweet_id');
    }

    public function quotes()
    {
        return $this->hasMany(Tweet::class, 'quoted_tweet_id');
    }

    public function getLinkedBodyAttribute(): string
    {
        return preg_replace(
            '/#(\w+)/',
            '<a href="' . url('/search') . '?q=$1" 
            onclick="event.stopPropagation()" 
            class="text-blue-500 hover:underline font-medium">#$1</a>',
            e($this->body)
        );
    }
}