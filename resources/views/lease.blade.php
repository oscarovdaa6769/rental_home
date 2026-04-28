<x-layout>
    <div class="flex justify-between items-center bg-gray-100 rounded-2xl p-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-3 w-100 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" class="text-2xl text-gray-500"></iconify-icon>
            <input type="search" name="search" id="search" placeholder="Search leases..." class="w-full focus:outline-none">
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
                    <h1 class="text-3xl font-display mt-4">Lease Agreements</h1>
                    <p class="text-gray-500 mt-2">Manage rental contracts, terms, and payment schedules.</p>
                </div>
                <button @click="showModal = true" class="bg-blue-500 text-white p-3 rounded-2xl hover:bg-blue-600 flex items-center gap-2">
                    <iconify-icon icon="solar:document-add-bold" class="text-xl"></iconify-icon> Create New Lease
                </button>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
                <div class="bg-white w-full max-w-2xl p-8 rounded-2xl shadow-xl" @click.away="showModal = false">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-display text-xl">New Lease Agreement</h2>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <iconify-icon icon="solar:close-circle-bold" class="text-2xl"></iconify-icon>
                        </button>
                    </div>

                    <form action="/lease" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="relative" x-data="{ open: false, selected: '', selectedId: '' }">
                                <label class="block text-sm font-medium text-gray-700">Tenant</label>
                                <input type="hidden" name="tenant_id" :value="selectedId" required>
                                <button @click="open = !open" type="button" class="mt-1 w-full flex items-center justify-between bg-white border border-gray-300 rounded-2xl p-3 text-left outline-none">
                                    <span x-text="selected ? selected : 'Select Tenant'" :class="selected ? 'text-gray-900' : 'text-gray-400'"></span>
                                    <iconify-icon icon="solar:users-group-two-rounded-linear"></iconify-icon>
                                </button>
                                <div x-show="open" @click.away="open = false" class="absolute z-60 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl max-h-40 overflow-y-auto" x-cloak>
                                    @foreach($tenants as $tenant)
                                    <button @click="selected = '{{ $tenant->name }}'; selectedId = '{{ $tenant->id }}'; open = false" type="button" class="w-full text-left px-4 py-2 hover:bg-blue-50">
                                        {{ $tenant->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="relative" x-data="{ open: false, selected: '', selectedId: '' }">
                                <label class="block text-sm font-medium text-gray-700">Property</label>
                                <input type="hidden" name="property_id" :value="selectedId" required>
                                <button @click="open = !open" type="button" class="mt-1 w-full flex items-center justify-between bg-white border border-gray-300 rounded-2xl p-3 text-left outline-none">
                                    <span x-text="selected ? selected : 'Select Property'" :class="selected ? 'text-gray-900' : 'text-gray-400'"></span>
                                    <iconify-icon icon="solar:home-2-linear"></iconify-icon>
                                </button>
                                <div x-show="open" @click.away="open = false" class="absolute z-60 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl max-h-40 overflow-y-auto" x-cloak>
                                    @foreach($properties as $property)
                                    <button @click="selected = '{{ $property->name }}'; selectedId = '{{ $property->id }}'; open = false" type="button" class="w-full text-left px-4 py-2 hover:bg-blue-50">
                                        {{ $property->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                                <input type="date" name="start_date" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">End Date</label>
                                <input type="date" name="end_date" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Monthly Rent ($)</label>
                                <input type="number" name="rent_amount" placeholder="0.00" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Security Deposit ($)</label>
                                <input type="number" name="deposit_amount" placeholder="0.00" class="mt-1 block w-full border border-gray-300 rounded-2xl p-2">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" @click="showModal = false" class="bg-gray-200 hover:bg-gray-300 text-black px-6 py-2 rounded-xl">Cancel</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-xl">Generate Lease</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-4 mt-4">
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Active Leases</span>
                    <iconify-icon icon="solar:document-text-bold" class="text-2xl bg-blue-500/20 text-blue-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">15</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Expiring Soon</span>
                    <iconify-icon icon="solar:bell-bing-bold" class="text-2xl bg-yellow-500/20 text-yellow-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">3</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Monthly Revenue</span>
                    <iconify-icon icon="solar:wad-of-money-bold" class="text-2xl bg-green-500/20 text-green-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">$8,400</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Terminated</span>
                    <iconify-icon icon="solar:document-close-bold" class="text-2xl bg-red-500/20 text-red-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">2</h1>
            </div>
        </div>

        <div class="bg-white mt-6 rounded-2xl overflow-hidden border border-gray-300">
            <table class="w-full text-left">
                <thead class="bg-gray-200 text-gray-400">
                    <tr>
                        <td class="px-6 py-5">Tenant</td>
                        <td class="px-6 py-5">Property</td>
                        <td class="px-6 py-5">Duration</td>
                        <td class="px-6 py-5">Monthly Rent</td>
                        <td class="px-6 py-5">Status</td>
                        <td class="px-6 py-5 text-right">Action</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leases as $lease)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium text-gray-700">{{ $lease->tenant->name }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $lease->property->name }}</td>
                        <td class="px-6 py-5 text-gray-600 text-sm">
                            {{ $lease->duration }} months ({{ \Carbon\Carbon::parse($lease->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($lease->end_date)->format('M d, Y') }})
                        </td>
                        <td class="px-6 py-5 text-gray-700 font-semibold">${{ number_format($lease->monthly_rent, 2) }}</td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $lease->end_date > now() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $lease->end_date > now() ? 'Active' : 'Expired' }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <button title="Download PDF" class="text-gray-400 hover:text-blue-500">
                                    <iconify-icon icon="solar:download-bold" class="text-xl"></iconify-icon>
                                </button>
                                <button title="Terminate" class="text-gray-400 hover:text-red-500">
                                    <iconify-icon icon="solar:trash-bin-2-bold" class="text-xl"></iconify-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-5 text-center text-gray-400">No lease agreements found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
