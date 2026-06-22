@extends('settings.layout')

@section('settings-content')
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-6 py-4 z-10">
        <h2 class="text-xl font-bold">Account information</h2>
        <p class="text-sm text-gray-500 mt-0.5">See your account information like your username and email address.</p>
    </div>

    @if (session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.account.update') }}" class="divide-y divide-gray-100">
        @csrf @method('PUT')

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255"
                class="w-full text-base border border-gray-300 rounded-xl px-4 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Username</label>
            <div class="flex border border-gray-300 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-500
                        @error('username') border-red-400 @enderror">
                <span class="px-4 py-2.5 bg-gray-50 text-gray-400 border-r border-gray-300 text-sm select-none">@</span>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" maxlength="50"
                    class="flex-1 px-3 py-2.5 focus:outline-none text-sm">
            </div>
            @error('username') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255"
                class="w-full text-base border border-gray-300 rounded-xl px-4 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-400 @enderror">
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="px-6 py-5">
            <button type="submit"
                class="bg-gray-900 hover:bg-gray-700 text-white font-bold rounded-full px-6 py-2 text-sm transition">
                Save changes
            </button>
        </div>
    </form>
@endsection