<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up — Twixter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex">

    {{-- Left panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-blue-500 items-center justify-center">
        <div class="text-white text-center px-12">
            <div class="text-9xl mb-8">🐦</div>
            <h1 class="text-5xl font-bold">Twixter</h1>
            <p class="text-xl mt-4 opacity-90">See what's happening in the world right now.</p>
        </div>
    </div>

    {{-- Right panel --}}
    <div class="flex-1 flex items-center justify-center px-8">
        <div class="w-full max-w-md">
            <div class="text-6xl mb-8 lg:hidden">🐦</div>
            <h2 class="text-3xl font-bold mb-8">Join Twixter today</h2>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <input type="text" name="name" placeholder="Full name"
                        value="{{ old('name') }}"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name') <p class="text-red-500 text-sm mt-1 px-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <input type="text" name="username" placeholder="Username (e.g. johndoe)"
                        value="{{ old('username') }}"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('username') <p class="text-red-500 text-sm mt-1 px-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <input type="email" name="email" placeholder="Email"
                        value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email') <p class="text-red-500 text-sm mt-1 px-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <input type="password" name="password" placeholder="Password (min 8 characters)"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('password') <p class="text-red-500 text-sm mt-1 px-2">{{ $message }}</p> @enderror
                </div>

                <div>
                    <input type="password" name="password_confirmation" placeholder="Confirm password"
                        class="w-full border border-gray-300 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-full py-3 transition text-lg">
                    Create account
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-500">Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-500 hover:underline font-semibold">Log in</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>