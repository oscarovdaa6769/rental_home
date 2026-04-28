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
                    <h1 class="text-3xl font-display mt-4">Property</h1>
                    <p class="text-gray-500 mt-2">Welcome back, here is an overview of your rental management system.</p>
                </div>
                <button @click="showModal = true" class="bg-blue-500 text-white p-3 rounded-2xl hover:bg-blue-600 flex items-center gap-2"><iconify-icon icon="solar:add-circle-bold" class="text-xl"></iconify-icon> Add New Property</button>
            </div>
            <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
                <div class="bg-white w-full max-w-lg p-8 rounded-2xl shadow-xl" @click.away="showModal = false">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-display">Add Property</h2>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <iconify-icon icon="solar:close-circle-bold" class="text-2xl"></iconify-icon>
                        </button>
                    </div>
                    <form action="/properties" method="POST" class="space-y-4">
                        @csrf
                        <div class="">
                            <label for="name" class="block text-sm font-medium text-gray-700">Property Name</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="">
                            <div class="relative" x-data="{ open: false, selected: '' }">
                                <label class="block text-sm font-medium text-gray-700">Property Type</label>

                                <input type="hidden" name="type" :value="selected" required>

                                <button
                                    @click="open = !open"
                                    type="button"
                                    class="mt-1 w-full flex items-center justify-between bg-white border border-gray-300 rounded-2xl p-3 text-left focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                >
                                    <span x-text="selected ? selected : 'Select Type'" :class="selected ? 'text-gray-900' : 'text-gray-400'"></span>
                                    <iconify-icon
                                        icon="solar:alt-arrow-down-linear"
                                        class="transition-transform duration-200"
                                        :class="open ? 'rotate-180' : ''">
                                    </iconify-icon>
                                </button>

                                <div
                                    x-show="open"
                                    @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute z-60 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden"
                                    x-cloak
                                >
                                    <div class="p-1">
                                        <template x-for="option in ['Apartment', 'House', 'Condo']" :key="option">
                                            <button
                                                @click="selected = option; open = false"
                                                type="button"
                                                class="w-full flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-colors"
                                            >
                                                <iconify-icon
                                                    :icon="option === 'Apartment' ? 'solar:buildings-bold' : (option === 'House' ? 'solar:home-2-bold' : 'solar:city-bold')"
                                                    class="text-lg">
                                                </iconify-icon>
                                                <span x-text="option"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                            <input type="text" name="address" id="address" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="">
                            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                            <input type="number" name="price" id="price" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="showModal = false" class="bg-gray-200 hover:bg-gray-300 text-black px-4 py-2 rounded-lg">Cancel</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">Add Property</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
                    <span class="font-display text-gray-400 text-sm">Total Houses</span>
                    <iconify-icon icon="solar:home-2-bold" class="text-2xl bg-yellow-500/20 backdrop-blur-md text-yellow-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">25</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Total Condos</span>
                    <iconify-icon icon="solar:home-angle-bold" class="text-2xl bg-purple-500/20 backdrop-blur-md text-purple-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">5</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Total Apartments</span>
                    <iconify-icon icon="solar:buildings-bold" class="text-2xl bg-green-500/20 backdrop-blur-md text-green-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">15</h1>
            </div>
        </div>
        <div class="bg-white mt-6 rounded-2xl overflow-hidden border border-gray-300">
            <table class="w-full text-left">
                <thead class="bg-gray-200 text-gray-400">
                    <tr>
                    <td class="w-2/12 px-6 py-5">Name</td>
                    <td class="px-6 py-5">Type</td>
                    <td class="px-6 py-5">Address</td>
                    <td class="px-6 py-5">Price</td>
                    <td class="w-1/4 px-6 py-5">Description</td>
                    <td class="px-6 py-5">Status</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                    <tr class="border-t border-gray-200">
                    <td class="px-6 py-5">{{ $property->name }}</td>
                    <td class="px-6 py-5">{{ $property->type }}</td>
                    <td class="px-6 py-5">{{ $property->address }}</td>
                    <td class="px-6 py-5">${{ number_format($property->price, 2) }}/month</td>
                    <td class="px-6 py-5">{{ $property->description }}</td>
                    <td class="px-6 py-5">Available</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-5 text-center">No properties found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
