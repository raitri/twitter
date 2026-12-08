<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twitter @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen">

<div class="max-w-6xl mx-auto flex relative">

    <aside class="w-64 fixed h-screen flex flex-col py-4 px-3 border-r border-gray-200 bg-white z-10">

        <a href="{{ route('home') }}" class="text-blue-500 text-4xl font-bold mb-4 px-3 block">🐦</a>

        <nav class="flex flex-col gap-1 flex-1">
            <a href="{{ route('home') }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('home') ? 'font-extrabold' : 'text-gray-800' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
                Home
            </a>

            <a href="{{ route('explore') }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('explore') ? 'font-extrabold' : 'text-gray-800' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="9" y2="9"/>
                    <line x1="4" x2="20" y1="15" y2="15"/>
                    <line x1="10" x2="8" y1="3" y2="21"/>
                    <line x1="16" x2="14" y1="3" y2="21"/>
                </svg>
                Explore
            </a>

            <a href="{{ route('search') }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('search') ? 'font-extrabold' : 'text-gray-800' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
                Search
            </a>

            @auth
            <a href="{{ route('bookmarks.index') }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('bookmarks.*') ? 'font-extrabold' : 'text-gray-800' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                </svg>
                Bookmarks
            </a>
            
            <a href="{{ route('profile.show', Auth::user()->username) }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium text-gray-800 hover:bg-gray-100 transition">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="5"/>
                    <path d="M20 21a8 8 0 0 0-16 0"/>
                </svg>
                Profile
            </a>

            <a href="{{ route('settings') }}"
               class="flex items-center gap-4 rounded-full px-4 py-3 text-lg font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('settings*') ? 'font-extrabold' : 'text-gray-800' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.09a2 2 0 0 1-1-1.74v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                Settings
            </a>

            <div class="mt-4 px-1">
                <button onclick="document.getElementById('tweet-modal').classList.remove('hidden')"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full py-3 text-base transition">
                    Tweet
                </button>
            </div>
            @endauth
        </nav>

        @auth
        <div class="flex items-center gap-3 hover:bg-gray-100 rounded-full px-3 py-2 cursor-pointer">
            <img src="{{ Auth::user()->avatar_url }}" alt=""
                 class="w-9 h-9 rounded-full object-cover shrink-0">
            <div class="flex-1 min-w-0">
                <p class="font-bold text-sm truncate">{{ Auth::user()->name }} @include('components.private-lock', ['user' => Auth::user()])</p>
                <p class="text-gray-500 text-xs truncate"><span>@</span>{{ Auth::user()->username }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out"
                    class="text-gray-400 hover:text-red-500 transition text-xs font-medium">
                    Logout
                </button>
            </form>
        </div>
        @endauth
    </aside>

    <main class="flex-1 ml-64 mr-72 min-h-screen border-r border-gray-200">
        @if (session('success'))
            <div class="bg-blue-50 border-b border-blue-200 text-blue-700 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border-b border-red-200 text-red-700 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <aside class="w-72 fixed right-0 top-0 h-screen py-4 px-4 overflow-y-auto hidden lg:block"
           style="left: calc(50% + 320px); max-width: 288px;">
        <form action="{{ route('search') }}" method="GET" class="mb-4">
            <div class="relative">
                <input type="text" name="q" placeholder="Search Twitter"
                    value="{{ request('q') }}"
                    class="w-full bg-gray-100 rounded-full py-2.5 pl-10 pr-4 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>
        @yield('sidebar')
    </aside>
</div>

@auth
<div id="tweet-modal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-start justify-center pt-20 px-4">
    <div class="bg-white rounded-2xl w-full max-w-xl shadow-2xl">
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <button onclick="document.getElementById('tweet-modal').classList.add('hidden')"
                class="text-gray-500 hover:text-gray-800 font-bold text-xl">✕</button>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('tweets.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="flex gap-3">
                    <img src="{{ Auth::user()->avatar_url }}" alt=""
                        class="w-11 h-11 rounded-full object-cover shrink-0">
                    <div class="flex-1">
                        <textarea name="body" id="modal-tweet-body"
                            placeholder="What's happening?"
                            maxlength="280" rows="4"
                            class="w-full text-xl placeholder-gray-400 outline-none resize-none bg-transparent"
                            required></textarea>
                        <div id="modal-preview-wrap" class="hidden mt-2 relative w-fit">
                            <img id="modal-preview" src="" alt="" class="max-h-48 rounded-2xl border border-gray-200 object-cover">
                            <button type="button" onclick="clearImage('modal')"
                                class="absolute top-1.5 right-1.5 bg-black/60 hover:bg-black/80 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold transition">✕</button>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex items-center justify-between mt-2">
                            <div class="flex items-center gap-3">
                                <label class="cursor-pointer text-blue-500 hover:text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <input type="file" name="image" id="modal-image" accept="image/*"
                                        class="hidden" onchange="previewImage('modal', this)">
                                </label>
                                <span id="modal-char-count" class="text-sm text-gray-400">280</span>
                            </div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full px-5 py-2 transition">
                                Tweet
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('modal-tweet-body').addEventListener('input', function () {
        document.getElementById('modal-char-count').textContent = 280 - this.value.length;
    });
    document.getElementById('tweet-modal').addEventListener('click', function (e) {
        if (e.target === this) this.classList.add('hidden');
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

    document.querySelectorAll('.local-time').forEach(function (element) {
        const date = new Date(element.dateTime);

        const time = date.toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });

        const day = date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });

        element.textContent = time + ' · ' + day;
    });
</script>
@endauth

</body>
</html>