<div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition"
     onclick="window.location='{{ route('tweets.show', $tweet) }}'" style="cursor:pointer">
    <div class="flex gap-3">

        {{-- Avatar --}}
        <a href="{{ route('profile.show', $tweet->user->username) }}" onclick="event.stopPropagation()">
            <img src="{{ $tweet->user->avatar_url }}" alt=""
                 class="w-11 h-11 rounded-full object-cover shrink-0 mt-0.5">
        </a>

        <div class="flex-1 min-w-0">

            {{-- Header --}}
            <div class="flex items-center gap-1.5 flex-wrap">
                <a href="{{ route('profile.show', $tweet->user->username) }}"
                   onclick="event.stopPropagation()"
                   class="font-bold text-gray-900 hover:underline text-sm">{{ $tweet->user->name }} @include('components.private-lock', ['user' => $tweet->user])</a>
                <span class="text-gray-500 text-sm"><span>@</span>{{ $tweet->user->username }}</span>
                <span class="text-gray-400 text-sm">·</span>
                <span class="text-gray-400 text-sm">{{ $tweet->created_at->diffForHumans() }}</span>

                @if (Auth::id() === $tweet->user_id)
                    <div class="ml-auto flex items-center gap-2" onclick="event.stopPropagation()">
                        <form method="POST" action="{{ route('tweets.pin', $tweet) }}">
                            @csrf
                            <button type="submit"
                                title="{{ Auth::user()->hasPinned($tweet) ? 'Unpin from profile' : 'Pin to your profile' }}"
                                class="transition {{ Auth::user()->hasPinned($tweet) ? 'text-blue-500' : 'text-gray-300 hover:text-blue-500' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 3H8v2h1v5l-3 3v2h5v6l1 1 1-1v-6h5v-2l-3-3V5h1V3z"/>
                                </svg>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('tweets.destroy', $tweet) }}"
                              onsubmit="return confirm('Delete this tweet?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-gray-300 hover:text-red-500 transition font-bold">✕</button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Body --}}
            <p class="text-gray-900 mt-1 text-sm leading-relaxed break-words">{!! $tweet->linked_body !!}</p>

            {{-- Attached image --}}
            @if ($tweet->image)
                <div class="mt-2 rounded-2xl overflow-hidden" onclick="event.stopPropagation()">
                    <img src="{{ asset('storage/' . $tweet->image) }}" alt=""
                         class="w-full max-h-72 object-cover rounded-2xl">
                </div>
            @endif

            {{-- Quoted tweet --}}
            @if ($tweet->quotedTweet)
                @include('components.quoted-tweet', ['quotedTweet' => $tweet->quotedTweet])
            @endif

            {{-- Action buttons --}}
            <div class="flex items-center gap-8 mt-3" onclick="event.stopPropagation()">

                {{-- Comment --}}
                <a href="{{ route('tweets.show', $tweet) }}"
                   class="flex items-center gap-1.5 text-gray-400 hover:text-blue-500 group transition">
                    <div class="p-1.5 rounded-full group-hover:bg-blue-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <span class="text-xs">{{ $tweet->comments->count() }}</span>
                </a>

                {{-- Retweet --}}
                @if (!$tweet->user->private_account)
                @php $retweeted = $tweet->retweets->contains('user_id', Auth::id()); @endphp
                <details class="relative">
                    <summary class="list-none cursor-pointer flex items-center gap-1.5 group transition {{ $retweeted ? 'text-green-500' : 'text-gray-400 hover:text-green-500' }}">
                        <div class="p-1.5 rounded-full group-hover:bg-green-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </div>
                        <span class="text-xs">{{ $tweet->retweets->count() + $tweet->quotes()->count() }}</span>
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

                {{-- Like --}}
                @php $liked = $tweet->likes->contains('user_id', Auth::id()); @endphp
                <form method="POST" action="{{ route('likes.toggle', $tweet) }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1.5 group transition {{ $liked ? 'text-pink-500' : 'text-gray-400 hover:text-pink-500' }}">
                        <div class="p-1.5 rounded-full group-hover:bg-pink-50 transition">
                            <svg class="w-4 h-4" fill="{{ $liked ? 'currentColor' : 'none' }}"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs">{{ $tweet->likes->count() }}</span>
                    </button>
                </form>

                {{-- Bookmark --}}
                @php $bookmarked = Auth::user()->hasBookmarked($tweet); @endphp
                <form method="POST" action="{{ route('bookmarks.toggle', $tweet) }}">
                    @csrf
                    <button type="submit"
                        title="{{ $bookmarked ? 'Remove Bookmark' : 'Bookmark' }}"
                        class="flex items-center gap-1.5 group transition {{ $bookmarked ? 'text-blue-500' : 'text-gray-400 hover:text-blue-500' }}">
                        <div class="p-1.5 rounded-full group-hover:bg-blue-50 transition">
                            <svg class="w-4 h-4" fill="{{ $bookmarked ? 'currentColor' : 'none' }}"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z"/>
                            </svg>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>