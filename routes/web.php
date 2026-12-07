<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetweetController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,    'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class,    'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', [TweetController::class, 'index'])->name('home');
    Route::get('/explore', [TweetController::class, 'explore'])->name('explore');

    Route::post('/tweets',         [TweetController::class, 'store'])->name('tweets.store');
    Route::get('/tweets/{tweet}', [TweetController::class, 'show'])->name('tweets.show');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');

    Route::post('/tweets/{tweet}/like',    [LikeController::class,    'toggle'])->name('likes.toggle');
    Route::post('/tweets/{tweet}/retweet', [RetweetController::class, 'toggle'])->name('retweets.toggle');

    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/tweets/{tweet}/bookmark',[BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::get('/tweets/{tweet}/quote',[TweetController::class, 'quote'])->name('tweets.quote');
    Route::post('/tweets/{tweet}/quote',[TweetController::class, 'storeQuote'])->name('tweets.quote.store');

    Route::post('/tweets/{tweet}/pin',[TweetController::class, 'togglePin'])->name('tweets.pin');

    Route::post('/tweets/{tweet}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}',      [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('follow.toggle');

    Route::get('/profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/settings/profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/settings/profile',   [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/profile/{username}/following', [ProfileController::class, 'following'])->name('profile.following');

    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/settings', fn() => redirect()->route('settings.account'))->name('settings');
    Route::get('/settings/account',      [SettingsController::class, 'account'])->name('settings.account');
    Route::put('/settings/account',      [SettingsController::class, 'updateAccount'])->name('settings.account.update');
    Route::get('/settings/password',     [SettingsController::class, 'password'])->name('settings.password');
    Route::put('/settings/password',     [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::get('/settings/privacy',      [SettingsController::class, 'privacy'])->name('settings.privacy');
    Route::put('/settings/privacy',      [SettingsController::class, 'updatePrivacy'])->name('settings.privacy.update');
    Route::get('/settings/deactivate',   [SettingsController::class, 'deactivate'])->name('settings.deactivate');
    Route::delete('/settings/deactivate', [SettingsController::class, 'destroyAccount'])->name('settings.deactivate.destroy');
});
