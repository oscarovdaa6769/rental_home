<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/css/app.css">

</head>
<body class="bg-gray-100">
    <x-layout>
        <div class="min-h-screen">
            <!-- Navigation -->
            <nav class="bg-white shadow mb-6">
                <div class="container mx-auto px-6 py-3 flex justify-between items-center">
                    <h1 class="text-xl font-bold">My App</h1>

                    <div class="flex items-center gap-4">
                        <span>Welcome, {{ auth()->user()->name }}</span>

                        @if(auth()->user()->isAdmin())
                            <a href="/admin/dashboard" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                Admin Panel
                            </a>
                        @endif

                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <div class="container mx-auto px-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
                    <p>You are logged in as: <strong>{{ auth()->user()->role }}</strong></p>

                    @if(auth()->user()->isAdmin())
                        <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
                            🎉 You have admin privileges!
                        </div>
                    @else
                        <div class="mt-4 p-4 bg-blue-100 text-blue-700 rounded">
                            You are a normal user.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-layout>
</body>
</html>
