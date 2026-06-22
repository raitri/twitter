@extends('settings.layout')

@section('settings-content')
    <div class="sticky top-0 bg-white/80 backdrop-blur border-b border-gray-200 px-6 py-4 z-10">
        <h2 class="text-xl font-bold">Deactivate account</h2>
    </div>

    <div class="px-6 py-6 max-w-lg">
        <div class="border border-red-200 rounded-2xl overflow-hidden mb-6">
            <div class="bg-red-50 px-5 py-4">
                <h3 class="font-bold text-red-700 text-base">This will delete your account permanently.</h3>
            </div>
            <ul class="divide-y divide-gray-100 text-sm text-gray-700">
                <li class="flex items-start gap-3 px-5 py-3">
                    <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Your profile and all tweets will be removed.
                </li>
                <li class="flex items-start gap-3 px-5 py-3">
                    <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Your followers and following lists will be deleted.
                </li>
                <li class="flex items-start gap-3 px-5 py-3">
                    <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    This action cannot be undone.
                </li>
            </ul>
        </div>

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('settings.deactivate.destroy') }}"
              onsubmit="return confirm('Are you absolutely sure? This cannot be undone.')">
            @csrf @method('DELETE')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm your password to continue</label>
                <input type="password" name="password" autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-red-400
                           @error('password') border-red-400 @enderror"
                    placeholder="Your password">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white font-bold rounded-full px-6 py-2.5 text-sm transition">
                Deactivate account
            </button>
        </form>
    </div>
@endsection