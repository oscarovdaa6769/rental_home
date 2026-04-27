<x-layout>
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
    $stats = [
        'total'   => \App\Models\Tenant::count(),
        'active'  => \App\Models\Tenant::where('status', 'active')->count(),
        'pending' => \App\Models\Tenant::where('status', 'pending')->count(),
        'revenue' => \App\Models\Tenant::sum('monthly_rent'),
    ];
@endphp

<div class="min-h-screen bg-gray-100 font-sans">
    {{-- Dark Header Section --}}
    <div class="bg-gray-200 px-8 pt-8 pb-6 border-b border-gray-300 rounded-b-2xl">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-3xl font-bold text-black">Tenants</h2>
                <p class="text-gray-400 text-sm mt-1">Manage all rental home tenants in one place.</p>
            </div>
            <button onclick="toggleModal('addModal', true)"
                class="bg-white hover:bg-gray-100 text-gray-900 px-5 py-2.5 rounded-xl font-semibold text-sm transition-all flex items-center gap-2 shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Add Tenant
            </button>
        </div>
        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-gray-200 border border-gray-400 rounded-2xl p-5">
                <p class="text-gray-800 text-xs font-semibold uppercase tracking-widest mb-2">Total Tenants</p>
                <p class="text-gray-800 text-3xl font-bold">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-gray-200 border border-gray-400 rounded-2xl p-5">
                <p class="text-gray-800 text-xs font-semibold uppercase tracking-widest mb-2">Active</p>
                <p class="text-green-400 text-3xl font-bold">{{ $stats['active'] }}</p>
            </div>
            <div class="bg-gray-200 border border-gray-400 rounded-2xl p-5">
                <p class="text-gray-800 text-xs font-semibold uppercase tracking-widest mb-2">Pending</p>
                <p class="text-yellow-400 text-3xl font-bold">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-gray-200 border border-gray-400 rounded-2xl p-5">
                <p class="text-gray-800 text-xs font-semibold uppercase tracking-widest mb-2">Monthly Revenue</p>
                <p class="text-yellow-400 text-3xl font-bold">${{ number_format($stats['revenue'], 0) }}</p>
            </div>
        </div>
    </div>
    {{-- Content Section --}}
    <div class="px-8 py-6 bg-[#f5f5f0] min-h-screen">
        {{-- Search & Filter --}}
        <div class="flex gap-3 mb-6">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input onkeyup="search(this.value)"
                    class="border border-gray-200 bg-white pl-11 pr-4 py-2.5 w-full rounded-xl focus:ring-2 focus:ring-gray-300 focus:border-gray-300 outline-none transition-all shadow-sm text-sm"
                    placeholder="Search by name, email or phone...">
            </div>
            <select id="statusFilter" onchange="filterStatus(this.value)"
                class="border border-gray-200 bg-white px-4 py-2.5 rounded-xl text-sm text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-300">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="pending">Pending</option>
                <option value="inactive">Inactive</option>
            </select>
            <button class="bg-[#1e1e1e] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:bg-black transition-all">
                Filter
            </button>
        </div>
        {{-- Table --}}
        <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100">
            <table class="w-full text-left border-collapse">
                <thead class="border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Tenant</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Property / Unit</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Lease Period</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Rent</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="list" class="divide-y divide-gray-50">
                    @foreach($tenants as $t)
                    @php
                        $initials = strtoupper(substr($t->name, 0, 1));
                        $colors = ['bg-orange-200 text-orange-700','bg-blue-200 text-blue-700','bg-green-200 text-green-700','bg-purple-200 text-purple-700','bg-pink-200 text-pink-700'];
                        $color = $colors[$t->id % count($colors)];
                        $leaseEnd = isset($t->lease_end) ? \Carbon\Carbon::parse($t->lease_end) : null;
                        $daysLeft = $leaseEnd ? now()->diffInDays($leaseEnd, false) : null;
                        $expiringSoon = $daysLeft !== null && $daysLeft > 0 && $daysLeft <= 30;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full {{ $color }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900 text-sm">{{ $t->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $t->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            @if(isset($t->property_name))
                                <div class="text-sm font-medium text-gray-800">{{ $t->property_name }}</div>
                                <div class="text-xs text-gray-400">{{ $t->unit ?? '' }}</div>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if(isset($t->lease_start) && isset($t->lease_end))
                                <div class="text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($t->lease_start)->format('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    to {{ \Carbon\Carbon::parse($t->lease_end)->format('d M Y') }}
                                </div>
                                @if($expiringSoon)
                                <span class="inline-block mt-1 px-2 py-0.5 bg-orange-100 text-orange-600 text-xs font-semibold rounded-lg">
                                    Expiring in {{ $daysLeft }}d
                                </span>
                                @endif
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-sm font-bold text-gray-900">${{ number_format($t->monthly_rent, 0) }}</span>
                            <span class="text-xs text-gray-400">/mo</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $t->status == 'active' ? 'bg-green-100 text-green-700' : ($t->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600') }}">
                                {{ ucfirst($t->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button onclick="view({{ $t->id }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                                <button onclick='edit(@json($t))'
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-orange-100 hover:bg-orange-200 text-orange-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>
                                <button onclick="del({{ $t->id }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 hover:bg-red-100 text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination Footer --}}
            @php
                $isPaginated = method_exists($tenants, 'firstItem');
                $perPage     = $isPaginated ? $tenants->perPage()    : 10;
                $total       = $isPaginated ? $tenants->total()       : $tenants->count();
                $currentPage = $isPaginated ? $tenants->currentPage() : (int) request('page', 1);
                $lastPage    = $isPaginated ? $tenants->lastPage()    : (int) ceil($total / $perPage);
                $from        = $isPaginated ? $tenants->firstItem()   : (($currentPage - 1) * $perPage) + 1;
                $to          = $isPaginated ? $tenants->lastItem()    : min($currentPage * $perPage, $total);
            @endphp
            <div class="px-5 py-4 border-t border-gray-200 bg-gray-500 rounded-b-2xl flex items-center justify-between">
                <button class="w-9 h-9 flex items-center justify-center rounded-full border border-white/20 text-gray-400 hover:bg-white/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-800">
                        Showing {{ $from }}–{{ $to }} of {{ $total }}
                    </span>
                    <div class="flex items-center gap-1">
                        @for($p = 1; $p <= min($lastPage, 3); $p++)
                        <a href="?page={{ $p }}"
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-sm font-medium transition-colors
                                {{ $p == $currentPage ? 'bg-white text-black' : 'border border-white/20 text-gray-300 hover:bg-white/10' }}">
                            {{ $p }}
                        </a>
                        @endfor
                        @if($currentPage < $lastPage)
                        <a href="?page={{ $currentPage + 1 }}"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-white/20 text-gray-300 hover:bg-white/10 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modals Overlay --}}
<div id="modalOverlay" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-40 flex items-center justify-center p-4">
    {{-- Add Modal --}}
    <div id="addModal" class="hidden bg-white w-full max-w-md rounded-2xl shadow-2xl transform transition-all">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-xl font-bold text-gray-800">New Tenant</h3>
            <button onclick="toggleModal('addModal', false)" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input id="add_name" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-gray-300 outline-none text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="add_email" type="email" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input id="add_phone" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lease Start</label>
                    <input id="add_lease_start" type="date" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lease End</label>
                    <input id="add_lease_end" type="date" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Rent ($)</label>
                <input id="add_rent" type="number" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lease Status</label>
                <select id="add_status" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="p-6 border-t bg-gray-50 flex gap-3 rounded-b-2xl">
            <button onclick="toggleModal('addModal', false)" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm">Cancel</button>
            <button onclick="save()" class="flex-1 px-4 py-2 bg-[#1e1e1e] text-white rounded-lg hover:bg-black font-medium text-sm shadow-sm">Save Tenant</button>
        </div>
    </div>
    {{-- Edit Modal --}}
    <div id="editModal" class="hidden bg-white w-full max-w-md rounded-2xl shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-xl font-bold text-gray-800">Edit Tenant</h3>
            <button onclick="toggleModal('editModal', false)" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <input id="edit_id" type="hidden">
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input id="edit_name" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Name">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="edit_email" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Email">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input id="edit_phone" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Phone">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lease Start</label>
                    <input id="edit_lease_start" type="date" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lease End</label>
                    <input id="edit_lease_end" type="date" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Rent ($)</label>
                <input id="edit_rent" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Rent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lease Status</label>
                <select id="edit_status" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm">
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="p-6 border-t bg-gray-50 flex gap-3 rounded-b-2xl">
            <button onclick="toggleModal('editModal', false)" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium text-sm">Cancel</button>
            <button onclick="update()" class="flex-1 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-black font-medium text-sm">Update Changes</button>
        </div>
    </div>
</div>

<script>
const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
};
function toggleModal(modalId, show) {
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById(modalId);
    if (show) {
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
    }
}
function save() {
    const data = {
        name: document.getElementById('add_name').value,
        email: document.getElementById('add_email').value,
        phone: document.getElementById('add_phone').value,
        monthly_rent: document.getElementById('add_rent').value,
        status: document.getElementById('add_status').value,
        lease_start: document.getElementById('add_lease_start').value,
        lease_end: document.getElementById('add_lease_end').value,
    };
    fetch('/tenants', { method: 'POST', headers, body: JSON.stringify(data) })
        .then(async r => { if (!r.ok) throw await r.json(); location.reload(); })
        .catch(err => alert('Failed to save: ' + (err.message || 'Check console')));
}
function edit(t) {
    toggleModal('editModal', true);
    document.getElementById('edit_id').value = t.id;
    document.getElementById('edit_name').value = t.name;
    document.getElementById('edit_email').value = t.email;
    document.getElementById('edit_phone').value = t.phone;
    document.getElementById('edit_rent').value = t.monthly_rent;
    document.getElementById('edit_status').value = t.status;
    document.getElementById('edit_lease_start').value = t.lease_start ?? '';
    document.getElementById('edit_lease_end').value = t.lease_end ?? '';
}
function update() {
    const id = document.getElementById('edit_id').value;
    const data = {
        name: document.getElementById('edit_name').value,
        email: document.getElementById('edit_email').value,
        phone: document.getElementById('edit_phone').value,
        monthly_rent: document.getElementById('edit_rent').value,
        status: document.getElementById('edit_status').value,
        lease_start: document.getElementById('edit_lease_start').value,
        lease_end: document.getElementById('edit_lease_end').value,
    };
    fetch(`/tenants/${id}`, { method: 'PUT', headers, body: JSON.stringify(data) })
        .then(() => location.reload());
}
function del(id) {
    if (confirm('Are you sure you want to delete this tenant?')) {
        fetch(`/tenants/${id}`, { method: 'DELETE', headers })
            .then(() => location.reload());
    }
}
function view(id) {
    window.location.href = `/tenants/${id}`;
}
function search(val) {
    fetch(`/tenants?search=${val}`)
        .then(r => r.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            document.getElementById('list').innerHTML = doc.getElementById('list').innerHTML;
        });
}
function filterStatus(val) {
    fetch(`/tenants?status=${val}`)
        .then(r => r.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            document.getElementById('list').innerHTML = doc.getElementById('list').innerHTML;
        });
}
</script>
</x-layout>