@if ($quotedTweet->isVisibleTo(Auth::user()))

<div class="mt-3 border border-gray-200 rounded-2xl overflow-hidden hover:bg-gray-50 transition"
     onclick="event.stopPropagation(); window.location='{{ route('tweets.show', $quotedTweet) }}'" style="cursor:pointer">
    <div class="p-3">
        <div class="flex items-center gap-1.5 flex-wrap">
            <img src="{{ $quotedTweet->user->avatar_url }}" alt=""
                 class="w-5 h-5 rounded-full object-cover">
            <span class="font-bold text-gray-900 text-sm">{{ $quotedTweet->user->name }} @include('components.private-lock', ['user' => $quotedTweet->user])</span>
            <span class="text-gray-500 text-sm"><span>@</span>{{ $quotedTweet->user->username }}</span>
            <span class="text-gray-400 text-sm">·</span>
            <span class="text-gray-400 text-sm">{{ $quotedTweet->created_at->diffForHumans() }}</span>
        </div>

        <p class="text-gray-900 mt-1 text-sm leading-relaxed break-words">{{ $quotedTweet->body }}</p>
    </div>

    @if ($quotedTweet->image)
        <img src="{{ asset('storage/' . $quotedTweet->image) }}" alt=""
             class="w-full max-h-60 object-cover">
    @endif
</div>

@else
    <div class="mt-3 border border-gray-200 rounded-2xl p-3 text-gray-500 text-sm">
        This Tweet is unavailable.
    </div>
@endif