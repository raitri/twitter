@extends('layouts.app')
@section('title', '— Home')

@section('content')

    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10">
        <h1 class="text-xl font-bold">Home</h1>
    </div>

    {{-- Compose box --}}
    <div class="p-4 border-b border-gray-200">
        <form method="POST" action="{{ route('tweets.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="flex gap-3">
                <img src="{{ Auth::user()->avatar_url }}" alt=""
                    class="w-11 h-11 rounded-full object-cover shrink-0">
                <div class="flex-1">
                    <textarea name="body" id="home-body" maxlength="280" rows="2"
                        placeholder="What's happening?"
                        class="w-full text-lg placeholder-gray-400 outline-none resize-none bg-transparent"
                        required></textarea>
                    @error('body') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

                    {{-- Image preview --}}
                    <div id="home-preview-wrap" class="hidden mt-2 relative w-fit">
                        <img id="home-preview" src="" alt="" class="max-h-48 rounded-2xl border border-gray-200 object-cover">
                        <button type="button" onclick="clearImage('home')"
                            class="absolute top-1.5 right-1.5 bg-black/60 hover:bg-black/80 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold transition">✕</button>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-2 mt-2">
                        <div class="flex items-center gap-3">
                            <label class="cursor-pointer text-blue-500 hover:text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <input type="file" name="image" id="home-image" accept="image/*"
                                    class="hidden" onchange="previewImage('home', this)">
                            </label>
                            <span id="home-count" class="text-sm text-gray-400">280</span>
                        </div>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full px-5 py-1.5 text-sm transition">
                            Tweet
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Feed --}}
    @forelse ($tweets as $tweet)
        @include('components.tweet-card', ['tweet' => $tweet])
    @empty
        <div class="p-12 text-center text-gray-400">
            <p class="text-xl font-semibold mb-1">Nothing here yet</p>
            <p class="text-sm">Follow some people or post your first tweet!</p>
        </div>
    @endforelse

    <div class="p-4">{{ $tweets->links() }}</div>

    <script>
        document.getElementById('home-body').addEventListener('input', function () {
            document.getElementById('home-count').textContent = 280 - this.value.length;
        });

        function previewImage(prefix, input) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById(prefix + '-preview').src = e.target.result;
                document.getElementById(prefix + '-preview-wrap').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }

        function clearImage(prefix) {
            document.getElementById(prefix + '-preview-wrap').classList.add('hidden');
            document.getElementById(prefix + '-preview').src = '';
            document.getElementById(prefix + '-image').value = '';
        }
    </script>
@endsection

@section('sidebar')
    @if ($suggestedUsers->count())
        <div class="bg-gray-50 rounded-2xl p-4">
            <h2 class="font-bold text-base mb-3">Who to follow</h2>
            @foreach ($suggestedUsers as $u)
                <div class="flex items-center gap-3 mb-3">
                    <a href="{{ route('profile.show', $u->username) }}">
                        <img src="{{ $u->avatar_url }}" alt="" class="w-9 h-9 rounded-full object-cover">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('profile.show', $u->username) }}"
                           class="font-bold text-sm hover:underline block truncate">{{ $u->name }}</a>
                        <p class="text-gray-500 text-xs truncate"><span>@</span>{{ $u->username }}</p>
                    </div>
                    <form method="POST" action="{{ route('follow.toggle', $u) }}">
                        @csrf
                        <button type="submit"
                            class="border border-gray-800 hover:bg-gray-100 text-gray-800 font-bold rounded-full px-3 py-1 text-xs transition">
                            Follow
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endsection