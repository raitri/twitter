@extends('layouts.app')
@section('title', '— @' . $user->username)

@section('content')

    {{-- Back + name header --}}
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10 flex items-center gap-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold leading-tight">{{ $user->name }} @include('components.private-lock', ['user' => $user])</h1>
            <p class="text-gray-500 text-xs">{{ $tweetCount }} Tweets</p>
        </div>
    </div>

    {{-- Header image --}}
    <div class="h-40 bg-gradient-to-r from-blue-400 to-blue-600 relative">
        @if ($user->header_image)
            <img src="{{ asset('storage/' . $user->header_image) }}" alt=""
                class="w-full h-full object-cover">
        @endif

        {{-- Avatar --}}
        <div class="absolute -bottom-14 left-4">
            <img src="{{ $user->avatar_url }}" alt=""
                class="w-28 h-28 rounded-full border-4 border-white object-cover bg-white">
        </div>

        {{-- Edit banner shortcut --}}
        @if (Auth::id() === $user->id)
            <a href="{{ route('profile.edit') }}"
            class="absolute inset-0 flex items-center justify-center bg-black/0 hover:bg-black/30 transition group">
                <div class="opacity-0 group-hover:opacity-100 transition flex items-center gap-2 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-sm font-semibold">Edit banner</span>
                </div>
            </a>
        @endif
    </div>

    {{-- Action buttons --}}
    <div class="flex justify-end px-4 pt-3 pb-14">
        @if (Auth::id() === $user->id)
            <a href="{{ route('profile.edit') }}"
               class="border border-gray-300 hover:bg-gray-50 text-gray-800 font-bold rounded-full px-5 py-1.5 text-sm transition">
                Edit profile
            </a>
        @else
            <form method="POST" action="{{ route('follow.toggle', $user) }}">
                @csrf
                @if (Auth::user()->isFollowing($user))
                    <button type="submit"
                        class="border border-gray-300 hover:border-red-400 hover:text-red-500 text-gray-800 font-bold rounded-full px-5 py-1.5 text-sm transition">
                        Following
                    </button>
                @else
                    <button type="submit"
                        class="bg-gray-900 hover:bg-gray-700 text-white font-bold rounded-full px-5 py-1.5 text-sm transition">
                        Follow
                    </button>
                @endif
            </form>
        @endif
    </div>

    {{-- Bio & meta --}}
    <div class="px-4 pb-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold">{{ $user->name }} @include('components.private-lock', ['user' => $user])</h2>
        <p class="text-gray-500 text-sm"><span>@</span>{{ $user->username }}</p>

        @if ($user->bio)
            <p class="mt-3 text-gray-900 text-sm">{{ $user->bio }}</p>
        @endif

        <div class="flex flex-wrap gap-4 mt-3 text-gray-500 text-xs">
            @if ($user->location)
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $user->location }}
                </span>
            @endif

            @if ($user->website)
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    <a href="{{ $user->website }}" target="_blank" rel="noopener"
                       class="text-blue-500 hover:underline">{{ $user->website }}</a>
                </span>
            @endif

            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Joined {{ $user->created_at->format('F Y') }}
            </span>
        </div>

        <div class="flex gap-5 mt-3 text-sm">
            <a href="{{ route('profile.following', $user->username) }}" class="hover:underline">
                <strong>{{ $followingCount }}</strong>
                <span class="text-gray-500">Following</span>
            </a>
            <a href="{{ route('profile.followers', $user->username) }}" class="hover:underline">
                <strong>{{ $followersCount }}</strong>
                <span class="text-gray-500">Followers</span>
            </a>
        </div>
    </div>

    @if (!$canViewTweets)
        <div class="p-12 max-w-md mx-auto">
            <h2 class="text-2xl font-bold mb-2">These Tweets are protected</h2>
            <p class="text-gray-500 text-sm">Only approved followers can see @<span>{{ $user->username }}</span>'s Tweets.</p>
        </div>
    @else

    {{-- Tweets tab --}}
    <div class="border-b border-gray-200">
        <div class="px-4 py-3 font-bold text-sm border-b-2 border-blue-500 text-blue-500 w-fit">
            Tweets
        </div>
    </div>

    {{-- Pinned tweet --}}
    @if ($pinnedTweet && $tweets->currentPage() === 1)
        <div>
            <div class="px-4 pt-2 pb-0 flex items-center gap-1.5 text-gray-500 text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 3H8v2h1v5l-3 3v2h5v6l1 1 1-1v-6h5v-2l-3-3V5h1V3z"/>
                </svg>
                Pinned Tweet
            </div>
            @include('components.tweet-card', ['tweet' => $pinnedTweet])
        </div>
    @endif

    @forelse ($tweets as $item)
        <div>
            @if ($item['is_retweet'])
                <div class="px-4 pt-2 pb-0 flex items-center gap-1.5 text-gray-500 text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    {{ $user->name }} retweeted
                </div>
            @endif
            @include('components.tweet-card', ['tweet' => $item['tweet']])
        </div>
    @empty
        @unless ($pinnedTweet)
            <div class="p-12 text-center text-gray-400">
                @if (Auth::id() === $user->id)
                    <p>You haven't tweeted yet — share something!</p>
                @else
                    <p>{{ $user->name }} hasn't tweeted yet.</p>
                @endif
            </div>
        @endunless
    @endforelse

    <div class="p-4">{{ $tweets->links() }}</div>

    @endif
@endsection