<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-96">
            <h1 class="text-2xl font-bold mb-6 text-center">Create Account</h1>

            <form method="POST" action="/register">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-400 mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border border-gray-400 rounded px-3 py-2" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-400 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border border-gray-400 rounded px-3 py-2" required>
                </div>

                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
                    Sign Up
                </button>
            </form>

            <p class="text-center text-gray-500 mt-4">
                Already have an account?
                <a href="/login" class="text-blue-500">Sign In</a>
            </p>
        </div>
    </div>
</body>
</html>
