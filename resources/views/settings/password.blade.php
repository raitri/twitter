@extends('settings.layout')

@section('settings-content')
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-6 py-4 z-10">
        <h2 class="text-xl font-bold">Change your password</h2>
        <p class="text-sm text-gray-500 mt-0.5">Choose a strong password and don't reuse it for other accounts.</p>
    </div>

    @if (session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.password.update') }}" class="divide-y divide-gray-100">
        @csrf @method('PUT')

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Current password</label>
            <input type="password" name="current_password" autocomplete="current-password"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('current_password') border-red-400 @enderror">
            @error('current_password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">New password</label>
            <input type="password" name="password" autocomplete="new-password"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500
                       @error('password') border-red-400 @enderror">
            @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            <p class="text-xs text-gray-400 mt-1">Minimum 8 characters.</p>
        </div>

        <div class="px-6 py-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Confirm new password</label>
            <input type="password" name="password_confirmation" autocomplete="new-password"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="px-6 py-5">
            <button type="submit"
                class="bg-gray-900 hover:bg-gray-700 text-white font-bold rounded-full px-6 py-2 text-sm transition">
                Save password
            </button>
        </div>
    </form>
@endsection