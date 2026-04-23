<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>
<body class="font-sans">
    <x-layout>
    <h1 class="text-3xl font-black">Dashboard</h1>
    <p>Welcome to your dashboard!</p>
    <div class="grid grid-cols-4 gap-4 full mt-10">
        <div class="border border-gray-300 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <iconify-icon icon="solar:home-smile-angle-bold" class="text-xl bg-blue-500/20 backdrop-blue-md text-blue-500 p-2 rounded-lg"></iconify-icon>
                Total Properties
            </div>
        </div>
        <div class="border border-gray-300 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-xl bg-yellow-500/20 backdrop-yellow-md text-yellow-500 p-2 rounded-lg"></iconify-icon>
                Total Tenants
            </div>
        </div>
        <div class="border border-gray-300 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <iconify-icon icon="solar:settings-minimalistic-bold" class="text-xl bg-purple-500/20 backdrop-purple-md text-purple-500 p-2 rounded-lg"></iconify-icon>
                Total Maintenance Requests
            </div>
        </div>
        <div class="border border-gray-300 rounded-lg p-2">
            <div class="flex items-center justify-between">
                <iconify-icon icon="solar:document-text-bold" class="text-xl bg-green-500/20 backdrop-green-md text-green-500 p-2 rounded-lg"></iconify-icon>
                Total Leases
            </div>
        </div>
    </div>
    </x-layout>
</body>
</html>
