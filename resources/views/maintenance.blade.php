<x-layout>
    <div class="flex justify-between items-center bg-gray-100 rounded-2xl p-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-3 w-100 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-2">
            <iconify-icon icon="solar:magnifer-linear" class="text-2xl text-gray-500"></iconify-icon>
            <input type="search" name="search" id="search" placeholder="Search requests..." class="w-full focus:outline-none">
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
                    <h1 class="text-3xl font-display mt-4">Maintenance</h1>
                    <p class="text-gray-500 mt-2">Track and manage repair requests from your properties.</p>
                </div>
                <button @click="showModal = true" class="bg-blue-500 text-white p-3 rounded-2xl hover:bg-blue-600 flex items-center gap-2">
                    <iconify-icon icon="solar:settings-bold" class="text-xl"></iconify-icon> Create Request
                </button>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
                <div class="bg-white w-full max-w-lg p-8 rounded-2xl shadow-xl" @click.away="showModal = false">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-display text-xl">New Maintenance Request</h2>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <iconify-icon icon="solar:close-circle-bold" class="text-2xl"></iconify-icon>
                        </button>
                    </div>

                    <form action="/maintenance" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="status" value="pending">
                        <div class="relative" x-data="{ open: false, selected: '', selectedId: '' }">
                            <label class="block text-sm font-medium text-gray-700">Property</label>
                            <input type="hidden" name="property_id" :value="selectedId" required>
                            <button @click="open = !open" type="button" class="mt-1 w-full flex items-center justify-between bg-white border border-gray-300 rounded-2xl p-3 text-left outline-none">
                                <span x-text="selected ? selected : 'Select Property'" :class="selected ? 'text-gray-900' : 'text-gray-400'"></span>
                                <iconify-icon icon="solar:alt-arrow-down-linear"></iconify-icon>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute z-60 mt-2 w-full bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden" x-cloak>
                                <div class="p-1 max-h-40 overflow-y-auto">
                                    @foreach($properties as $property)
                                    <button @click="selected = '{{ $property->name }}'; selectedId = '{{ $property->id }}'; open = false" type="button" class="w-full text-left px-4 py-2 text-sm hover:bg-blue-50 rounded-xl">
                                        {{ $property->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="issue" class="block text-sm font-medium text-gray-700">Issue Title</label>
                            <input type="text" name="title" id="issue" placeholder="e.g., Leaking Faucet" required class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Detailed Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Priority</label>
                                <select name="priority" class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 bg-white">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High / Urgent</option>
                                </select>
                            </div>
                            <div>
                                <label for="cost" class="block text-sm font-medium text-gray-700">Estimated Cost ($)</label>
                                <input type="number" name="cost" id="cost" class="mt-1 block w-full border border-gray-300 rounded-2xl p-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" @click="showModal = false" class="bg-gray-200 hover:bg-gray-300 text-black px-6 py-2 rounded-xl">Cancel</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-xl">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-4 mt-4">
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Total Requests</span>
                    <iconify-icon icon="solar:clipboard-list-bold" class="text-2xl bg-blue-500/20 backdrop-blur-md text-blue-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">12</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Pending</span>
                    <iconify-icon icon="solar:clock-circle-bold" class="text-2xl bg-yellow-500/20 backdrop-blur-md text-yellow-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">5</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">In Progress</span>
                    <iconify-icon icon="solar:settings-minimalistic-bold" class="text-2xl bg-purple-500/20 backdrop-blur-md text-purple-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">3</h1>
            </div>
            <div class="border border-gray-200 rounded-2xl p-5 bg-white">
                <div class="flex items-center justify-between">
                    <span class="font-display text-gray-400 text-sm">Completed</span>
                    <iconify-icon icon="solar:check-circle-bold" class="text-2xl bg-green-500/20 backdrop-blur-md text-green-500 p-2 rounded-lg"></iconify-icon>
                </div>
                <h1 class="text-4xl mt-6 font-display text-gray-500">4</h1>
            </div>
        </div>

        <div class="bg-white mt-6 rounded-2xl overflow-hidden border border-gray-300">
            <table class="w-full text-left">
                <thead class="bg-gray-200 text-gray-400">
                    <tr>
                        <td class="px-6 py-5">Issue</td>
                        <td class="px-6 py-5">Property</td>
                        <td class="px-6 py-5">Priority</td>
                        <td class="px-6 py-5">Cost</td>
                        <td class="px-6 py-5">Status</td>
                        <td class="px-6 py-5 text-right">Action</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenances as $item)
                    <tr class="border-t border-gray-200 hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="font-medium text-gray-700">{{ $item->title }}</span>
                                <span class="text-xs text-gray-400">{{ $item->created_at->format('M d, Y') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-gray-600">{{ $item->property->name }}</td>
                        <td class="px-6 py-5">
                            @if($item->priority == 'high')
                                <span class="text-red-500 font-semibold text-sm">Urgent</span>
                            @else
                                <span class="text-gray-600 text-sm">{{ ucfirst($item->priority) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-gray-600">${{ number_format($item->cost, 2) }}</td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $item->status == 'completed' ? 'bg-green-500/20 bg-blur-md text-green-500' :
                                   ($item->status == 'pending' ? 'bg-yellow-500/20 bg-blur-md text-yellow-500' : 'bg-blue-500/20 bg-blur-md text-blue-500') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="text-gray-400 hover:text-blue-500">
                                    <iconify-icon icon="solar:pen-bold" class="text-xl"></iconify-icon>
                                </button>
                                <button class="text-gray-400 hover:text-green-500">
                                    <iconify-icon icon="solar:check-square-bold" class="text-xl"></iconify-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-5 text-center text-gray-400">No maintenance tasks recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
