@extends('layouts.app')
@section('title', '— Quote Tweet')

@section('content')

    {{-- Header --}}
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10 flex items-center gap-4">
        <a href="{{ route('tweets.show', $tweet) }}" class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold">Quote Tweet</h1>
    </div>

    {{-- Compose box --}}
    <div class="p-4 border-b border-gray-200">
        <form method="POST" action="{{ route('tweets.quote.store', $tweet) }}" enctype="multipart/form-data">
            @csrf
            <div class="flex gap-3">
                <img src="{{ Auth::user()->avatar_url }}" alt=""
                    class="w-11 h-11 rounded-full object-cover shrink-0">
                <div class="flex-1">
                    <textarea name="body" id="quote-body" maxlength="280" rows="2"
                        placeholder="Add a comment"
                        class="w-full text-lg placeholder-gray-400 outline-none resize-none bg-transparent"
                        required>{{ old('body') }}</textarea>
                    @error('body') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

                    {{-- Image preview --}}
                    <div id="quote-preview-wrap" class="hidden mt-2 relative w-fit">
                        <img id="quote-preview" src="" alt="" class="max-h-48 rounded-2xl border border-gray-200 object-cover">
                        <button type="button" onclick="clearImage('quote')"
                            class="absolute top-1.5 right-1.5 bg-black/60 hover:bg-black/80 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold transition">✕</button>
                    </div>
                    @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

                    {{-- Quoted tweet --}}
                    @include('components.quoted-tweet', ['quotedTweet' => $tweet])

                    <div class="flex items-center justify-between border-t border-gray-100 pt-2 mt-2">
                        <div class="flex items-center gap-3">
                            <label class="cursor-pointer text-blue-500 hover:text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <input type="file" name="image" id="quote-image" accept="image/*"
                                    class="hidden" onchange="previewImage('quote', this)">
                            </label>
                            <span id="quote-count" class="text-sm text-gray-400">280</span>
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

    <script>
        document.getElementById('quote-body').addEventListener('input', function () {
            document.getElementById('quote-count').textContent = 280 - this.value.length;
        });

        document.getElementById('quote-count').textContent = 280 - document.getElementById('quote-body').value.length;
    </script>
@endsection