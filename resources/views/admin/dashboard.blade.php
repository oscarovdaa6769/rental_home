<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-[#1A1A1B] text-white shadow mb-6">
            <div class="container mx-auto px-6 py-3 flex justify-between items-center">
                <h1 class="text-xl font-bold">Admin Panel</h1>

                <div class="flex items-center gap-4">
                    <span>Admin: {{ auth()->user()->name }}</span>
                    <a href="/" class="bg-[#C5A059] px-4 py-2 rounded-lg hover:bg-[#937640]">Back to Site</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="bg-gray-500 px-4 py-2 rounded-lg hover:bg-gray-600">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <div class="container mx-auto px-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4">Admin Dashboard</h2>
                <p>Only admins can see this page.</p>

                <div class="mt-6 p-4 bg-yellow-100 rounded">
                    <h3 class="font-bold mb-2">🔐 Admin Actions</h3>
                    <p>Here you can later add features to make other users admin.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
