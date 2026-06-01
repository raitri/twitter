@extends('layouts.app')
@section('title', '— Edit Profile')

@section('content')

    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-4 py-3 z-10 flex items-center gap-4">
        <a href="{{ route('profile.show', Auth::user()->username) }}"
           class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold flex-1">Edit profile</h1>
        <button form="edit-form" type="submit"
            class="bg-gray-900 hover:bg-gray-700 text-white font-bold rounded-full px-5 py-1.5 text-sm transition">
            Save
        </button>
    </div>

    <form id="edit-form" method="POST" action="{{ route('profile.update') }}"
          enctype="multipart/form-data" class="p-4 space-y-5">
        @csrf @method('PUT')

        {{-- Avatar --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Profile photo</label>
            <div class="flex items-center gap-4">
                <img src="{{ $user->avatar_url }}" alt="" id="avatar-preview"
                     class="w-20 h-20 rounded-full object-cover border border-gray-200">
                <label for="avatar-input"
                    class="cursor-pointer border border-gray-300 hover:bg-gray-50 text-gray-700
                           font-semibold rounded-full px-4 py-2 text-sm transition">
                    Change photo
                    <input type="file" name="avatar" id="avatar-input" accept="image/*"
                           class="hidden" onchange="previewAvatar(event)">
                </label>
            </div>
        </div>

        {{-- Name --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Username --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
            <div class="flex border border-gray-300 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-500">
                <span class="px-3 py-2.5 bg-gray-50 text-gray-500 border-r border-gray-300 text-sm">@</span>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" maxlength="50"
                    class="flex-1 px-3 py-2.5 focus:outline-none text-sm">
            </div>
            @error('username') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Bio --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Bio</label>
            <textarea name="bio" maxlength="160" rows="3"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">{{ old('bio', $user->bio) }}</textarea>
            @error('bio') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Location --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
            <input type="text" name="location" value="{{ old('location', $user->location) }}" maxlength="100"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            @error('location') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Website --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Website</label>
            <input type="url" name="website" value="{{ old('website', $user->website) }}" maxlength="255"
                placeholder="https://example.com"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            @error('website') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </form>

    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
            reader.readAsDataURL(file);
        }
    </script>
@endsection