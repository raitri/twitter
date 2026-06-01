@extends('layouts.app')
@section('title', '— Explore')

@section('content')
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10">
        <h1 class="text-xl font-bold">Explore</h1>
    </div>

    @forelse ($tweets as $tweet)
        @include('components.tweet-card', ['tweet' => $tweet])
    @empty
        <div class="p-12 text-center text-gray-400">No tweets yet.</div>
    @endforelse

    <div class="p-4">{{ $tweets->links() }}</div>
@endsection