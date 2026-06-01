<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — Twitter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex">

    {{-- Left panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-blue-500 items-center justify-center">
        <div class="text-white text-center px-12">
            <div class="text-9xl mb-8">🐦</div>
            <h1 class="text-5xl font-bold">Twitter</h1>
            <p class="text-xl mt-4 opacity-90">See what's happening in the world right now.</p>
        </div>
    </div>

    {{-- Right panel --}}
    <div class="flex-1 flex items-center justify-center px-8">
        <div class="w-full max-w-md">
            <div class="text-6xl mb-8 lg:hidden">🐦</div>
            <h2 class="text-3xl font-bold mb-8">Sign in to Twitter</h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <input type="email" name="email" placeholder="Email"
                        value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1 px-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input type="password" name="password" placeholder="Password"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded">
                    <label for="remember" class="text-sm text-gray-600">Remember me</label>
                </div>

                <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full py-3 transition text-lg">
                    Log in
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-500">Don't have an account?
                    <a href="{{ route('register') }}" class="text-blue-500 hover:underline font-semibold">Sign up</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>