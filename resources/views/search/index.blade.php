@extends('layouts.app')
@section('title', '— Search')

@section('content')

    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10">
        <h1 class="text-xl font-bold">Search</h1>
    </div>

    <div class="p-4 border-b border-gray-200">
        <form action="{{ route('search') }}" method="GET">
            <div class="relative">
                <input type="text" name="q" value="{{ $query }}"
                    placeholder="Search Twitter…" autofocus
                    class="w-full bg-gray-100 rounded-full py-2.5 pl-10 pr-4 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>
    </div>

    @if ($query !== '')

        {{-- People --}}
        @if ($users->count())
            <div class="px-4 py-3 border-b border-gray-200">
                <h2 class="font-bold">People</h2>
            </div>
            @foreach ($users as $u)
                <div class="flex items-center gap-3 p-4 border-b border-gray-200 hover:bg-gray-50 transition">
                    <a href="{{ route('profile.show', $u->username) }}">
                        <img src="{{ $u->avatar_url }}" alt="" class="w-11 h-11 rounded-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('profile.show', $u->username) }}"
                           class="font-bold text-sm hover:underline block truncate">{{ $u->name }}</a>
                        <p class="text-gray-500 text-xs"><span>@</span>{{ $u->username }}</p>
                        @if ($u->bio)
                            <p class="text-gray-600 text-xs mt-0.5 truncate">{{ $u->bio }}</p>
                        @endif
                    </div>
                    @if (Auth::id() !== $u->id)
                        <form method="POST" action="{{ route('follow.toggle', $u) }}">
                            @csrf
                            <button type="submit"
                                class="{{ Auth::user()->isFollowing($u)
                                         ? 'border border-gray-300 text-gray-800 hover:border-red-300 hover:text-red-500'
                                         : 'bg-gray-900 text-white hover:bg-gray-700' }}
                                       font-bold rounded-full px-4 py-1 text-xs transition">
                                {{ Auth::user()->isFollowing($u) ? 'Following' : 'Follow' }}
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        @endif

        {{-- Tweets --}}
        @if ($tweets->count())
            <div class="px-4 py-3 border-b border-gray-200">
                <h2 class="font-bold">Tweets</h2>
            </div>
            @foreach ($tweets as $tweet)
                @include('components.tweet-card', ['tweet' => $tweet])
            @endforeach
        @endif

        @if ($users->isEmpty() && $tweets->isEmpty())
            <div class="p-12 text-center text-gray-400">
                <p class="font-semibold mb-1">No results for "{{ $query }}"</p>
                <p class="text-sm">Try different keywords or check your spelling.</p>
            </div>
        @endif

    @else
        <div class="p-12 text-center text-gray-400">
            <p class="font-semibold mb-1">Search Twitter</p>
            <p class="text-sm">Search for people, usernames, or keywords.</p>
        </div>
    @endif

@endsection