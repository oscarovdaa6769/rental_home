<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-96">
            <h1 class="text-2xl font-bold mb-6 text-center">Sign In</h1>

            <form method="POST" action="/login">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border border-gray-400 rounded px-3 py-2" required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Password</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-400 rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2">
                        <span class="text-gray-400">Remember me</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
                    Sign In
                </button>
            </form>

            <p class="text-center text-gray-500 mt-4 font-sans">
                Don't have an account?
                <a href="/register" class="text-blue-500">Register</a>
            </p>
        </div>
    </div>
</body>
</html>
