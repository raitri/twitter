@extends('layouts.app')
@section('title', '— Settings')

@section('content')
<div class="flex min-h-screen">

    <div class="w-72 shrink-0 border-r border-gray-200 pt-2 sticky top-0 h-screen overflow-y-auto">
        <h1 class="text-xl font-extrabold px-4 py-3">Settings</h1>

        <nav class="flex flex-col">
            <p class="px-4 pt-3 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Your account</p>

            <a href="{{ route('settings.account') }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('settings.account') ? 'font-bold text-black' : 'text-gray-800' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Account information
                </div>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="{{ route('settings.password') }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('settings.password') ? 'font-bold text-black' : 'text-gray-800' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Change your password
                </div>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-gray-100 transition text-gray-800">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit profile
                </div>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <p class="px-4 pt-5 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Privacy &amp; safety</p>

            <a href="{{ route('settings.privacy') }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-gray-100 transition
                      {{ request()->routeIs('settings.privacy') ? 'font-bold text-black' : 'text-gray-800' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Privacy and safety
                </div>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            <p class="px-4 pt-5 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">More</p>

            <a href="{{ route('settings.deactivate') }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium hover:bg-red-50 transition
                      {{ request()->routeIs('settings.deactivate') ? 'font-bold text-red-600' : 'text-red-500' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Deactivate account
                </div>
                <svg class="w-4 h-4 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </nav>
    </div>

    <div class="flex-1">
        @yield('settings-content')
    </div>
</div>
@endsection