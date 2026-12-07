@extends('layouts.app')
@section('title', '— Bookmarks')

@section('content')

    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10">
        <h1 class="text-xl font-bold">Bookmarks</h1>
        <p class="text-gray-500 text-xs"><span>@</span>{{ Auth::user()->username }}</p>
    </div>

    {{-- Bookmarks --}}
    @forelse ($tweets as $tweet)
        @include('components.tweet-card', ['tweet' => $tweet])
    @empty
        <div class="p-12 text-center text-gray-400">
            <p class="text-xl font-semibold mb-1">Save Tweets for later</p>
            <p class="text-sm">Bookmark Tweets to easily find them again in the future.</p>
        </div>
    @endforelse

    <div class="p-4">{{ $tweets->links() }}</div>

@endsection