<x-layout>
    <div class="flex justify-between items-center bg-gray-100 rounded-2xl p-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-3 w-100 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" class="text-2xl text-gray-500"></iconify-icon>
            <input type="search" name="search" id="search" placeholder="Search tenants..." class="w-full focus:outline-none">
        </div>
        <div class="profile flex items-center gap-4">
            <iconify-icon icon="solar:inbox-bold" class="text-2xl bg-white p-3 rounded-full"></iconify-icon>
            <iconify-icon icon="solar:bell-bold" class="text-2xl bg-white p-3 rounded-full"></iconify-icon>
            <img src="https://i.pinimg.com/736x/37/a1/c7/37a1c752b36fe1bb122a3e555595ec30.jpg" alt="Profile Picture" class="w-11 h-11 rounded-full">
            <div class="profile-info flex flex-col">
                <span class="text-md font-semibold">Veasna</span>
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
        <div x-data="{ showModal: false }">
            <div class="flex justify-between items-center">
                <div class="">
                    <h1 class="text-3xl font-display mt-4">Tenants</h1>
                    <p class="text-gray-500 mt-2">Manage your active residents and their lease agreements.</p>
                </div>
                <button @click="showModal = true" class="bg-blue-500 text-white p-3 rounded-2xl hover:bg-blue-600 flex items-center gap-2">
                    <iconify-icon icon="solar:user-plus-bold" class="text-xl"></iconify-icon> Add New Tenant
                </button>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
                <div class="bg-white w-full max-w-lg p-8 rounded-2xl shadow-xl" @click.away="showModal = false">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-display text-xl">Add New Tenant</h2>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <iconify-icon icon="solar:close-circle-bold" class="text-2xl"></iconify-icon>
                        </button>
                    </div>

                    <form action="/tenant" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" name="email" id="email" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text" name="phone" id="phone" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="relative" x-data="{ open: false, selected: '', selectedId: '' }">
                            <label class="block text-sm font-medium text-gray-700">Assign Property</label>
                            <input type="hidden" name="property_id" :value="selectedId" required>
                            <button @click="open = !open" type="button" class="mt-1 w-full flex items-center justify-between bg-white border border-gray-300 rounded-2xl p-3 text-left outline-none transition-all">
                                <span x-text="selected ? selected : 'Select a Property'" :class="selected ? 'text-gray-900' : 'text-gray-400'"></span>
                                <iconify-icon icon="solar:alt-arrow-down-linear" class="transition-transform duration-200" :class="open ? 'rotate-180' : ''"></iconify-icon>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute z-60 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden" x-cloak>
                                <div class="p-1 max-h-48 overflow-y-auto">
                                    @foreach($properties as $property)
                                    <button @click="selected = '{{ $property->name }}'; selectedId = '{{ $property->id }}'; open = false" type="button" class="w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 rounded-xl">
                                        {{ $property->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" @click="showModal = false" class="bg-gray-200 hover:bg-gray-300 text-black px-6 py-2 rounded-xl">Cancel</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-xl">Register Tenant</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-4 mt-4">
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Total Tenants</span>
                    <iconify-icon icon="solar:users-group-rounded-bold" class="text-2xl bg-blue-500/20 backdrop-blur-md text-blue-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">42</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Active Leases</span>
                    <iconify-icon icon="solar:shield-check-bold" class="text-2xl bg-green-500/20 backdrop-blur-md text-green-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">38</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Pending Approval</span>
                    <iconify-icon icon="solar:clock-circle-bold" class="text-2xl bg-yellow-500/20 backdrop-blur-md text-yellow-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">4</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Expiring Soon</span>
                    <iconify-icon icon="solar:bell-bing-bold" class="text-2xl bg-red-500/20 backdrop-blur-md text-red-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">2</h1>
            </div>
        </div>

        <div class="bg-white mt-6 rounded-2xl overflow-hidden border border-gray-300">
            <table class="w-full text-left">
                <thead class="bg-gray-200 text-gray-400">
                    <tr>
                        <td class="px-6 py-5">Tenant Name</td>
                        <td class="px-6 py-5">Property</td>
                        <td class="px-6 py-5">Email</td>
                        <td class="px-6 py-5">Phone</td>
                        <td class="px-6 py-5">Status</td>
                        <td class="px-6 py-5 text-right">Action</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $tenant)
                    <tr class="border-t border-gray-200 hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-5 font-medium text-gray-700">{{ $tenant->name }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $tenant->property->name ?? 'Unassigned' }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $tenant->email }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $tenant->phone }}</td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full text-xs bg-green-500/20 bg-blur-md text-green-500">Active</span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <button class="text-gray-400 hover:text-blue-500">
                                <iconify-icon icon="solar:pen-new-square-bold" class="text-xl"></iconify-icon>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-5 text-center text-gray-400">No tenants registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
