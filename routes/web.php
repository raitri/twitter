<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetweetController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Route;

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,    'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class,    'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Auth
Route::middleware('auth')->group(function () {

    // Home feed
    Route::get('/', [TweetController::class, 'index'])->name('home');

    // Explore (all tweets)
    Route::get('/explore', [TweetController::class, 'explore'])->name('explore');

    // Tweets
    Route::post  ('/tweets',         [TweetController::class, 'store'])  ->name('tweets.store');
    Route::get   ('/tweets/{tweet}', [TweetController::class, 'show'])   ->name('tweets.show');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');

    // Likes
    Route::post('/tweets/{tweet}/like',     [LikeController::class,    'toggle'])->name('likes.toggle');

    // Retweets
    Route::post('/tweets/{tweet}/retweet',  [RetweetController::class, 'toggle'])->name('retweets.toggle');

    // Comments
    Route::post  ('/tweets/{tweet}/comments', [CommentController::class, 'store'])  ->name('comments.store');
    Route::delete('/comments/{comment}',      [CommentController::class, 'destroy'])->name('comments.destroy');

    // Follow / Unfollow
    Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('follow.toggle');

    // Profile
    Route::get ('/profile/{username}', [ProfileController::class, 'show'])  ->name('profile.show');
    Route::get ('/settings/profile',   [ProfileController::class, 'edit'])  ->name('profile.edit');
    Route::put ('/settings/profile',   [ProfileController::class, 'update'])->name('profile.update');

    // Followers / Following lists
    Route::get('/profile/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/profile/{username}/following', [ProfileController::class, 'following'])->name('profile.following');

    // Search
    Route::get('/search', [SearchController::class, 'index'])->name('search');
});