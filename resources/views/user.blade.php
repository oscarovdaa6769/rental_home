<!DOCTYPE html>
<html>
<head>
    <title>Jinlong Rental</title>
    @vite('resources/css/app.css') {{-- បន្ទាត់នេះធ្វើឱ្យ Tailwind ដើរ --}}
</head>
<body>
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between">
                <div class="flex space-x-7">
                    <a href="/" class="flex items-center py-4 px-2 font-semibold text-gray-500">Jinlong Rental</a>
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="/" class="py-4 px-2">Home</a>
                        <a href="/contact" class="py-4 px-2">Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>