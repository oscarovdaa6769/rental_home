<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <form action="/signup" method="POST" class="ml-50">
        @csrf
        <h1 class="text-5xl font-black">sign up</h1>
        <div class="flex flex-col">
            <label>name</label>
            <input type="text" name="name" class="border border-gray-300 rounded-lg w-45">
            <label>email</label>
            <input type="email" name="email" class="border border-gray-300 rounded-lg w-45">
            <label>password</label>
            <input type="password" name="password" class="border border-gray-300 rounded-lg w-45">
            <label>confirm password</label>
            <input type="password" name="confirm_password" class="border border-gray-300 rounded-lg w-45">
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 rounded-lg w-45 mt-4 text-white py-1">Sign up</button>
        </div>
    </form>
</body>
</html>
