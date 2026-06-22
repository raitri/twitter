@extends('layouts.app')
@section('title', '— ' . $listTitle . ' · @' . $user->username)

@section('content')

    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10 flex items-center gap-4">
        <a href="{{ route('profile.show', $user->username) }}" class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold leading-tight">{{ $user->name }}</h1>
            <p class="text-gray-500 text-xs">&#64;{{ $user->username }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex border-b border-gray-200">
        <a href="{{ route('profile.followers', $user->username) }}"
           class="flex-1 py-4 text-center text-sm font-semibold transition
                  {{ $listTitle === 'Followers' ? 'border-b-2 border-blue-500 text-blue-500' : 'text-gray-500 hover:bg-gray-50' }}">
            Followers
        </a>
        <a href="{{ route('profile.following', $user->username) }}"
           class="flex-1 py-4 text-center text-sm font-semibold transition
                  {{ $listTitle === 'Following' ? 'border-b-2 border-blue-500 text-blue-500' : 'text-gray-500 hover:bg-gray-50' }}">
            Following
        </a>
    </div>

    @forelse ($users as $u)
        <div class="flex items-center gap-3 p-4 border-b border-gray-200 hover:bg-gray-50 transition">
            <a href="{{ route('profile.show', $u->username) }}">
                <img src="{{ $u->avatar_url }}" alt="" class="w-11 h-11 rounded-full object-cover">
            </a>
            <div class="flex-1 min-w-0">
                <a href="{{ route('profile.show', $u->username) }}"
                   class="font-bold text-sm hover:underline block truncate">{{ $u->name }}</a>
                <p class="text-gray-500 text-xs">&#64;{{ $u->username }}</p>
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
    @empty
        <div class="p-12 text-center text-gray-400">
            <p class="font-semibold">No {{ strtolower($listTitle) }} yet.</p>
        </div>
    @endforelse

    <div class="p-4">{{ $users->links() }}</div>

@endsection