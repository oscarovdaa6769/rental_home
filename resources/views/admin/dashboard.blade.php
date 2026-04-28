    <x-layout>
            <div class="flex justify-between items-center bg-gray-100 rounded-2xl p-4">
                <div class="bg-white border border-gray-200 rounded-2xl p-3 w-100 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-2">
                    <iconify-icon icon="solar:magnifer-linear" class="text-2xl text-gray-500"></iconify-icon>
                    <input type="search" name="search" id="search" placeholder="Search..." class="w-full focus:outline-none">
                </div>
                <div class="profile flex items-center gap-4">
                    <iconify-icon icon="solar:inbox-bold" class="text-2xl bg-white p-3 rounded-full"></iconify-icon>
                    <iconify-icon icon="solar:bell-bold" class="text-2xl bg-white p-3 rounded-full"></iconify-icon>
                    <img src="https://i.pinimg.com/736x/37/a1/c7/37a1c752b36fe1bb122a3e555595ec30.jpg" alt="Profile Picture" class="w-11 h-11 rounded-full">
                    <div class="profile-info flex flex-col">
                        <span class="text-md font-semibold">{{ auth()->user()->name }}</span>
                        <span class="text-sm text-gray-500">Admin</span>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <a href="/" class="bg-gray-200 text-black px-6 py-3 rounded-2xl hover:bg-gray-300">
                            Back to site
                        </a>
                    @endif
                </div>
            </div>
            <div class="mt-4 bg-gray-100 rounded-2xl p-6">
                <h1 class="text-3xl font-display mt-4">Dashboard</h1>
                <p class="text-gray-500 mt-2">Welcome back, here is an overview of your rental management system.</p>
                <div class="grid grid-cols-4 gap-4 mt-4">
                    <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-gray-400 text-sm">Total Properties</span>
                            <iconify-icon icon="solar:home-smile-angle-bold" class="text-2xl bg-blue-500/20 backdrop-blue-md text-blue-500 p-2 rounded-lg"></iconify-icon>
                        </div>
                        <h1 class="text-4xl mt-6 font-display text-gray-500">10</h1>
                    </div>
                    <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-gray-400 text-sm">Total Tenants</span>
                            <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-2xl bg-yellow-500/20 backdrop-yellow-md text-yellow-500 p-2 rounded-lg"></iconify-icon>
                        </div>
                        <h1 class="text-4xl mt-6 font-display text-gray-500">25</h1>
                    </div>
                    <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-gray-400 text-sm">Total Maintenance</span>
                            <iconify-icon icon="solar:settings-minimalistic-bold" class="text-2xl bg-purple-500/20 backdrop-purple-md text-purple-500 p-2 rounded-lg"></iconify-icon>
                        </div>
                        <h1 class="text-4xl mt-6 font-display text-gray-500">5</h1>
                    </div>
                    <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-gray-400 text-sm">Total Leases</span>
                            <iconify-icon icon="solar:document-text-bold" class="text-2xl bg-green-500/20 backdrop-green-md text-green-500 p-2 rounded-lg"></iconify-icon>
                        </div>
                        <h1 class="text-4xl mt-6 font-display text-gray-500">15</h1>
                    </div>
                </div>
            </div>
    </x-layout>
