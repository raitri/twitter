<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password',
        'bio', 'location', 'website', 'avatar', 'header_image',
        'private_account', 'email_notifications',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at'   => 'datetime',
        'password'            => 'hashed',
        'private_account'     => 'boolean',
        'email_notifications' => 'boolean',
    ];

    public function tweets()
    {
        return $this->hasMany(Tweet::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function retweets()
    {
        return $this->hasMany(Retweet::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedTweets()
    {
        return $this->belongsToMany(Tweet::class, 'bookmarks')
            ->withTimestamps();
    }

    public function hasBookmarked(Tweet $tweet): bool
    {
        return $this->bookmarks()
            ->where('tweet_id', $tweet->id)
            ->exists();
    }

    public function pinnedTweet()
    {
        return $this->belongsTo(Tweet::class, 'pinned_tweet_id');
    }

    public function hasPinned(Tweet $tweet): bool
    {
        return $this->pinned_tweet_id == $tweet->id;
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function followings()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }

    public function isFollowing(User $user): bool
    {
        return $this->followings()->where('following_id', $user->id)->exists();
    }

    public function canViewTweets(?User $viewer): bool
    {
        if (!$this->private_account) {
            return true;
        }

        if (!$viewer) {
            return false;
        }

        return $viewer->id === $this->id || $viewer->isFollowing($this);
    }

    public function hasLiked(Tweet $tweet): bool
    {
        return $this->likes()->where('tweet_id', $tweet->id)->exists();
    }

    public function hasRetweeted(Tweet $tweet): bool
    {
        return $this->retweets()->where('tweet_id', $tweet->id)->exists();
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name)
            . '&background=1DA1F2&color=fff&size=128';
    }
}