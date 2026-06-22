@extends('settings.layout')

@section('settings-content')
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-6 py-4 z-10">
        <h2 class="text-xl font-bold">Privacy and safety</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage what information you allow others to see.</p>
    </div>

    @if (session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('settings.privacy.update') }}" class="divide-y divide-gray-100">
        @csrf @method('PUT')

        <div class="px-6 py-5">
            <h3 class="text-base font-bold mb-1">Audience and tagging</h3>
            <p class="text-sm text-gray-500 mb-4">Control who can see your tweets.</p>

            <label class="flex items-start gap-4 cursor-pointer">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Protect your tweets</p>
                    <p class="text-xs text-gray-500 mt-0.5">When selected, only people who follow you will be able to see your tweets.</p>
                </div>
                <div class="relative shrink-0 mt-0.5">
                    <input type="checkbox" name="private_account" value="1"
                           class="sr-only peer" {{ $user->private_account ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-checked:bg-blue-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
            </label>
        </div>

        <div class="px-6 py-5">
            <h3 class="text-base font-bold mb-1">Notifications</h3>
            <p class="text-sm text-gray-500 mb-4">Select the notifications you'd like to receive.</p>

            <label class="flex items-start gap-4 cursor-pointer">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">Email notifications</p>
                    <p class="text-xs text-gray-500 mt-0.5">Receive email updates about activity on your account.</p>
                </div>
                <div class="relative shrink-0 mt-0.5">
                    <input type="checkbox" name="email_notifications" value="1"
                           class="sr-only peer" {{ $user->email_notifications ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-checked:bg-blue-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
            </label>
        </div>

        <div class="px-6 py-5">
            <button type="submit"
                class="bg-gray-900 hover:bg-gray-700 text-white font-bold rounded-full px-6 py-2 text-sm transition">
                Save
            </button>
        </div>
    </form>
@endsection