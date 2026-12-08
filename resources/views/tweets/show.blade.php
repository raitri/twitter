@extends('layouts.app')
@section('title', '— Tweet')

@section('content')

    {{-- Header --}}
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10 flex items-center gap-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold">Tweet</h1>
    </div>

    {{-- Tweet body --}}
    <div class="p-4 border-b border-gray-200">
        <div class="flex gap-3 mb-3">
            <a href="{{ route('profile.show', $tweet->user->username) }}">
                <img src="{{ $tweet->user->avatar_url }}" alt=""
                     class="w-11 h-11 rounded-full object-cover shrink-0">
            </a>
            <div>
                <a href="{{ route('profile.show', $tweet->user->username) }}"
                   class="font-bold hover:underline block">{{ $tweet->user->name }} @include('components.private-lock', ['user' => $tweet->user])</a>
                <p class="text-gray-500 text-sm"><span>@</span>{{ $tweet->user->username }}</p>
            </div>
        </div>

        <p class="text-xl leading-relaxed break-words">{!! $tweet->linked_body !!}</p>

        @if ($tweet->image)
            <div class="mt-3 rounded-2xl overflow-hidden">
                <img src="{{ asset('storage/' . $tweet->image) }}" alt="" class="w-full rounded-2xl">
            </div>
        @endif

        @if ($tweet->quotedTweet)
            @include('components.quoted-tweet', ['quotedTweet' => $tweet->quotedTweet])
        @endif

        <p class="text-gray-400 text-sm mt-3">
            <time class="local-time" datetime="{{ $tweet->created_at->toIso8601String() }}">{{ $tweet->created_at->format('g:i A · M j, Y') }}</time>
        </p>

        {{-- Stats --}}
        <div class="border-t border-gray-200 mt-3 pt-3 flex items-center gap-5 text-sm">
            <span><strong>{{ $tweet->retweets->count() + $tweet->quotes()->count() }}</strong>
                <span class="text-gray-500">Retweets</span></span>
            <span><strong>{{ $tweet->likes->count() }}</strong>
                <span class="text-gray-500">Likes</span></span>
            <span><strong>{{ $tweet->comments->count() }}</strong>
                <span class="text-gray-500">Replies</span></span>
        </div>

        {{-- Actions --}}
        <div class="border-t border-gray-200 mt-3 pt-3 flex items-center gap-6">
            <a href="#reply-form"
               class="flex items-center gap-1 text-gray-400 hover:text-blue-500 group transition">
                <div class="p-2 rounded-full group-hover:bg-blue-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
            </a>

            @if (!$tweet->user->private_account)
            @php $retweeted = $tweet->retweets->contains('user_id', Auth::id()); @endphp
            <details class="relative">
                <summary class="list-none cursor-pointer flex items-center gap-1 group transition {{ $retweeted ? 'text-green-500' : 'text-gray-400 hover:text-green-500' }}">
                    <div class="p-2 rounded-full group-hover:bg-green-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                </summary>
                <div class="absolute left-0 top-full mt-1 w-40 bg-white rounded-xl shadow-lg border border-gray-200 z-20 overflow-hidden">
                    <form method="POST" action="{{ route('retweets.toggle', $tweet) }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 text-sm hover:bg-gray-100 transition">
                            {{ $retweeted ? 'Undo Retweet' : 'Retweet' }}
                        </button>
                    </form>
                    <a href="{{ route('tweets.quote', $tweet) }}"
                       class="block px-4 py-3 text-sm hover:bg-gray-100 transition">
                        Quote Tweet
                    </a>
                </div>
            </details>
            @endif

            @php $liked = $tweet->likes->contains('user_id', Auth::id()); @endphp
            <form method="POST" action="{{ route('likes.toggle', $tweet) }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-1 group transition {{ $liked ? 'text-pink-500' : 'text-gray-400 hover:text-pink-500' }}">
                    <div class="p-2 rounded-full group-hover:bg-pink-50 transition">
                        <svg class="w-5 h-5" fill="{{ $liked ? 'currentColor' : 'none' }}"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                </button>
            </form>

            @php $bookmarked = Auth::user()->hasBookmarked($tweet); @endphp
            <form method="POST" action="{{ route('bookmarks.toggle', $tweet) }}">
                @csrf
                <button type="submit"
                    title="{{ $bookmarked ? 'Remove Bookmark' : 'Bookmark' }}"
                    class="flex items-center gap-1 group transition {{ $bookmarked ? 'text-blue-500' : 'text-gray-400 hover:text-blue-500' }}">
                    <div class="p-2 rounded-full group-hover:bg-blue-50 transition">
                        <svg class="w-5 h-5" fill="{{ $bookmarked ? 'currentColor' : 'none' }}"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z"/>
                        </svg>
                    </div>
                </button>
            </form>

            @if (Auth::id() === $tweet->user_id)
                <form method="POST" action="{{ route('tweets.pin', $tweet) }}">
                    @csrf
                    <button type="submit"
                        class="text-sm font-medium transition {{ Auth::user()->hasPinned($tweet) ? 'text-blue-500' : 'text-gray-400 hover:text-blue-500' }}">
                        {{ Auth::user()->hasPinned($tweet) ? 'Unpin' : 'Pin' }}
                    </button>
                </form>
            @endif

            @if (Auth::id() === $tweet->user_id)
                <form method="POST" action="{{ route('tweets.destroy', $tweet) }}"
                      onsubmit="return confirm('Delete this tweet?')" class="ml-auto">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="text-red-400 hover:text-red-600 text-sm font-medium transition">Delete</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Reply form --}}
    <div class="p-4 border-b border-gray-200" id="reply-form">
        <div class="flex gap-3">
            <img src="{{ Auth::user()->avatar_url }}" alt=""
                 class="w-10 h-10 rounded-full object-cover shrink-0">
            <div class="flex-1">
                <form method="POST" action="{{ route('comments.store', $tweet) }}">
                    @csrf
                    <textarea name="body" maxlength="280" rows="2"
                        placeholder="Tweet your reply…"
                        class="w-full text-base placeholder-gray-400 outline-none resize-none bg-transparent"
                        required></textarea>
                    @error('body') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    <div class="flex justify-end mt-2">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full px-5 py-1.5 text-sm transition">
                            Reply
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Comments / Replies --}}
    @forelse ($tweet->comments->sortByDesc('created_at') as $comment)
        <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition">
            <div class="flex gap-3">
                <a href="{{ route('profile.show', $comment->user->username) }}">
                    <img src="{{ $comment->user->avatar_url }}" alt=""
                         class="w-10 h-10 rounded-full object-cover shrink-0">
                </a>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <a href="{{ route('profile.show', $comment->user->username) }}"
                           class="font-bold text-sm hover:underline">{{ $comment->user->name }} @include('components.private-lock', ['user' => $comment->user])</a>
                        <span class="text-gray-500 text-sm"><span>@</span>{{ $comment->user->username }}</span>
                        <span class="text-gray-400 text-xs">·</span>
                        <span class="text-gray-400 text-xs">{{ $comment->created_at->diffForHumans() }}</span>

                        @if (Auth::id() === $comment->user_id)
                            <div class="ml-auto">
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                      onsubmit="return confirm('Delete this reply?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-gray-300 hover:text-red-500 transition">✕</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    <p class="text-gray-900 mt-1 text-sm break-words">{{ $comment->body }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="p-10 text-center text-gray-400">
            <p>No replies yet - be the first!</p>
        </div>
    @endforelse

@endsection